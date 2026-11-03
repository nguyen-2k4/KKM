# Kế Hoạch Xử Lý Toàn Diện Các Vấn Đề Bảo Mật API (KKM Blog API & Laravel)

Tài liệu này vạch ra lộ trình kỹ thuật chi tiết để khắc phục triệt để **7 lỗ hổng bảo mật** đã được định danh trong hệ thống giữa **Laravel Web Client** và **Next.js & MongoDB Blog API**.

Mỗi vấn đề được xử lý theo 3 phần trọng tâm:
1. **Phương pháp giải quyết (Implementation Details & Code):** Cách thực hiện cụ thể ở cả phía Next.js (API) và Laravel (Client).
2. **Giải thích tại sao (Root Cause & Rationale):** Phân tích cơ chế hoạt động của lỗ hổng và lý do chọn giải pháp này.
3. **Làm cái này giải quyết được gì (Impact & Security Guarantee):** Kết quả cụ thể và mức độ bảo vệ đạt được sau khi triển khai.

---

## Vấn Đề 1: Vượt Quyền & Thiếu Xác Thực Tầng API (BOLA & Broken Authentication)

### 1. Phương pháp giải quyết
Thiết lập cơ chế xác thực **Server-to-Server qua Shared API Key (hoặc Bearer Token)** đối với mọi thao tác làm biến đổi dữ liệu (`POST`, `PUT`, `DELETE`). Các request đọc dữ liệu công khai (`GET`) được mở, nhưng các thao tác ghi bắt buộc phải có khóa bí mật.

#### Phía Laravel (Client)
- **Khai báo cấu hình:** Trong `config/services.php`:
  ```php
  'blog_api' => [
      'url' => env('BLOG_API_URL', 'http://127.0.0.1:3000/api'),
      'key' => env('BLOG_API_KEY'),
  ],
  ```
- **Thêm vào `.env`:**
  ```env
  BLOG_API_KEY=kkm_sec_prod_99f82d1c67ab4102e3b918a
  ```
- **Cập nhật `BlogService.php`:** Mọi request `POST`, `PUT`, `DELETE` gửi kèm header `X-API-Key`:
  ```php
  private function apiHttp()
  {
      return Http::timeout(5)->withHeaders([
          'X-API-Key' => config('services.blog_api.key'),
          'Accept'    => 'application/json',
      ]);
  }

  // Sử dụng:
  $this->apiHttp()->post($this->getApiBaseUrl() . '/posts', $data);
  $this->apiHttp()->put($this->getApiBaseUrl() . '/posts/' . $id, $data);
  $this->apiHttp()->delete($this->getApiBaseUrl() . '/posts/' . $id);
  ```

#### Phía Next.js (API trên Vercel)
- Tạo Middleware hoặc hàm kiểm tra xác thực trước khi xử lý request:
  ```typescript
  // lib/auth.ts (Next.js)
  import { NextRequest, NextResponse } from 'next/server';

  export function verifyApiKey(req: NextRequest): boolean {
    const apiKey = req.headers.get('x-api-key') || req.headers.get('authorization')?.replace('Bearer ', '');
    const serverKey = process.env.BLOG_API_SECRET_KEY;
    
    if (!serverKey || !apiKey) return false;
    // So sánh chuỗi an toàn thời gian (timing-safe comparison) để chống Timing Attack
    return crypto.timingSafeEqual(Buffer.from(apiKey), Buffer.from(serverKey));
  }
  ```
- Áp dụng vào các Route Handler (`app/api/posts/route.ts` & `app/api/posts/[id]/route.ts`):
  ```typescript
  export async function POST(req: NextRequest) {
    if (!verifyApiKey(req)) {
      return NextResponse.json({ error: 'Truy cập bị từ chối: Thiếu hoặc sai API Key' }, { status: 401 });
    }
    // Logic tạo bài viết...
  }
  ```

### 2. Giải thích tại sao
- Hiện tại, bất kỳ ai cũng có thể gửi lệnh `DELETE /api/posts/123` qua Postman hay cURL vì endpoint hoàn toàn không kiểm tra danh tính người gửi.
- Do kiến trúc là **Server-to-Server** (Laravel backend giao tiếp với Next.js API trên Vercel), việc dùng `API Key bí mật` chỉ được lưu trong biến môi trường của 2 server là phương án đơn giản, hiệu quả và an toàn nhất mà không cần duy trì session phức tạp.

