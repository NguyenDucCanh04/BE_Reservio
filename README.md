# 🍽️ Hướng Dẫn Cài Đặt & Chạy Backend (Laravel)

> Đây là hướng dẫn từng bước
> Đọc kỹ từng bước, làm đúng thứ tự là chạy được!

---

## 📋 Yêu Cầu Cài Đặt Trước

Trước khi bắt đầu, hãy chắc chắn máy bạn đã cài các phần mềm sau:

| Phần mềm | Phiên bản | Link tải |
|---|---|---|
| **PHP** | >= 8.2 | https://www.php.net/downloads |
| **Composer** | >= 2.x | https://getcomposer.org/download |
| **MySQL** | >= 8.0 | https://dev.mysql.com/downloads/installer |
| **XAMPP** (tùy chọn, thay thế PHP + MySQL) | Mới nhất | https://www.apachefriends.org |

> 💡 **Gợi ý cho sinh viên:** Nếu chưa biết cài từng cái, hãy cài **XAMPP** – nó bao gồm PHP và MySQL trong 1 lần cài duy nhất.

---

## 🗂️ Bước 1 – Lấy Source Code


### Tải file ZIP
- Tải ZIP về → Giải nén → Mở thư mục `Cdio-`

---

## 📦 Bước 2 – Cài Đặt Thư Viện PHP

Mở **Terminal / CMD** tại thư mục project, chạy lệnh:

```bash
composer install
```

> ⏳ Lệnh này sẽ tải thư viện về thư mục `vendor/`, có thể mất vài phút.  
> Nếu báo lỗi `composer not found` → kiểm tra lại đã cài Composer chưa.

---

## ⚙️ Bước 3 – Tạo File Cấu Hình `.env`

```bash
# Sao chép file mẫu
copy .env.example .env
```

> Nếu không có file `.env.example`, hãy tạo file `.env` mới và dán nội dung ở **Bước 4** vào.

---

## 🔑 Bước 4 – Cấu Hình File `.env`

Mở file `.env` (dùng **Notepad**, **VS Code** đều được) và chỉnh sửa phần **Database** như sau:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_21
DB_USERNAME=root
DB_PASSWORD=

BROADCAST_CONNECTION=log
QUEUE_CONNECTION=database
CACHE_STORE=database
SESSION_DRIVER=database
```

### 🔧 Giải thích từng dòng DB:

| Dòng | Ý nghĩa | Cần sửa? |
|---|---|---|
| `DB_HOST=127.0.0.1` | Địa chỉ máy chủ MySQL (localhost) | Không cần sửa |
| `DB_PORT=3306` | Cổng MySQL mặc định | Không cần sửa |
| `DB_DATABASE=laravel_21` | **Tên database** bạn sẽ tạo | ✅ Sửa nếu muốn tên khác |
| `DB_USERNAME=root` | Tên đăng nhập MySQL | ✅ Sửa nếu khác |
| `DB_PASSWORD=` | Mật khẩu MySQL | ✅ Điền vào nếu có đặt mật khẩu |

> ⚠️ **Lưu ý:**  
> Nếu bạn dùng XAMPP thì mặc định `username=root`, `password=` (để trống).  
> Nếu bạn tự cài MySQL và đặt mật khẩu thì điền vào `DB_PASSWORD=matkhaucuaban`

---

## 🗄️ Bước 5 – Tạo Database Trên MySQL

### Cách 1: Dùng phpMyAdmin (dễ nhất)
1. Mở trình duyệt → vào `http://localhost/phpmyadmin`
2. Nhấn **"New"** bên trái
3. Đặt tên database là: **`laravel_21`** (hoặc tên bạn đã điền trong `.env`)
4. Chọn **Collation:** `utf8mb4_unicode_ci`
5. Nhấn **"Create"**

### Cách 2: Dùng lệnh CMD
```sql
mysql -u root -p
CREATE DATABASE laravel_21 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

## 📥 Bước 6 – Import File SQL (Dữ Liệu Mẫu)

> 📁 File SQL được cung cấp riêng bởi nhóm (hỏi trưởng nhóm nếu chưa có).

### Cách 1: Dùng phpMyAdmin
1. Vào `http://localhost/phpmyadmin`
2. Chọn database **`laravel_21`** vừa tạo bên trái
3. Nhấn tab **"Import"** trên thanh menu
4. Nhấn **"Choose File"** → chọn file `.sql` được cung cấp
5. Kéo xuống nhấn **"Go"** (hoặc "Import")
6. Chờ vài giây → thành công ✅

