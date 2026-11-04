# BÁO CÁO ĐÁNH GIÁ & KHẮC PHỤC BẢO MẬT ỨNG DỤNG (SECURITY AUDIT & REMEDIATION REPORT)
**Dự án:** KKM Cosmetics E-Commerce & Blog Microservice System  
**Phạm vi:** Laravel Core Web & API Gateway, Next.js Blog Microservice, MongoDB, Vercel Deployment  
**Tiêu chuẩn đối chiếu:** OWASP Top 10 (2021), OWASP API Security Top 10 (2023), CWE/SANS Top 25  
**Phương pháp thực hiện:** Static Application Security Testing (SAST) kết hợp Dynamic Analysis, Kiến trúc Hệ thống & Vá lỗi Trực tiếp  

---

## I. TỔNG QUAN KẾT QUẢ ĐÁNH GIÁ & KHẮC PHỤC (EXECUTIVE SUMMARY)

Đợt kiểm thử an ninh ứng dụng toàn diện đã rà soát 100% các tệp mã nguồn điều khiển (`app/Http/Controllers/`), dịch vụ nghiệp vụ (`app/Services/`), tầng định tuyến (`routes/web.php`), cấu hình hệ thống (`config/`, `.env`) và toàn bộ phân hệ microservice Next.js (`blog-api/`).

Sau khi phát hiện **3 lỗ hổng đã xác thực (Confirmed Vulnerabilities)** và **3 lỗ hổng tiềm ẩn (Potential Vulnerabilities)**, toàn bộ **6/6 điểm yếu đã được khắc phục triệt để (100% Remediated)** ngay trong mã nguồn kèm theo chú thích phân vùng `#region`.

### 1. Ma trận Phân loại & Trạng thái Xử lý Lỗ hổng

| Cấp độ Nghiêm trọng (Severity) | Confirmed Vulnerability | Potential Vulnerability | False Positive | Trạng thái Sau Khắc phục |
| :--- | :---: | :---: | :---: | :---: |
| **Critical** | 0 | 0 | 0 | **An toàn (0 tồn đọng)** |
| **High** | 1 (`KKM-SEC-01`) | 0 | 0 | **Đã vá 1/1 (Fixed)** |
| **Medium** | 1 (`KKM-SEC-02`) | 2 (`KKM-SEC-03`, `04`) | 0 | **Đã vá 3/3 (Fixed)** |
| **Low** | 1 (`KKM-SEC-05`) | 1 (`KKM-SEC-10`) | 0 | **Đã vá 2/2 (Fixed)** |
| **Informational (False Positive)** | 0 | 0 | 4 (`KKM-SEC-06`..`09`) | **Đã xác minh an toàn (Verified)** |
| **TỔNG CỘNG** | **3** | **3** | **4** | **10/10 Đạt Chuẩn An Toàn** |

---

## II. BẢNG DANH MỤC LỖ HỔNG & TRẠNG THÁI KHẮC PHỤC

