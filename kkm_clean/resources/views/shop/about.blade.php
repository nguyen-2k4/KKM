@extends('layouts.app')

@section('content')
<!-- Hero About Header -->
<section class="about-hero-section">
    <div class="container">
        <span class="about-hero-tag">ABOUT KKM COSMETICS</span>
        <h1 class="about-hero-title">Hành Trình Mang Vẻ Đẹp Chuẩn Hàn Đến Làn Da Việt</h1>
        <p class="about-hero-subtitle">KKM Korean Cosmetics - Thương hiệu phân phối mỹ phẩm chính hãng hàng đầu, nơi hội tụ những giải pháp chăm sóc da lành tính, khoa học và hiệu quả nhất từ Hàn Quốc.</p>
    </div>
</section>

<!-- Our Story Section -->
<section class="mau3-section">
    <div class="container">
        <div class="about-story-grid">
            <div class="about-story-img-wrapper">
                <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="KKM Korean Cosmetics Story">
            </div>
            <div class="about-story-content">
                <h2>Câu Chuyện Thương Hiệu KKM</h2>
                <p>Được thành lập từ tình yêu với triết lý chăm sóc da tự nhiên của Hàn Quốc, KKM mong muốn xóa bỏ nỗi lo lắng về các sản phẩm kém chất lượng, trôi nổi trên thị trường.</p>
                <p>Tất cả sản phẩm tại KKM đều được nhập khẩu chính ngạch 100%, có đầy đủ hóa đơn chứng từ và kiểm định nghiêm ngặt từ các thương hiệu uy tín như Wecure, Pink Rosa, Rubato, COSRX, Anua...</p>
                <p>Chúng tôi tin rằng mọi làn da đều xứng đáng được lắng nghe và nuôi dưỡng bằng những thành phần tinh túy nhất từ thiên nhiên.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Counter Banner -->
<section class="container">
    <div class="stats-counter-banner">
        <div class="stats-counter-grid">
            <div class="stat-counter-item">
                <strong>100%</strong>
                <span>Hàng Chính Ngạch</span>
            </div>
            <div class="stat-counter-item">
                <strong>50.000+</strong>
                <span>Khách Hàng Tin Dùng</span>
            </div>
            <div class="stat-counter-item">
                <strong>300+</strong>
                <span>Dòng Sản Phẩm Cao Cấp</span>
            </div>
            <div class="stat-counter-item">
                <strong>4.9 ★</strong>
                <span>Đánh Giá Hài Lòng</span>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="mau3-section">
    <div class="container">
        <div class="mau3-section-head text-center" style="justify-content:center; flex-direction:column; gap:8px;">
            <span style="font-size:12px; font-weight:800; color:#588B83; letter-spacing:2px;">GIÁ TRỊ CỐT LÕI</span>
            <h2>Tại Sao Bạn Nên Chọn KKM Cosmetics?</h2>
        </div>

        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon-box">
                    <i class="fa-solid fa-leaf"></i>
                </div>
                <h3>100% Thiên Nhiên & Lành Tính</h3>
                <p>Tuyển chọn các công thức không chứa cồn, không paraben, an toàn tối đa cho cả làn da nhạy cảm nhất.</p>
            </div>

            <div class="value-card">
                <div class="value-icon-box">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <h3>Chính Ngạch & Minh Bạch</h3>
                <p>Cam kết bồi hoàn 200% nếu phát hiện bất kỳ sản phẩm nào không chính hãng hoặc không rõ nguồn gốc.</p>
            </div>

            <div class="value-card">
                <div class="value-icon-box">
                    <i class="fa-solid fa-heart-pulse"></i>
                </div>
                <h3>Tư Vấn Chuyên Sâu 24/7</h3>
                <p>Đội ngũ chuyên viên tư vấn am hiểu làn da, đồng hành cùng bạn thiết lập chu trình dưỡng da chuẩn chỉnh nhất.</p>
            </div>
        </div>
    </div>
</section>
@endsection

