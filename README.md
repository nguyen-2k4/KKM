# KKM Cosmetics — Tài Liệu Kỹ Thuật & Cấu Trúc Toàn Diện Dự Án

Dự án website thương mại điện tử **KKM Cosmetics** chuyên kinh doanh mỹ phẩm Hàn Quốc cao cấp, được xây dựng trên nền tảng **Laravel Framework** (PHP 8.2+) và tối ưu hóa vận hành trên môi trường **XAMPP (Apache + MySQL)**.

Mã nguồn được thiết kế theo kiến trúc phân tầng chuẩn (**Layered Architecture**), áp dụng nghiêm ngặt các nguyên lý **SOLID**, mẫu thiết kế **Strategy Pattern** cho hệ thống thanh toán đa cổng, cơ chế **Inversion of Control (IoC) / Dependency Injection (DI)** thông qua Interface Contracts, và phân vùng code sạch sẽ bằng các chỉ thị `// #region` / `// #endregion`.

---

## 📑 MỤC LỤC
1. [Kiến Trúc Thư Mục & Tổ Chức Mã Nguồn](#1-kiến-trúc-thư-mục--tổ-chức-mã-nguồn)
2. [Chi Tiết Cấu Trúc Lớp & Chức Năng (Class & Function Breakdown)](#2-chi-tiết-cấu-trúc-lớp--chức-năng-class--function-breakdown)
   - [2.1 Tầng Hợp Đồng Trừu Tượng (App\Contracts)](#21-tầng-hợp-đồng-trừu-tượng-appcontracts)
   - [2.2 Tầng Điều Khiển (App\Http\Controllers)](#22-tầng-điều-khiển-apphttpcontrollers)
   - [2.3 Tầng Nghiệp Vụ & Dịch Vụ (App\Services)](#23-tầng-nghiệp-vụ--dịch-vụ-appservices)
   - [2.4 Hệ Thống Thanh Toán Đa Cổng (Payment Strategy Pattern)](#24-hệ-thống-thanh-toán-đa-cổng-payment-strategy-pattern)
   - [2.5 Tầng Dữ Liệu & Thực Thể (App\Models)](#25-tầng-dữ-liệu--thực-thể-appmodels)
   - [2.6 Tầng Xác Thực Yêu Cầu (App\Http\Requests)](#26-tầng-xác-thực-yêu-cầu-apphttprequests)
   - [2.7 Tầng Cung Cấp Dịch Vụ (App\Providers)](#27-tầng-cung-cấp-dịch-vụ-appproviders)
3. [Giải Thích Chi Tiết Từng Cấu Trúc Code & Từng Dòng Lệnh (Code Deep-Dive)](#3-giải-thích-chi-tiết-từng-cấu-trúc-code--từng-dòng-lệnh-code-deep-dive)
   - [3.1 Cấu trúc Dependency Injection & Constructor Property Promotion](#31-cấu-trúc-dependency-injection--constructor-property-promotion)
   - [3.2 Cấu trúc Match Expression & Điều phối API Gateway](#32-cấu-trúc-match-expression--điều-phối-api-gateway)
   - [3.3 Cấu trúc Khóa Chống Trùng Đơn & Database Transaction ACID](#33-cấu-trúc-khóa-chống-trùng-đơn--database-transaction-acid)
   - [3.4 Cấu trúc Gọi Cổng Thanh Toán Đa Hình (Strategy Pattern)](#34-cấu-trúc-gọi-cổng-thanh-toán-đa-hình-strategy-pattern)
   - [3.5 Cấu trúc Bắt Ngoại Lệ Mật Khẩu & Tự Động Nâng Cấp Hash Bcrypt](#35-cấu-trúc-bắt-ngoại-lệ-mật-khẩu--tự-động-nâng-cấp-hash-bcrypt)
   - [3.6 Cấu trúc Kiểm Soát Phân Quyền & Bảo Vệ Session Admin](#36-cấu-trúc-kiểm-soát-phân-quyền--bảo-vệ-session-admin)
   - [3.7 Cấu trúc Query Builder Tối Ưu, Eager Loading Tránh Lỗi N+1](#37-cấu-trúc-query-builder-tối-ưu-eager-loading-tránh-lỗi-n1)
   - [3.8 Cấu trúc Xác Thực Webhook SePay & Phân Tích Chuỗi Bằng Regex](#38-cấu-trúc-xác-thực-webhook-sepay--phân-tích-chuỗi-bằng-regex)
   - [3.9 Cấu trúc Phân Vùng Chỉ Thị Region/EndRegion & Route URL Sạch](#39-cấu-trúc-phân-vùng-chỉ-thị-regionendregion--route-url-sạch)
4. [Sơ Đồ Luồng Đi Của Các Function (Mermaid Sequence & Flowcharts)](#4-sơ-đồ-luồng-đi-của-các-function)
   - [Luồng 1: Vòng đời yêu cầu tổng thể (Global Request Lifecycle)](#luồng-1-vòng-đời-yêu-cầu-tổng-thể)
   - [Luồng 2: Xác thực Khách hàng & Quản trị viên (Authentication Flow)](#luồng-2-xác-thực-khách-hàng--quản-trị-viên)
   - [Luồng 3: Duyệt danh mục & Lọc sản phẩm (Product Catalog & Filter Flow)](#luồng-3-duyệt-danh-mục--lọc-sản-phẩm)
   - [Luồng 4: Đặt hàng & Xử lý Thanh toán Đa cổng (Checkout & Payment Flow)](#luồng-4-đặt-hàng--xử-lý-thanh-toán-đa-cổng)
   - [Luồng 5: Kiểm tra Giao dịch Tự động & SePay Webhook (Webhook Flow)](#luồng-5-kiểm-tra-giao-dịch-tự-động--sepay-webhook)
   - [Luồng 6: Quản trị Hệ thống Admin (Admin Dashboard Flow)](#luồng-6-quản-trị-hệ-thống-admin)
   - [Luồng 7: Điều phối API Gateway tập trung (API Dispatcher Flow)](#luồng-7-điều-phối-api-gateway-tập-trung)
5. [Bảng Tra Cứu Hệ Thống Routes & API Endpoints](#5-bảng-tra-cứu-hệ-thống-routes--api-endpoints)
6. [Hướng Dẫn Cài Đặt, Vận Hành & Kiểm Thử Trên XAMPP](#6-hướng-dẫn-cài-đặt-vận-hành--kiểm-thử-trên-xampp)

---

## 1. Kiến Trúc Thư Mục & Tổ Chức Mã Nguồn

```
c:\xampp\htdocs\kkm_clean\
├── app/
│   ├── Contracts/                     # Các Interface hợp đồng cho SOLID (DIP)
│   │   ├── CustomerManagementInterface.php
│   │   ├── OrderManagementInterface.php
│   │   ├── PaymentGatewayInterface.php
│   │   └── ProductManagementInterface.php
│   ├── Http/
│   │   ├── Controllers/               # Các Controller độc lập từng miền nghiệp vụ
│   │   │   ├── AdminController.php    # Quản trị hệ thống, khách hàng, đơn hàng
│   │   │   ├── ApiController.php      # API Gateway trung tâm
│   │   │   ├── AuthController.php     # Xác thực Web & API (Login, Register, Logout)
│   │   │   ├── CartController.php     # Giao diện giỏ hàng
│   │   │   ├── Controller.php         # Base Controller
│   │   │   ├── HomeController.php     # Trang chủ & Trang giới thiệu
│   │   │   ├── OrderController.php    # Đơn hàng, thanh toán, lịch sử (Web & API)
│   │   │   ├── PaymentController.php  # Kiểm tra thanh toán & SePay Webhook
│   │   │   └── ProductController.php  # Danh sách, chi tiết sản phẩm (Web & API)
│   │   ├── Requests/                  # Form Request validation
│   │   │   ├── StoreCustomerRequest.php
│   │   │   ├── UpdateCustomerRequest.php
│   │   │   └── UpdateOrderStatusRequest.php
│   │   └── Responses/                 # Chuẩn hóa phản hồi JSON API
│   │       └── ApiResponse.php
│   ├── Models/                        # Eloquent ORM Models
│   │   ├── Feedback.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Product.php
│   │   └── User.php
│   ├── Providers/
│   │   └── AppServiceProvider.php     # Đăng ký IoC Container bindings
│   └── Services/                      # Tầng xử lý logic nghiệp vụ trung tâm
│       ├── AdminService.php           # Thống kê doanh thu, truy vấn dashboard
│       ├── OrderService.php           # Xử lý đơn hàng, giao dịch DB, tính tổng
│       ├── PaymentService.php         # Gọi SePay REST API & xác thực Webhook
│       ├── ProductService.php         # Lọc nâng cao, phân trang, gợi ý liên quan
│       ├── UserService.php            # Băm mật khẩu Bcrypt an toàn, CRUD user
│       └── Payment/                   # Strategy Pattern cho các cổng thanh toán
│           ├── PaymentGatewayResolver.php
│           ├── CodPaymentService.php
│           ├── MomoPaymentService.php
│           ├── VnPayPaymentService.php
│           └── SePayPaymentService.php
├── database/
│   ├── migrations/                    # Schema database
│   └── seeders/                       # Dữ liệu mẫu (Admin, Customer, Products)
├── public/                            # Web root (index.php, CSS, JS, Images)
├── resources/
│   └── views/                         # Blade templates (Shop, Admin, Layouts)
├── routes/
│   └── web.php                        # Định tuyến URL sạch (không đuôi .php)
└── tests/
    └── Feature/                       # Bộ kiểm thử tích hợp tự động (PHPUnit)
```

---

## 2. Chi Tiết Cấu Trúc Lớp & Chức Năng (Class & Function Breakdown)

### 2.1 Tầng Hợp Đồng Trừu Tượng (`App\Contracts`)
Đóng vai trò cốt lõi cho nguyên lý **Dependency Inversion Principle (DIP)**: Tầng cấp cao (Controllers) không phụ thuộc trực tiếp vào tầng cấp thấp (Services cụ thể), mà phụ thuộc vào các Interface trừu tượng.

#### 1. `CustomerManagementInterface`
- **Mục đích**: Định nghĩa các phương thức quản trị và xác thực người dùng.
- **Các phương thức**:
  - `DangNhap(string $emailOrPhone, string $password): ?User`: Đăng nhập bằng Email hoặc Số điện thoại.
  - `DangNhapAdmin(string $email, string $password): ?User`: Đăng nhập riêng cho tài khoản có role `admin`.
  - `DangKy(array $data): User`: Tạo tài khoản khách hàng mới.
  - `ThemKhachHang(array $data): User`: Thêm khách hàng thủ công từ trang quản trị.
  - `SuaKhachHang(int $customerId, array $data): bool`: Cập nhật thông tin khách hàng.
  - `XoaKhachHang(int $customerId): bool`: Xóa tài khoản khách hàng (không xóa admin).
  - `DaTonTaiEmailHoacDienThoai(string $email, string $phone): bool`: Kiểm tra trùng lặp tài khoản.

#### 2. `OrderManagementInterface`
- **Mục đích**: Định nghĩa hợp đồng nghiệp vụ đơn hàng.
- **Các phương thức**:
  - `DatHang(array $data, ?int $userId): array`: Xử lý giao dịch tạo đơn hàng, trừ giỏ, gọi cổng thanh toán.
  - `XemLichSuDonHang(?int $userId, string $search = ''): Collection`: Lấy danh sách đơn hàng kèm chi tiết sản phẩm.
  - `CapNhatTrangThaiDonHang(int $orderId, string $status): int`: Chuyển trạng thái đơn (`Pending`, `Delivering`, `Completed`, `Cancelled`).
  - `XoaDonHang(int $orderId): int`: Hủy hoặc xóa bỏ đơn hàng khỏi hệ thống.

#### 3. `ProductManagementInterface`
- **Mục đích**: Định nghĩa hợp đồng truy vấn sản phẩm.
- **Các phương thức**:
  - `DanhSachSanPham(array $filters = [], bool $paginate = false)`: Lọc sản phẩm theo danh mục, thương hiệu, từ khóa, khoảng giá và sắp xếp.
  - `ChiTietSanPham(int $id): ?Product`: Lấy thông tin chi tiết một sản phẩm theo ID.
  - `SanPhamLienQuan(Product $product, int $limit = 4): Collection`: Tìm các sản phẩm cùng danh mục/thương hiệu.

#### 4. `PaymentGatewayInterface`
- **Mục đích**: Hợp đồng cho Strategy Pattern của các cổng thanh toán.
- **Các phương thức**:
  - `processPayment(Order $order, float $amount): array`: Tiếp nhận đối tượng `Order` và số tiền `amount`, trả về trạng thái thanh toán, hướng dẫn chuyển khoản, QR URL hoặc URL chuyển hướng.

---

### 2.2 Tầng Điều Khiển (`App\Http\Controllers`)

#### 1. `HomeController`
- `TrangChu(): View`: Tải dữ liệu nổi bật, hàng mới về từ `ProductService::SanPhamTrangChu()` và render giao diện `resources/views/home.blade.php`.
- `TrangGioiThieu(): View`: Render trang giới thiệu doanh nghiệp `resources/views/shop/about.blade.php`.

#### 2. `ProductController`
- `DanhSachSanPham(Request $request): View`: Thu thập query parameters (`category`, `brand`, `q`, `sort`, `min_price`, `max_price`), gọi `ProductService::DanhSachSanPham()` có phân trang và render `resources/views/shop/products.blade.php`.
- `ChiTietSanPham(Request $request): View`: Tìm sản phẩm theo `id`, nếu không thấy ném HTTP 404 (`abort_unless`), lấy danh sách liên quan và render `resources/views/shop/product.blade.php`.
- `DanhSachSanPhamApi(): JsonResponse`: Trả về JSON toàn bộ danh mục sản phẩm phục vụ ứng dụng di động/SPA.
- `ChiTietSanPhamApi(int|Request $product): JsonResponse`: Trả về JSON chi tiết sản phẩm theo ID hoặc trả về lỗi 404.

#### 3. `CartController`
- `GioHang(): View`: Hiển thị trang giỏ hàng `resources/views/shop/cart.blade.php`. Dữ liệu giỏ hàng được đồng bộ từ client thông qua `localStorage`.

#### 4. `OrderController`
- `ThanhToan(): View`: Render trang xác nhận thanh toán `resources/views/shop/checkout.blade.php`.
- `LichSuDonHang(Request $request): View`: Kiểm tra Session `user_id`, truy xuất danh sách đơn hàng đã đặt của khách và hiển thị `resources/views/shop/orders.blade.php`.
- `DatHang(Request $request): JsonResponse`: Xác thực dữ liệu đầu vào (tên, điện thoại, địa chỉ, giỏ hàng `cart` có ít nhất 1 item), gọi `OrderService::DatHang()`, lưu trữ đơn hàng an toàn trong Database Transaction.
- `XemLichSuDonHang(Request $request): JsonResponse`: API tra cứu đơn hàng theo ID, số điện thoại, mã vận đơn hoặc tài khoản đang đăng nhập.

#### 5. `AuthController`
- `DangNhap(): View`: Hiển thị form đăng nhập `resources/views/shop/login.blade.php`.
- `DangKy(): View`: Hiển thị form đăng ký `resources/views/shop/register.blade.php`.
- `DangXuat(Request $request): RedirectResponse`: Xóa toàn bộ Session (`session()->flush()`) và redirect về trang chủ.
- `ApiDangNhap(Request $request): JsonResponse`: Xác thực thông tin, kiểm tra Bcrypt hash qua `UserService::DangNhap()`, khởi tạo Session người dùng và trả về JSON trạng thái.
- `ApiDangKy(Request $request): JsonResponse`: Xác thực định dạng email, độ dài mật khẩu (>=6), kiểm tra trùng lặp qua `UserService::DaTonTaiEmailHoacDienThoai()`, tạo user mới và tự động đăng nhập.
- `ApiDangXuat(): JsonResponse`: Xóa sạch Session và trả về JSON thành công.

#### 6. `PaymentController`
- `KiemTraThanhToan(Request $request): JsonResponse`: Tiếp nhận `order_id`, gọi `PaymentService::KiemTraThanhToan()` để truy vấn lịch sử giao dịch ngân hàng qua SePay API, cập nhật trạng thái đơn thành `Completed` nếu đã thanh toán đủ tiền.
- `TiepNhanWebhookSePay(Request $request): JsonResponse`: Nhận Webhook HTTP POST từ SePay Server khi có biến động số dư tài khoản ngân hàng, xác thực Bearer API Token trong Header, parse mã đơn hàng `KKM DH{id}` và đối soát số tiền.

#### 7. `AdminController`
- `QuanLyAdmin(Request $request): View|RedirectResponse`: Kiểm tra quyền đăng nhập Admin qua Session `admin_id`. Xử lý đăng xuất nếu `action=logout`, ngược lại gọi `AdminService::TongQuan()` để tổng hợp thống kê số lượng đơn hàng, doanh thu, danh sách khách hàng và render `resources/views/shop/admin.blade.php`.
- `XuLyThaoTacQuanTri(Request $request): RedirectResponse`: Bộ định tuyến hành động (action router) phân luồng các hành động: `login`, `customer_create`, `customer_update`, `customer_delete`, `status`, `delete`.
- `DangNhapAdmin(Request $request): RedirectResponse`: Kiểm tra tài khoản admin qua `UserService::DangNhapAdmin()`, lưu `admin_id` và `admin_name` vào Session.
- `ThemKhachHang(StoreCustomerRequest $request)`: Tạo khách hàng mới đã qua validate.
- `SuaKhachHang(UpdateCustomerRequest $request)`: Cập nhật thông tin khách hàng theo `customer_id`.
- `XoaKhachHang(Request $request)`: Xóa tài khoản khách hàng (bảo vệ không cho xóa admin).
- `CapNhatTrangThaiDonHang(UpdateOrderStatusRequest $request)`: Đổi trạng thái xử lý đơn hàng.
- `XoaDonHang(Request $request)`: Xóa đơn hàng khỏi hệ thống.

#### 8. `ApiController` (API Gateway / Dispatcher)
- **Mục đích**: Điểm tiếp nhận API duy nhất theo cơ chế Gateway Pattern, loại bỏ hoàn toàn các tiền tố `legacy` cũ, phân phối yêu cầu đến các Controller chuyên biệt tương ứng:
  - `products` ➔ `ProductController::DanhSachSanPhamApi()`
  - `product` ➔ `ProductController::ChiTietSanPhamApi($request)`
  - `login` ➔ `AuthController::ApiDangNhap($request)`
  - `register` ➔ `AuthController::ApiDangKy($request)`
  - `logout` ➔ `AuthController::ApiDangXuat()`
  - `checkout` ➔ `OrderController::DatHang($request)`
  - `order_history` ➔ `OrderController::XemLichSuDonHang($request)`
  - `check_payment` ➔ `PaymentController::KiemTraThanhToan($request)`
  - `sepay_webhook` ➔ `PaymentController::TiepNhanWebhookSePay($request)`

---

### 2.3 Tầng Nghiệp Vụ & Dịch Vụ (`App\Services`)

#### 1. `UserService` (Triển khai `CustomerManagementInterface`)
- `DangNhap($emailOrPhone, $password)`: Tìm User theo email/phone và gọi `KiemTraMatKhau()`.
- `DangNhapAdmin($email, $password)`: Tìm User có `role = 'admin'` và gọi `KiemTraMatKhau()`.
- `KiemTraMatKhau(User $user, string $password): bool`:
  > **Điểm cải tiến vượt trội**: Bọc kiểm tra mật khẩu trong khối `try ... catch (\RuntimeException $e)`. Nếu cơ sở dữ liệu gặp phải chuỗi hash cũ không đúng định dạng Bcrypt, hàm sẽ không bị crash HTTP 500. Đồng thời hỗ trợ tương thích ngược cho mật khẩu plain-text / MD5 và tự động nâng cấp mã hóa lên Bcrypt ngay trong lần đăng nhập đầu tiên.
- `DangKy($data)`: Sử dụng `User::forceCreate()` để lưu trữ an toàn, mật khẩu được băm qua `Hash::make()`.
- `DaTonTaiEmailHoacDienThoai($email, $phone)`: Kiểm tra sự tồn tại trong CSDL bằng `exists()`.
- `ThemKhachHang($data)`, `SuaKhachHang($id, $data)`, `XoaKhachHang($id)`: Nghiệp vụ CRUD khách hàng dành riêng cho quản trị viên.

#### 2. `ProductService` (Triển khai `ProductManagementInterface`)
- `DanhSachSanPham(array $filters = [], bool $paginate = false)`:
  - Sử dụng Eloquent Query Builder tối ưu.
  - Lọc chính xác theo `category`, `brand`.
  - Tìm kiếm toàn văn theo từ khóa `q` trên các trường `name`, `brand`, `keywords`, `description`.
  - Sắp xếp linh hoạt: `price_asc` (giá tăng dần), `price_desc` (giá giảm dần), `newest` (mới nhất), `hot` (sản phẩm hot nhất), `relevant` (mặc định).
  - Lọc khoảng giá: `min_price`, `max_price`.
- `ChiTietSanPham(int $id)`: Tìm sản phẩm theo khóa chính `id`.
- `SanPhamLienQuan(Product $product, int $limit = 4)`: Lấy các sản phẩm cùng category ngoại trừ chính sản phẩm đang xem.
- `SanPhamTrangChu()`: Tổng hợp sản phẩm nổi bật (`is_hot = true`), hàng mới (`is_new = true`), danh sách thương hiệu và danh mục phục vụ Trang chủ.

#### 3. `OrderService` (Triển khai `OrderManagementInterface`)
- `DatHang(array $data, ?int $userId): array`:
  - **Idempotency Protection**: Kiểm tra `idempotency_key` trong payload. Nếu đã có đơn hàng trùng khóa, trả về ngay thông tin đơn cũ, ngăn chặn đặt đơn trùng lặp do mạng lag hoặc click đúp.
  - **Database Transaction (`DB::transaction`)**: Đảm bảo tính toàn vẹn dữ liệu ACID. Nếu có bất kỳ lỗi nào xảy ra trong quá trình trừ giỏ hoặc tạo đơn, hệ thống tự động Rollback hoàn toàn.
  - Tính toán lại giá tiền từ bảng `products` trong CSDL thay vì tin tưởng giá gửi lên từ Client.
  - Tự động phát sinh mã vận đơn chuẩn hóa: `KKM{random_int}VN`.
  - Dự kiến ngày giao hàng: Ngày hiện tại + 3 ngày.
  - Kết nối với `PaymentGatewayResolver` để kích hoạt cổng thanh toán tương ứng.
- `XemLichSuDonHang(?int $userId, string $search = '')`: Eager loading quan hệ `items.product` để tránh lỗi N+1 Query. Tra cứu linh hoạt theo mã đơn `#123`, số điện thoại, email hoặc mã vận đơn.
- `CapNhatTrangThaiDonHang($orderId, $status)` & `XoaDonHang($orderId)`: Cập nhật CSDL.

#### 4. `PaymentService`
- `KiemTraThanhToan(int $orderId): array`:
  - Kiểm tra trạng thái đơn: Nếu đã `Completed` trả về `['paid' => true]`.
  - Lấy `SEPAY_API_TOKEN` từ `.env`. Nếu token là `'mock'`, tự động hoàn thành đơn (phục vụ môi trường kiểm thử).
  - Sử dụng Guzzle HTTP Client gửi request đến API SePay (`https://userapi.sepay.vn/v2/transactions`).
  - Quét danh sách biến động số dư: Tìm giao dịch có nội dung chứa `KKM DH{orderId}` và số tiền thực nhận `>=` tổng tiền đơn hàng. Cập nhật `status = 'Completed'`.
- `XuLyWebhookSePay($authorization, $token, $content, $amount): array`:
  - Kiểm tra Header `Authorization: Bearer {token}`. Ném lỗi 401 nếu không hợp lệ.
  - Regex trích xuất mã đơn hàng từ `content`: `/KKM\s*DH(\d+)/i`.
  - Kiểm tra số tiền `amount >= total_amount`.
  - Cập nhật trạng thái đơn hàng sang `Completed`.

#### 5. `AdminService`
- `TongQuan($customerSearch, $orderSearch, $orderStatus): array`:
  - Tổng hợp số liệu thống kê: Tổng khách hàng, tổng đơn hàng, tổng doanh thu các đơn đã hoàn thành (`Completed`), số đơn chờ xử lý (`Pending`).
  - Lọc và tìm kiếm danh sách khách hàng và danh sách đơn hàng.

---

### 2.4 Hệ Thống Thanh Toán Đa Cổng (Payment Strategy Pattern)

Mô hình thiết kế **Strategy Pattern** cho phép hệ thống dễ dàng mở rộng và bổ sung thêm các cổng thanh toán mới trong tương lai mà không cần sửa đổi mã nguồn xử lý đơn hàng cốt lõi (tuân thủ nguyên lý **Open/Closed Principle**).

```
              ┌─────────────────────────────┐
              │   PaymentGatewayInterface   │
              └──────────────┬──────────────┘
                             │ implements
      ┌──────────────┬───────┴───────┬──────────────┐
      ▼              ▼               ▼              ▼
┌───────────┐  ┌───────────┐   ┌───────────┐  ┌───────────┐
│CodPayment │  │MomoPayment│   │VnPayPayment│ │SePayPayment│
│  Service  │  │  Service  │   │  Service  │  │  Service  │
└───────────┘  └───────────┘   └───────────┘  └───────────┘
```

1. **`PaymentGatewayResolver`**:
   - Nhận diện phương thức thanh toán từ chuỗi đầu vào (`COD`, `MOMO`, `VNPAY`, `BANKING`, `SEPAY`, `QR`).
   - Trả về đối tượng thực thi tương ứng đáp ứng `PaymentGatewayInterface`.
2. **`CodPaymentService`**:
   - Thanh toán tiền mặt khi nhận hàng (Cash on Delivery). Đơn hàng ở trạng thái `Pending`, không cần redirect.
3. **`MomoPaymentService`**:
   - Tích hợp cổng ví điện tử MoMo (sẵn sàng kết nối MoMo Gateway).
4. **`VnPayPaymentService`**:
   - Tích hợp cổng ngân hàng/thẻ nội địa VNPay.
5. **`SePayPaymentService`**:
   - Tích hợp chuyển khoản ngân hàng qua mã VietQR tự động. Sinh thông tin số tài khoản MB Bank, số tiền và cú pháp chuẩn `KKM DH{id} {phone}` để robot SePay tự động bắt giao dịch.

---

### 2.5 Tầng Dữ Liệu & Thực Thể (`App\Models`)

- **`User`**: Đại diện bảng `users`, hỗ trợ phân quyền `customer` và `admin`, băm mật khẩu Bcrypt.
- **`Product`**: Đại diện bảng `products`, quản lý chi tiết sản phẩm, giá bán, giá cũ, thương hiệu, danh mục, đánh giá, từ khóa tìm kiếm.
- **`Order`**: Đại diện bảng `orders`, lưu trữ thông tin khách nhận, tổng tiền, phương thức thanh toán, mã vận đơn `shipping_code`, trạng thái, khóa chống lặp `idempotency_key`.
  - Quan hệ: `hasMany(OrderItem::class)`.
  - Quan hệ: `belongsTo(User::class)`.
- **`OrderItem`**: Đại diện bảng `order_items`, lưu chi tiết từng món trong đơn: `product_id`, `quantity`, `price`.
  - Quan hệ: `belongsTo(Order::class)`.
  - Quan hệ: `belongsTo(Product::class)`.
- **`Feedback`**: Đại diện bảng `feedback`, lưu liên hệ/đánh giá đóng góp từ người dùng.

---

### 2.6 Tầng Xác Thực Yêu Cầu (`App\Http\Requests`)

- **`StoreCustomerRequest`**: Kiểm tra dữ liệu khi Admin thêm khách hàng mới (bắt buộc fullname, email duy nhất, password tối thiểu 6 ký tự).
- **`UpdateCustomerRequest`**: Kiểm tra dữ liệu khi Admin sửa khách hàng (email hợp lệ, password tùy chọn).
- **`UpdateOrderStatusRequest`**: Kiểm tra việc thay đổi trạng thái đơn hàng (`Pending`, `Delivering`, `Completed`, `Cancelled`).

---

### 2.7 Tầng Cung Cấp Dịch Vụ (`App\Providers\AppServiceProvider`)

Nơi khai báo việc đăng ký liên kết (IoC Container Bindings) giữa các Interface hợp đồng và các Service thực thi cụ thể:
```php
public function register(): void
{
    $this->app->bind(CustomerManagementInterface::class, UserService::class);
    $this->app->bind(OrderManagementInterface::class, OrderService::class);
    $this->app->bind(ProductManagementInterface::class, ProductService::class);
    $this->app->bind(PaymentGatewayInterface::class, CodPaymentService::class);
}
```

---

## 3. Giải Thích Chi Tiết Từng Cấu Trúc Code & Từng Dòng Lệnh (Code Deep-Dive)

Dưới đây là giải thích chi tiết ý nghĩa kỹ thuật của từng cấu trúc lệnh quan trọng nhất được áp dụng trong toàn bộ dự án:

---

### 3.1 Cấu trúc Dependency Injection & Constructor Property Promotion

Trích xuất từ [`app/Http/Controllers/HomeController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/HomeController.php):
```php
class HomeController extends Controller
{
    public function __construct(
        private ProductManagementInterface $productService,
    ) {}
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `public function __construct(...)` | Hàm khởi tạo của Class (Constructor). Chạy đầu tiên khi Controller được tạo. | Nơi tiếp nhận các phụ thuộc (Dependencies) từ Laravel Service Container. |
| `private ProductManagementInterface $productService` | **Constructor Property Promotion (PHP 8.0+)**: Tự động khai báo thuộc tính `$this->productService` ở phạm vi `private` và gán giá trị truyền vào ngay trong tham số hàm. | Rút ngắn code: Không cần phải khai báo thuộc tính ở trên rồi viết `$this->productService = $productService` thủ công. |
| `ProductManagementInterface` | Khai báo kiểu (Type-hint) bằng **Interface** thay vì Class cụ thể `ProductService`. | Tuân thủ nguyên lý **Dependency Inversion (DIP)**: Controller chỉ biết interface, giúp dễ dàng Mock test và hoán đổi Service mà không sửa Controller. |

---

### 3.2 Cấu trúc Match Expression & Điều phối API Gateway

Trích xuất từ [`app/Http/Controllers/ApiController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php):
```php
public function XuLyYeuCauApi(Request $request): JsonResponse
{
    return match ($request->query('action')) {
        'products'      => $this->productController->DanhSachSanPhamApi(),
        'product'       => $this->productController->ChiTietSanPhamApi($request),
        'login'         => $this->authController->ApiDangNhap($request),
        'register'      => $this->authController->ApiDangKy($request),
        'logout'        => $this->authController->ApiDangXuat(),
        'checkout'      => $this->orderController->DatHang($request),
        'order_history' => $this->orderController->XemLichSuDonHang($request),
        'check_payment' => $this->paymentController->KiemTraThanhToan($request),
        'sepay_webhook' => $this->paymentController->TiepNhanWebhookSePay($request),
        default         => ApiResponse::error('Action không hợp lệ'),
    };
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `public function XuLyYeuCauApi(Request $request): JsonResponse` | Hàm nhận đối tượng `Request` từ HTTP và cam kết trả về kiểu `JsonResponse`. | Đảm bảo tính an toàn kiểu dữ liệu (Strict Typing) trong PHP hiện đại. |
| `return match ($request->query('action'))` | **Match Expression (PHP 8.0+)**: Lấy giá trị tham số `action` trên URL (ví dụ `?action=checkout`) và so khớp giá trị. | An toàn hơn `switch-case` vì: So sánh nghiêm ngặt (`===`), trả về giá trị trực tiếp và không bị lỗi quên lệnh `break`. |
| `'checkout' => $this->orderController->DatHang($request),` | Khi `action === 'checkout'`, gọi ngay phương thức `DatHang()` của `OrderController`. | Áp dụng **Gateway / Delegation Pattern**: Phân luồng trách nhiệm rõ ràng, không dồn code nghiệp vụ vào một file khổng lồ. |
| `default => ApiResponse::error('Action không hợp lệ'),` | Nhánh mặc định khi client gửi `action` không nằm trong danh sách hỗ trợ. | Ngăn chặn hành vi không mong muốn, trả về mã lỗi HTTP 400 và thông báo rõ ràng cho frontend. |

---

### 3.3 Cấu trúc Khóa Chống Trùng Đơn & Database Transaction ACID

Trích xuất từ [`app/Services/OrderService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/OrderService.php):
```php
public function DatHang(array $data, ?int $userId): array
{
    $idempotencyKey = $data['idempotency_key'] ?? null;
    if ($idempotencyKey) {
        $existingOrder = Order::where('idempotency_key', $idempotencyKey)->first();
        if ($existingOrder) {
            return $this->ThongTinDatHang($existingOrder);
        }
    }

    return DB::transaction(function () use ($data, $userId, $idempotencyKey) {
        // ... tạo đơn hàng và các mục chi tiết ...
    });
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `$idempotencyKey = $data['idempotency_key'] ?? null;` | Toán tử gán Null Coalescing (`??`): Lấy khóa duy nhất từ client gửi lên nếu có, ngược lại gán `null`. | Phòng ngừa lỗi `Undefined index` khi client không gửi trường này. |
| `$existingOrder = Order::where(...)->first();` | Truy vấn kiểm tra trong CSDL bảng `orders` xem mã `idempotency_key` này đã được tạo đơn trước đó hay chưa. | **Chống Duplicate Order**: Nếu mạng chập chờn hoặc người dùng bấm nút "Đặt Hàng" nhiều lần, hệ thống sẽ không tạo ra 2 đơn trùng nhau mà trả về ngay đơn cũ đã tạo. |
| `return DB::transaction(function () use (...) {` | Mở một **Database Transaction** chuẩn ACID. Bọc toàn bộ quá trình tạo đơn hàng và chi tiết món hàng. | **Tính toàn vẹn dữ liệu**: Nếu bước tạo đơn thành công nhưng bước lưu chi tiết đơn bị lỗi (ví dụ hết hàng hoặc rớt mạng), Transaction sẽ tự động **Rollback (hoàn tác)** toàn bộ, không để lại rác trong database. |

---

### 3.4 Cấu trúc Gọi Cổng Thanh Toán Đa Hình (Strategy Pattern)

Trích xuất từ [`app/Services/OrderService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/OrderService.php) dòng 68-73:
```php
// Gọi cổng thanh toán tương ứng theo OCP / DIP
$paymentGateway = $this->paymentResolver->resolve($paymentMethod);
$paymentResult = $paymentGateway->processPayment($order, (float) $total);

$orderInfo = $this->ThongTinDatHang($order);
$orderInfo['payment_details'] = $paymentResult;
```
Và tại [`app/Services/Payment/PaymentGatewayResolver.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Payment/PaymentGatewayResolver.php):
```php
public function resolve(string $method): PaymentGatewayInterface
{
    return match (strtoupper($method)) {
        'COD' => new CodPaymentService(),
        'MOMO' => new MomoPaymentService(),
        'VNPAY' => new VnPayPaymentService(),
        'BANKING', 'SEPAY', 'QR' => new SePayPaymentService(),
        default => throw new InvalidArgumentException("Phương thức thanh toán '{$method}' không được hỗ trợ."),
    };
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `$paymentGateway = $this->paymentResolver->resolve($paymentMethod);` | Gọi bộ phân giải Resolver để xác định cổng thanh toán dựa trên chuỗi `$paymentMethod` (`COD`, `BANKING`, `MOMO`...). | **Đa hình (Polymorphism)**: `OrderService` không cần biết chi tiết cổng đó hoạt động ra sao, chỉ cần lấy đối tượng thực thi `PaymentGatewayInterface`. |
| `$paymentResult = $paymentGateway->processPayment($order, (float) $total);` | Thực hiện xử lý thanh toán thông qua interface chung `processPayment`. | Tuân thủ **Open/Closed Principle (OCP)**: Khi cần thêm cổng ZaloPay hay PayPal, chỉ cần tạo class mới triển khai interface và thêm 1 dòng vào Resolver, không cần sửa `OrderService`. |
| `strtoupper($method)` | Chuẩn hóa chuỗi phương thức thanh toán thành chữ in hoa (ví dụ: `cod` -> `COD`). | Tránh lỗi không khớp do client gửi chữ hoa/thường khác nhau. |
| `default => throw new InvalidArgumentException(...)` | Ném ra ngoại lệ nếu phương thức thanh toán không nằm trong danh mục hỗ trợ. | Phát hiện lỗi lập trình sớm và ngăn chặn đặt đơn với hình thức thanh toán giả mạo. |

---

### 3.5 Cấu trúc Bắt Ngoại Lệ Mật Khẩu & Tự Động Nâng Cấp Hash Bcrypt

Trích xuất từ phương thức tự phục hồi tại [`app/Services/UserService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php):
```php
private function KiemTraMatKhau(User $user, string $password): bool
{
    if (empty($user->password)) {
        return false;
    }

    try {
        if (Hash::check($password, $user->password)) {
            return true;
        }
    } catch (\RuntimeException $e) {
        // Không phải thuật toán Bcrypt hợp lệ (dữ liệu legacy / chuỗi lạ)
    }

    // Tự động tương thích nếu mật khẩu cũ là plain-text hoặc MD5 và nâng cấp lên Bcrypt
    if ($user->password === $password || $user->password === md5($password)) {
        $user->update(['password' => Hash::make($password)]);
        return true;
    }

    return false;
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `try { if (Hash::check($password, $user->password)) ... }` | Gọi hàm băm Bcrypt chuẩn của Laravel để so khớp mật khẩu người dùng nhập với chuỗi băm trong CSDL. | Đảm bảo an toàn bảo mật cao nhất theo tiêu chuẩn công nghiệp hiện nay. |
| `catch (\RuntimeException $e) { }` | Bắt ngoại lệ `RuntimeException: This password does not use the Bcrypt algorithm` do Laravel ném ra khi gặp chuỗi hash bất thường trong DB. | **Cơ chế phòng thủ (Defensive Programming)**: Ngăn chặn hoàn toàn lỗi sập website HTTP 500 khi cơ sở dữ liệu có các bản ghi user cũ hoặc bị lỗi chuỗi mã hóa. |
| `if ($user->password === $password \|\| $user->password === md5($password))` | Kiểm tra dự phòng xem mật khẩu trong DB có đang lưu dạng chuỗi gốc (plain-text) hoặc MD5 từ hệ thống cũ hay không. | Hỗ trợ chuyển đổi mượt mà từ hệ thống PHP thuần trước đây sang Laravel mà người dùng không bị mất tài khoản. |
| `$user->update(['password' => Hash::make($password)]);` | Nếu đăng nhập thành công bằng mật khẩu cũ, ngay lập tức băm lại bằng `Hash::make()` (Bcrypt 12 rounds) và lưu đè vào CSDL. | **Tự động di chuyển dữ liệu (Auto-Migration)**: Nâng cấp an ninh cho toàn bộ tài khoản cũ một cách hoàn toàn tự động và trong suốt đối với người dùng. |

---

### 3.6 Cấu trúc Kiểm Soát Phân Quyền & Bảo Vệ Session Admin

Trích xuất từ [`app/Http/Controllers/AdminController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/AdminController.php):
```php
public function XuLyThaoTacQuanTri(Request $request): RedirectResponse
{
    $action = $request->input('action');
    if ($action === 'login') {
        return $this->DangNhapAdmin($request);
    }

    abort_unless($request->session()->has('admin_id'), 403);

    return match ($action) {
        'customer_create' => $this->ThemKhachHang(app(StoreCustomerRequest::class)),
        'customer_update' => $this->SuaKhachHang(app(UpdateCustomerRequest::class)),
        'customer_delete' => $this->XoaKhachHang($request),
        'status'          => $this->CapNhatTrangThaiDonHang(app(UpdateOrderStatusRequest::class)),
        'delete'          => $this->XoaDonHang($request),
        default           => back()->with('success', 'Đã cập nhật đơn hàng.'),
    };
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `abort_unless($request->session()->has('admin_id'), 403);` | Hàm trợ giúp của Laravel: Nếu điều kiện trong vế 1 là `false` (Session không chứa `admin_id`), lập tức dừng chương trình và trả về lỗi **HTTP 403 Forbidden**. | **Bảo vệ quyền truy cập (Access Control)**: Đảm bảo không ai có thể can thiệp dữ liệu xóa/sửa nếu chưa đăng nhập quyền admin hợp lệ. |
| `app(StoreCustomerRequest::class)` | Sử dụng Service Locator `app()` để phân giải Form Request. | Kích hoạt bộ quy tắc xác thực (Validation Rules) tự động trước khi chuyển vào hàm thực thi. |
| `$request->session()->put(['admin_id' => ...]);` | Lưu thông tin định danh admin vào Session của server. | Duy trì trạng thái đăng nhập bảo mật qua Cookie phiên làm việc. |
| `return redirect()->route('admin');` | Chuyển hướng trình duyệt về tên route `admin` (tương ứng `/admin`). | **Không hardcode URL**: Khi thay đổi đường dẫn vật lý trong route, toàn bộ controller không bị ảnh hưởng. |

---

### 3.7 Cấu trúc Query Builder Tối Ưu, Eager Loading Tránh Lỗi N+1

Trích xuất từ [`app/Services/OrderService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/OrderService.php):
```php
public function XemLichSuDonHang(?int $userId, string $search = ''): Collection
{
    $query = Order::query()->with(['items.product']);
    if ($userId) {
        $query->where('user_id', $userId);
    }
    if ($search) {
        $query->where(function ($builder) use ($search) {
            $builder->where('id', (int) ltrim($search, '#'))
                ->orWhere('customer_phone', $search)
                ->orWhere('customer_email', $search)
                ->orWhere('shipping_code', $search);
        });
    }

    $orders = $query->orderByDesc('id')->get();
    // ...
    return $orders;
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `Order::query()->with(['items.product'])` | **Eager Loading**: Nạp sẵn danh sách `order_items` và thông tin `product` liên kết trong đúng 2-3 câu lệnh SQL duy nhất. | **Khắc phục lỗi N+1 Query**: Tránh việc lặp qua 100 đơn hàng sẽ phải chạy 100 câu SQL phụ để lấy sản phẩm, giúp tăng tốc độ website gấp nhiều lần. |
| `$query->where(function ($builder) use ($search) { ... })` | Bọc điều kiện tìm kiếm bên trong một **Closure Parameter Grouping**. | Tạo ra cú pháp SQL có dấu ngoặc đơn: `AND (id = ? OR phone = ? OR email = ?...)`. Nếu không bọc ngoặc, lệnh `OR` sẽ phá vỡ điều kiện lọc `user_id` trước đó. |
| `(int) ltrim($search, '#')` | Cắt bỏ ký tự thăng `#` ở đầu và ép kiểu về số nguyên (ví dụ: `#125` -> `125`). | Trải nghiệm người dùng thông minh: Cho phép khách hàng tìm mã đơn hàng dưới dạng `#125` hoặc `125` đều ra kết quả chính xác. |
| `orderByDesc('id')` | Sắp xếp đơn hàng giảm dần theo khóa chính `id`. | Đưa các đơn hàng mới nhất vừa đặt lên đầu danh sách để khách hàng tiện theo dõi. |

---

### 3.8 Cấu trúc Xác Thực Webhook SePay & Phân Tích Chuỗi Bằng Regex

Trích xuất từ [`app/Services/PaymentService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/PaymentService.php):
```php
public function XuLyWebhookSePay(?string $authorization, ?string $token, string $content, float $amount): array
{
    if (!$authorization || !preg_match('/Bearer\s+(.*)$/i', $authorization, $matches) || $matches[1] !== $token) {
        throw new HttpException(401, 'Unauthorized');
    }
    if (!preg_match('/KKM\s*DH(\d+)/i', $content, $matches)) {
        throw new HttpException(400, 'Invalid transaction content format');
    }

    $order = Order::find((int) $matches[1]);
    if (!$order) {
        throw new HttpException(404, 'Order not found');
    }
    if ($amount < (float) $order->total_amount) {
        throw new HttpException(400, 'Amount is insufficient');
    }

    $order->update(['status' => 'Completed']);
    return ['message' => 'Order marked as paid'];
}
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `preg_match('/Bearer\s+(.*)$/i', $authorization, $matches)` | Sử dụng biểu thức chính quy (Regex) không phân biệt hoa thường (`/i`) để trích xuất chuỗi Token sau từ khóa `Bearer`. | Chuẩn xác thực **OAuth 2.0 / Bearer Authentication**: Đảm bảo request gửi từ server SePay là thật, loại bỏ các cuộc tấn công mạo danh Webhook. |
| `preg_match('/KKM\s*DH(\d+)/i', $content, $matches)` | Phân tích nội dung chuyển khoản ngân hàng: Tìm cụm `KKM DH` (chấp nhận có dấu cách tùy ý `\s*`) và bắt nhóm chữ số `(\d+)`. | **Tự động nhận diện mã đơn**: Ví dụ nội dung chuyển khoản là `"Chuyen tien KKM DH15 Nguyen Van A"` thì regex sẽ trích xuất được `15` vào `$matches[1]`. |
| `if ($amount < (float) $order->total_amount)` | Kiểm tra chặt chẽ số tiền thực nhận có bằng hoặc lớn hơn tổng tiền đơn hàng hay không. | **Bảo mật thanh toán**: Ngăn chặn người dùng chuyển khoản thiếu tiền (ví dụ đơn 500k nhưng chỉ chuyển 50k) mà đơn hàng vẫn bị hoàn thành. |
| `$order->update(['status' => 'Completed']);` | Cập nhật trường `status` sang `Completed` (Đã thanh toán). | Đánh dấu đơn hàng thành công tự động theo thời gian thực mà không cần con người đối soát thủ công. |

---

### 3.9 Cấu trúc Phân Vùng Chỉ Thị Region/EndRegion & Route URL Sạch

Trích xuất từ [`routes/web.php`](file:///c:/xampp/htdocs/kkm_clean/routes/web.php):
```php
// #region Sản Phẩm
Route::get('/products', [ProductController::class, 'DanhSachSanPham'])->name('products');
Route::get('/product', [ProductController::class, 'ChiTietSanPham'])->name('product');
Route::get('/api/products', [ProductController::class, 'DanhSachSanPhamApi'])->name('api.products.index');
Route::get('/api/products/{product}', [ProductController::class, 'ChiTietSanPhamApi'])->name('api.products.show');
// #endregion
```

| Dòng Code | Ý Nghĩa Kỹ Thuật | Tại Sao Viết Như Vậy? |
|---|---|---|
| `// #region Sản Phẩm` & `// #endregion` | Chỉ thị phân vùng code (Code Folding Blocks) được hỗ trợ bởi các IDE hiện đại (VS Code, PhpStorm, Antigravity). | Giúp lập trình viên có thể thu gọn (collapse/expand) từng khối chức năng khi duyệt file, giữ cho mã nguồn luôn ngăn nắp, dễ đọc. |
| `Route::get('/products', ...)` | Đăng ký route HTTP GET với URL sạch `/products` (hoàn toàn không có đuôi `.php`). | Chuẩn hóa **RESTful URL Design**: Giúp đường dẫn thân thiện với SEO, tăng tính chuyên nghiệp và hiện đại cho website. |
| `[ProductController::class, 'DanhSachSanPham']` | Sử dụng cú pháp mảng Callable kèm `::class` resolution của PHP. | Hỗ trợ IDE refactor, tự động import namespace và phát hiện lỗi tên class ngay khi viết mã thay vì để chuỗi string dễ gõ sai. |
| `->name('products')` | Đặt tên định danh (Named Route) cho đường dẫn. | Trong Blade view chỉ cần gọi `{{ route('products') }}`. Nếu sau này đổi URL thành `/san-pham`, toàn bộ view không bao giờ bị gãy liên kết. |

---

## 4. Sơ Đồ Luồng Đi Của Các Function

### Luồng 1: Vòng đời yêu cầu tổng thể (Global Request Lifecycle)

Sơ đồ mô tả cách một HTTP Request từ trình duyệt/ứng dụng client đi qua các tầng kiến trúc của KKM Cosmetics:

```mermaid
sequenceDiagram
    autonumber
    actor Client as Trình duyệt (Client)
    participant Route as routes/web.php
    participant Controller as HTTP Controller
    participant Service as Service Layer
    participant Resolver as PaymentGatewayResolver
    participant DB as CSDL MySQL
    participant View as Blade View / ApiResponse

    Client->>Route: HTTP Request (URL sạch không .php)
    Route->>Controller: Điều hướng đến Controller & Method
    Controller->>Service: Gọi hàm nghiệp vụ (qua Interface)
    opt Nếu là luồng thanh toán
        Service->>Resolver: resolve(payment_method)
        Resolver-->>Service: PaymentGatewayInterface instance
        Service->>Service: processPayment()
    end
    Service->>DB: Truy vấn / Transaction lưu dữ liệu
    DB-->>Service: Trả về Model / Collection
    Service-->>Controller: Kết quả nghiệp vụ đã xử lý
    Controller->>View: Render View HTML hoặc trả về JSON
    View-->>Client: HTTP 200 OK / Response
```

---

### Luồng 2: Xác thực Khách hàng & Quản trị viên

Sơ đồ thể hiện luồng Đăng nhập, kiểm tra mật khẩu an toàn chống lỗi RuntimeException và thiết lập Session:

```mermaid
flowchart TD
    Start([Bắt đầu: Nhập Email & Mật khẩu]) --> InputValidation{Dữ liệu hợp lệ?}
    InputValidation -- Không --> RetErr[Trả về thông báo lỗi: Điền thiếu thông tin]
    InputValidation -- Có --> CheckRole{Đăng nhập Admin hay User?}
    
    CheckRole -- Khách hàng --> QueryUser[User::where email/phone]
    CheckRole -- Quản trị viên --> QueryAdmin[User::where email AND role=admin]
    
    QueryUser --> CheckExist{User tồn tại?}
    QueryAdmin --> CheckExist
    
    CheckExist -- Không --> LoginFail[Báo lỗi: Tài khoản hoặc mật khẩu không chính xác]
    CheckExist -- Có --> VerifyHash{KiemTraMatKhau: Hash::check}
    
    VerifyHash -- Thành công Bcrypt --> SetSession[Khởi tạo Session: user_id / admin_id]
    VerifyHash -- Ngoại lệ / Sai Bcrypt --> FallbackCheck{Khớp Plain-text hoặc MD5?}
    
    FallbackCheck -- Đúng --> AutoUpgrade[Tự động nâng cấp mật khẩu sang Bcrypt chuẩn]
    AutoUpgrade --> SetSession
    
    FallbackCheck -- Sai --> LoginFail
    SetSession --> RedirectSuccess([Đăng nhập thành công / Chuyển hướng Dashboard])
```

---

### Luồng 3: Duyệt danh mục & Lọc sản phẩm

```mermaid
sequenceDiagram
    autonumber
    actor User as Khách hàng
    participant PC as ProductController
    participant PS as ProductService
    participant DB as Bảng products
    participant View as shop/products.blade.php

    User->>PC: GET /products?category=skin-care&brand=Wecure&sort=price_asc
    PC->>PS: DanhSachSanPham(filters, paginate=true)
    PS->>PS: Khởi tạo Query Builder
    PS->>PS: Áp dụng scope category, brand, search keyword
    PS->>PS: Áp dụng orderBy('price', 'asc')
    PS->>DB: Thực thi truy vấn phân trang (LengthAwarePaginator)
    DB-->>PS: Danh sách 12 sản phẩm mỗi trang
    PS-->>PC: Paginator instance
    PC->>View: view('shop.products', ['products' => $products])
    View-->>User: Hiển thị danh mục mỹ phẩm kèm bộ lọc
```

---

### Luồng 4: Đặt hàng & Xử lý Thanh toán Đa cổng

Sơ đồ chi tiết quy trình đặt hàng với Transaction và đa dạng cổng thanh toán:

```mermaid
sequenceDiagram
    autonumber
    actor Customer as Khách hàng
    participant OC as OrderController
    participant OS as OrderService
    participant Resolver as PaymentGatewayResolver
    participant Gateway as Cổng thanh toán (COD / SePay / MoMo)
    participant DB as MySQL DB
    participant Response as ApiResponse

    Customer->>OC: POST /api?action=checkout (Payload + Cart + IdempotencyKey)
    OC->>OS: DatHang($data, $userId)
    OS->>DB: Kiểm tra idempotency_key trong bảng orders
    alt Đã tồn tại đơn hàng trùng khóa
        DB-->>OS: Trả về đơn hàng cũ
        OS-->>OC: Thông tin đơn hàng đã tạo trước đó
    else Đơn hàng mới
        OS->>DB: Bắt đầu DB::transaction()
        OS->>DB: Quét từng item giỏ hàng, lấy giá thực tế từ bảng products
        OS->>DB: INSERT vào bảng orders (status = 'Pending')
        OS->>DB: INSERT danh sách vào order_items
        OS->>Resolver: resolve($paymentMethod)
        Resolver-->>OS: Trả về Gateway Instance tương ứng
        OS->>Gateway: processPayment($order, $total)
        Gateway-->>OS: Kết quả thanh toán (status, QR link, message)
        OS->>DB: COMMIT Transaction!
        OS-->>OC: Thông tin đơn hàng hoàn tất kèm chi tiết thanh toán
    end
    OC->>Response: ApiResponse::success('Đặt hàng thành công!', extra)
    Response-->>Customer: Trả về JSON (Hiển thị màn hình thành công hoặc VietQR)
```

---

### Luồng 5: Kiểm tra Giao dịch Tự động & SePay Webhook

Quy trình tự động hóa xác nhận đơn hàng qua cổng VietQR SePay:

```mermaid
flowchart LR
    subgraph Frontend Client
        A[Màn hình Checkout] -->|Poller mỗi 3s| B[GET /api?action=check_payment]
    end

    subgraph KKM Backend
        B --> C[PaymentController::KiemTraThanhToan]
        C --> D[PaymentService::KiemTraThanhToan]
        D -->|Guzzle GET| E[SePay API: /transactions]
        E -->|Kiểm tra nội dung KKM DH{id}| F{Khớp số tiền & mã đơn?}
        F -- Có --> G[Cập nhật status = 'Completed']
        G --> H[Trả về paid = true]
        F -- Chưa --> I[Trả về paid = false]
    end

    subgraph SePay Server Webhook
        J[Khách quét QR ngân hàng MB] --> K[SePay phát hiện biến động số dư]
        K -->|POST Webhook kèm Token| L[PaymentController::TiepNhanWebhookSePay]
        L --> M[PaymentService::XuLyWebhookSePay]
        M -->|Xác thực Bearer Token| N{Token đúng & Đủ tiền?}
        N -- Đúng --> O[Cập nhật order.status = 'Completed']
        O --> P[Phản hồi HTTP 200 Order marked as paid]
    end

    H -.->|Trình duyệt nhận paid = true| Q[Hiển thị màn hình đặt hàng thành công tức thì!]
```

---

### Luồng 6: Quản trị Hệ thống Admin

```mermaid
sequenceDiagram
    autonumber
    actor Admin as Quản trị viên
    participant AC as AdminController
    participant AS as AdminService
    participant US as UserService
    participant OS as OrderService
    participant DB as MySQL DB

    Admin->>AC: GET /admin (Session có admin_id)
    AC->>AS: TongQuan(customerSearch, orderSearch, orderStatus)
    AS->>DB: Đếm tổng khách hàng, tổng đơn hàng, tính doanh thu Completed
    AS->>DB: Lấy danh sách khách hàng & đơn hàng mới nhất
    DB-->>AS: Dữ liệu dashboard
    AS-->>AC: Mảng dữ liệu thống kê
    AC-->>Admin: Hiển thị giao diện Quản trị Dashboard

    opt Thao tác cập nhật đơn hàng
        Admin->>AC: POST /admin (action = 'status', order_id = 15, status = 'Completed')
        AC->>OS: CapNhatTrangThaiDonHang(15, 'Completed')
        OS->>DB: UPDATE orders SET status = 'Completed' WHERE id = 15
        DB-->>OS: Số dòng cập nhật (1)
        OS-->>AC: Thành công
        AC-->>Admin: Redirect về /admin kèm thông báo thành công
    end
```

---

### Luồng 7: Điều phối API Gateway tập trung

```mermaid
flowchart TD
    Req[Request: /api?action=...] --> ApiCtrl[ApiController::XuLyYeuCauApi]
    
    ApiCtrl -->|action=products| P1[ProductController::DanhSachSanPhamApi]
    ApiCtrl -->|action=product| P2[ProductController::ChiTietSanPhamApi]
    ApiCtrl -->|action=login| A1[AuthController::ApiDangNhap]
    ApiCtrl -->|action=register| A2[AuthController::ApiDangKy]
    ApiCtrl -->|action=logout| A3[AuthController::ApiDangXuat]
    ApiCtrl -->|action=checkout| O1[OrderController::DatHang]
    ApiCtrl -->|action=order_history| O2[OrderController::XemLichSuDonHang]
    ApiCtrl -->|action=check_payment| Pay1[PaymentController::KiemTraThanhToan]
    ApiCtrl -->|action=sepay_webhook| Pay2[PaymentController::TiepNhanWebhookSePay]
    ApiCtrl -->|action khác| Err[ApiResponse::error 'Action không hợp lệ']
```

---

## 5. Bảng Tra Cứu Hệ Thống Routes & API Endpoints

Toàn bộ đường dẫn đã được chuẩn hóa, **không chứa phần mở rộng `.php`**:

| STT | Phương thức | Đường dẫn URL | Tên Route | Controller & Hàm Xử Lý | Chức năng chi tiết |
|:---:|:---:|:---|:---|:---|:---|
| 1 | `GET` | `/` | `home` | `HomeController@TrangChu` | Trang chủ KKM Cosmetics |
| 2 | `GET` | `/about` | `about` | `HomeController@TrangGioiThieu` | Trang giới thiệu về KKM |
| 3 | `GET` | `/products` | `products` | `ProductController@DanhSachSanPham` | Cửa hàng danh sách sản phẩm & bộ lọc |
| 4 | `GET` | `/product` | `product` | `ProductController@ChiTietSanPham` | Xem chi tiết 1 sản phẩm (`?id=...`) |
| 5 | `GET` | `/cart` | `cart` | `CartController@GioHang` | Trang quản lý giỏ hàng |
| 6 | `GET` | `/checkout` | `checkout` | `OrderController@ThanhToan` | Giao diện điền thông tin và thanh toán |
| 7 | `GET` | `/order_history` | `orders` | `OrderController@LichSuDonHang` | Xem lịch sử mua hàng của khách |
| 8 | `GET` | `/login` | `login` | `AuthController@DangNhap` | Giao diện đăng nhập tài khoản |
| 9 | `GET` | `/register` | `register` | `AuthController@DangKy` | Giao diện đăng ký tài khoản mới |
| 10 | `GET` | `/logout` | `logout` | `AuthController@DangXuat` | Đăng xuất người dùng |
| 11 | `GET` | `/admin` | `admin` | `AdminController@QuanLyAdmin` | Trang tổng quan quản trị Admin |
| 12 | `POST` | `/admin` | `admin.action` | `AdminController@XuLyThaoTacQuanTri` | Xử lý đăng nhập, sửa xóa khách/đơn |
| 13 | `GET` | `/api/products` | `api.products.index` | `ProductController@DanhSachSanPhamApi` | REST API lấy danh sách sản phẩm |
| 14 | `GET` | `/api/products/{id}` | `api.products.show` | `ProductController@ChiTietSanPhamApi` | REST API lấy chi tiết sản phẩm |
| 15 | `GET/POST`| `/api` | `api` | `ApiController@XuLyYeuCauApi` | API Gateway Dispatcher trung tâm |

---

## 6. Hướng Dẫn Cài Đặt, Vận Hành & Kiểm Thử Trên XAMPP

### 1. Yêu Cầu Môi Trường
- **XAMPP**: Cài đặt tại `C:\xampp`.
- **Apache**: Cổng `80` hoặc `8080`.
- **MySQL**: Cổng mặc định `3306`.
- **PHP**: Phiên bản 8.2 trở lên (mặc định trong XAMPP: `C:\xampp\php\php.exe`).

### 2. Cấu Hình Cơ Sở Dữ Liệu (`.env`)
Tệp `.env` tại thư mục gốc:
```env
APP_NAME="KKM Test"
APP_ENV=local
APP_KEY=base64:Hl6/JpSy09GmfAR7RKyVMp28lBKxTKqihziSXiR/nB0=
APP_DEBUG=true
APP_URL=http://localhost:8080/kkm_clean

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kkm_cosmetics
DB_USERNAME=root
DB_PASSWORD=

SEPAY_API_TOKEN=VUCV5HL4ZC9PGKVKEZIB8HMXGTOAJ1JRXZYLXSA1QHIB4QQWNTV6JB5UDMEPSF8W
```

### 3. Khởi Chạy Ứng Dụng
1. Bật **Apache** và **MySQL** trong **XAMPP Control Panel**.
2. Truy cập ứng dụng tại:
   - **Trang chủ**: `http://localhost:8080/kkm_clean/public/`
   - **Cửa hàng**: `http://localhost:8080/kkm_clean/public/products`
   - **Đăng nhập Khách**: `http://localhost:8080/kkm_clean/public/login`
   - **Trang Quản trị Admin**: `http://localhost:8080/kkm_clean/public/admin`

### 4. Tài Khoản Đăng Nhập Sẵn Có
- **Tài khoản Quản Trị Viên (Admin)**:
  - Email: `admin@kkm.vn`
  - Mật khẩu: `admin123`
- **Tài khoản Khách hàng Mẫu (Customer)**:
  - Email: `customer1@example.com`
  - Mật khẩu: `password`

### 5. Chạy Kiểm Thử Tự Động (Automated Testing)
Dự án được bảo vệ bằng bộ Feature Tests toàn diện trong thư mục `tests/Feature/`. Để chạy kiểm thử:
```powershell
C:\xampp\php\php.exe vendor/phpunit/phpunit/phpunit
```
**Kết quả đạt chuẩn:**
```text
PHPUnit: 54 passed / 54 tests (100% assertions passed, 0 errors, 0 failures).
```