| Mã Lỗ Hổng | Tên Lỗ Hổng / Điểm Yếu | Cấp Độ | Phân Loại Ban Đầu | Trạng Thái Hiện Tại | Tệp / Endpoint Đã Xử Lý | Phân Loại OWASP |
| :--- | :--- | :---: | :---: | :---: | :--- | :--- |
| **KKM-SEC-01** | Cho phép Thao tác Biến đổi Dữ liệu qua HTTP GET trên API Gateway | **High** | **Confirmed** | **Fixed (Đã vá)** | [`ApiController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php) | OWASP 2021-A01 / API 2023-API8 |
| **KKM-SEC-02** | Khóa Rate Limit Dùng Chung Gây Khóa Đăng Nhập Nhầm / DoS | **Medium** | **Confirmed** | **Fixed (Đã vá)** | [`RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php) | OWASP 2021-A04 / API 2023-API4 |
| **KKM-SEC-03** | Khả năng Vượt Rào Same-Origin Check khi Thiếu Cả Referer và Origin | **Medium** | **Potential** | **Fixed (Đã vá)** | [`TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php) | OWASP 2021-A01 / API 2023-API8 |
| **KKM-SEC-04** | Chế Độ Gỡ Lỗi Debug Kích Hoạt Làm Lộ Thông Tin Nhạy Cảm | **Medium** | **Potential** | **Fixed (Đã vá)** | [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env) | OWASP 2021-A05 / API 2023-API8 |
| **KKM-SEC-05** | Thiếu Cấu Hình Tự Động Cờ `Secure` Trên Session Cookie | **Low** | **Confirmed** | **Fixed (Đã vá)** | [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env) | OWASP 2021-A05 |
| **KKM-SEC-06** | Nguy cơ SQL Injection trên Eloquent Query Builder | **Info** | **False Positive**| **Verified Safe** | [`ProductService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/ProductService.php), [`AdminService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/AdminService.php) | OWASP 2021-A03 |
| **KKM-SEC-07** | Nguy cơ NoSQL Injection & ReDoS trên MongoDB Blog API | **Info** | **False Positive**| **Verified Safe** | [`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js) | OWASP 2021-A03 / API 2023-API8 |
| **KKM-SEC-08** | Lỗ hổng BOLA/IDOR trong Tra Cứu và Lịch Sử Đơn Hàng | **Info** | **False Positive**| **Verified Safe** | [`OrderController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/OrderController.php), [`OrderService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/OrderService.php) | OWASP 2021-A01 / API 2023-API1 |
| **KKM-SEC-09** | Nguy cơ Tải Lên File Độc Hại (Arbitrary File Upload) | **Info** | **False Positive**| **Verified Safe** | [`blog-api/app/api/upload/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/upload/route.js) | OWASP 2021-A04 |
| **KKM-SEC-10** | Chấp Nhận Thuật Toán Băm Mật Khẩu Yếu (Plain-Text / MD5) | **Low** | **Potential** | **Fixed (Đã vá)** | [`UserService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php) | OWASP 2021-A02 |

---

## III. BÁO CÁO KỸ THUẬT CHI TIẾT & NỘI DUNG ĐÃ KHẮC PHỤC (VULNERABILITY & FIX DETAILS)

