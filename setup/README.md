# HƯỚNG DẪN CÀI ĐẶT WEBSITE TVU - THẤT LẠC

## 1. Giới thiệu

TVU - THẤT LẠC là website hỗ trợ sinh viên Trường Đại học Trà Vinh đăng tin tìm kiếm đồ thất lạc, thông báo nhặt được đồ và kết nối để nhận lại tài sản.

Tài liệu này hướng dẫn cài đặt và chạy dự án trên máy tính cá nhân.

## 2. Công nghệ sử dụng

- Framework: Laravel 13.
- Ngôn ngữ lập trình: PHP.
- Cơ sở dữ liệu: MySQL.
- Giao diện: HTML, CSS, JavaScript.
- Công cụ quản lý thư viện: Composer, npm.
- Môi trường phát triển: Laragon.
- Quản lý mã nguồn: Git và GitHub.

## 3. Yêu cầu môi trường

Cần chuẩn bị:

- Windows 10 hoặc Windows 11.
- Laragon.
- PHP 8.3 trở lên, tương thích với phiên bản Laravel của dự án.
- Composer.
- MySQL.
- Node.js và npm (nếu cần biên dịch giao diện).

## 4. Tải mã nguồn dự án

Bước 1: Truy cập repository GitHub:

https://github.com/HyVuThuan/csn-da24tta-huynhvuthuan-thatlac-laravel

Bước 2: Chọn Code → Download ZIP.

Bước 3: Giải nén mã nguồn vào thư mục:

C:\laragon\www\thatlac

## 5. Cài đặt các thư viện cần thiết

Mở Terminal hoặc Command Prompt tại thư mục dự án.

Chạy lệnh:

```bash
composer install
```

Nếu dự án sử dụng npm để biên dịch giao diện, chạy:

```bash
npm install
npm run build
```

## 6. Cấu hình môi trường

Bước 1: Sao chép file `.env.example`.

Bước 2: Đổi tên bản sao thành `.env`.

Bước 3: Mở file `.env` và cấu hình thông tin kết nối MySQL:

```env
APP_NAME="TVU - THAT LAC"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=thatlac
DB_USERNAME=root
DB_PASSWORD=
```

Lưu ý: Thông tin tài khoản cơ sở dữ liệu cần điều chỉnh theo cấu hình Laragon trên máy tính đang cài đặt.

## 7. Tạo khóa ứng dụng

Chạy lệnh:

```bash
php artisan key:generate
```

## 8. Chuẩn bị cơ sở dữ liệu

Bước 1: Mở Laragon và khởi động MySQL.

Bước 2: Tạo cơ sở dữ liệu có tên `thatlac` trong công cụ quản lý MySQL.

Bước 3: Nếu có file sao lưu SQL của dự án, nhập file SQL vào cơ sở dữ liệu vừa tạo.

Nếu không có file SQL nhưng có đầy đủ migration, có thể tạo cấu trúc bảng bằng lệnh:

```bash
php artisan migrate
```

Lưu ý: Migration không tự khôi phục dữ liệu cũ đã lưu trong cơ sở dữ liệu.

## 9. Tạo liên kết lưu trữ hình ảnh

Chạy lệnh:

```bash
php artisan storage:link
```

Nếu liên kết đã tồn tại thì không cần tạo lại.

## 10. Xóa cache cấu hình

Chạy:

```bash
php artisan optimize:clear
```

## 11. Khởi chạy website

Chạy lệnh:

```bash
php artisan serve
```

Sau khi máy chủ khởi động thành công, mở trình duyệt và truy cập:

http://127.0.0.1:8000

## 12. Một số lệnh thường sử dụng

| Lệnh | Chức năng |
|---|---|
| `php artisan serve` | Khởi động website |
| `php artisan migrate` | Chạy migration |
| `php artisan storage:link` | Tạo liên kết lưu trữ |
| `php artisan optimize:clear` | Xóa cache |
| `composer install` | Cài thư viện PHP |
| `npm install` | Cài thư viện JavaScript |
| `npm run build` | Biên dịch giao diện |

## 13. Lưu ý bảo mật

- Không đưa file `.env` lên GitHub.
- Không công khai mật khẩu cơ sở dữ liệu.
- Không chia sẻ thông tin đăng nhập quản trị viên.
- Cần cấu hình cơ sở dữ liệu trước khi chạy website.