### Cách 2: Dùng lệnh CMD
```bash
mysql -u root -p laravel_21 < duongdan\file.sql
```
*(Thay `duongdan\file.sql` bằng đường dẫn thực tế đến file SQL)*

---

## 🔐 Bước 7 – Tạo App Key

```bash
php artisan key:generate
```

> Lệnh này tự động điền `APP_KEY=` trong file `.env`. Bắt buộc phải chạy!

---

## 🏗️ Bước 8 – Chạy Migration & Seeder

> ⚠️ **Chú ý:** Nếu bạn đã **import file SQL** ở Bước 6 thì **BỎ QUA bước này**.  
> Chỉ chạy migration + seeder khi **chưa có file SQL**.

```bash
# Tạo bảng trong database
php artisan migrate

# Tạo dữ liệu mẫu (admin, khu vực, bàn ăn, món ăn...)
php artisan db:seed
```

---

## ▶️ Bước 9 – Khởi Động Server

```bash
php artisan serve
```

Nếu thành công bạn sẽ thấy:
```
INFO  Server running on [http://127.0.0.1:8000].
```

🎉 **Vậy là BE đã chạy!** Mở trình duyệt vào `http://127.0.0.1:8000` để kiểm tra.

---

## 🔗 Kết Nối Với Frontend (FE)

Nếu FE chạy ở một cổng khác (ví dụ: `http://localhost:3000`), hãy chắc chắn BE đã cho phép kết nối:

- File cấu hình CORS: `config/cors.php`
- Mặc định đã mở cho `localhost` – không cần thay đổi gì.

API Base URL để dùng ở FE:
```
http://127.0.0.1:8000/api
```

---

## ❓ Xử Lý Lỗi Thường Gặp

### ❌ Lỗi: `No application encryption key has been specified`
```bash
php artisan key:generate
```

### ❌ Lỗi: `SQLSTATE[HY000] [1045] Access denied`
→ Sai username hoặc password MySQL. Kiểm tra lại `DB_USERNAME` và `DB_PASSWORD` trong `.env`

### ❌ Lỗi: `SQLSTATE[HY000] [1049] Unknown database`
→ Chưa tạo database. Quay lại **Bước 5** để tạo database.

### ❌ Lỗi: `Class not found` hoặc `composer install` báo lỗi
```bash
composer install --ignore-platform-reqs
```

### ❌ Lỗi: `php: command not found`
→ PHP chưa được thêm vào PATH. Nếu dùng XAMPP:
- Mở **System Properties** → **Environment Variables**
- Tìm biến `Path` → **Edit** → **New** → thêm `C:\xampp\php`
- OK hết rồi mở CMD mới thử lại

### ❌ Lỗi: `Port 8000 is already in use`
```bash
# Chạy trên cổng khác
php artisan serve --port=8001
```

---

## 📁 Cấu Trúc Thư Mục Quan Trọng

```
Cdio-/
├── app/
│   ├── Http/Controllers/    ← Xử lý logic API
│   └── Models/              ← Các model (bảng DB)
├── database/
│   ├── migrations/          ← Tạo bảng database
│   └── seeders/             ← Dữ liệu mẫu
├── routes/
│   └── api.php              ← Danh sách các API endpoint
├── .env                     ← Cấu hình (DB, key...) – KHÔNG commit file này
└── README.md                ← File này
```

---

## 👥 Tài Khoản Admin Mặc Định

Sau khi chạy seeder, tài khoản đăng nhập admin:

| Trường | Giá trị |
|---|---|
| Email | *(xem file `AdminSeeder.php`)* |
| Password | *(xem file `AdminSeeder.php`)* |

---

## 📞 Liên Hệ Khi Gặp Vấn Đề

Nếu làm đúng hết mà vẫn lỗi, hãy:
1. Chụp màn hình lỗi
2. Liên hệ trưởng nhóm hoặc đăng lên nhóm chat của nhóm

---

*README được viết bởi nhóm CDIO – Cập nhật lần cuối: 04/2026*
