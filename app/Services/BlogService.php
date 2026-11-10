<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class BlogService
{
    // #region Dữ liệu Blog Tĩnh & Dự phòng Kết nối
    /**
     * Dữ liệu 5 bài blog mẫu dự phòng với hình ảnh thực tế phong phú
     */
    public static function getStaticBlogPosts(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Top 5 Siêu Phẩm Skincare Hàn Quốc Mới Ra Mắt Bạn Nhất Định Phải Thử Trong Năm 2026',
                'slug' => 'top-5-sieu-pham-skincare-han-quoc-moi-ra-mat-2026',
                'excerpt' => 'Khám phá làn sóng làm đẹp công nghệ mới từ Hàn Quốc năm 2026 với những đột phá về Ceramide thế hệ mới, tinh chất hoa hồng tái tạo da và kem chống nắng lai dưỡng chất.',
                'thumbnail' => 'kkm_prod_1.jpg',
                'category' => 'Sản Phẩm Mới',
                'author' => 'Minh Anh - KKM Beauty Specialist',
                'author_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
                'read_time' => '6 phút đọc',
                'views' => 1420,
                'is_featured' => true,
                'published_at' => '2026-03-15 09:00:00',
                'content' => '
                    <p class="blog-lead">Năm 2026 đánh dấu bước chuyển mình mạnh mẽ của ngành công nghiệp mỹ phẩm Hàn Quốc (K-Beauty) khi chuyển dần từ việc dưỡng ẩm bề mặt sang tái cấu trúc tầng sâu cho hàng rào sinh học của da. Nếu bạn đang tìm kiếm những sản phẩm đột phá để nâng cấp chu trình dưỡng da của mình, dưới đây là danh sách 5 cực phẩm vừa đổ bộ không thể bỏ lỡ!</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_1.jpg" alt="Kem Dưỡng Ẩm Chuyên Sâu Wecure Moisture Cream" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Siêu phẩm phục hồi màng ẩm Wecure Moisture Cream 50ml vừa ra mắt với công thức nano kép.</span>
                    </div>

                    <h2>1. Wecure Moisture Cream: Đỉnh cao phục hồi hàng rào màng tế bào</h2>
                    <p>Được vinh danh tại bảng xếp hạng sắc đẹp uy tín Seoul Beauty Awards đầu năm nay, <strong>Wecure Moisture Cream</strong> mang tới công nghệ vi bọc Ceramide NP tinh khiết kết hợp cùng chiết xuất rau má đảo Jeju. Kết cấu kem mướt nhẹ như đám mây nhưng lại có khả năng duy trì độ ẩm vượt trội suốt 48 giờ liên tục.</p>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_1_1.jpg" alt="Chất kem Wecure thẩm thấu nhanh" class="blog-img">
                            <p class="img-subtext">Chất kem ngậm nước lướt êm ái trên da, tan chảy ngay tức thì mà không gây nhờn rít.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_1_2.jpg" alt="Hiệu ứng căng bóng sau khi thoa" class="blog-img">
                            <p class="img-subtext">Làn da như được tưới một lớp suối khoáng tươi mát, lập tức căng bóng rạng ngời.</p>
                        </div>
                    </div>

                    <div class="blog-product-callout">
                        <div class="callout-image">
                            <img src="/images/kkm_prod_1.jpg" alt="Wecure Moisture Cream">
                        </div>
                        <div class="callout-info">
                            <span class="callout-badge"><i class="fa-solid fa-fire"></i> Best Seller Mới</span>
                            <h4>Kem Dưỡng Ẩm Chuyên Sâu Wecure Moisture Cream 50ml</h4>
                            <p>Cấp ẩm tầng sâu, phục hồi da nhạy cảm, giảm bong tróc và kích ứng ngay sau 3 ngày.</p>
                            <div class="callout-bottom">
                                <span class="price">450.000đ <del>520.000đ</del></span>
                                <a href="/product?id=1" class="callout-btn"><i class="fa-solid fa-cart-shopping"></i> Mua ngay</a>
                            </div>
                        </div>
                    </div>

                    <h2>2. Tinh Chất Pink Rosa Serum: Trẻ hóa sắc diện với cánh hoa hồng đá</h2>
                    <p>Khác biệt hoàn toàn so với các dòng tinh chất thông thường, Pink Rosa kết hợp 5% Niacinamide tinh luyện cùng chiết xuất cánh hoa hồng Damask lên men tự nhiên. Sản phẩm có khả năng ức chế hắc tố Melanin tới 68%, đồng thời gia tăng độ săn chắc và đàn hồi rõ rệt sau 2 tuần.</p>

                    <div class="blog-figure">
                        <img src="/images/kkm_prod_2.jpg" alt="Serum Pink Rosa 30ml" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Tinh chất Pink Rosa dạng giọt cô đặc ánh hồng ngọc bích sang trọng.</span>
                    </div>

                    <p>Khi thoa lên da, serum tỏa ra hương hoa hồng tự nhiên thuần khiết, giúp thư giãn hệ thần kinh đồng thời xoa dịu các nốt ửng đỏ sau một ngày dài tiếp xúc với khói bụi đô thị và ánh sáng xanh màn hình máy tính.</p>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_2_1.jpg" alt="Cận cảnh kết cấu serum Pink Rosa" class="blog-img">
                            <p class="img-subtext">Mỗi giọt tinh chất chứa hàng triệu phân tử peptide và vitamin E chống oxy hóa.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_2_2.jpg" alt="Trải nghiệm người dùng thực tế" class="blog-img">
                            <p class="img-subtext">Vết thâm mụn mờ đi trông thấy, sắc tố da đồng đều và tươi trẻ hơn hẳn.</p>
                        </div>
                    </div>

                    <h2>3. Kem Chống Nắng Phổ Rộng Wecure Daily Sunscreen SPF50+ PA++++</h2>
                    <p>Bảo vệ da là chìa khóa vàng cho chu trình dưỡng nhan. Dòng kem chống nắng mới nhất của Wecure áp dụng màng lọc lai tân tiến, không để lại vệt trắng, không cay mắt và tích hợp màng lọc bụi mịn PM2.5 hiệu quả.</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_10.jpg" alt="Kem chống nắng Wecure Daily Sunscreen" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Thiết kế tuýp thon gọn hiện đại với lớp vỏ chống oxy hóa công nghệ cao.</span>
                    </div>

                    <div class="blog-image-grid three-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_10_1.jpg" alt="Chất kem mỏng nhẹ" class="blog-img">
                            <p class="img-subtext">Dạng sữa lỏng thẩm thấu trong 10 giây.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_10_2.jpg" alt="Finish mịn lì tự nhiên" class="blog-img">
                            <p class="img-subtext">Kiềm dầu thông minh 8 tiếng không bết bí.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_10_3.jpg" alt="Kháng nước vượt trội" class="blog-img">
                            <p class="img-subtext">Bền bỉ ngay cả khi đổ mồ hôi hoặc bơi lội.</p>
                        </div>
                    </div>

                    <blockquote>
                        "Làn da đẹp không đến từ sự ngẫu nhiên, mà đến từ thấu hiểu và việc lựa chọn đúng dưỡng chất phù hợp với nhịp sinh học của chính bạn."
                    </blockquote>

                    <h2>Lời Kết</h2>
                    <p>Những siêu phẩm trên không chỉ mang lại hiệu quả tức thì mà còn nuôi dưỡng nền da khỏe mạnh lâu dài từ gốc. Hãy ghé ngay gian hàng KKM để nhận trọn bộ quà tặng mini và ưu đãi khai xuân hấp dẫn nhé!</p>
                ',
            ],
            [
                'id' => 2,
                'title' => 'Routine 4 Bước Dưỡng Trắng & Mờ Thâm Nhanh Chóng Cho Da Dầu Mụn Với Tinh Chất Pink Rosa',
                'slug' => 'routine-4-buoc-duong-trang-mo-tham-da-dau-mun-pink-rosa',
                'excerpt' => 'Chăm sóc làn da sau mụn chưa bao giờ dễ dàng đến thế nếu bạn nắm vững quy trình 4 bước tối giản nhưng hiệu quả tầng sâu với Niacinamide 5% và chiết xuất hoa hồng hữu cơ.',
                'thumbnail' => 'kkm_prod_2.jpg',
                'category' => 'Bí Quyết Làm Đẹp',
                'author' => 'Dr. Kim Ji-won - Cố vấn da liễu KKM',
                'author_avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=150&auto=format&fit=crop&q=80',
                'read_time' => '5 phút đọc',
                'views' => 980,
                'is_featured' => true,
                'published_at' => '2026-03-12 14:30:00',
                'content' => '
                    <p class="blog-lead">Da dầu mụn thường xuyên phải đối mặt với tình trạng vết thâm đỏ (PIE) và thâm nâu (PIH) dai dẳng sau mụn. Nhiều bạn vội vàng dùng hoạt chất nồng độ cao khiến da bùng phát mụn trở lại. Routine 4 bước lành tính dưới đây chính là giải pháp an toàn tuyệt đối giúp da sáng mịn không tì vết.</p>

                    <div class="blog-figure">
                        <img src="/images/kkm_prod_2.jpg" alt="Serum Pink Rosa chuyên sâu mờ thâm" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Tinh chất Pink Rosa - "Trái tim" của chu trình dưỡng trắng mờ thâm dịu lành.</span>
                    </div>

                    <h2>Bước 1: Làm sạch màng sinh học với Sữa Rửa Mặt Tạo Bọt Wecure</h2>
                    <p>Làm sạch là tiền đề sống còn. Sữa rửa mặt Wecure với độ pH chuẩn 5.5 giúp lấy sạch bã nhờn sâu trong lỗ chân lông mà không làm tổn hại đến màng lipid bảo vệ da.</p>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_3.jpg" alt="Sữa rửa mặt tạo bọt Wecure" class="blog-img">
                            <p class="img-subtext">Dạng gel biến hóa thành lớp bọt tơ siêu mịn cuốn trôi bụi bẩn và dầu thừa.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_3_1.jpg" alt="Bọt mịn xốp trên tay" class="blog-img">
                            <p class="img-subtext">Cảm giác sau rửa da mềm ẩm, hoàn toàn không bị căng rát khó chịu.</p>
                        </div>
                    </div>

                    <h2>Bước 2: Cân bằng cấp ẩm tầng sâu với Toner HA Đa Phân Tử</h2>
                    <p>Sau khi làm sạch, hãy vỗ ngay một lớp nước thần cân bằng độ ẩm. Lỗ chân lông được ngậm nước sẽ sẵn sàng mở đường cho các dưỡng chất trị thâm tiếp theo hấp thụ tối đa.</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_32.jpg" alt="Toner cấp ẩm phục hồi da" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Nước hoa hồng cấp ẩm sâu giúp cân bằng hệ vi sinh da ngay lập tức.</span>
                    </div>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_32_1.jpg" alt="Kết cấu nước toner lỏng nhẹ" class="blog-img">
                            <p class="img-subtext">Thấm hút tức thì chỉ sau 5 giây vỗ nhẹ bằng lòng bàn tay.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_32_2.jpg" alt="Phương pháp lotion mask" class="blog-img">
                            <p class="img-subtext">Đắp lotion mask 3 phút mỗi tối giúp làm dịu nốt mụn viêm sưng cấp tốc.</p>
                        </div>
                    </div>

                    <h2>Bước 3: Tinh chất điều trị thâm Pink Rosa Serum</h2>
                    <p>Nhỏ 3-4 giọt Pink Rosa Serum lên các điểm trán, hai má và cằm. Massage nhẹ nhàng theo chiều xoắn ốc từ trong ra ngoài. Hoạt chất Niacinamide 5% kết hợp cùng Arbutin hữu cơ sẽ nhẹ nhàng phá tan liên kết melanin dưới đáy biểu bì.</p>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_2_1.jpg" alt="Nhỏ giọt serum trực tiếp lên da" class="blog-img">
                            <p class="img-subtext">Giọt tinh chất sánh nhẹ, thẩm thấu tận sâu các tầng biểu bì.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_2_2.jpg" alt="Làn da bóng khỏe sau 14 ngày" class="blog-img">
                            <p class="img-subtext">Vết thâm sạm giảm rõ rệt đến 75% sau 14 ngày sử dụng đều đặn.</p>
                        </div>
                    </div>

                    <div class="blog-product-callout">
                        <div class="callout-image">
                            <img src="/images/kkm_prod_2.jpg" alt="Pink Rosa Serum">
                        </div>
                        <div class="callout-info">
                            <span class="callout-badge"><i class="fa-solid fa-star"></i> Đánh Giá 4.9/5</span>
                            <h4>Tinh Chất Phục Hồi Pink Rosa Serum 30ml</h4>
                            <p>Đặc trị vết thâm mụn, dưỡng sáng hồng tự nhiên và tăng cường sinh khí cho làn da mệt mỏi.</p>
                            <div class="callout-bottom">
                                <span class="price">620.000đ <del>750.000đ</del></span>
                                <a href="/product?id=2" class="callout-btn"><i class="fa-solid fa-cart-shopping"></i> Mua ngay</a>
                            </div>
                        </div>
                    </div>

                    <h2>Bước 4: Khóa ẩm mỏng nhẹ bằng Wecure Cream</h2>
                    <p>Cuối cùng, một lượng kem dưỡng ẩm nhỏ bằng hạt đậu đen sẽ đóng vai trò như chiếc chìa khóa niêm phong toàn bộ dưỡng chất serum lại, ngăn chặn hiện tượng hút ẩm ngược qua đêm.</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_1.jpg" alt="Kem dưỡng khóa ẩm Wecure" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Bước khóa ẩm tối quan trọng giúp duy trì làn da mướt mát tới tận sáng hôm sau.</span>
                    </div>
                ',
            ],
            [
                'id' => 3,
                'title' => 'Bí Quyết Phục Hồi Hàng Rào Da Căng Bóng "Glass Skin" Cùng Wecure Moisture Cream',
                'slug' => 'bi-quyet-phuc-hoi-hang-rao-da-glass-skin-wecure-cream',
                'excerpt' => 'Tại sao Wecure Moisture Cream lại liên tục cháy hàng tại Seoul và trở thành kem dưỡng ẩm "quốc dân"? Cùng khám phá bí mật đằng sau hợp chất Ceramide NP và Rau má tinh khiết.',
                'thumbnail' => 'kkm_prod_3.jpg',
                'category' => 'Sản Phẩm Nên Mua',
                'author' => 'Thảo Linh - Skincare Reviewer',
                'author_avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=150&auto=format&fit=crop&q=80',
                'read_time' => '7 phút đọc',
                'views' => 1750,
                'is_featured' => true,
                'published_at' => '2026-03-08 16:45:00',
                'content' => '
                    <p class="blog-lead">Thuật ngữ "Glass Skin" - làn da trong suốt, bóng mượt và căng tràn sức sống như thủy tinh từ lâu đã là niềm mơ ước của mọi cô gái. Nhưng ít ai biết rằng, mấu chốt của Glass Skin không nằm ở phấn bắt sáng, mà chính là một hàng rào ẩm nguyên vẹn và khỏe mạnh từ bên trong.</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_3.jpg" alt="Bộ dưỡng phục hồi da toàn diện" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Dòng sản phẩm chăm sóc màng ẩm sinh học chuẩn da liễu Hàn Quốc.</span>
                    </div>

                    <h2>Dấu hiệu hàng rào bảo vệ da của bạn đang "kêu cứu"</h2>
                    <p>Nếu bạn nhận thấy da thường xuyên có cảm giác châm chích khi thoa kem, bong tróc quanh khóe mũi, đổ dầu nhiều hơn nhưng bên dưới lại khô ráp thì chắc chắn lớp màng acid mantle của bạn đã bị tổn thương nghiêm trọng.</p>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_13.jpg" alt="Dòng kem Wecure phục hồi da thương tổn" class="blog-img">
                            <p class="img-subtext">Wecure phục hồi lớp màng lipid tự nhiên bị hao mòn do thời tiết và hóa chất.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_13_1.jpg" alt="Thử nghiệm đo chỉ số ngậm nước" class="blog-img">
                            <p class="img-subtext">Chỉ số ngậm nước tăng vọt 180% chỉ sau 30 phút thoa kem.</p>
                        </div>
                    </div>

                    <h2>Bảng thành phần "vàng" kiến tạo làn da thủy tinh</h2>
                    <p>Wecure Moisture Cream được ví như liều thuốc giải độc cho làn da mỏng manh nhờ sự hiệp đồng của 3 hoạt chất then chốt:</p>
                    <ul>
                        <li><strong>Ceramide NP 3%:</strong> Bù đắp lượng lipid thiếu hụt giữa các tế bào sừng, khóa chặt độ ẩm.</li>
                        <li><strong>Chiết xuất Rau Má Centella Asiatica:</strong> Làm dịu tức thì các vết đỏ rát, kháng viêm tự nhiên.</li>
                        <li><strong>Sodium Hyaluronate trọng lượng phân tử thấp:</strong> Thấm sâu xuống tận trung bì, bơm căng từng tế bào da.</li>
                    </ul>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_14.jpg" alt="Thử nghiệm độ dịu lành trên da nhạy cảm" class="blog-img">
                            <p class="img-subtext">Đã vượt qua kiểm nghiệm da liễu nghiêm ngặt tại bệnh viện da liễu Seoul.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_14_1.jpg" alt="Làn da căng mọng dưới ánh sáng tự nhiên" class="blog-img">
                            <p class="img-subtext">Hiệu ứng phát sáng tự nhiên mà không cần bất kỳ lớp phấn highlight nào.</p>
                        </div>
                    </div>

                    <div class="blog-product-callout">
                        <div class="callout-image">
                            <img src="/images/kkm_prod_1.jpg" alt="Kem Wecure Moisture">
                        </div>
                        <div class="callout-info">
                            <span class="callout-badge"><i class="fa-solid fa-crown"></i> Top 1 Dưỡng Ẩm</span>
                            <h4>Wecure Moisture Cream 50ml</h4>
                            <p>Kem dưỡng ẩm phục hồi da nhạy cảm số 1 được các chuyên gia da liễu khuyên dùng.</p>
                            <div class="callout-bottom">
                                <span class="price">450.000đ <del>520.000đ</del></span>
                                <a href="/product?id=1" class="callout-btn"><i class="fa-solid fa-cart-shopping"></i> Mua ngay</a>
                            </div>
                        </div>
                    </div>

                    <h2>Cách kết hợp chuẩn spa tại nhà</h2>
                    <p>Vào những ngày da quá mệt mỏi, hãy dùng phương pháp <em>"Sandwich ẩm"</em>: Xịt khoáng > Thoa kem dưỡng lớp mỏng > Vỗ nhẹ > Thoa tiếp lớp thứ 2 dày hơn ở vùng gò má. Sáng hôm sau bạn sẽ ngỡ ngàng khi soi gương!</p>
                ',
            ],
            [
                'id' => 4,
                'title' => 'Top Danh Sách Body Care & Perfume Hương Hoa Cỏ Tự Nhiên Khiến Nàng Say Đắm',
                'slug' => 'top-danh-sach-body-care-perfume-huong-hoa-co-tu-nhien',
                'excerpt' => 'Gợi ý những dòng sữa tắm lưu hương 24h và nước hoa cao cấp tone ngọt ngào, tươi mát đáng sở hữu nhất mùa này giúp bạn tự tin tỏa sáng suốt cả ngày.',
                'thumbnail' => 'kkm_prod_20.jpg',
                'category' => 'Sản Phẩm Nên Mua',
                'author' => 'Elena Hương - Perfume & Body Stylist',
                'author_avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=150&auto=format&fit=crop&q=80',
                'read_time' => '5 phút đọc',
                'views' => 1120,
                'is_featured' => false,
                'published_at' => '2026-03-05 11:20:00',
                'content' => '
                    <p class="blog-lead">Mùi hương chính là "chữ ký vô hình" định hình phong cách và sự quyến rũ của phái đẹp. Nếu bạn đã quá quen thuộc với những nốt hương nồng gắt nhân tạo, bộ sưu tập chăm sóc cơ thể hương hoa cỏ thanh tao từ KKM sẽ mang lại trải nghiệm thư thái tựa như đang dạo bước giữa một khu vườn sớm mai ở miền nam nước Pháp.</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_20.jpg" alt="Sữa tắm hương hoa hồng Pink Rosa" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Sữa tắm dưỡng thể Pink Rosa với thiết kế vòi nhấn sang trọng và cánh hoa tươi tinh túy.</span>
                    </div>

                    <h2>1. Sữa Tắm Dưỡng Thể Pink Rosa: Thơm mát từng tế bào</h2>
                    <p>Sự hòa quyện giữa tinh dầu hạnh nhân ngọt, vitamin E hữu cơ và tinh dầu hoa hồng đá Bulgaria giúp làm sạch nhẹ nhàng, cuốn trôi đi mọi mệt mỏi mà vẫn để lại một lớp màng dưỡng ẩm lụa là trên cơ thể.</p>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_20_1.jpg" alt="Lớp bọt hương thơm ngạt ngào" class="blog-img">
                            <p class="img-subtext">Hạt bọt siêu xốp lưu giữ các phân tử hương thơm bám tỏa suốt cả ngày dài.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_20_2.jpg" alt="Cận cảnh tinh chất lấp lánh" class="blog-img">
                            <p class="img-subtext">Chứa hạt nhũ ngọc trai tự nhiên giúp da sáng lấp lánh dưới ánh đèn.</p>
                        </div>
                    </div>

                    <h2>2. Nước Hoa Rubato Blooming Bouquet: Khúc biến tấu thanh xuân</h2>
                    <p>Không quá nồng nàn nhưng lại có sức vương vấn lạ kỳ, <strong>Rubato Blooming Bouquet</strong> mở đầu bằng vị tươi mát của quả lý chua đỏ và quýt Bergamot, tiếp nối bằng tầng hương giữa dịu ngọt của mẫu đơn trắng và hoa hồng tháng Năm, khép lại bằng nốt xạ hương trắng êm dịu.</p>

                    <div class="blog-figure">
                        <img src="/images/kkm_prod_21.jpg" alt="Nước hoa Rubato Blooming Bouquet" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Chai nước hoa thủy tinh trong vắt tựa viên kim cương tỏa sắc.</span>
                    </div>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_21_1.jpg" alt="Vòi xịt phun sương mịn" class="blog-img">
                            <p class="img-subtext">Đầu xịt công nghệ vi phân giúp tỏa đều hương thơm như làn mây.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_22.jpg" alt="Bộ đôi nước hoa và sữa dưỡng thể" class="blog-img">
                            <p class="img-subtext">Bí kíp ướp hương nhiều lớp (Fragrance Layering) để hương thơm bền bỉ trên 18 giờ.</p>
                        </div>
                    </div>

                    <div class="blog-product-callout">
                        <div class="callout-image">
                            <img src="/images/kkm_prod_21.jpg" alt="Rubato Perfume">
                        </div>
                        <div class="callout-info">
                            <span class="callout-badge"><i class="fa-solid fa-heart"></i> Yêu Thích Nhất</span>
                            <h4>Nước Hoa Cao Cấp Rubato Blooming Bouquet 50ml</h4>
                            <p>Hương hoa cỏ phương Đông quyến rũ, lưu hương bền bỉ đến 12h với độ tỏa hương 2 mét.</p>
                            <div class="callout-bottom">
                                <span class="price">890.000đ <del>1.050.000đ</del></span>
                                <a href="/product?id=21" class="callout-btn"><i class="fa-solid fa-cart-shopping"></i> Mua ngay</a>
                            </div>
                        </div>
                    </div>
                ',
            ],
            [
                'id' => 5,
                'title' => 'Review Chi Tiết Bộ Đôi Chống Lão Hóa Cấp Ẩm Cao Cấp Rubato: Đáng Tiền Đến Từng Giọt?',
                'slug' => 'review-chi-tiet-bo-doi-chong-lao-hoa-cao-cap-rubato',
                'excerpt' => 'Trải nghiệm 21 ngày sử dụng kem mắt peptide và mặt nạ ngủ tái sinh collagen từ thương hiệu hoàng gia Rubato. Liệu nếp nhăn và quầng thâm có thực sự biến mất?',
                'thumbnail' => 'kkm_prod_30.jpg',
                'category' => 'Đánh Giá Sản Phẩm',
                'author' => 'Kim Thư - Beauty Editor & Cosmetologist',
                'author_avatar' => 'https://images.unsplash.com/photo-1567532939604-b6b5b0db2604?w=150&auto=format&fit=crop&q=80',
                'read_time' => '8 phút đọc',
                'views' => 2040,
                'is_featured' => true,
                'published_at' => '2026-03-01 08:15:00',
                'content' => '
                    <p class="blog-lead">Vùng da quanh mắt mỏng gấp 5 lần so với da mặt và là nơi đầu tiên phản bội tuổi tác của phụ nữ. Nếu bạn đã bước qua tuổi 23, việc bổ sung peptide chống nhăn vào chu trình mỗi tối là điều kiện tiên quyết. Bài viết này sẽ đưa ra đánh giá khách quan nhất sau 3 tuần trải nghiệm thực tế bộ đôi Rubato cao cấp.</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_30.jpg" alt="Kem mắt Rubato Peptide Eye Cream" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Siêu phẩm kem dưỡng mắt Rubato với công nghệ đầu massage kim loại lạnh thông minh.</span>
                    </div>

                    <h2>Đầu massage kim loại lạnh - Cứu cánh tức thì cho đôi mắt gấu trúc</h2>
                    <p>Điểm đắt giá nhất của tuýp kem mắt Rubato chính là phần đầu massage bằng hợp kim Palladium y tế luôn giữ nhiệt độ lạnh tự nhiên ở mức 15°C. Khi lăn nhẹ quanh hốc mắt vào buổi sáng, bạn sẽ cảm nhận được mạch máu được lưu thông ngay lập tức, bọng mắt xẹp xuống tới 40% chỉ sau 5 phút thao tác.</p>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_30_1.jpg" alt="Cận cảnh đầu lăn massage lạnh" class="blog-img">
                            <p class="img-subtext">Thiết kế góc nghiêng 45 độ ôm sát vào từng đường cong của khóe mắt và đuôi mắt.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_30_2.jpg" alt="Chất kem giàu peptide cô đặc" class="blog-img">
                            <p class="img-subtext">Chất kem đặc mịn nhưng tan chảy nhanh, không hề gây bít tắc hay nổi mụn thịt mỡ.</p>
                        </div>
                    </div>

                    <h2>Mặt nạ ngủ Rubato Night Mask: Thần dược đánh thức làn da mệt mỏi</h2>
                    <p>Đi kèm với kem mắt là hũ mặt nạ ngủ phục hồi ban đêm. Khác với những dòng kem đêm gây bết dính gối, chất thạch nước dẻo dai của Rubato thẩm thấu gần như vô hình sau 2 phút vỗ đều, để lại bề mặt da khô ráo nhưng bên trong căng tràn sức sống.</p>

                    <div class="blog-figure full-width">
                        <img src="/images/kkm_prod_31.jpg" alt="Mặt nạ ngủ phục hồi ban đêm Rubato" class="blog-img">
                        <span class="blog-caption"><i class="fa-solid fa-camera"></i> Hũ mặt nạ ngủ Rubato Night Mask mang thiết kế hoàng gia đẳng cấp.</span>
                    </div>

                    <div class="blog-image-grid two-cols">
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_31_1.jpg" alt="Chất gel thạch ngậm nước mát lạnh" class="blog-img">
                            <p class="img-subtext">Kết cấu pudding độc đáo tự đàn hồi trở lại hình dạng ban đầu sau khi múc.</p>
                        </div>
                        <div class="grid-img-card">
                            <img src="/images/kkm_prod_31_2.jpg" alt="Hiệu quả trước và sau khi ngủ dậy" class="blog-img">
                            <p class="img-subtext">Sáng hôm sau rửa mặt, bạn sẽ thấy làn da căng mọng, lỗ chân lông se khít đáng kể.</p>
                        </div>
                    </div>

                    <div class="blog-product-callout">
                        <div class="callout-image">
                            <img src="/images/kkm_prod_30.jpg" alt="Rubato Eye Cream">
                        </div>
                        <div class="callout-info">
                            <span class="callout-badge"><i class="fa-solid fa-gem"></i> Dòng Cao Cấp</span>
                            <h4>Kem Mắt Chống Nhăn Chuyên Sâu Rubato Peptide 25ml</h4>
                            <p>Xóa mờ rãnh nhăn cười, đánh tan bọng mắt thâm quầng với 8 loại peptide tự nhiên.</p>
                            <div class="callout-bottom">
                                <span class="price">780.000đ <del>920.000đ</del></span>
                                <a href="/product?id=30" class="callout-btn"><i class="fa-solid fa-cart-shopping"></i> Mua ngay</a>
                            </div>
                        </div>
                    </div>

                    <h2>Kết luận: Có xứng đáng với số tiền đầu tư?</h2>
                    <p>Với mức giá xấp xỉ 700k - 800k, bộ đôi Rubato hoàn toàn xứng đáng với từng đồng bạn bỏ ra. Nếu bạn đang muốn đầu tư nghiêm túc cho công cuộc chống lão hóa dài hạn, đây chính là sự lựa chọn số một hiện nay trên kệ hàng của KKM.</p>
                ',
            ],
        ];
    }

    // #region Cấu hình API, Xác thực Server-to-Server & Quản lý Cache Versioning
    /**
     * Request memory cache để tránh gọi HTTP nhiều lần trong 1 vòng đời request
     */
    private static array $requestMemoryCache = [];

    /**
     * Lấy URL gốc chuẩn hóa của Next.js Node.js Blog API (luôn kết thúc bằng /api)
     * Chỉ dùng cho giao tiếp nội bộ Server-to-Server, tuyệt đối không phơi bày ra HTML Client
     */
    public static function getApiUrl(): string
    {
        $raw = config('services.blog_api.url', 'http://127.0.0.1:3000/api');
        $raw = rtrim(trim((string) $raw), '/');
        if (!str_ends_with($raw, '/api')) {
            $raw .= '/api';
        }
        return $raw;
    }

    /**
     * Lấy URL gốc của Next.js Node.js Blog API
     */
    public function getApiBaseUrl(): string
    {
        return self::getApiUrl();
    }

    /**
     * Tạo HTTP client có gắn API Key bảo mật cho các thao tác ghi (POST/PUT/DELETE/Upload)
     */
    protected function authorizedHttp(int $timeout = 5)
    {
        $headers = [
            'Accept' => 'application/json',
        ];

        $apiKey = config('services.blog_api.key');
        if (!empty($apiKey)) {
            $headers['X-API-Key'] = $apiKey;
            $headers['Authorization'] = 'Bearer ' . $apiKey;
        }

        return Http::timeout($timeout)->withHeaders($headers);
    }

    /**
     * Lấy phiên bản Cache hiện tại của riêng phân hệ Blog
     */
    private function getCacheVersion(): int
    {
        try {
            return (int) Cache::get('kkm_blog_cache_version', 1);
        } catch (Throwable $e) {
            return 1;
        }
    }

    /**
     * Làm mới cache bài viết khi có thêm, sửa, xóa bằng kỹ thuật Cache Versioning
     * Không dùng Cache::flush() để bảo toàn bộ đếm RateLimiter và cache toàn hệ thống Laravel
     */
    public function XoaCacheBlog(): void
    {
        self::$requestMemoryCache = [];
        try {
            $nextVersion = $this->getCacheVersion() + 1;
            Cache::put('kkm_blog_cache_version', $nextVersion, 86400 * 30);
        } catch (Throwable $e) {
        }
    }
    // #endregion

    // #region Image Proxy & Chuẩn hóa Đường dẫn Ảnh (Ẩn 100% URL Backend API khỏi Trình duyệt)
    /**
     * Làm sạch chuỗi URL (ảnh bìa, avatar) chống chèn giao thức độc hại javascript:, data:text/html, data:image/svg
     */
    public static function cleanUrl(?string $url, string $fallback = ''): string
    {
        if (empty($url) || !is_string($url)) {
            return $fallback;
        }

        $trimmed = trim($url);
        $decoded = html_entity_decode($trimmed, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $normalized = strtolower(preg_replace('/[\x00-\x20]+/', '', $decoded));

        if (
            str_starts_with($normalized, 'javascript:') ||
            str_starts_with($normalized, 'vbscript:') ||
            str_starts_with($normalized, 'data:text/') ||
            str_starts_with($normalized, 'data:image/svg') ||
            str_starts_with($normalized, 'data:application/')
        ) {
            return $fallback;
        }

        return str_replace(['"', "'", '<', '>', '\\', "\r", "\n"], '', $trimmed);
    }

    /**
     * Chuẩn hóa và phân giải URL hình ảnh để luôn hiển thị dưới tên miền nội bộ của Laravel
     * Che giấu hoàn toàn địa chỉ máy chủ Backend API (Vercel) khi người dùng bấm F12 Inspect
     */
    public static function getImageUrl(?string $thumbnail): string
    {
        $cleanThumb = self::cleanUrl($thumbnail);

        if (empty($cleanThumb)) {
            return asset('images/kkm_prod_1.jpg');
        }

        // 1. Nếu chuỗi chứa đường dẫn /api/images/{id} (dù là tương đối hay tuyệt đối trên Vercel), chuyển về Proxy nội bộ Laravel
        if (preg_match('#/api/images/([a-zA-Z0-9_\-\.]+)#', $cleanThumb, $matches)) {
            $imgId = basename($matches[1]);
            if (is_file(public_path('images/' . $imgId))) {
                return asset('images/' . $imgId);
            }
            return url('/blog/images/' . $imgId);
        }

        // 2. Nếu là URL hoàn chỉnh từ nguồn bên ngoài hợp lệ (ví dụ Unsplash) hoặc Base64 ảnh raster
        if (
            str_starts_with($cleanThumb, 'http://') ||
            str_starts_with($cleanThumb, 'https://') ||
            str_starts_with($cleanThumb, 'data:image/')
        ) {
            return $cleanThumb;
        }

        // 3. Nếu là tên file ảnh tĩnh hoặc mã ảnh MongoDB: kiểm tra kho ảnh nội bộ trước, nếu chưa có thì đi qua Route Proxy của Laravel
        $filename = basename($cleanThumb);
        if (is_file(public_path('images/' . $filename))) {
            return asset('images/' . $filename);
        }

        return url('/blog/images/' . $filename);
    }

    /**
     * Tải ngầm dữ liệu nhị phân hình ảnh từ Node.js API (Server-to-Server) có lưu đệm Cache
     * Phục vụ cho BlogController::serveImage()
     */
    public function LayAnhTuApi(string $identifier): ?array
    {
        $safeId = basename(trim($identifier));
        if (empty($safeId)) {
            return null;
        }

        $cacheKey = 'kkm_blog_img_bin_' . md5($safeId);
        try {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && !empty($cached['body'])) {
                return [
                    'body' => base64_decode($cached['body']),
                    'mime' => $cached['mime'] ?? 'image/jpeg',
                ];
            }
        } catch (Throwable $e) {
        }

        try {
            $response = Http::timeout(4)->get($this->getApiBaseUrl() . '/images/' . urlencode($safeId));
            if ($response->successful() && strlen($response->body()) > 0) {
                $mime = strtolower(trim(explode(';', (string) $response->header('Content-Type'))[0]));
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($mime, $allowedMimes, true)) {
                    $mime = 'image/jpeg';
                }

                try {
                    Cache::put($cacheKey, [
                        'body' => base64_encode($response->body()),
                        'mime' => $mime,
                    ], 600);
                } catch (Throwable $e) {
                }

                return [
                    'body' => $response->body(),
                    'mime' => $mime,
                ];
            }
        } catch (Throwable $e) {
        }

        return null;
    }
    // #endregion

    // #region Bộ lọc Khử trùng Đa Lớp Chống Stored XSS & DOM XSS (cleanHtml & formatBlogContent)
    /**
     * Khử trùng mã HTML đa lượt (Multi-Pass Sanitizer) để triệt tiêu Stored XSS
     * Chống kỹ thuật lồng thẻ (<scr<script>ipt>), thuộc tính ngăn cách bằng dấu / và mã hóa HTML Entity
     */
    public static function cleanHtml(?string $html): string
    {
        if (empty($html)) {
            return '';
        }

        $sanitized = mb_substr($html, 0, 200000);

        $dangerousTags = [
            'script', 'iframe', 'object', 'embed', 'applet', 'style',
            'form', 'input', 'textarea', 'button', 'select', 'option',
            'meta', 'link', 'base', 'svg', 'math', 'template', 'frameset', 'frame',
        ];

        // Vòng lặp đa lượt xóa triệt để các thẻ độc hại lồng nhau và thuộc tính sự kiện on*
        $maxIterations = 5;
        do {
            $previous = $sanitized;

            foreach ($dangerousTags as $tag) {
                $sanitized = preg_replace('#<' . $tag . '\b[^>]*>(.*?)</' . $tag . '\s*>#is', '', $sanitized);
                $sanitized = preg_replace('#</?' . $tag . '\b[^>]*\/?>#is', '', $sanitized);
            }

            // Loại bỏ mọi thuộc tính sự kiện on* (kể cả khi ngăn cách bằng khoảng trắng, dấu / hoặc dấu nháy)
            $sanitized = preg_replace('#(?:\s|/|["\'])+on[a-zA-Z0-9_-]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)#i', ' ', $sanitized);

            // Loại bỏ các thuộc tính thực thi ngầm nguy hiểm
            $sanitized = preg_replace('#(?:\s|/|["\'])+(?:srcdoc|formaction|xlink:href)\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)#i', ' ', $sanitized);

            $maxIterations--;
        } while ($sanitized !== $previous && $maxIterations > 0);

        // Kiểm tra và lọc giao thức trong thuộc tính href / src / action (giải mã HTML entities trước khi kiểm tra)
        $sanitized = preg_replace_callback(
            '#(href|src|action)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))#i',
            function (array $matches): string {
                $attr = $matches[1];
                $rawVal = $matches[2] ?? ($matches[3] ?? ($matches[4] ?? ''));
                $safeVal = self::cleanUrl($rawVal, '#');
                return $attr . '="' . $safeVal . '"';
            },
            $sanitized
        );

        // Danh sách các thẻ HTML an toàn cho hiển thị bài viết blog
        $allowedTags = '<p><h1><h2><h3><h4><h5><h6><strong><b><em><i><u><del><s><ul><ol><li><a><img><blockquote><pre><code><table><thead><tbody><tr><th><td><div><span><figure><figcaption><hr><br>';

        return trim(strip_tags($sanitized, $allowedTags));
    }

    /**
     * Khử trùng mã độc XSS và chuyển đổi toàn bộ đường dẫn ảnh sang domain nội bộ của Laravel
     * Đảm bảo không bao giờ lộ URL máy chủ Backend API (Vercel) trong mã nguồn HTML
     */
    public static function formatBlogContent(string $content): string
    {
        // 1. Khử trùng mã độc XSS trước khi hiển thị
        $content = self::cleanHtml($content);

        // 2. Nếu trong nội dung có chứa link trực tiếp tới /api/images/{id}, chuyển về đường dẫn nội bộ của Laravel
        $content = preg_replace_callback(
            '#src=["\'](?:https?://[^"\']+)?/api/images/([a-zA-Z0-9_\-\.]+)["\']#i',
            function (array $m): string {
                $file = basename($m[1]);
                $url = is_file(public_path('images/' . $file))
                    ? asset('images/' . $file)
                    : url('/blog/images/' . $file);
                return 'src="' . $url . '"';
            },
            $content
        );

        // 3. Chuẩn hóa các đường dẫn ảnh tương đối /images/{file} sang asset nội bộ hoặc route proxy của Laravel
        return preg_replace_callback(
            '/src=["\'](?:\/images\/|images\/)([a-zA-Z0-9_\-\.]+)["\']/',
            function (array $m): string {
                $file = basename($m[1]);
                $url = is_file(public_path('images/' . $file))
                    ? asset('images/' . $file)
                    : url('/blog/images/' . $file);
                return 'src="' . $url . '"';
            },
            $content
        );
    }

    /**
     * Tải file ảnh lên Node.js API để lưu trữ trực tiếp trong MongoDB (Collection BlogImage)
     */
    public function uploadHinhAnh(mixed $file): ?string
    {
        if (!$file) {
            return null;
        }

        try {
            $apiUrl = $this->getApiBaseUrl() . '/upload';

            if ($file instanceof UploadedFile) {
                $response = $this->authorizedHttp(6)
                    ->attach(
                        'file',
                        file_get_contents($file->getRealPath()),
                        $file->getClientOriginalName(),
                        ['Content-Type' => $file->getClientMimeType() ?: 'image/jpeg']
                    )
                    ->post($apiUrl);
            } elseif (is_string($file) && (str_starts_with($file, 'data:image') || file_exists($file))) {
                if (file_exists($file)) {
                    $mime = mime_content_type($file) ?: 'image/jpeg';
                    $data = base64_encode(file_get_contents($file));
                    $filename = basename($file);
                } else {
                    $mime = 'image/jpeg';
                    $data = $file;
                    $filename = 'image_' . time() . '.jpg';
                }

                $response = $this->authorizedHttp(6)->post($apiUrl, [
                    'filename' => $filename,
                    'contentType' => $mime,
                    'data' => $data,
                ]);
            } else {
                return null;
            }

            if ($response->successful()) {
                $url = $response->json('url');
                if ($url) {
                    return $url;
                }
            }
        } catch (Throwable $e) {
            // Node.js API upload offline
        }

        return null;
    }
    // #endregion

    // #region Truy vấn, Tìm kiếm & Kiểm định Toàn vẹn Dữ liệu Bài viết (Chống Cache Poisoning)
    /**
     * Lấy danh sách bài viết từ MongoDB với Cache 60s (Tích hợp Cache Versioning)
     */
    public function DanhSachBaiViet(?string $category = null, ?string $search = null): Collection
    {
        $ver = $this->getCacheVersion();
        $cacheKey = "kkm_blog_v{$ver}_posts_" . md5(($category ?? '') . '_' . ($search ?? ''));
        if (isset(self::$requestMemoryCache[$cacheKey])) {
            return self::$requestMemoryCache[$cacheKey];
        }

        $cachedData = null;
        try {
            $cachedData = Cache::get($cacheKey);
            if ($cachedData instanceof \__PHP_Incomplete_Class || (!is_array($cachedData) && !($cachedData instanceof Collection))) {
                $cachedData = null;
                Cache::forget($cacheKey);
            }
        } catch (Throwable $e) {
            $cachedData = null;
        }

        if ($cachedData === null) {
            $collection = $this->fetchDanhSachBaiViet($category, $search);
            $arrayData = $collection->map(function ($item) {
                return (array) $item;
            })->all();
            try {
                Cache::put($cacheKey, $arrayData, 60);
            } catch (Throwable $e) {
            }
            $result = $collection;
        } else {
            $items = is_array($cachedData) ? $cachedData : $cachedData->all();
            $result = collect($items)->map(function ($item) {
                return (object) $item;
            });
        }

        self::$requestMemoryCache[$cacheKey] = $result;
        return $result;
    }

    /**
     * Xác thực tính toàn vẹn của dữ liệu bài viết để chống đầu độc bộ nhớ đệm (Cache Poisoning)
     */
    public static function isValidPostObject(mixed $item): bool
    {
        if (!is_array($item) && !is_object($item)) {
            return false;
        }

        $obj = (object) $item;

        // 1. Tiêu đề bắt buộc là chuỗi hợp lệ (1 .. 300 ký tự)
        if (empty($obj->title) || !is_string($obj->title) || mb_strlen($obj->title) > 300) {
            return false;
        }

        // 2. Slug bắt buộc là chuỗi định danh an toàn (1 .. 320 ký tự, không chứa thẻ HTML hay ký tự điều khiển)
        if (
            empty($obj->slug) ||
            !is_string($obj->slug) ||
            mb_strlen($obj->slug) > 320 ||
            preg_match('/[<>"\'\r\n]/', $obj->slug)
        ) {
            return false;
        }

        // 3. Nếu có trường content thì phải là chuỗi và không vượt quá giới hạn an toàn
        if (isset($obj->content) && (!is_string($obj->content) || mb_strlen($obj->content) > 200000)) {
            return false;
        }

        return true;
    }

    /**
     * Fetch thực tế từ Next.js Node.js API kết nối MongoDB (Không dùng MySQL nội bộ)
     */
    private function fetchDanhSachBaiViet(?string $category = null, ?string $search = null): Collection
    {
        // 1. Gọi Next.js Node.js API kết nối MongoDB
        try {
            $queryParams = [];
            if ($category && $category !== 'all') {
                $queryParams['category'] = mb_substr($category, 0, 100);
            }
            if ($search) {
                $queryParams['q'] = mb_substr($search, 0, 100);
            }

            $response = Http::timeout(2)
                ->get($this->getApiBaseUrl() . '/posts', $queryParams);

            if ($response->successful()) {
                $items = $response->json('data', []);
                if (!empty($items) && is_array($items)) {
                    $validItems = collect($items)
                        ->filter(fn($item) => self::isValidPostObject($item))
                        ->map(function ($item) {
                            $obj = (object) $item;
                            if (!isset($obj->id) && isset($obj->_id)) {
                                $obj->id = $obj->_id;
                            }
                            unset($obj->_id, $obj->__v);
                            return $obj;
                        });

                    if ($validItems->isNotEmpty()) {
                        return $validItems;
                    }
                }
            }
        } catch (Throwable $e) {
            // Next.js API offline -> tiếp tục fallback dữ liệu tĩnh
        }

        // 2. Fallback sang Static data KKM khi Node.js API chưa bật (hoàn toàn không dùng MySQL)
        $posts = collect(self::getStaticBlogPosts())->map(function ($item) {
            return (object) $item;
        });

        if ($category && $category !== 'all') {
            $posts = $posts->where('category', $category);
        }

        if ($search) {
            $search = mb_strtolower($search);
            $posts = $posts->filter(function ($item) use ($search) {
                return str_contains(mb_strtolower($item->title), $search)
                    || str_contains(mb_strtolower($item->excerpt), $search);
            });
        }

        return $posts->values();
    }

    /**
     * Chi tiết bài viết theo Slug hoặc ID từ Next.js API (MongoDB)
     */
    public function ChiTietBaiViet(string|int $identifier): ?object
    {
        $ver = $this->getCacheVersion();
        $cacheKey = "kkm_blog_v{$ver}_detail_" . md5((string) $identifier);
        if (isset(self::$requestMemoryCache[$cacheKey])) {
            return self::$requestMemoryCache[$cacheKey];
        }

        $cachedData = null;
        try {
            $cachedData = Cache::get($cacheKey);
            if ($cachedData instanceof \__PHP_Incomplete_Class || (!is_array($cachedData) && !is_object($cachedData))) {
                $cachedData = null;
                Cache::forget($cacheKey);
            }
        } catch (Throwable $e) {
            $cachedData = null;
        }

        if ($cachedData === null) {
            $item = $this->fetchChiTietBaiViet($identifier);
            if ($item) {
                try {
                    Cache::put($cacheKey, (array) $item, 60);
                } catch (Throwable $e) {
                }
            }
            $result = $item;
        } else {
            $result = is_object($cachedData) ? $cachedData : (object) $cachedData;
        }

        if ($result && isset($result->content)) {
            $result->content = self::formatBlogContent($result->content);
        }

        self::$requestMemoryCache[$cacheKey] = $result;
        return $result;
    }

    /**
     * Fetch chi tiết từ Next.js Node.js API (MongoDB)
     */
    private function fetchChiTietBaiViet(string|int $identifier): ?object
    {
        // 1. Gọi Next.js Node.js API
        try {
            $safeIdentifier = mb_substr(trim((string) $identifier), 0, 150);
            $response = Http::timeout(2)
                ->get($this->getApiBaseUrl() . '/posts/' . urlencode($safeIdentifier));

            if ($response->successful()) {
                $item = $response->json('data');
                if ($item && self::isValidPostObject($item)) {
                    $obj = (object) $item;
                    if (!isset($obj->id) && isset($obj->_id)) {
                        $obj->id = $obj->_id;
                    }
                    unset($obj->_id, $obj->__v);
                    return $obj;
                }
            }
        } catch (Throwable $e) {
            // Next.js API offline -> Fallback dữ liệu tĩnh
        }

        // 2. Fallback Static Data (Không dùng MySQL)
        $staticPosts = collect(self::getStaticBlogPosts());
        $found = $staticPosts->first(function ($item) use ($identifier) {
            return $item['slug'] === $identifier || (string) $item['id'] === (string) $identifier;
        });

        return $found ? (object) $found : null;
    }
    // #endregion

    // #region Quản trị Bài viết (CRUD qua Node.js API - Lưu trữ MongoDB)
    /**
     * Thêm bài viết mới vào MongoDB qua Next.js Node.js API
     */
    public function ThemBaiViet(array $data): ?object
    {
        $this->XoaCacheBlog();
        if (empty($data['slug']) && !empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Nếu có upload ảnh bìa mới từ máy tính, tải lên Node.js API để lưu vào MongoDB
        if (!empty($data['thumbnail_file'])) {
            $uploadedUrl = $this->uploadHinhAnh($data['thumbnail_file']);
            if ($uploadedUrl) {
                $data['thumbnail'] = $uploadedUrl;
            }
            unset($data['thumbnail_file']);
        }

        // Làm sạch dữ liệu trước khi gửi sang API (chống Stored XSS & DOM XSS)
        if (isset($data['content'])) {
            $data['content'] = self::cleanHtml($data['content']);
        }
        if (isset($data['title'])) {
            $data['title'] = strip_tags((string) $data['title']);
        }
        if (isset($data['excerpt'])) {
            $data['excerpt'] = strip_tags((string) $data['excerpt']);
        }
        if (isset($data['thumbnail'])) {
            $data['thumbnail'] = self::cleanUrl((string) $data['thumbnail'], 'kkm_prod_1.jpg');
        }

        // Gửi qua Next.js Node.js API kết nối MongoDB (có xác thực API Key)
        try {
            $response = $this->authorizedHttp(5)->post($this->getApiBaseUrl() . '/posts', $data);
            if ($response->successful()) {
                $created = $response->json('data');
                $obj = (object) $created;
                if (!isset($obj->id) && isset($obj->_id)) {
                    $obj->id = $obj->_id;
                }
                return $obj;
            }
        } catch (Throwable $e) {
            // Next.js API offline
        }

        return null;
    }

    /**
     * Sửa bài viết trong MongoDB qua Next.js Node.js API
     */
    public function SuaBaiViet(string|int $id, array $data): bool
    {
        $this->XoaCacheBlog();

        // Nếu có upload ảnh bìa mới, tải lên Node.js API để cập nhật vào MongoDB
        if (!empty($data['thumbnail_file'])) {
            $uploadedUrl = $this->uploadHinhAnh($data['thumbnail_file']);
            if ($uploadedUrl) {
                $data['thumbnail'] = $uploadedUrl;
            }
            unset($data['thumbnail_file']);
        }

        // Làm sạch dữ liệu trước khi gửi sang API (chống Stored XSS & DOM XSS)
        if (isset($data['content'])) {
            $data['content'] = self::cleanHtml($data['content']);
        }
        if (isset($data['title'])) {
            $data['title'] = strip_tags((string) $data['title']);
        }
        if (isset($data['excerpt'])) {
            $data['excerpt'] = strip_tags((string) $data['excerpt']);
        }
        if (isset($data['thumbnail'])) {
            $data['thumbnail'] = self::cleanUrl((string) $data['thumbnail']);
        }

        // Gửi qua Next.js Node.js API kết nối MongoDB (có xác thực API Key)
        try {
            $response = $this->authorizedHttp(5)->put($this->getApiBaseUrl() . '/posts/' . urlencode((string) $id), $data);
            if ($response->successful()) {
                return true;
            }
        } catch (Throwable $e) {
            // Next.js API offline
        }

        return false;
    }

    /**
     * Xóa bài viết khỏi MongoDB qua Next.js Node.js API
     */
    public function XoaBaiViet(string|int $id): bool
    {
        $this->XoaCacheBlog();

        // Gửi lệnh xóa qua Next.js Node.js API kết nối MongoDB (có xác thực API Key)
        try {
            $response = $this->authorizedHttp(5)->delete($this->getApiBaseUrl() . '/posts/' . urlencode((string) $id));
            if ($response->successful()) {
                return true;
            }
        } catch (Throwable $e) {
            // Next.js API offline
        }

        return false;
    }
    // #endregion

    // #region Gợi ý Bài viết, Sản phẩm & Chuyên mục
    /**
     * Gợi ý các bài blog khác cho sidebar bên phải (Truy vấn từ MongoDB qua Node.js API)
     */
    public function BaiVietGoiY(string|int|null $currentId = null, int $limit = 4): Collection
    {
        $allPosts = $this->DanhSachBaiViet();

        return $allPosts->reject(function ($item) use ($currentId) {
            $id = $item->id ?? $item->_id ?? null;
            $slug = $item->slug ?? null;
            return (string) $id === (string) $currentId || (string) $slug === (string) $currentId;
        })
            ->sortByDesc(fn($item) => (int) ($item->views ?? 0))
            ->take($limit)
            ->values();
    }

    /**
     * Lấy bài viết tiếp theo để đọc liên tục (Continuous Reading Infinite Scroll)
     */
    public function BaiVietTiepTheo(string $currentSlug): ?object
    {
        $allPosts = $this->DanhSachBaiViet();
        if ($allPosts->isEmpty()) {
            return null;
        }

        $currentIndex = $allPosts->search(function ($item) use ($currentSlug) {
            return ($item->slug ?? '') === $currentSlug;
        });

        if ($currentIndex === false) {
            $nextPost = $allPosts->first();
        } else {
            $nextIndex = $currentIndex + 1;
            if ($nextIndex < $allPosts->count()) {
                $nextPost = $allPosts->get($nextIndex);
            } else {
                // Đã tới bài cuối, xoay vòng lại bài đầu tiên khác bài hiện tại
                $nextPost = $allPosts->first(fn($p) => ($p->slug ?? '') !== $currentSlug);
            }
        }

        if (!$nextPost) {
            return null;
        }

        return $this->ChiTietBaiViet($nextPost->slug ?? $nextPost->id);
    }

    /**
     * Sản phẩm khuyên dùng kèm bài viết cho sidebar
     */
    public function SanPhamKhuyenDung(int $limit = 3): Collection
    {
        try {
            if (Schema::hasTable('products')) {
                $products = Product::where('is_hot', true)->inRandomOrder()->limit($limit)->get();
                if ($products->isNotEmpty()) {
                    return $products;
                }
            }
        } catch (Throwable $e) {
            // Fallback
        }

        // Mock sản phẩm fallback nếu DB chưa có
        return collect([
            (object) [
                'id' => 1,
                'name' => 'Wecure Moisture Cream 50ml',
                'price' => 450000,
                'old_price' => 520000,
                'image' => 'kkm_prod_1.jpg',
                'rating' => 4.9,
            ],
            (object) [
                'id' => 2,
                'name' => 'Pink Rosa Serum Phục Hồi 30ml',
                'price' => 620000,
                'old_price' => 750000,
                'image' => 'kkm_prod_2.jpg',
                'rating' => 4.8,
            ],
            (object) [
                'id' => 30,
                'name' => 'Kem Mắt Rubato Peptide 25ml',
                'price' => 780000,
                'old_price' => 920000,
                'image' => 'kkm_prod_30.jpg',
                'rating' => 5.0,
            ],
        ]);
    }

    /**
     * Danh sách chuyên mục
     */
    public function TatCaChuyenMuc(): array
    {
        return [
            ['slug' => 'all', 'name' => 'Tất Cả Bài Viết', 'icon' => 'fa-list'],
            ['slug' => 'Sản Phẩm Mới', 'name' => 'Sản Phẩm Mới Ra Mắt', 'icon' => 'fa-sparkles'],
            ['slug' => 'Sản Phẩm Nên Mua', 'name' => 'Gợi Ý Nên Mua', 'icon' => 'fa-bag-shopping'],
            ['slug' => 'Bí Quyết Làm Đẹp', 'name' => 'Routine & Skincare Tips', 'icon' => 'fa-wand-magic-sparkles'],
            ['slug' => 'Đánh Giá Sản Phẩm', 'name' => 'Review Chuyên Sâu', 'icon' => 'fa-star'],
        ];
    }
    // #endregion
}
