# KKM Cosmetics Project

Dự án website được đóng gói hoàn toàn bằng **Docker**. Bạn có thể cài đặt và khởi chạy dự án nhanh chóng chỉ bằng một lệnh duy nhất.

---

## 🚀 Hướng Dẫn Khởi Chạy

### 1. Yêu cầu tiền đề
- Đã cài đặt [Docker](https://www.docker.com/) và **Docker Compose**.

### 2. Khởi chạy ứng dụng
Mở terminal tại thư mục gốc của project và chạy lệnh duy nhất:

```bash
docker compose up -d
```

> **Lưu ý:** Lệnh trên sẽ tự động xử lý toàn bộ các bước thiết lập bao gồm:
> - Cài đặt phụ thuộc (`composer install`) nếu chưa có.
> - Tạo file cấu hình môi trường (`.env`) từ `.env.example`.
> - Cấp quyền ghi cho các thư mục `storage` và `bootstrap/cache`.
> - Tạo Key ứng dụng (`php artisan key:generate`).
> - Khởi tạo các bảng dữ liệu (`php artisan migrate`).
> - Chạy dữ liệu mẫu (`php artisan db:seed`).

---

## 🌐 Thông Tin Truy Cập

- **Website / Ứng dụng:** [http://localhost:8090](http://localhost:8090)
- **Cơ sở dữ liệu (MySQL):**
  - **Host:** `localhost` (hoặc `127.0.0.1`)
  - **Port:** `3307`
  - **Database:** `kkm_cosmetics`
  - **Username:** `kkm`
  - **Password:** `kkm123`
  - **Root Password:** `root`

---

## 🛠 Các Lệnh Quản Lý Hữu Ích

- **Xem nhật ký hệ thống (logs):**
  ```bash
  docker compose logs -f
  ```

- **Dừng dịch vụ:**
  ```bash
  docker compose down
  ```

- **Dừng dịch vụ và xoá dữ liệu database:**
  ```bash
  docker compose down -v
  ```

- **Truy cập vào terminal bên trong container app:**
  ```bash
  docker compose exec app bash
  ```