### 3. Làm cái này giải quyết được gì
- **Chặn đứng 100% việc xóa hoặc sửa bài viết từ bên ngoài:** Kẻ tấn công trên internet dù biết được link API trên Vercel cũng không thể tạo, chỉnh sửa hay xóa bài viết vì không sở hữu `BLOG_API_SECRET_KEY`.
- **Ngăn chặn phá hoại dữ liệu (Data Tampering):** Đảm bảo chỉ có duy nhất backend Laravel của Quản trị viên KKM mới có quyền ghi dữ liệu vào MongoDB.

---

## Vấn Đề 2: Stored Cross-Site Scripting (XSS) qua Blog Content

### 1. Phương pháp giải quyết
Triển khai cơ chế **phòng thủ theo chiều sâu (Defense-in-Depth)** ở cả 2 đầu: Làm sạch dữ liệu trước khi lưu vào MongoDB (Next.js) và kiểm soát mã HTML trước khi hiển thị (Laravel Blade).

#### Phía Next.js (Lọc đầu vào khi nhận POST / PUT)
- Cài đặt thư viện `isomorphic-dompurify` hoặc `sanitize-html`.
- Trước khi lưu vào database, loại bỏ mọi thẻ `<script>`, `<iframe>`, sự kiện `onload=`, `onerror=`:
  ```typescript
  import DOMPurify from 'isomorphic-dompurify';

  const cleanContent = DOMPurify.sanitize(rawContent, {
    ALLOWED_TAGS: ['p', 'b', 'i', 'em', 'strong', 'a', 'h1', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'img', 'div', 'span', 'figure', 'figcaption'],
    ALLOWED_ATTR: ['href', 'src', 'alt', 'class', 'target', 'rel']
  });
  ```

#### Phía Laravel (Hiển thị an toàn trong Blade)
- Trong `BlogService::ChiTietBaiViet()`, trước khi trả về dữ liệu, làm sạch một lần nữa hoặc sử dụng package `mews/purifier` (HTMLPurifier for Laravel):
  ```bash
  composer require mews/purifier
  ```
- Tại `resources/views/blog/show.blade.php`:
  ```blade
  <!-- Thay thế {!! $post->content !!} bằng: -->
  <div class="blog-body-text">
      {!! clean($post->content) !!}
  </div>
  ```

### 2. Giải thích tại sao
- Bài viết blog thường có định dạng phong phú (ảnh, tiêu đề, chữ in đậm, danh sách), nên bắt buộc phải in ra HTML chứ không thể escape thuần túy `{{ $post->content }}` (vì sẽ biến thẻ HTML thành text thô).
- Tuy nhiên, in thô bằng `{!! !!}` mà không lọc sẽ biến trang web thành môi trường thực thi mã tùy ý của kẻ tấn công. Sử dụng whitelist thẻ an toàn (`clean()`) cho phép giữ nguyên định dạng thẩm mỹ của blog mà loại bỏ toàn bộ JavaScript độc hại.

### 3. Làm cái này giải quyết được gì
- **Triệt tiêu nguy cơ chiếm đoạt phiên làm việc:** Kẻ tấn công không thể chèn mã đánh cắp Cookie, LocalStorage hay CSRF token của Admin và khách hàng.
- **Bảo vệ danh tiếng thương hiệu:** Ngăn chặn trang blog bị chèn form đăng nhập giả mạo (phishing) hoặc điều hướng khách hàng sang các website cá cược, lừa đảo.

---

## Vấn Đề 3: NoSQL Injection (MongoDB Injection)

### 1. Phương pháp giải quyết
Ép kiểu dữ liệu (Strict Type Casting) và cấm nhận toán tử MongoDB từ người dùng (`Query Sanitization`).

#### Phía Next.js (API Route)
- **Kiểm tra kiểu dữ liệu của query params:**
  ```typescript
  // Trong route GET /api/posts
  const { searchParams } = new URL(req.url);
  const rawCategory = searchParams.get('category');
  const rawSearch = searchParams.get('q');

  // Ép kiểu tường minh thành chuỗi (String), không chấp nhận Object
  const category = rawCategory ? String(rawCategory).trim() : null;
  const search = rawSearch ? String(rawSearch).trim() : null;

  const filter: any = {};
  if (category && category !== 'all') {
    // Chỉ so khớp giá trị chuỗi chính xác
    filter.category = { $eq: category };
  }

  if (search) {
    // Escape các ký tự đặc biệt trong regex để chống Regex Denial of Service
    const safeRegex = search.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    filter.$or = [
      { title: { $regex: safeRegex, $options: 'i' } },
      { excerpt: { $regex: safeRegex, $options: 'i' } }
    ];
  }
  ```
