<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class ChatBotController extends Controller
{
    public function reply(Request $request)
    {
        $userMessage = trim($request->input('message', ''));
        if ($userMessage === '') {
            return response()->json(['reply' => 'Bạn vui lòng nhập nội dung cần hỗ trợ nhé.']);
        }

        // 1) Nạp KB
        $disk = Storage::disk('private');
        if (!$disk->exists('faq_kb.json')) {
            return response()->json(['reply' => 'KB chưa tồn tại.'], 500);
        }
        $kb = json_decode($disk->get('faq_kb.json'), true);
        if (!is_array($kb)) {
            return response()->json(['reply' => 'KB không hợp lệ.'], 500);
        }

        // 2) Fast-path
        if ($fast = $this->fastPath($userMessage, $kb)) {
            return response()->json(['reply' => $fast]);
        }

        // 3) Gọi Gemini khi câu hỏi ngoài từ khoá nhanh
        $system = $this->buildSystemPrompt($kb);
        $payload = [
            'contents' => [
                [
                    'role'  => 'user',
                    'parts' => [
                        ['text' => $system],
                        ['text' => "Câu hỏi của khách: {$userMessage}"]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2,
                'maxOutputTokens' => 300
            ]
        ];

        try {
            $client = new Client();
            $model = env('GEMINI_MODEL', 'gemini-1.5-flash-002');
            $res = $client->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'query' => ['key' => env('GOOGLE_GEMINI_API_KEY')],
                'json'  => $payload,
                'timeout' => 12,
            ]);

            $data = json_decode($res->getBody()->getContents(), true);
            $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Xin lỗi, hiện tôi chưa có thông tin đó.';
            return response()->json(['reply' => $reply]);
        } catch (\Throwable $e) {
            // Fallback rất an toàn
            return response()->json([
                'reply' => 'Xin lỗi, hệ thống đang bận. Bạn có thể gọi hotline: ' . $kb['hotline']
            ]);
        }
    }

    private function buildSystemPrompt(array $kb): string
    {
        // Prompt “grounded” vào KB để tránh bịa
        $sig = collect($kb['signature_dishes'])->map(function ($d) {
            $vnd = number_format($d['price'], 0, ',', '.') . 'đ';
            return "- {$d['name']}: {$vnd}/{$d['unit']}";
        })->implode("\n");

        return <<<PROMPT
        Bạn là trợ lý CSKH của {$kb['brand']}. CHỈ dùng thông tin phía dưới để trả lời.
            Nếu câu hỏi nằm ngoài phạm vi, hãy nói lịch sự là hiện chỉ hỗ trợ thông tin cửa hàng (giờ mở cửa, giờ đóng cửa, đặt bàn, món signature, giá, hotline) và mời khách gọi hotline.

            THÔNG TIN CHẮC CHẮN:
            - Giờ mở cửa: {$kb['opening_hours']}
            - Giờ đóng cửa: {$kb['opening_hours']}
            - Địa chỉ: {$kb['address']}
            - Hotline: {$kb['hotline']}
            - Món signature:
            {$sig}
            - Ghi chú giá: {$kb['pricing_notes']}
            - Hướng dẫn đặt bàn: {$kb['booking']}

            YÊU CẦU TRẢ LỜI:
            - Trả lời ngắn gọn, tự nhiên, tiếng Việt.
            - Kèm giá tiền ở định dạng 1.234.567đ khi có.
            - Nếu khách hỏi ngoài phạm vi (ví dụ tin tức, câu đố...), từ chối nhẹ nhàng và mời liên hệ hotline.

        PROMPT;
    }

    private function fastPath(string $q, array $kb): ?string
    {
        $t = Str::lower($q);

        $tn = Str::lower(Str::ascii($q)); // bắt cả không dấu: "dia chi", "ghi chu"

        // Địa chỉ
        if (Str::contains($t, ['địa chỉ', 'địa điểm']) || Str::contains($tn, ['dia chi', 'dia diem', 'address', 'o dau'])) {
            return "Địa chỉ: {$kb['address']}. Cần chỉ đường không ạ?";
        }

        // Ghi chú giá/chính sách
        if (Str::contains($t, ['ghi chú', 'ghi chú giá', 'lưu ý']) || Str::contains($tn, ['ghi chu', 'ghi chu gia', 'luu y', 'note'])) {
            return "{$kb['pricing_notes']}";
        }

        // Hotline (nếu muốn có quick hoặc người dùng hỏi)
        if (Str::contains($t, ['hotline', 'số điện thoại', 'liên hệ']) || Str::contains($tn, ['so dien thoai', 'lien he'])) {
            return "Hotline: {$kb['hotline']}. Mình sẵn sàng hỗ trợ!";
        }
        // Giờ mở cửa
        if (Str::contains($t, ['giờ mở', 'mấy giờ mở', 'open', 'giờ hoạt động', 'opening'])) {
            return "Nhà hàng mở cửa {$kb['opening_hours']}. Bạn cần đặt bàn không? Hotline: {$kb['hotline']}.";
        }

        //Giờ đóng cửa
        if (Str::contains($t, ['giờ đóng cửa', 'mấy giờ đóng cửa', 'close', 'giờ dừng hoạt động', 'closing'])) {
            return "Nhà hàng đóng cửa {$kb['opening_hours']}. Bạn cần đặt bàn không? Hotline: {$kb['hotline']}.";
        }

        // Đặt bàn
        if (Str::contains($t, ['đặt bàn', 'booking', 'giữ bàn'])) {
            return "{$kb['booking']} Hotline: {$kb['hotline']}.";
        }

        // Signature / giá
        if (Str::contains($t, [
            'signature',
            'món nổi bật',
            'món best',
            'món đặc trưng',
            'món ăn',
            'món',
            'thực đơn',
            'menu',
            'đồ ăn'
        ])) {
            $dishes = collect($kb['signature_dishes'])->map(function ($d) {
                return "• {$d['name']}: " . number_format($d['price'], 0, ',', '.') . "đ/{$d['unit']}";
            })->implode("\n");

            return "Dạ, món nổi bật gồm:\n{$dishes}\n({$kb['pricing_notes']})";
        }

        if (Str::contains($t, ['giá', 'bao nhiêu', 'price'])) {
            return "Bạn cần hỏi giá món nào ạ? Một số món signature: " .
                collect($kb['signature_dishes'])->take(3)->map(function ($d) {
                    return "{$d['name']} (" . number_format($d['price'], 0, ',', '.') . "đ)";
                })->implode(", ") . ".";
        }

        return null;
    }
}
