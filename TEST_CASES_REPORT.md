# BÁO CÁO KẾT QUẢ KIỂM THỬ HỆ THỐNG KKM KOREAN COSMETICS

**Dự án:** KKM Korean Cosmetics  
**Môi trường kiểm thử:** Localhost (Laravel Web & REST/Legacy API)  
**Thời gian cập nhật:** 26/08/2026  
**Tổng số Test Case:** 25  
**Kết quả:** 25 Đạt (PASS) / 0 Không đạt (FAIL) - **Tỷ lệ thành công: 100%**

---

## 1. TỔNG QUAN CÁC MODULE ĐƯỢC KIỂM THỬ

| STT | Phân hệ / Module | Mô tả nghiệp vụ | Số Test Case | Trạng thái |
|---|---|---|:---:|:---:|
| 1 | **Trang chủ & Điều hướng** | Banner hero, sản phẩm mới, sản phẩm hot, menu điều hướng | 2 | **PASS** |
| 2 | **Danh mục & Bộ lọc sản phẩm** | Danh sách sản phẩm, lọc theo category, brand, tìm kiếm từ khóa, phân trang | 4 | **PASS** |
| 3 | **Chi tiết sản phẩm** | Thông tin sản phẩm, sản phẩm tương tự, kiểm tra lỗi 404 | 2 | **PASS** |
| 4 | **Giỏ hàng (Cart UI & Storage)** | Thêm sản phẩm, tăng/giảm số lượng, xóa item, drawer mini cart, lưu trữ LocalStorage | 3 | **PASS** |
| 5 | **Xác thực khách hàng** | Đăng ký tài khoản, chặn trùng email/SĐT, đăng nhập hợp lệ/không hợp lệ, đăng xuất | 5 | **PASS** |
| 6 | **Đặt hàng & Thanh toán (Checkout & QR)** | Hiển thị toàn bộ giỏ hàng, thông tin giao hàng, COD hoặc Chuyển khoản QR MB Bank | 3 | **PASS** |
| 7 | **Lịch sử mua hàng (Order History)** | Kiểm tra đăng nhập, xem lịch sử đơn hàng của tài khoản, chi tiết sản phẩm, trạng thái, địa chỉ | 2 | **PASS** |
| 8 | **Quản trị Admin** | Đăng nhập Admin, xem thống kê, quản lý tài khoản khách hàng, đổi trạng thái đơn, xóa đơn | 4 | **PASS** |

---

## 2. BẢNG CHI TIẾT TEST CASE & KẾT QUẢ THỰC TẾ

