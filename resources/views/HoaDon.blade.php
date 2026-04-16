<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Hóa đơn thanh toán</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .invoice-container {
            max-width: 700px;
            margin: auto;
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
        }

        .header {
            background-color: #0d6efd;
            color: #fff;
            padding: 15px;
            text-align: center;
            border-radius: 6px 6px 0 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #dee2e6;
            text-align: left;
        }

        th {
            background: #f1f1f1;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }

        .btn {
            display: inline-block;
            background: #198754;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>
    <div class="invoice-container">
        <div class="header">
            <h2>HÓA ĐƠN THANH TOÁN</h2>
        </div>

        <table>
            <tr>
                <th>Mã hóa đơn</th>
                <td>{{ $data['ma_hoa_don'] }}</td>
            </tr>
            <tr>
                <th>Ngày đặt</th>
                <td>{{ \Carbon\Carbon::parse($data['ngay_dat'])->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Tổng tiền</th>
                <td>{{ number_format($data['tong_tien']) }} VNĐ</td>
            </tr>
            <tr>
                <th>Giảm giá</th>
                <td>{{ number_format($data['giam_gia']) }} VNĐ</td>
            </tr>
            <tr>
                <th>Tiền thực nhận</th>
                <td>{{ number_format($data['tien_thuc_nhan']) }} VNĐ</td>
            </tr>
            <tr>
                <th>Tiền khách trả</th>
                <td>{{ number_format($data['tien_khach_tra']) }} VNĐ</td>
            </tr>
            <tr>
                <th>Phương thức thanh toán</th>
                <td>
                    @if ($data['phuong_thuc_thanh_toan'] == 3)
                        Ví điện tử
                    @else
                        Tiền mặt
                    @endif
                </td>
            </tr>
            <tr>
                <th>Tên khách hàng</th>
                <td>{{ $data['ten_khach'] }}</td>
            </tr>

        </table>

        <div class="footer">
            <p>Cảm ơn bạn đã tin tưởng và sử dụng dịch vụ của chúng tôi!</p>
            <a href="{{ url('/') }}" class="btn">Quay về trang chủ</a>
        </div>
    </div>
</body>

</html>
