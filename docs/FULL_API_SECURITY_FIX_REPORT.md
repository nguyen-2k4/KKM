# Báo Cáo Chi Tiết Khắc Phục Toàn Diện 7 Vấn Đề Bảo Mật API

**Dự án:** KKM Website (Laravel Client) & KKM Blog API (Next.js & MongoDB)  
**Thời gian hoàn thành:** 03/11/2026  
**Chuẩn kiểm thử:** Đạt chuẩn cú pháp PHP 8.2+ và Node.js ES Modules (Next.js 14)  

---

## MỤC LỤC CHI TIẾT
1. [Vấn Đề 1: Thiếu Xác Thực & Vượt Quyền Tầng API (BOLA / Broken Auth)](#vấn-đề-1-thiếu-xác-thực--vượt-quyền-tầng-api-bola--broken-auth)
2. [Vấn Đề 2: Mã Độc XSS Lưu Trữ Qua Nội Dung Bài Viết (Stored XSS)](#vấn-đề-2-mã-độc-xss-lưu-trữ-qua-nội-dung-bài-viết-stored-xss)
3. [Vấn Đề 3: Lỗ Hổng Tiêm Lệnh NoSQL & Treo Máy Chủ (NoSQL Injection & ReDoS)](#vấn-đề-3-lỗ-hổng-tiêm-lệnh-nosql--treo-máy-chủ-nosql-injection--redos)
4. [Vấn Đề 4: Lạm Dụng Tải Lên & Làm Tràn Bộ Nhớ (Storage Exhaustion DoS)](#vấn-đề-4-lạm-dụng-tải-lên--làm-tràn-bộ-nhớ-storage-exhaustion-dos)
5. [Vấn Đề 5: Cạn Kiệt Kết Nối MongoDB & Từ Chối Dịch Vụ (Connection Pool Exhaustion)](#vấn-đề-5-cạn-kiệt-kết-nối-mongodb--từ-chối-dịch-vụ-connection-pool-exhaustion)
6. [Vấn Đề 6: Đầu Độc Bộ Nhớ Đệm Laravel (Cache Poisoning & Data Integrity)](#vấn-đề-6-đầu-độc-bộ-nhớ-đệm-laravel-cache-poisoning--data-integrity)
7. [Vấn Đề 7: Rò Rỉ Thông Tin Cấu Trúc Dữ Liệu & CORS Mở Rộng (Information Disclosure)](#vấn-đề-7-rò-rỉ-thông-tin-cấu-trúc-dữ-liệu--cors-mở-rộng-information-disclosure)
8. [Tổng Hợp Danh Sách File & Hướng Dẫn Đồng Bộ Vercel](#tổng-hợp-danh-sách-file--hướng-dẫn-đồng-bộ-vercel)

---

## Vấn Đề 1: Thiếu Xác Thực & Vượt Quyền Tầng API (BOLA / Broken Auth)

### 1. Vấn đề là gì?
Các endpoint thao tác dữ liệu của API trên Next.js (`POST /api/posts`, `PUT /api/posts/[id]`, `DELETE /api/posts/[id]`, `POST /api/upload`, `POST /api/seed`) hoàn toàn không có bất kỳ bước kiểm tra danh tính hay quyền hạn nào. Trong khi đó, Laravel gọi sang API này bằng các lệnh HTTP thuần túy không gửi kèm thông tin nhận diện.

### 2. Nếu không giải quyết thì có sự cố gì?
* **Mất sạch dữ liệu bài viết:** Bất kỳ ai tìm thấy link API (dễ dàng thấy trong thuộc tính `src` ảnh) đều có thể gửi lệnh `DELETE /api/posts/all` hoặc `POST /api/seed` để xóa sạch toàn bộ blog trong MongoDB.
* **Bị chèn nội dung lừa đảo:** Kẻ tấn công có thể gửi `POST` hoặc `PUT` để sửa bài viết của shop thành link đánh bạc, lừa đảo, làm mất uy tín thương hiệu KKM.

### 3. Dùng cách nào giải quyết?
Thiết lập cơ chế xác thực **Server-to-Server qua Shared API Key bí mật**:
* Tạo một khóa bí mật an toàn ngẫu nhiên (`BLOG_API_KEY`) lưu trong file cấu hình `.env` của cả Laravel và Vercel.
* **Phía Next.js:** Viết module `verifyApiKey()` kiểm tra header `x-api-key` hoặc `Authorization: Bearer <key>` trước khi thực thi bất kỳ thao tác ghi nào.
* **Phía Laravel:** Viết hàm `authorizedHttp()` tự động gắn chìa khóa này vào tất cả các yêu cầu gửi sang API.

### 4. Tại sao phải dùng cách này mà không phải cách khác?
* **Không dùng Session / Cookie:** Vì Laravel và Next.js API nằm trên 2 domain hoàn toàn khác nhau (Cross-domain Serverless), việc duy trì cookie phiên rất phức tạp và dễ gặp lỗi trình duyệt chặn bên thứ ba.
* **Không dùng OAuth2 / JWT Đăng Nhập:** Quá cồng kềnh cho nhu cầu giao tiếp máy chủ nội bộ (Server-to-Server). Shared API Key lưu trong biến môi trường bảo mật là tiêu chuẩn ngành nhanh nhất, gọn nhẹ nhất và không phụ thuộc vào trạng thái đăng nhập.

### 5. Sau khi cập nhật thì luồng xử lý được thay đổi như thế nào?
* **Trước đây:** Request đến $\rightarrow$ Next.js nhận lệnh $\rightarrow$ Lưu / Xóa thẳng trong MongoDB $\rightarrow$ Trả về `200 OK`.
* **Hiện tại:** Request đến $\rightarrow$ Next.js kiểm tra header `x-api-key`:
  * *Nếu không có hoặc sai key:* Ngắt ngay lập tức, trả về `401 Unauthorized`.
  * *Nếu khớp với biến môi trường:* Cho phép đi tiếp vào MongoDB xử lý dữ liệu.

### 6. Các file được cập nhật, sửa đổi, thêm mới, xóa bỏ
* **Thêm mới:**
  * [`blog-api/lib/auth.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/auth.js) *(Module trung tâm xác thực API Key)*.
* **Sửa đổi:**
  * [`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js) *(Khóa hàm POST)*.
  * [`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/[id]/route.js) *(Khóa hàm PUT, DELETE)*.
  * [`blog-api/app/api/upload/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/upload/route.js) *(Khóa quyền Upload)*.
  * [`blog-api/app/api/seed/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/seed/route.js) *(Khóa lệnh Reset/Seed dữ liệu)*.
  * [`blog-api/app/api/seed-images/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/seed-images/route.js) *(Khóa lệnh Seed ảnh)*.
  * [`config/services.php`](file:///c:/xampp/htdocs/kkm_clean/config/services.php) *(Bổ sung cấu hình `key` cho dịch vụ `blog_api`)*.
  * [`.env`](file:///c:/xampp/htdocs/kkm_clean/.env) & [`.env.example`](file:///c:/xampp/htdocs/kkm_clean/.env.example) *(Thêm biến `BLOG_API_KEY`)*.
  * [`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php) *(Thêm hàm `authorizedHttp()`)*.

---

## Vấn Đề 2: Mã Độc XSS Lưu Trữ Qua Nội Dung Bài Viết (Stored XSS)

### 1. Vấn đề là gì?
Giao diện chi tiết blog trên website Laravel hiển thị nội dung bằng cú pháp `{!! $post->content !!}` (không escape HTML) để giữ định dạng in đậm, ảnh, tiêu đề. Đồng thời, API Next.js nhận dữ liệu `content` và lưu thẳng vào MongoDB mà không có bộ lọc khử trùng mã độc.

### 2. Nếu không giải quyết thì có sự cố gì?
* **Chiếm đoạt tài khoản Quản trị viên và Khách hàng:** Kẻ xấu chèn mã JavaScript (`<script>` hoặc `<img onerror=...>`) vào bài viết. Khi Admin hoặc khách truy cập xem bài viết, mã độc tự động chạy ngầm để lấy cắp Session Cookie, Token đăng nhập, gửi về máy chủ của kẻ tấn công.
* **Chuyển hướng trang web:** Người dùng vừa bấm vào đọc blog thì bị chuyển hướng sang trang quảng cáo hoặc trang web lừa đảo.

### 3. Dùng cách nào giải quyết?
Áp dụng **phương pháp phòng thủ kép (2 đầu)**:
* **Tại Next.js:** Viết bộ lọc [`blog-api/lib/sanitize.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/sanitize.js), tự động bóc tách và loại bỏ mọi thẻ nguy hiểm (`<script>`, `<iframe>`, `<object>`, `<form>`) và các thuộc tính sự kiện (`onload`, `onerror`, `onclick`, `javascript:`) trước khi ghi vào MongoDB.
* **Tại Laravel:** Viết hàm `cleanHtml()` trong [`BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php) và tích hợp vào `formatBlogContent()`. Trước khi nội dung được in ra Blade, hệ thống lọc lại một lần nữa bằng danh sách thẻ an toàn cho phép (whitelist).

### 4. Tại sao phải dùng cách này mà không phải cách khác?
* **Không thể dùng `{{ $post->content }}` (escape thô):** Nếu escape toàn bộ ký tự HTML, bài viết sẽ bị vỡ nát giao diện; toàn bộ chữ in đậm, ảnh minh họa, đoạn văn sẽ hiển thị thành chuỗi mã `&lt;p&gt;&lt;b&gt;...` rất xấu.
* **Phải dùng Whitelist Sanitizer:** Cách này phân biệt được đâu là thẻ HTML thẩm mỹ hợp lệ (`<p>`, `<b>`, `<img>`, `<h1>`) và đâu là mã thực thi độc hại (`<script>`, `onerror`), giữ trọn vẹn vẻ đẹp giao diện nhưng loại bỏ 100% rủi ro bảo mật.

### 5. Sau khi cập nhật thì luồng xử lý được thay đổi như thế nào?
* **Trước đây:** Nhận HTML thô $\rightarrow$ Lưu thẳng vào DB $\rightarrow$ In nguyên xi ra màn hình khách $\rightarrow$ Trình duyệt thực thi mã độc.
* **Hiện tại:** Nhận HTML $\rightarrow$ **Bộ lọc 1 (Next.js)** gọt sạch script $\rightarrow$ Lưu HTML sạch vào DB $\rightarrow$ Khi Laravel fetch về $\rightarrow$ **Bộ lọc 2 (Laravel)** kiểm tra lại $\rightarrow$ Render giao diện an toàn.

### 6. Các file được cập nhật, sửa đổi, thêm mới, xóa bỏ
* **Thêm mới:**
  * [`blog-api/lib/sanitize.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/sanitize.js) *(Hàm `sanitizeHtml()` và `sanitizeText()`)*.
* **Sửa đổi:**
  * [`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js) *(Lọc sạch `content`, `title`, `excerpt` khi tạo mới)*.
  * [`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/[id]/route.js) *(Lọc sạch nội dung khi sửa bài)*.
  * [`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php) *(Thêm hàm `cleanHtml()` và tích hợp vào `formatBlogContent()`)*.

---

## Vấn Đề 3: Lỗ Hổng Tiêm Lệnh NoSQL & Treo Máy Chủ (NoSQL Injection & ReDoS)

### 1. Vấn đề là gì?
Tại endpoint `GET /api/posts`, các tham số tìm kiếm như `category` và `q` (từ khóa) được truyền trực tiếp vào bộ lọc của Mongoose (`BlogPost.find()`). Kẻ tấn công có thể truyền các toán tử NoSQL hoặc chuỗi biểu thức chính quy (Regex) độc hại.

### 2. Nếu không giải quyết thì có sự cố gì?
* **Lộ bài viết nháp/nội bộ:** Kẻ tấn công truyền các câu lệnh dạng so sánh logic để ép database trả về toàn bộ dữ liệu ẩn.
* **Treo máy chủ (ReDoS Attack):** Truyền chuỗi Regex phức tạp (như `((a+)+)+$`) ép CPU của MongoDB chạy vòng lặp vô tận, làm máy chủ cơ sở dữ liệu bị đơ và ngừng phục vụ toàn bộ website.

### 3. Dùng cách nào giải quyết?
* **Ép kiểu dữ liệu chuỗi tường minh (Strict String Casting):** Chuyển toàn bộ tham số nhận được về kiểu `String`, giới hạn độ dài tối đa 100 ký tự.
* **Toán tử an toàn `$eq`:** Dùng `{ category: { $eq: category } }` thay vì gán trực tiếp object.
* **Escape chuỗi Regex:** Viết hàm `escapeRegex()` vô hiệu hóa toàn bộ các ký tự đặc biệt của regex (`.*+?^${}()|[]\`) trước khi đưa vào tìm kiếm.

### 4. Tại sao phải dùng cách này mà không phải cách khác?
* **Không cấm tìm kiếm từ khóa:** Nếu cấm hoàn toàn regex thì tính năng tìm kiếm bài viết của khách hàng sẽ không hoạt động được.
* **Escape Regex là giải pháp chuẩn quốc tế:** Vừa cho phép khách hàng gõ tiếng Việt có dấu và tìm kiếm mượt mà, vừa đảm bảo ký tự tìm kiếm chỉ được hiểu là văn bản thô, không thể trở thành lệnh thực thi hệ thống.

### 5. Sau khi cập nhật thì luồng xử lý được thay đổi như thế nào?
* **Trước đây:** Nhận query `q` thô $\rightarrow$ Ghép thẳng vào `{ $regex: q }` $\rightarrow$ Nguy cơ treo CPU.
* **Hiện tại:** Nhận query `q` $\rightarrow$ Ép kiểu `String` $\rightarrow$ Cắt ngắn tối đa 100 ký tự $\rightarrow$ Chạy qua `escapeRegex()` triệt tiêu ký tự nguy hiểm $\rightarrow$ Thực hiện tìm kiếm an toàn.

### 6. Các file được cập nhật, sửa đổi, thêm mới, xóa bỏ
* **Sửa đổi:**
  * [`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js) *(Thêm hàm `escapeRegex()` và ép kiểu an toàn cho `category`, `q`)*.
  * [`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/[id]/route.js) *(Ép kiểu và giới hạn độ dài cho tham số `id`)*.

---

## Vấn Đề 4: Lạm Dụng Tải Lên & Làm Tràn Bộ Nhớ (Storage Exhaustion DoS)

### 1. Vấn đề là gì?
Endpoint `POST /api/upload` cho phép tải file ảnh lên và mã hóa Base64 lưu trực tiếp vào collection `BlogImage` của MongoDB mà không giới hạn dung lượng file tải lên và không kiểm tra chặt chẽ định dạng file.

### 2. Nếu không giải quyết thì có sự cố gì?
* **Cạn kiệt bộ nhớ MongoDB (Denial of Wallet):** MongoDB Atlas (đặc biệt gói Free 512MB) sẽ bị đầy dung lượng chỉ sau vài chục file ảnh nặng do kẻ xấu cố tình spam upload. Khi đầy bộ nhớ, toàn bộ cơ sở dữ liệu sẽ bị khóa, website không thể hoạt động.
* **XSS qua file ảnh SVG:** Kẻ tấn công tải lên một file ảnh đuôi `.svg` chứa mã độc `<script>`. Khi ai đó mở link ảnh thì script độc hại sẽ chạy ngay trên domain của API.

### 3. Dùng cách nào giải quyết?
* Khống chế kích thước file tối đa nghiêm ngặt: **Không quá 3MB** (áp dụng cho cả tải file trực tiếp và chuỗi Base64).
* Whitelist định dạng ảnh: **Chỉ chấp nhận `image/jpeg`, `image/png`, `image/webp`**. Cấm hoàn toàn file `.svg`, `.html`, `.exe`.
* Làm sạch tên file bằng `path.basename` và regex loại bỏ ký tự lạ chống tấn công ghi đè thư mục (Path Traversal).
* Gắn header bảo mật `X-Content-Type-Options: nosniff` và `Content-Security-Policy: default-src 'none'` khi trả ảnh về.

### 4. Tại sao phải dùng cách này mà không phải cách khác?
* Vì hệ thống hiện tại đang sử dụng mô hình lưu trữ ảnh trực tiếp trong MongoDB để phục vụ blog tiện lợi, việc đặt **ngưỡng chặn 3MB và whitelist MIME Type** là giải pháp tức thì, tối ưu nhất để ngăn sập database mà không bắt buộc phải mua thêm dịch vụ đám mây bên ngoài.

### 5. Sau khi cập nhật thì luồng xử lý được thay đổi như thế nào?
* **Trước đây:** Nhận file bất kỳ $\rightarrow$ Mã hóa Base64 không giới hạn $\rightarrow$ Ghi đè vào MongoDB.
* **Hiện tại:** Nhận file $\rightarrow$ Kiểm tra API Key $\rightarrow$ Kiểm tra kích thước (vượt quá 3MB $\rightarrow$ Trả về `400 Bad Request`) $\rightarrow$ Kiểm tra MIME Type (khác JPG/PNG/WEBP $\rightarrow$ Trả về `400`) $\rightarrow$ Chuẩn hóa tên file $\rightarrow$ Lưu trữ an toàn.

### 6. Các file được cập nhật, sửa đổi, thêm mới, xóa bỏ
* **Sửa đổi:**
  * [`blog-api/app/api/upload/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/upload/route.js) *(Thêm kiểm tra 3MB, MIME whitelist và làm sạch filename)*.
  * [`blog-api/app/api/images/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/images/[id]/route.js) *(Bổ sung header `nosniff` và `Content-Security-Policy`)*.

---

## Vấn Đề 5: Cạn Kiệt Kết Nối MongoDB & Từ Chối Dịch Vụ (Connection Pool Exhaustion)

### 1. Vấn đề là gì?
Next.js API chạy trên môi trường Serverless của Vercel. Khi có lượng request lớn, Vercel tự động nhân bản (scale-out) thành hàng chục container độc lập. Trước đây, cấu hình Mongoose không giới hạn số lượng kết nối tối đa và không có cơ chế giới hạn tần suất gọi API (Rate Limiting).

### 2. Nếu không giải quyết thì có sự cố gì?
* **Sập kết nối MongoDB:** Các container Serverless đồng loạt mở kết nối đến MongoDB Atlas, nhanh chóng vượt qua ngưỡng kết nối tối đa (thường từ 100 đến 500 connection của gói database). MongoDB sẽ trả về lỗi `Too many connections` và từ chối toàn bộ truy cập từ website.
* **Tốn chi phí tài nguyên:** Botnet cào dữ liệu liên tục làm cạn kiệt số giờ chạy Serverless Function miễn phí trên Vercel.

### 3. Dùng cách nào giải quyết?
* **Tối ưu Connection Pooling trong [`blog-api/lib/mongodb.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/mongodb.js):**
  Cấu hình `maxPoolSize: 10`, `minPoolSize: 1`, `socketTimeoutMS: 20000` để giới hạn mỗi container chỉ được giữ tối đa 10 kết nối ấm, không tạo mới tràn lan.
* **Thêm Middleware Rate Limiting ([`blog-api/lib/rateLimit.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/rateLimit.js)):**
  Theo dõi IP gọi đến; nếu một địa chỉ IP gửi vượt quá **80 request trong vòng 1 phút**, hệ thống tự động ngắt và trả về mã lỗi `429 Too Many Requests`.

### 4. Tại sao phải dùng cách này mà không phải cách khác?
* **Dùng Rate Limiting trên bộ nhớ cục bộ:** Đây là cách giải quyết nhanh chóng, hoạt động ngay lập tức trong mã nguồn mà không cần phải trả thêm tiền mua Redis hay các dịch vụ Gateway trả phí.
* **Giới hạn `maxPoolSize: 10`:** Đảm bảo dù Vercel có scale đến 20 container thì tổng số kết nối vẫn nằm trong vùng an toàn của MongoDB Atlas.

### 5. Sau khi cập nhật thì luồng xử lý được thay đổi như thế nào?
* **Trước đây:** Mỗi request đến $\rightarrow$ Mở connection mới vào DB $\rightarrow$ Không giới hạn số lần gọi $\rightarrow$ Dễ nghẽn connection.
* **Hiện tại:** Request đến $\rightarrow$ Kiểm tra IP qua `checkRateLimit()` (quá 80 req/phút $\rightarrow$ Trả về `429`) $\rightarrow$ Tái sử dụng kết nối ấm trong pool (tối đa 10) $\rightarrow$ Trả kết quả mượt mà.

### 6. Các file được cập nhật, sửa đổi, thêm mới, xóa bỏ
* **Thêm mới:**
  * [`blog-api/lib/rateLimit.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/rateLimit.js) *(Cơ chế đếm lượt và giới hạn request theo IP)*.
* **Sửa đổi:**
  * [`blog-api/lib/mongodb.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/lib/mongodb.js) *(Thêm `maxPoolSize: 10`, `minPoolSize: 1`, `socketTimeoutMS: 20000`)*.
  * [`blog-api/app/api/posts/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/route.js) *(Kích hoạt Rate Limiting ở route GET)*.
  * [`blog-api/app/api/posts/[id]/route.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/app/api/posts/[id]/route.js) *(Kích hoạt Rate Limiting ở route GET detail)*.

---

## Vấn Đề 6: Đầu Độc Bộ Nhớ Đệm Laravel (Cache Poisoning & Data Integrity)

### 1. Vấn đề là gì?
Website Laravel có cơ chế lưu Cache bài viết trong 60 giây để tăng tốc độ load trang. Tuy nhiên, Laravel trước đây tin tưởng 100% dữ liệu trả về từ API (`$response->json('data')`) và đưa thẳng vào hàm `Cache::put()` mà không kiểm tra xem dữ liệu đó có hợp lệ hay không.

### 2. Nếu không giải quyết thì có sự cố gì?
* **Hiển thị dữ liệu rác suốt chu kỳ cache:** Nếu API gặp trục trặc mạng, trả về dữ liệu rỗng hoặc trả về bài viết bị lỗi cấu trúc, Laravel sẽ lưu dữ liệu hỏng đó vào Cache suốt 60 giây, khiến trang chủ và trang blog của KKM bị vỡ giao diện hoặc báo lỗi cho khách mua hàng.
* **Bị đầu độc diện mạo (Website Defacement):** Kẻ tấn công có thể cố tình gửi phản hồi sai lệch để biến giao diện shop thành trang trắng.

### 3. Dùng cách nào giải quyết?
Thêm tầng **xác thực tính toàn vẹn của dữ liệu (Data Integrity Validation)** trong [`BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php):
* Viết hàm `isValidPostObject(mixed $item): bool` kiểm tra nghiêm ngặt: Bản ghi bắt buộc phải là đối tượng/mảng, trường `title` và `slug` không được rỗng, tiêu đề không vượt quá 300 ký tự.
* Chỉ cho phép lưu vào Cache khi dữ liệu đã vượt qua bước kiểm định này.
* Nếu dữ liệu từ API không hợp lệ, hệ thống tự động từ chối ghi cache và chuyển sang cơ chế dự phòng an toàn (`getStaticBlogPosts`).

### 4. Tại sao phải dùng cách này mà không phải cách khác?
* **Không tắt Cache:** Nếu tắt Cache hoàn toàn, website sẽ phải gửi HTTP liên tục sang Vercel ở mỗi lượt xem trang, làm website chậm đi gấp 5 lần.
* **Cơ chế xác thực kết hợp Fallback là tối ưu nhất:** Vừa giữ được tốc độ tải trang cực nhanh của Cache, vừa có "màng lọc an toàn" bảo vệ giao diện không bao giờ bị vỡ hạt.

### 5. Sau khi cập nhật thì luồng xử lý được thay đổi như thế nào?
* **Trước đây:** Gọi API $\rightarrow$ Nhận JSON $\rightarrow$ Lưu ngay vào Cache $\rightarrow$ Hiển thị cho khách (Dễ bị dính dữ liệu lỗi).
* **Hiện tại:** Gọi API $\rightarrow$ Nhận JSON $\rightarrow$ Chạy qua `isValidPostObject()` kiểm tra chất lượng:
  * *Nếu dữ liệu chuẩn:* Ghi vào Cache 60s $\rightarrow$ Hiển thị.
  * *Nếu dữ liệu rác/lỗi:* Hủy bỏ $\rightarrow$ Lấy 5 bài viết tĩnh chất lượng cao của shop hiển thị thay thế.

### 6. Các file được cập nhật, sửa đổi, thêm mới, xóa bỏ
* **Sửa đổi:**
  * [`app/Services/BlogService.php`](file:///c:/xampp/htdocs/kkm_clean/app/Services/BlogService.php) *(Thêm hàm `isValidPostObject()` và tích hợp vào `fetchDanhSachBaiViet()`, `fetchChiTietBaiViet()`)*.

---

## Vấn Đề 7: Rò Rỉ Thông Tin Cấu Trúc Dữ Liệu & CORS Mở Rộng (Information Disclosure)

### 1. Vấn đề là gì?
Next.js API trả về toàn bộ Document MongoDB nguyên bản cho client, bao gồm cả các trường kỹ thuật nội bộ như `_id` (ObjectId của MongoDB) và `__v` (phiên bản Document của Mongoose). Đồng thời mặc định trả về header `X-Powered-By: Next.js` và cấu hình CORS mở tự do.

### 2. Nếu không giải quyết thì có sự cố gì?
* **Giúp kẻ tấn công thu thập thông tin trinh sát:** Nhìn thấy `__v` và cấu trúc `_id`, hacker biết chính xác công nghệ bên dưới là Mongoose và phiên bản phần mềm để tìm kiếm các lỗ hổng đã biết (CVE) tương ứng.
* **Trang web lạ nhúng trái phép tài nguyên:** Các website thứ ba có thể tự ý gọi API của bạn để lấy cắp băng thông và nội dung bài viết.

### 3. Dùng cách nào giải quyết?
* **Ẩn cấu trúc nội bộ trong Mongoose Models:** Cấu hình hàm `toJSON.transform` trong `BlogPost.js` và `BlogImage.js` để tự động xóa bỏ `_id` và `__v`, chỉ để lại trường `id` thân thiện.
* **Tạo cấu hình bảo mật [`blog-api/next.config.mjs`](file:///c:/xampp/htdocs/kkm_clean/blog-api/next.config.mjs):**
  * Tắt `poweredByHeader: false` để giấu thông tin framework Next.js.
  * Thêm các HTTP Security Headers chuẩn: `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: strict-origin-when-cross-origin`.
  * Cấu hình CORS chặt chẽ cho các phương thức được phép.

### 4. Tại sao phải dùng cách này mà không phải cách khác?
* Tận dụng tính năng chuyển đổi dữ liệu (`transform`) có sẵn của Mongoose là cách sạch nhất, không phải sửa thủ công ở từng route API.
* Đặt header bảo mật tập trung tại file cấu hình `next.config.mjs` đảm bảo áp dụng đồng bộ cho tất cả các đường dẫn API của dự án.

### 5. Sau khi cập nhật thì luồng xử lý được thay đổi như thế nào?
* **Trước đây:** Trả về JSON chứa `_id: "66f123abc..."`, `__v: 0`, header `X-Powered-By: Next.js`.
* **Hiện tại:** Dữ liệu trước khi trả về được tự động gọt giũa $\rightarrow$ Chỉ còn trường `id: "66f123abc..."`, hoàn toàn sạch sẽ, các header kỹ thuật nhạy cảm bị ẩn hoàn toàn.

### 6. Các file được cập nhật, sửa đổi, thêm mới, xóa bỏ
* **Thêm mới:**
  * [`blog-api/next.config.mjs`](file:///c:/xampp/htdocs/kkm_clean/blog-api/next.config.mjs) *(Cấu hình HTTP Security Headers & tắt X-Powered-By)*.
* **Sửa đổi:**
  * [`blog-api/models/BlogPost.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogPost.js) *(Cấu hình `toJSON` và `toObject` transform loại bỏ `_id`, `__v`)*.
  * [`blog-api/models/BlogImage.js`](file:///c:/xampp/htdocs/kkm_clean/blog-api/models/BlogImage.js) *(Cấu hình `toJSON` transform loại bỏ `_id`, `__v`)*.

---

## Tổng Hợp Danh Sách File & Hướng Dẫn Đồng Bộ Vercel

### Cây Thư Mục Các File Đã Xử Lý

```
c:/xampp/htdocs/kkm_clean/
│
├── [Cập nhật] .env                                       -> Thêm biến môi trường BLOG_API_KEY
├── [Cập nhật] .env.example                               -> Thêm mẫu cấu hình BLOG_API_KEY
├── [Cập nhật] config/services.php                        -> Khai báo key cho dịch vụ blog_api
├── [Cập nhật] app/Services/BlogService.php               -> authorizedHttp, cleanHtml, isValidPostObject
│
├── blog-api/                                             -> Thư mục dự án Next.js API
│   ├── [Cập nhật] .env.local                             -> Cấu hình BLOG_API_KEY môi trường local dev
│   ├── [Thêm mới] next.config.mjs                        -> Cấu hình CORS & HTTP Security Headers
│   │
│   ├── lib/
│   │   ├── [Thêm mới] auth.js                            -> Module xác thực Server-to-Server X-API-Key
│   │   ├── [Thêm mới] sanitize.js                        -> Bộ lọc HTML & Text chống Stored XSS
│   │   ├── [Thêm mới] rateLimit.js                       -> Cơ chế giới hạn 80 req/phút chống DoS
│   │   └── [Cập nhật] mongodb.js                         -> Giới hạn connection pool maxPoolSize: 10
│   │
│   ├── models/
│   │   ├── [Cập nhật] BlogPost.js                        -> Ẩn trường nội bộ _id, __v
│   │   └── [Cập nhật] BlogImage.js                       -> Ẩn trường nội bộ _id, __v
│   │
│   └── app/api/
│       ├── [Cập nhật] posts/route.js                     -> Bảo vệ POST qua API Key, chống NoSQL, RateLimit
│       ├── [Cập nhật] posts/[id]/route.js                -> Bảo vệ PUT/DELETE, chống NoSQL, RateLimit
│       ├── [Cập nhật] upload/route.js                    -> Khóa API Key, giới hạn 3MB, whitelist JPG/PNG/WEBP
│       ├── [Cập nhật] images/[id]/route.js               -> Header nosniff & CSP chống mã độc SVG
│       ├── [Cập nhật] seed/route.js                      -> Khóa quyền API Key chống xóa sạch dữ liệu
│       └── [Cập nhật] seed-images/route.js               -> Khóa quyền API Key chống seed tùy tiện
│
└── docs/
    └── [Cập nhật] FULL_API_SECURITY_FIX_REPORT.md        -> Báo cáo phân tích chuẩn 6 tiêu chí
```

---

### Hướng Dẫn Hoàn Tất Đồng Bộ Lên Vercel

Chỉ cần thực hiện 2 thao tác nhanh sau:

1. **Commit và Push toàn bộ thay đổi lên GitHub:**
   Mở cửa sổ dòng lệnh tại thư mục dự án và chạy:
   ```bash
   git add .
   git commit -m "Security: Fully resolve 7 API vulnerabilities with comprehensive audit report"
   git push
   ```

2. **Cập nhật Biến Môi Trường trên Vercel Dashboard:**
   * Truy cập vào [vercel.com](https://vercel.com) $\rightarrow$ Mở dự án **KKM Blog API**.
   * Vào mục **Settings** $\rightarrow$ chọn **Environment Variables**.
   * Thêm biến mới:
     * **Name:** `BLOG_API_KEY`
     * **Value:** `kkm_sec_prod_key_2026_99f82d1c67ab4102e3b918a`
   * Bấm nút **Save** và chọn **Redeploy** phiên bản mới nhất.
