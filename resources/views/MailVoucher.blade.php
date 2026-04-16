<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>Mã voucher chào mừng</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
        }

        .card {
            max-width: 560px;
            margin: 0 auto;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 24px;
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #c0b15c
        }

        .code {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 2px;
            border: 2px dashed #999;
            padding: 10px 16px;
            display: inline-block;
            border-radius: 8px;
            margin: 12px 0;
            color: #d33
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            border: 1px solid #222;
            margin-top: 16px;
            background: #c0b15c;
            color: #000;
            font-weight: bold
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="title">Xin chào {{ $data['ten_khach'] }},</div>
        <p>Cảm ơn bạn đã đăng ký tài khoản tại <b>Delicious</b>.</p>
        <p>Đây là <b>Mã voucher</b> chào mừng bạn:</p>
        <div class="code">{{ $data['ma_code'] }}</div>
        <p>Hãy dùng mã này khi thanh toán để nhận ưu đãi!</p>
        <a class="btn" href="http://localhost:5173/" target="_blank">Vào trang chủ</a>
    </div>
</body>

</html>