- **Sử dụng Mongoose Schema Validation:** Đảm bảo Schema quy định rõ kiểu `String`, không dùng kiểu `Mixed` cho các trường tìm kiếm.

### 2. Giải thích tại sao
- Trong Node.js/Express/Next.js, các parser nếu không được cấu hình cẩn thận có thể phân giải các tham số dạng query string lồng nhau thành Object (ví dụ: `?category[$ne]=null` $\rightarrow$ `{ category: { $ne: null } }`).
- Nếu truyền thẳng Object này vào MongoDB, điều kiện truy vấn bị thay đổi hoàn toàn, làm lộ các bài viết đang bị ẩn hoặc tài liệu nội bộ. Việc ép kiểu `String()` và dùng toán tử tường minh `$eq` vô hiệu hóa hoàn toàn toán tử NoSQL từ client.

### 3. Làm cái này giải quyết được gì
- **Ngăn chặn rò rỉ dữ liệu:** Kẻ tấn công không thể dùng các toán tử so sánh để dump bài viết nháp, bài viết nội bộ.
- **Chống ReDoS (Regular Expression Denial of Service):** Việc escape ký tự regex ngăn chặn các chuỗi tìm kiếm độc hại làm treo CPU của MongoDB Server.

---

## Vấn Đề 4: Lạm Dụng Upload File & Storage Exhaustion (MongoDB GridFS/Base64)

### 1. Phương pháp giải quyết
Chuyển đổi kiến trúc lưu trữ ảnh: **Không lưu trực tiếp Base64 vào MongoDB**, thay vào đó dùng dịch vụ Object Storage đám mây, kết hợp kiểm tra Magic Bytes và giới hạn kích thước file.

#### Kiến trúc mới
```mermaid
flowchart LR
    Laravel[Laravel Admin] -->|Upload ảnh kèm X-API-Key| NextAPI[Next.js API]
    NextAPI -->|Kiểm tra Dung lượng & MIME Magic Bytes| Validator{Hợp lệ?}
    Validator -->|Không| Reject[Từ chối 400 Bad Request]
    Validator -->|Hợp lệ| Cloud[Cloudflare R2 / AWS S3 / Vercel Blob]
    Cloud -->|Trả về CDN URL| NextAPI
    NextAPI -->|Chỉ lưu URL ảnh vào MongoDB| Mongo[(MongoDB)]
```

#### Các biện pháp kỹ thuật tại Endpoint `/api/upload`
1. **Kiểm tra Secret Key:** Chỉ người có quyền mới được upload (áp dụng Bước 1).
2. **Giới hạn kích thước file:** Giới hạn tối đa **3MB** cho mỗi hình ảnh.
3. **Xác thực Magic Bytes thực tế:** Không tin tưởng header `Content-Type` do client gửi lên. Sử dụng thư viện `file-type` để kiểm tra byte đầu của file:
   ```typescript
   import { fileTypeFromBuffer } from 'file-type';

   const buffer = await file.arrayBuffer();
   const type = await fileTypeFromBuffer(Buffer.from(buffer));

   const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];
   if (!type || !ALLOWED_MIME.includes(type.mime)) {
     return NextResponse.json({ error: 'Định dạng file không được hỗ trợ. Chỉ nhận JPG, PNG, WEBP' }, { status: 400 });
   }
   ```
4. **Cấm tuyệt đối file `.svg` và `.html`:** Tránh nguy cơ thực thi mã JavaScript qua ảnh SVG.

### 2. Giải thích tại sao
- Lưu trữ dữ liệu nhị phân Base64 trực tiếp vào Document của MongoDB làm tăng kích thước cơ sở dữ liệu lên 33% (đặc tính mã hóa Base64), gây phân mảnh RAM, cạn kiệt dung lượng giới hạn 512MB của MongoDB Atlas Free và làm chậm tốc độ query tổng thể.
- Database sinh ra để lưu dữ liệu có cấu trúc, còn ảnh tĩnh phải được phân phối qua Object Storage kết hợp CDN để đạt hiệu năng cao nhất.