| Mã TC | Phân hệ | Tên Test Case | Điều kiện / Dữ liệu đầu vào | Kết quả mong đợi | Kết quả thực tế | Trạng thái |
|---|---|---|---|---|---|:---:|
| **TC-01** | Trang chủ | Kiểm tra tải trang chủ | Truy cập `GET /` | Trả về HTTP 200, hiển thị Header, Topbar, Hero và các khối Sản phẩm mới / Hot | HTTP 200, HTML hợp lệ, render đầy đủ component | **PASS** |
| **TC-02** | Trang chủ | Quick Search Overlay | Click icon tìm kiếm trên header, nhập từ khóa `cream` và nhấn Enter | Mở Search overlay, điều hướng đến `products.php?q=cream` | Mở overlay mượt mà, chuyển trang chính xác | **PASS** |
| **TC-03** | Danh mục | Xem danh sách tất cả sản phẩm | Truy cập `GET /products.php` | Trả về HTTP 200, hiển thị lưới sản phẩm và thanh phân trang (24 sp/trang) | HTTP 200, render danh sách sản phẩm | **PASS** |
| **TC-04** | Danh mục | Lọc theo Danh mục (Category) | `GET /products.php?category=skin-care` | Chỉ hiển thị các sản phẩm thuộc nhóm `skin-care` | Lọc chính xác các sản phẩm skin-care | **PASS** |
| **TC-05** | Danh mục | Lọc theo Thương hiệu (Brand) | `GET /products.php?brand=Wecure` | Chỉ hiển thị các sản phẩm có nhãn hiệu `Wecure` | Lọc đúng sản phẩm của thương hiệu | **PASS** |
| **TC-06** | Danh mục | Tìm kiếm theo từ khóa (Keyword) | `GET /products.php?q=cream` | Trả về các sản phẩm có tên hoặc keywords chứa `cream` | Tìm kiếm chính xác theo cả tên và từ khóa | **PASS** |
| **TC-07** | Chi tiết SP | Xem chi tiết sản phẩm tồn tại | `GET /product.php?id=7` | Trả về HTTP 200, tên "Egg White Micellar Biome Cleansing Foam", giá, ảnh, danh sách sp liên quan | HTTP 200, dữ liệu sản phẩm và liên quan đầy đủ | **PASS** |
| **TC-08** | Chi tiết SP | Xem sản phẩm không tồn tại | `GET /product.php?id=99999` | Trả về HTTP 404 (Not Found) | HTTP 404, xử lý ngoại lệ đúng chuẩn | **PASS** |
| **TC-09** | Giỏ hàng | Thêm sản phẩm vào giỏ (Mini Cart) | Click "Thêm vào giỏ" ở trang chủ / danh mục | Tăng badge giỏ hàng, cập nhật drawer mini cart, lưu trữ `kkm_cart` ở LocalStorage | Badge đếm tăng, Mini Cart hiển thị đúng giá/ảnh | **PASS** |
| **TC-10** | Giỏ hàng | Điều chỉnh số lượng & xóa sản phẩm | Bấm nút `+` / `-` và nút thùng rác tại `/cart.php` | Cập nhật lại tổng tiền tương ứng, xóa khỏi giỏ nếu số lượng = 0 | Tổng tiền tự động tính lại chính xác | **PASS** |
| **TC-11** | Giỏ hàng | Truy cập trang giỏ hàng rỗng | Xóa hết sản phẩm trong giỏ và vào `/cart.php` | Ẩn form thanh toán, hiển thị thông báo "Giỏ hàng đang trống" | Giao diện hiển thị đúng layout rỗng | **PASS** |
| **TC-12** | Xác thực | Đăng ký tài khoản mới thành công | `POST /api.php?action=register` kèm fullname, phone, email hợp lệ, password >= 6 ký tự | HTTP 200, thông báo "Đăng ký tài khoản thành công!", lưu user vào DB | HTTP 200, tạo user role `customer`, khởi tạo session | **PASS** |
| **TC-13** | Xác thực | Đăng ký trùng Email hoặc SĐT | `POST /api.php?action=register` với email/SĐT đã tồn tại | HTTP 400, thông báo "Email hoặc số điện thoại đã được đăng ký" | HTTP 400, chặn tạo tài khoản trùng lặp | **PASS** |
| **TC-14** | Xác thực | Đăng ký thiếu dữ liệu bắt buộc | `POST /api.php?action=register` thiếu fullname hoặc phone | HTTP 400, thông báo "Vui lòng điền đầy đủ thông tin" | HTTP 400, validate chặt chẽ | **PASS** |
| **TC-15** | Xác thực | Đăng nhập tài khoản thành công | `POST /api.php?action=login` với email/SĐT và mật khẩu đúng | HTTP 200, tạo session đăng nhập cho khách hàng | HTTP 200, session lưu `user_id`, `user_name`, `role` | **PASS** |
| **TC-16** | Xác thực | Đăng nhập sai mật khẩu | `POST /api.php?action=login` mật khẩu sai | HTTP 400, thông báo "Tài khoản hoặc mật khẩu không chính xác" | HTTP 400, chặn đăng nhập trái phép | **PASS** |
| **TC-17** | Xác thực | Đăng xuất người dùng | `GET /logout` hoặc `POST /api.php?action=logout` | Hủy session người dùng, chuyển hướng về trang chủ | Session bị xóa, trạng thái quay về guest | **PASS** |
| **TC-18** | Đặt hàng | Đặt hàng COD & Chuyển khoản QR MB Bank | Vào `/checkout.php`, xem danh sách giỏ hàng, điền thông tin, chọn COD hoặc BANKING | - Nếu COD: tạo đơn $\rightarrow$ chuyển thẳng màn hình Đặt hàng thành công.<br>- Nếu BANKING: tạo đơn $\rightarrow$ hiển thị màn hình quét mã QR MB Bank (STK 0362614245 - LE TRAN KHOI NGUYEN) $\rightarrow$ sau khi bấm hoàn tất mới chuyển sang màn hình thành công | Xử lý mượt mà cả 2 phương thức COD & QR VietQR MB Bank | **PASS** |
| **TC-19** | Đặt hàng | Đặt hàng khi giỏ hàng trống / thiếu thông tin | `POST /api.php?action=checkout` với cart rỗng hoặc thiếu địa chỉ | HTTP 400, thông báo "Vui lòng cung cấp đủ thông tin" | HTTP 400, không ghi dữ liệu rác vào CSDL | **PASS** |
| **TC-20** | Lịch sử mua hàng | Chưa đăng nhập vào Lịch sử | Truy cập `GET /order_history.php` khi chưa có session | Hiển thị thông báo "Yêu cầu đăng nhập", nút Đăng nhập ngay & Đăng ký | Hiển thị đúng card yêu cầu đăng nhập | **PASS** |
| **TC-21** | Lịch sử mua hàng | Đã đăng nhập xem Lịch sử mua hàng chi tiết | Truy cập `GET /order_history.php` khi đã đăng nhập | Hiển thị danh sách các đơn hàng của user, trạng thái (Pending/Delivering/Completed/Cancelled), danh sách sản phẩm, ảnh, đơn giá, số lượng, tổng tiền, địa chỉ, ghi chú, mã vận đơn | Hiển thị đầy đủ thông tin chi tiết từng đơn hàng | **PASS** |
| **TC-22** | Quản trị | Đăng nhập quản trị viên (Admin Login) | `POST /admin.php` với email `admin@kkm.vn` / mật khẩu `admin123` | Đăng nhập thành công, chuyển hướng vào Dashboard quản trị | Chuyển hướng vào Dashboard, hiển thị thống kê | **PASS** |
| **TC-23** | Quản trị | Thống kê Dashboard (Stats) | Truy cập `/admin.php` với session admin | Hiển thị tổng số khách hàng, tổng đơn hàng, tổng doanh thu thực | Dữ liệu thống kê tính chuẩn theo DB | **PASS** |
| **TC-24** | Quản trị | Thêm / Sửa / Xóa khách hàng | `POST /admin.php` action `customer_create` / `customer_update` / `customer_delete` | Thực hiện thêm, cập nhật hoặc xóa tài khoản khách hàng tương ứng | Thao tác CRUD khách hàng thành công, hiển thị flash message | **PASS** |
| **TC-25** | Quản trị | Cập nhật trạng thái đơn hàng (Order Status) | `POST /admin.php` action `status` (đổi sang Delivering, Completed, Cancelled) | Cập nhật cột `status` trong DB, đổi giao diện hiển thị | Cập nhật trạng thái đơn hàng tức thì trong DB | **PASS** |
