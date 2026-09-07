# 🛒 KKM Cosmetics - Hướng Dẫn Cài Đặt & Triển Khai Hệ Thống (Handover Guide)

Tài liệu này hướng dẫn khách hàng cài đặt, cấu hình và khởi chạy ứng dụng **Website Bán Mỹ Phẩm KKM Cosmetics** một cách nhanh chóng và tối ưu nhất.

---

## ⚡ 1. Khởi Chạy Nhanh Trong 1 Bước Bằng Docker (Khuyến Nghị)

Nếu máy tính của bạn đã cài đặt **Docker Desktop** (Windows/macOS) hoặc **Docker Engine** (Linux):

### **Chỉ cần chạy 1 câu lệnh duy nhất:**
```bash
docker compose up -d --build
```

> ⏱️ **Tự động toàn bộ**: Docker sẽ tự động copy file cấu hình `.env`, biên dịch Nginx & PHP 8.4, khởi tạo cơ sở dữ liệu MySQL, tạo application key, chạy migration và **tự động seed dữ liệu mẫu** (1 Admin, 3 Khách hàng, 5 Sản phẩm).

---

## 🌐 2. Truy Cập Hệ Thống & Tài Khoản Mẫu

Sau khi chạy lệnh khởi động xong, bạn có thể truy cập ngay:

- **Website Khách hàng (Storefront):** [http://localhost:8090](http://localhost:8090)
- **Trang Quản trị Admin:** [http://localhost:8090/admin.php](http://localhost:8090/admin.php) (hoặc chọn đăng nhập Admin trên giao diện)

---

### 🔑 Danh Sách Tài Khoản Nghiệm Thu (Demo Credentials)

| Loại Tài Khoản | Email | Mật Khẩu | Quyền Hạn / Ghi Chú |
|---|---|---|---|
| **Admin Quản trị** | `admin@kkm.vn` | `admin123` | Quản lý toàn bộ sản phẩm, đơn hàng, người dùng, doanh thu |
| **Khách hàng 1** | `customer1@example.com` | `password` | Nguyễn Văn An |
| **Khách hàng 2** | `customer2@example.com` | `password` | Trần Thị Bình |
| **Khách hàng 3** | `customer3@example.com` | `password` | Lê Hoàng Cường |

---

## 📦 3. Danh Sách Dữ Liệu Mẫu Đã Khởi Tạo (Seeded Data)

Hệ thống đi kèm bộ dữ liệu chuẩn trong Seeder bao gồm:

- **Tài khoản**: **1 Admin** + **3 Khách hàng mẫu**.
- **Sản phẩm (Đúng 5 sản phẩm đầu tiên)**:
  1. **Kem Dưỡng Ẩm Chuyên Sâu Wecure Moisture Cream 50ml** (`kkm_prod_1.jpg`) - Giá: 450.000đ
  2. **Tinh Chất Phục Hồi Pink Rosa Serum 30ml** (`kkm_prod_2.jpg`) - Giá: 620.000đ
  3. **Sữa Rửa Mặt Dịu Nhẹ Rubato Cleansing Gel 150ml** (`kkm_prod_3.jpg`) - Giá: 280.000đ
  4. **Nước Hoa Cao Cấp 17Hours Eau De Parfum 50ml** (`kkm_prod_4.jpg`) - Giá: 1.250.000đ
  5. **Sữa Tắm Dưỡng Thể Pink Rosa Body Wash 400ml** (`kkm_prod_5.jpg`) - Giá: 340.000đ

---

## 💻 4. Hướng Dẫn Chạy Thủ Công (Không Dùng Docker)

Nếu chạy ứng dụng trực tiếp bằng **PHP & Composer** trên máy tính:

```bash
# 1. Tạo file cấu hình môi trường
cp .env.example .env

# 2. Sinh App Key
php artisan key:generate

# 3. Chạy Migration và Seed dữ liệu
php artisan migrate:fresh --seed

# 4. Khởi động Web Server
php artisan serve
```
Truy cập website tại: [http://localhost:8000](http://localhost:8000)

---

## 🛠️ 5. Các Lệnh Quản Lý Hệ Thống

| Thao Tác | Câu Lệnh |
|---|---|
| **Xem trạng thái Docker** | `docker compose ps` |
| **Xem logs hệ thống** | `docker compose logs -f` |
| **Dừng hệ thống** | `docker compose stop` |
| **Reset & Seed lại dữ liệu** | `docker compose exec app php artisan migrate:fresh --seed` |

---
*Dự án đã được đóng gói và tối ưu quy trình nghiệm thu cho khách hàng.*