### 3. Làm cái này giải quyết được gì
- **Giải phóng 90% dung lượng MongoDB:** Database chỉ lưu chuỗi URL ảnh (`https://cdn.domain.com/abc.jpg`), dung lượng DB cực kỳ nhẹ và ổn định.
- **Chống tràn ổ đĩa & Denial of Wallet:** Ngăn chặn kẻ xấu spam tệp tin rác làm cạn kiệt quota lưu trữ.
- **Loại bỏ rủi ro SVG XSS:** Không còn khả năng nhúng mã độc thông qua tệp ảnh giả mạo.

---

## Vấn Đề 5: DoS & Cạn Kiệt Connection Pool MongoDB Trên Serverless

### 1. Phương pháp giải quyết
Tối ưu hóa quản lý kết nối MongoDB trên Next.js Serverless và áp dụng **Rate Limiting** ở tầng Gateway/Edge.

#### Tối ưu Connection Pooling trong Next.js (`lib/mongodb.ts`)
Tái sử dụng kết nối (Cached Connection) giữa các lần gọi Serverless Function thay vì tạo kết nối mới mỗi request:
```typescript
// lib/mongodb.ts
import mongoose from 'mongoose';

let cached = (global as any).mongoose;
if (!cached) {
  cached = (global as any).mongoose = { conn: null, promise: null };
}

export async function connectToDatabase() {
  if (cached.conn) return cached.conn;

  if (!cached.promise) {
    const opts = {
      bufferCommands: false,
      maxPoolSize: 10, // Giới hạn connection pool cho mỗi serverless container
      serverSelectionTimeoutMS: 5000,
    };

    cached.promise = mongoose.connect(process.env.MONGODB_URI!, opts).then((m) => m);
  }
  cached.conn = await cached.promise;
  return cached.conn;
}
```

#### Áp dụng Rate Limiting tại Next.js API
Sử dụng **Upstash Redis** (`@upstash/ratelimit`) trên Vercel Edge:
```typescript
import { Ratelimit } from '@upstash/ratelimit';
import { Redis } from '@upstash/redis';

const ratelimit = new Ratelimit({
  redis: Redis.fromEnv(),
  limiter: Ratelimit.slidingWindow(60, '1 m'), // Giới hạn 60 request/phút cho mỗi IP
});
```

### 2. Giải thích tại sao
- Vercel Serverless Function có cơ chế tự động mở rộng (scale-out) khi có nhiều request đồng thời. Nếu mỗi instance mở một pool 50-100 kết nối, MongoDB Atlas gói nhỏ (thường chỉ hỗ trợ 100 - 500 kết nối đồng thời) sẽ lập tức bị nghẽn (Connection Exhaustion).
- Việc thiết lập `maxPoolSize: 10` kết hợp caching kết nối trong biến `global` đảm bảo tái sử dụng kết nối ấm (warm connection) và không làm quá tải database.

### 3. Làm cái này giải quyết được gì
- **Duy trì hoạt động liên tục (High Availability):** Database không bị sập hay treo connection khi có lượng truy cập đột biến.
- **Tiết kiệm chi phí Vercel & MongoDB:** Chặn các đợt cào dữ liệu tự động hoặc spam request trước khi chúng tiêu hao CPU và RAM của hệ thống.

---

## Vấn Đề 6: Đầu Độc Bộ Nhớ Đệm Laravel (Cache Poisoning & Data Integrity)

### 1. Phương pháp giải quyết
Triển khai cơ chế **xác thực cấu trúc dữ liệu phản hồi (Schema Validation)** tại Laravel trước khi lưu dữ liệu vào cache.