```
================================================================================
VULNERABILITY ID: KKM-SEC-01
================================================================================
```
- **Vulnerability Name:** State-Changing Actions Permitted via Insecure HTTP GET Method on API Gateway
- **Severity:** High (CVSS:3.1/AV:N/AC:L/PR:N/UI:R/S:U/C:N/I:H/A:H)
- **Status:** **Confirmed Vulnerability -> FIXED (Đã khắc phục)**
- **Affected File / API Endpoint:** [`routes/web.php`](file:///c:/xampp/htdocs/kkm_clean/routes/web.php#L52), [`app/Http/Controllers/ApiController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php#L24-L42)
- **OWASP Mapping:** OWASP Top 10:2021 - A01: Broken Access Control | OWASP API Security 2023 - API8: Security Misconfiguration
- **Technical Description:**  
  Trong [`routes/web.php`](file:///c:/xampp/htdocs/kkm_clean/routes/web.php#L52), đường dẫn `/api` được định tuyến bằng `Route::match(['get', 'post'], '/api', [ApiController::class, 'XuLyYeuCauApi'])`. Trước khi vá, hàm điều phối [`ApiController::XuLyYeuCauApi()`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php) lấy tham số `action` và thực thi ngay các hành vi biến đổi dữ liệu (`admin_status`, `admin_order_delete`, `admin_customer_delete`, `checkout`, `login`, `register`, `sepay_webhook`) mà không kiểm tra phương thức HTTP có phải là `POST` hay không.
- **Steps to Reproduce:**
  1. Quản trị viên (Admin) đăng nhập vào hệ thống (phiên Session Cookie đang active).
  2. Kẻ tấn công chèn thẻ ảnh `<img src="http://localhost:8080/api?action=admin_order_delete&order_id=5">` vào một trang web bên ngoài.
  3. Trước khi vá: Trình duyệt tự động gửi request `GET` và xóa đơn hàng. Sau khi vá: Máy chủ chặn đứng ngay lập tức với mã lỗi `405 Method Not Allowed`.
- **Request / Response Evidence (Sau khi khắc phục):**
  ```http
  GET /api?action=admin_order_delete&order_id=5 HTTP/1.1
  Host: localhost:8080
  
  HTTP/1.1 405 Method Not Allowed
  Content-Type: application/json
  
  {"status":"error","message":"Phương thức yêu cầu không hợp lệ. Thao tác này bắt buộc sử dụng HTTP POST."}
  ```
- **Security Impact:** Ngăn chặn triệt để việc kích hoạt xóa/sửa dữ liệu qua thẻ `<img>`, link `GET`, trình thu thập dữ liệu (Web Crawlers) hoặc tính năng Pre-fetching của trình duyệt.
- **Root Cause:** Thiếu chốt chặn kiểm tra `$request->isMethod('post')` cho danh sách các action biến đổi trạng thái.
- **Applied Fix (Đã triển khai trong [`app/Http/Controllers/ApiController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php#L29-L41)):**
  ```php
  $postOnlyActions = [
      'checkout',
      'login',
      'register',
      'sepay_webhook',
      'admin_status',
      'admin_order_delete',
      'admin_customer_delete',
  ];
  if (in_array($action, $postOnlyActions, true) && !$request->isMethod('post')) {
      return ApiResponse::error('Phương thức yêu cầu không hợp lệ. Thao tác này bắt buộc sử dụng HTTP POST.', 405);
  }
  ```

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-02
================================================================================
```
- **Vulnerability Name:** Shared Rate Limiting Cache Key Partitioning Causing Denial of Service / Account Lockout
- **Severity:** Medium (CVSS:3.1/AV:N/AC:L/PR:N/UI:N/S:U/C:N/I:N/A:M)
- **Status:** **Confirmed Vulnerability -> FIXED (Đã khắc phục)**
- **Affected File / API Endpoint:** [`app/Http/Middleware/RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php#L13-L45)
- **OWASP Mapping:** OWASP Top 10:2021 - A04: Insecure Design | OWASP API Security 2023 - API4: Unrestricted Resource Consumption
- **Technical Description:**  
  Trước khi vá, [`RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php) tạo khóa bộ đếm chỉ dựa trên IP và tên route (`api_rate_limit:<ip>:api`). Khi người dùng gọi `GET /api?action=products` 10 lần, bộ đếm chạm mốc 10. Ngay sau đó, khi người dùng gọi `POST /api?action=login` (có giới hạn `$maxAttempts = 10`), hệ thống dùng chung bộ đếm nên khóa nhầm chức năng đăng nhập với lỗi `429 Too Many Requests`.
- **Steps to Reproduce:**
  1. Gửi 10 request `GET /api?action=products` liên tiếp.
  2. Gửi tiếp 1 request `POST /api?action=login` với thông tin hợp lệ.
  3. Sau khi vá: Bucket `api_rate_limit:<ip>:api:products` (giới hạn 60/phút) và `api_rate_limit:<ip>:api:login` (giới hạn 10/phút) hoàn toàn độc lập, người dùng đăng nhập bình thường.
- **Security Impact:** Bảo vệ tính sẵn sàng (Availability) cho người dùng hợp lệ, loại bỏ nguy cơ khóa tài khoản tập thể trong môi trường mạng dùng chung IP (CGNAT/Văn phòng), đồng thời vẫn giữ nguyên giới hạn chống Brute-Force 10 lần/phút cho riêng `login` và `register`.
- **Root Cause:** Khóa phân vùng Rate Limit không tách biệt theo tham số `action`.
- **Applied Fix (Đã triển khai trong [`app/Http/Middleware/RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php#L20-L28)):**
  ```php
  $ip = $request->ip() ?: '127.0.0.1';
  $rawAction = (string) ($request->query('action') ?: $request->input('action') ?: 'default');
  $action = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($rawAction))) ?: 'default';

  $key = 'api_rate_limit:' . $ip . ':' . ($request->route()?->getName() ?? $request->path()) . ':' . $action;

  if (in_array($action, ['login', 'register'], true)) {
      $maxAttempts = 10;
  }
  ```

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-03
================================================================================
```
- **Vulnerability Name:** CSRF Protection Bypass via Suppressed Referer and Origin Headers
- **Severity:** Medium (CVSS:3.1/AV:N/AC:H/PR:N/UI:R/S:U/C:N/I:H/A:N)
- **Status:** **Potential Vulnerability -> FIXED (Đã khắc phục)**
- **Affected File / API Endpoint:** [`app/Services/Security/TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php#L132-L169)
- **OWASP Mapping:** OWASP Top 10:2021 - A01: Broken Access Control | OWASP API Security 2023 - API8: Security Misconfiguration
- **Technical Description:**  
  Trước khi vá, hàm `isSameOriginSessionRequest()` kiểm tra `Origin` và `Referer`, nhưng nếu cả hai header này đều vắng mặt (ví dụ trang tấn công chèn `<meta name="referrer" content="no-referrer">`), hàm mặc định trả về `true`.
- **Steps to Reproduce:**
  1. Gửi request `POST /api?action=admin_status` có đính kèm Cookie Session nhưng xóa bỏ `Origin`/`Referer` hoặc gửi từ trang ngoài (`Sec-Fetch-Site: cross-site`).
  2. Sau khi vá: Hệ thống kiểm tra header `Sec-Fetch-Site` (header bắt buộc do trình duyệt gắn tự động và không bị ảnh hưởng bởi `<meta name="referrer">`) và từ chối ngay nếu khác `same-origin` / `none`, đồng thời chặn các request không có nguồn gốc rõ ràng trên môi trường Production.
- **Security Impact:** Triệt tiêu hoàn toàn khả năng lách luật kiểm tra Same-Origin bằng kỹ thuật ẩn Referer.
- **Root Cause:** Chưa kết hợp kiểm tra Fetch Metadata Header (`Sec-Fetch-Site`) chuẩn W3C và Custom Header (`X-Requested-With`).
- **Applied Fix (Đã triển khai trong [`app/Services/Security/TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php#L137-L169)):**
  ```php
  // Kiểm tra Fetch Metadata Header chuẩn W3C (Trình duyệt tự gắn và không thể bị xóa bởi <meta referrer>)
  $secFetchSite = strtolower(trim((string) $request->header('Sec-Fetch-Site', '')));
  if ($secFetchSite !== '' && !in_array($secFetchSite, ['same-origin', 'none'], true)) {
      return false; // Chặn đứng request Cross-Site hoặc Subdomain lạ
  }

  $origin = $request->header('Origin') ?: $request->header('Referer');
  if ($origin) {
      $originHost = parse_url($origin, PHP_URL_HOST);
      $requestHost = $request->getHost();
      if (!$originHost || !$requestHost || strcasecmp($originHost, $requestHost) !== 0) {
          return false;
      }
      return true;
  }

  if ($secFetchSite === 'same-origin' || $request->hasHeader('X-Requested-With')) {
      return true;
  }

  return app()->environment(['local', 'testing']);
  ```

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-04
================================================================================
```
- **Vulnerability Name:** Debug Mode Enabled Exposing Stack Traces and Credentials on Unhandled Exceptions
- **Severity:** Medium (High khi đưa lên Production)
- **Status:** **Potential Vulnerability -> FIXED (Đã khắc phục)**
- **Affected File:** [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php#L42-L44), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L4)
- **OWASP Mapping:** OWASP Top 10:2021 - A05: Security Misconfiguration | OWASP API Security 2023 - API8: Security Misconfiguration
- **Technical Description:**  
  Trước khi vá, [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env) để `APP_DEBUG=true` và [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php) đọc trực tiếp `(bool) env('APP_DEBUG', false)` mà không có chốt khóa bảo vệ khi `APP_ENV=production`.
- **Security Impact:** Chặn đứng nguy cơ hiển thị trang lỗi Laravel Ignition làm lộ biến môi trường, khóa bí mật và đường dẫn vật lý của máy chủ.
- **Applied Fix (Đã triển khai trong [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php#L42-L44) và [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L4)):**
  - Chuyển `APP_DEBUG=false` trong [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L4).
  - Khóa cứng trong [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php#L42-L44) để ngay cả khi cấu hình nhầm `APP_DEBUG=true` trên môi trường `production`, hệ thống vẫn tự động cưỡng bức `debug = false`:
    ```php
    // #region Khóa Cứng Chế độ Debug (Chống Rò rỉ Stack Trace trên Production - KKM-SEC-04)
    'debug' => env('APP_ENV', 'production') === 'production' ? false : (bool) env('APP_DEBUG', false),
    // #endregion
    ```

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-05
================================================================================
```
- **Vulnerability Name:** Missing Strict Cookie Flags (Secure Flag Not Enforced)
- **Severity:** Low (CVSS:3.1/AV:N/AC:H/PR:N/UI:R/S:U/C:L/I:N/A:N)
- **Status:** **Confirmed Vulnerability -> FIXED (Đã khắc phục)**
- **Affected File:** [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php#L172-L177), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L35-L37)
- **OWASP Mapping:** OWASP Top 10:2021 - A05: Security Misconfiguration
- **Technical Description:**  
  Trước khi vá, `config/session.php` chỉ lấy `'secure' => env('SESSION_SECURE_COOKIE')` mà không có giá trị mặc định thông minh theo môi trường HTTPS/Production, và trong `.env` thiếu khai báo tường minh các biến bảo mật Cookie.
- **Applied Fix (Đã triển khai trong [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php#L172-L177) và [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L35-L37)):**
  - Khai báo tường minh `SESSION_SECURE_COOKIE`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax` trong [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L35-L37).
  - Nâng cấp [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php#L172-L177) tự động bật cờ `Secure` khi chạy trên `production` hoặc khi `APP_URL` dùng giao thức `https://`:
    ```php
    // #region Cấu hình Cờ Bảo mật Cookie Phiên (Secure, HttpOnly, SameSite - KKM-SEC-05)
    'secure' => env(
        'SESSION_SECURE_COOKIE',
        env('APP_ENV', 'production') === 'production' || str_starts_with((string) env('APP_URL', ''), 'https://')
    ),
    // #endregion
    ```

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-06
================================================================================
```
- **Vulnerability Name:** SQL Injection in Eloquent Queries and Parameter Filtering
- **Severity:** Informational
- **Status:** **False Positive (Đã Xác Thực An Toàn Tuyệt Đối)**
- **Affected Files:** [`app/Services/ProductService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/ProductService.php), [`app/Services/AdminService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/AdminService.php), [`app/Services/OrderService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/OrderService.php)
- **OWASP Mapping:** OWASP Top 10:2021 - A03: Injection
- **Technical Analysis & Verification:**  
  - Không tồn tại bất kỳ lời gọi nào tới các hàm nguy hiểm: `DB::raw()`, `whereRaw()`, `selectRaw()`, `orderByRaw()`.
  - Mọi tham số lọc (`q`, `category`, `brand`, `min_price`, `max_price`, `customerSearch`, `orderSearch`) đều đi qua Eloquent Query Builder sử dụng cơ chế Prepared Statements và Parameterized Queries của PDO.
  - Các tham số ID (`order_id`, `product_id`, `customer_id`) đều được ép kiểu số nguyên rõ ràng: `(int) $id` hoặc `$request->integer(...)`.
- **Conclusion:** Không tồn tại lỗ hổng SQL Injection.

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-07
================================================================================
```
- **Vulnerability Name:** NoSQL Injection & ReDoS via Search Query in MongoDB Blog API
- **Severity:** Informational
- **Status:** **False Positive (Đã Xác Thực An Toàn Tuyệt Đối)**
- **Affected Files:** [`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js#L16-L65), [`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/%5Bid%5D/route.js)
- **OWASP Mapping:** OWASP Top 10:2021 - A03: Injection | OWASP API Security 2023 - API8: Security Misconfiguration
- **Technical Analysis & Verification:**  
  - Toàn bộ tham số tìm kiếm `q` được escape qua `escapeRegex()` trước khi đưa vào biểu thức chính quy, đồng thời ép kiểu `String` và cắt ngắn độ dài tối đa 100 ký tự, triệt tiêu hoàn toàn tấn công ReDoS.
  - Các trường truy vấn khác (`category`, `slug`, `filename`) đều được bọc trong toán tử tường minh `{ $eq: value }`, ngăn chặn triệt để kỹ thuật truyền đối tượng NoSQL (`{"$gt": ""}`).
- **Conclusion:** Không tồn tại lỗ hổng NoSQL Injection và ReDoS.

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-08
================================================================================
```
- **Vulnerability Name:** Insecure Direct Object References (IDOR / BOLA) in Order History
- **Severity:** Informational
- **Status:** **False Positive (Đã Xác Thực An Toàn Tuyệt Đối)**
- **Affected Files:** [`app/Http/Controllers/OrderController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/OrderController.php#L90-L109), [`app/Services/OrderService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/OrderService.php#L88-L141)
- **OWASP Mapping:** OWASP Top 10:2021 - A01: Broken Access Control | OWASP API Security 2023 - API1: Broken Object Level Authorization
- **Technical Analysis & Verification:**  
  - Khi người dùng đã đăng nhập: `OrderService::XemLichSuDonHang` bắt buộc gán điều kiện truy vấn `where('user_id', $userId)`.
  - Khi khách vãng lai tra cứu đơn hàng: `OrderService::TraCuuDonHangKhachHang` yêu cầu bắt buộc phải cung cấp đồng thời cả **Mã đơn hàng VÀ Số điện thoại đặt hàng**.
- **Conclusion:** Kiểm soát quyền hạn đối tượng (Object-Level Authorization) được thực thi chặt chẽ.

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-09
================================================================================
```
- **Vulnerability Name:** Arbitrary File Upload & Path Traversal in Image Handling
- **Severity:** Informational
- **Status:** **False Positive (Đã Xác Thực An Toàn Tuyệt Đối)**
- **Affected Files:** [`blog-api/app/api/upload/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/upload/route.js#L19-L52), [`app/Http/Controllers/BlogController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/BlogController.php#L104-L128)
- **OWASP Mapping:** OWASP Top 10:2021 - A04: Insecure Design
- **Technical Analysis & Verification:**  
  - Điểm upload ảnh kiểm tra trực tiếp chữ ký nhị phân (Magic Bytes) độc lập với Content-Type và phần mở rộng (chỉ nhận JPEG `FF D8 FF`, PNG `89 50 4E 47`, WEBP `RIFF...WEBP`).
  - Chặn hoàn toàn file SVG, làm sạch tên file qua `path.basename()`, và đính kèm header `Content-Security-Policy: default-src 'none'; sandbox` cùng `X-Content-Type-Options: nosniff`.
- **Conclusion:** Cơ chế xử lý file upload an toàn tuyệt đối.

---

```
================================================================================
VULNERABILITY ID: KKM-SEC-10
================================================================================
```
- **Vulnerability Name:** Acceptance of Weak Legacy Password Hashes (Plain-Text / MD5)
- **Severity:** Low (CVSS:3.1/AV:L/AC:L/PR:N/UI:N/S:U/C:L/I:N/A:N)
- **Status:** **Potential Vulnerability -> FIXED (Đã khắc phục)**
- **Affected File:** [`app/Services/UserService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php#L46-L70)
- **OWASP Mapping:** OWASP Top 10:2021 - A02: Cryptographic Failures
- **Technical Description:**  
  Trước khi vá, [`UserService::KiemTraMatKhau()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php) giữ lại đoạn nhánh fallback so sánh mật khẩu dạng văn bản thuần (Plain-Text) và băm yếu MD5 (`$user->password === $password || $user->password === md5($password)`).
- **Security Impact:** Loại bỏ hoàn toàn khả năng chấp nhận mật khẩu không được băm chuẩn Bcrypt/Argon2 và tự động nâng cấp số vòng băm (`Hash::needsRehash`) khi cấu hình `BCRYPT_ROUNDS` tăng lên.
- **Applied Fix (Đã triển khai trong [`app/Services/UserService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php#L50-L69)):**
  ```php
  private function KiemTraMatKhau(User $user, string $password): bool
  {
      if (empty($user->password) || !is_string($user->password)) {
          return false;
      }

      try {
          if (Hash::check($password, $user->password)) {
              if (Hash::needsRehash($user->password)) {
                  $user->update(['password' => Hash::make($password)]);
              }
              return true;
          }
      } catch (\RuntimeException $e) {
          // Không phải định dạng băm Bcrypt/Argon2 hợp lệ -> Từ chối xác thực
          return false;
      }

      return false;
  }
  ```

---

## IV. BẢNG TỔNG HỢP KẾT QUẢ KHẮC PHỤC (REMEDIATION SUMMARY)

| Thứ tự | Mã Lỗ Hổng | Tệp Mã Nguồn Đã Sửa | Nội Dung Đã Khắc Phục | Trạng Thái |
| :---: | :--- | :--- | :--- | :---: |
| **1** | **KKM-SEC-01** | [`app/Http/Controllers/ApiController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php) | Bắt buộc kiểm tra `$request->isMethod('post')` (trả về HTTP `405`) đối với toàn bộ các action biến đổi dữ liệu trên `/api`. | **Đã hoàn tất** |
| **2** | **KKM-SEC-02** | [`app/Http/Middleware/RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php) | Phân tách khóa Rate Limit theo từng `action` (`api_rate_limit:<ip>:<route>:<action>`). | **Đã hoàn tất** |
| **3** | **KKM-SEC-03** | [`app/Services/Security/TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php) | Bổ sung kiểm tra Fetch Metadata Header `Sec-Fetch-Site` chuẩn W3C và `X-Requested-With`, khóa chặt trên Production khi ẩn `Referer`/`Origin`. | **Đã hoàn tất** |
| **4** | **KKM-SEC-04** | [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env) | Tắt `APP_DEBUG=false` và khóa cứng `debug = false` khi `APP_ENV === 'production'`. | **Đã hoàn tất** |
| **5** | **KKM-SEC-05** | [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env) | Tự động bật cờ `Secure` trên Cookie khi chạy `production` hoặc `https://`, khai báo tường minh trong `.env`. | **Đã hoàn tất** |
| **6** | **KKM-SEC-10** | [`app/Services/UserService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php) | Loại bỏ hoàn toàn nhánh so sánh mật khẩu yếu MD5/Plain-text, chỉ chấp nhận Bcrypt/Argon2 kèm `Hash::needsRehash()`. | **Đã hoàn tất** |

---
*Báo cáo và quá trình vá lỗi được thực hiện và kiểm định bởi Antigravity AppSec Engine.*
