# INFINITYFREE DEPLOYMENT GUIDE (HƯỚNG DẪN DEPLOY LARAVEL 12 LÊN INFINITYFREE)

Tài liệu này hướng dẫn chi tiết cách deploy project **Laravel 12 (KKM Cosmetics)** lên hosting **InfinityFree** bằng cấu trúc tối ưu cho shared hosting nhằm sửa triệt để lỗi **403 Forbidden** và bảo mật source code.

---

## 1. MỤC TIÊU CẤU TRÚC DEPLOY TRÊN INFINITYFREE

Khi truy cập trang quản lý FTP/File Manager của InfinityFree, bạn sẽ thấy thư mục htdocs/.
Toàn bộ nội dung deploy sẽ nằm trong htdocs/ với cấu trúc chuẩn sau:

\\	ext
htdocs/
├── index.php                 (File bootstrap Laravel mới)
├── .htaccess                 (File cấu hình Apache rewrite & bảo mật)
├── index.css                 (Static CSS)
├── main.js                   (Static JS)
├── favicon.ico               (Favicon)
├── robots.txt                (Robots txt)
├── images/                   (Thư mục chứa ảnh sản phẩm & giao diện)
└── laravel/                  (Toàn bộ source code Laravel backend)
    ├── app/
    ├── bootstrap/
    ├── config/
    ├── database/
    ├── resources/
    ├── routes/
    ├── storage/              (Đã cấp quyền 777/Write)
    ├── vendor/               (Đã bao gồm đầy đủ Composer dependencies)
    ├── .env                  (File cấu hình môi trường Production)
    ├── .env.example
    ├── artisan
    ├── composer.json
    └── composer.lock
\
> **LƯU Y TRỌNG YẾU:**
> With structure this:
> * Web browser chỉ tiếp xúc với htdocs/index.php và tài nguyên public (images, css, js).
> * Source code nhạy cảm nằm an toàn trong htdocs/laravel/ và bị block bởi rule trong .htaccess (Ngăn chặn triệt để lỗi 403 & lộ thông tin bảo mật).

---

## 2. CÁC BƯỚC THỰC HIỆN UPLOAD VÀ CẤU HÌNH

### BƯỚC 1: BẬT / CHỌN PHP VERSION TRÊN INFINITYFREE
1. Đăng nhập vào **Control Panel (cPanel)** của InfinityFree.
2. Tìm mục **Select PHP Version** (hoặc PHP Configuration).
3. Đảm bảo chọn phiên bản **PHP 8.2** hoặc **PHP 8.3** (vì Laravel 12 yêu cầu tối thiểu PHP 8.2).
4. Kiểm tra các extension căn bản đã được bật: pdo, pdo_mysql, mbstring, openssl, 	okenizer, xml, cURL, ileinfo.

---

### BƯỚC 2: UPLOAD THƯ MỤC htdocs LÊN INFINITYFREE
Bạn có 2 cách upload:

#### Cách A: Dùng File Manager trực tuyến của InfinityFree
1. Mở **File Manager** trên InfinityFree cPanel.
2. Mở thư mục htdocs.
3. Nén các mục trong thư mục htdocs local (bao gồm index.php, .htaccess, images/, index.css, main.js, laravel/) thành 1 file .zip.
4. Upload file .zip lên htdocs trên server và giải nén (Extract).

#### Cách B: Dùng FileZilla / FTP client
1. Kết nối FTP bằng thông tin do InfinityFree cung cấp (Host, Username, Password, Port 21).
2. Chuyển vào thư mục htdocs trên Server.
3. Upload toàn bộ file và thư mục bên trong thư mục htdocs của project lên htdocs trên Server.

---

### BƯỚC 3: CẤU HÌNH FILE .env TRÊN SERVER (MANUAL ACTION REQUIRED)

Sau khi upload xong, hãy tạo/mở file htdocs/laravel/.env trên InfinityFree File Manager và chỉnh sửa thông tin database và domain của bạn:

\\env
APP_NAME=" KKM CosmeticsAPP_ENV=production