#### Cập nhật `BlogService.php` trên Laravel
Trước khi lưu dữ liệu trả về từ API vào `Cache::put()`, kiểm tra nghiêm ngặt tính toàn vẹn của dữ liệu:
```php
private function isValidPostObject(mixed $item): bool
{
    if (!is_array($item) && !is_object($item)) {
        return false;
    }
    $obj = (object) $item;
    
    // Bắt buộc phải có các trường cốt lõi và đúng định dạng
    return !empty($obj->title) 
        && !empty($obj->slug) 
        && is_string($obj->title)
        && mb_strlen($obj->title) <= 300;
}
```
Khi fetch từ API:
```php
if ($response->successful()) {
    $items = $response->json('data', []);
    // Lọc bỏ tất cả các bản ghi không hợp lệ hoặc dị thường
    $validItems = collect($items)->filter(fn($item) => $this->isValidPostObject($item));
    
    if ($validItems->isNotEmpty()) {
        Cache::put($cacheKey, $validItems->toArray(), 60);
        return $validItems;
    }
}
// Nếu API trả về dữ liệu rác hoặc lỗi, tiếp tục dùng static fallback an toàn
return collect(self::getStaticBlogPosts());
```

### 2. Giải thích tại sao
- Hiện tại, Laravel tin tưởng 100% dữ liệu nhận về từ API (`$response->json('data')`) và ghi thẳng vào cache. Nếu API bị lỗi, bị chèn dữ liệu bẩn hoặc trả về null/mảng trống do mạng chập chờn, cache sẽ lưu dữ liệu hỏng đó suốt 60 giây.
- Việc đặt bộ lọc kiểm tra dữ liệu ở giữa đảm bảo **chỉ dữ liệu chuẩn xác mới được đưa vào cache**.

### 3. Làm cái này giải quyết được gì
- **Website luôn hiển thị chuẩn mực:** Không bao giờ bị lỗi giao diện (vỡ layout, null pointer exception) ngay cả khi API gặp sự cố hoặc bị tấn công nội dung.
- **Cách ly rủi ro:** Nếu tầng API có vấn đề, website thương mại điện tử KKM vẫn tự động chuyển sang dữ liệu mẫu tĩnh an toàn (Fail-safe Fallback).

---

## Vấn Đề 7: CORS & Rò Rỉ Thông Tin Cấu Trúc Dữ Liệu (Information Disclosure)

### 1. Phương pháp giải quyết
Thu hẹp phạm vi CORS và ẩn các trường dữ liệu nội bộ của MongoDB trong phản hồi JSON.

#### Khóa CORS trên Next.js (`next.config.js` hoặc Route Handlers)
Chỉ cho phép domain chính thức của website KKM và môi trường dev cục bộ truy cập:
```javascript
// next.config.js
module.exports = {
  async headers() {
    return [
      {
        source: "/api/:path*",
        headers: [
          { key: "Access-Control-Allow-Origin", value: process.env.ALLOWED_CLIENT_ORIGIN || "https://kkm.vn" },
          { key: "Access-Control-Allow-Methods", value: "GET, POST, PUT, DELETE, OPTIONS" },
          { key: "Access-Control-Allow-Headers", value: "Content-Type, X-API-Key, Authorization" },
        ]
      }
    ];
  }
};
```

#### Dọn dẹp dữ liệu trả về (Data Transformation)
Trong Mongoose Schema hoặc Route Handler, loại bỏ trường `__v` và chuyển đổi `_id` thành `id`:
```typescript
// Trong Mongoose Post Schema:
PostSchema.set('toJSON', {
  virtuals: true,
  versionKey: false,
  transform: (_, ret) => {
    ret.id = ret._id.toString();
    delete ret._id;
    delete ret.__v;
    return ret;
  }
});
```
- Khi xảy ra lỗi runtime, **không bao giờ trả về stack trace** cho client:
  ```typescript
  catch (error) {
    console.error('API Error:', error); // Ghi log ở server Vercel
    return NextResponse.json({ error: 'Đã có lỗi xảy ra ở máy chủ' }, { status: 500 });
  }
  ```

### 2. Giải thích tại sao
- Trả về `__v`, `_id` nguyên bản hay cấu trúc lỗi nội bộ cung cấp thông tin quý giá cho kẻ tấn công (biết chính xác version thư viện, cấu trúc collection để xây dựng payload khai thác).
- Mở CORS `*` cho phép các trang web bên ngoài gọi trực tiếp API này từ trình duyệt của người dùng khác.

### 3. Làm cái này giải quyết được gì
- **Bảo mật thông tin cấu trúc (Minimize Attack Surface):** Kẻ tấn công không thể thăm dò được cấu trúc database hay phiên bản hệ thống.
- **Kiểm soát nguồn gọi:** Ngăn chặn các trang web bên ngoài tự ý nhúng hoặc khai thác tài nguyên API của KKM.

