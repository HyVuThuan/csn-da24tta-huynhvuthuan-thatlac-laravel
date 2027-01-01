
# TVU - THẤT LẠC

**Website tìm kiếm đồ thất lạc - Đại học Trà Vinh**

## 1. Giới thiệu

TVU - THẤT LẠC là website hỗ trợ sinh viên Trường Đại học Trà Vinh đăng tin, tìm kiếm và nhận lại tài sản bị thất lạc.

Hệ thống giúp kết nối người mất đồ với người nhặt được đồ, góp phần hỗ trợ quản lý thông tin tài sản thất lạc trong nhà trường.

## 2. Công nghệ sử dụng

- Backend: Laravel
- Ngôn ngữ lập trình: PHP
- Cơ sở dữ liệu: MySQL
- Frontend: HTML, CSS, JavaScript
- Môi trường phát triển: Laragon
- Quản lý mã nguồn: Git, GitHub

## 3. Chức năng hệ thống

### Người dùng
- Đăng ký tài khoản.
- Đăng nhập và đăng xuất.
- Đăng tin thất lạc.
- Đăng tin nhặt được tài sản.
- Tìm kiếm và lọc bài đăng.
- Gửi yêu cầu nhận lại tài sản.

### Quản trị viên
- Quản lý bài đăng.
- Duyệt hoặc từ chối bài đăng.
- Quản lý yêu cầu nhận lại tài sản.

## 4. Hướng dẫn cài đặt

1. Cài đặt Laragon, PHP, Composer và MySQL.
2. Tải mã nguồn dự án.
3. Cài đặt thư viện:

   `composer install`

4. Tạo file `.env` từ `.env.example`.
5. Cấu hình kết nối cơ sở dữ liệu.
6. Tạo khóa ứng dụng:

   `php artisan key:generate`

7. Import cơ sở dữ liệu hoặc chạy migration.
8. Tạo liên kết lưu trữ:

   `php artisan storage:link`

9. Khởi chạy website:

   `php artisan serve`

10. Truy cập: http://127.0.0.1:8000

## 5. Cấu trúc Repository

- `setup/`: Tài liệu cài đặt và cơ sở dữ liệu.
- `src/`: Mã nguồn dự án.
- `progress-report/`: Báo cáo tiến độ hàng tuần.
- `thesis/`: Báo cáo và tài liệu đồ án.
- `soft/`: Phần mềm liên quan.

## 6. Thông tin tác giả

- Họ và tên: Huỳnh Vũ Thuận
- Lớp: DA24TTA
- Trường: Đại học Trà Vinh
- Email: [Bổ sung email]
- Số điện thoại: [Bổ sung số điện thoại]

## 7. GitHub Repository

https://github.com/HyVuThuan/csn-da24tta-huynhvuthuan-thatlac-laravel
