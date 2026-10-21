@extends('layouts.app')

@section('content')
<style>
.kkm-about-hero {
    background: var(--sage);
    padding: 64px 24px;
    text-align: center;
    border-bottom: 1px solid var(--border);
}
.kkm-about-hero-inner {
    max-width: 820px;
    margin: 0 auto;
}
.kkm-about-hero-title {
    font-size: 38px;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.3;
    margin-bottom: 16px;
}
.kkm-about-hero-sub {
    font-size: 17px;
    color: #475c4c;
    line-height: 1.65;
}

/* Story Section */
.kkm-story-wrap {
    max-width: 1200px;
    margin: 0 auto;
    padding: 72px 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 48px;
    align-items: center;
}
@media (max-width: 850px) {
    .kkm-story-wrap {
        grid-template-columns: 1fr;
        gap: 32px;
    }
}
.kkm-story-img-box {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 28px;
    padding: 20px;
    box-shadow: 0 12px 35px rgba(37, 75, 56, 0.08);
}
.kkm-story-img-box img {
    width: 100%;
    border-radius: 20px;
    object-fit: cover;
    max-height: 460px;
}
.kkm-story-content h2 {
    font-size: 30px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 20px;
    line-height: 1.3;
}
.kkm-story-content p {
    font-size: 15.5px;
    line-height: 1.7;
    color: #475c4c;
    margin-bottom: 16px;
}

/* Stats Counter Banner */
.kkm-stats-banner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px 64px;
}
.kkm-stats-grid {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 36px 20px;
    box-shadow: 0 10px 30px rgba(37, 75, 56, 0.05);
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    text-align: center;
}
@media (max-width: 768px) {
    .kkm-stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }
}
.kkm-stat-num {
    font-size: 36px;
    font-weight: 800;
    color: var(--forest);
    line-height: 1;
    margin-bottom: 8px;
}
.kkm-stat-label {
    font-size: 14px;
    color: var(--muted);
    font-weight: 500;
}

/* Core Values */
.kkm-values-wrap {
    background: #f0f4eb;
    padding: 72px 24px;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
}
.kkm-values-grid {
    max-width: 1200px;
    margin: 36px auto 0;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
@media (max-width: 800px) {
    .kkm-values-grid {
        grid-template-columns: 1fr;
    }
}
.kkm-value-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 32px 24px;
    box-shadow: 0 10px 25px rgba(37, 75, 56, 0.05);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.kkm-value-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 35px rgba(37, 75, 56, 0.12);
}
.kkm-value-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: var(--sage);
    color: var(--forest);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 18px;
}
.kkm-value-card h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 10px;
}
.kkm-value-card p {
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--muted);
}
</style>

<!-- Hero Section -->
<section class="kkm-about-hero">
    <div class="kkm-about-hero-inner">
        <p class="kkm-section-kicker">VỀ CHÚNG TÔI</p>
        <h1 class="kkm-about-hero-title">Hành Trình Mang Vẻ Đẹp Thuần Khiết Đến Làn Da Bạn</h1>
        <p class="kkm-about-hero-sub">
            KKM tự hào là địa chỉ phân phối mỹ phẩm chăm sóc da và trang điểm chính hãng từ Hàn Quốc, nơi hội tụ những giải pháp lành tính, khoa học và tinh tế nhất.
        </p>
    </div>
</section>

<!-- Story Section -->
<section class="kkm-story-wrap">
    <div class="kkm-story-img-box">
        <img src="{{ asset('images/kkm_prod_1.jpg') }}" alt="Câu chuyện thương hiệu KKM">
    </div>
    <div class="kkm-story-content">
        <p class="kkm-section-kicker">KHỞI NGUỒN</p>
        <h2>Câu chuyện thương hiệu KKM</h2>
        <p>
            Được thành lập từ niềm đam mê với triết lý chăm sóc da tự nhiên và an lành từ Hàn Quốc, KKM mong muốn mang lại giải pháp làm đẹp không chỉ hiệu quả mà còn bền vững cho làn da phụ nữ Việt.
        </p>
        <p>
            Mỗi sản phẩm tại KKM đều được nhập khẩu chính ngạch 100%, có đầy đủ hóa đơn chứng từ, kiểm định nghiêm ngặt từ các thương hiệu uy tín như Wecure, Pink Rosa, Rubato, COSRX, Anua...
        </p>
        <p>
            Chúng tôi tin rằng: vẻ đẹp tinh tế nhất luôn bắt đầu từ việc thấu hiểu và yêu thương làn da nguyên bản của chính mình.
        </p>
        <div style="margin-top:24px;">
            <a href="{{ route('products') }}" class="pill-btn-forest">
                Khám phá các sản phẩm KKM
            </a>
        </div>
    </div>
</section>

<!-- Stats Counter -->
<section class="kkm-stats-banner">
    <div class="kkm-stats-grid">
        <div>
            <div class="kkm-stat-num">100%</div>
            <div class="kkm-stat-label">Hàng Chính Ngạch</div>
        </div>
        <div>
            <div class="kkm-stat-num">50.000+</div>
            <div class="kkm-stat-label">Khách Hàng Tin Dùng</div>
        </div>
        <div>
            <div class="kkm-stat-num">300+</div>
            <div class="kkm-stat-label">Mỹ Phẩm Cao Cấp</div>
        </div>
        <div>
            <div class="kkm-stat-num">4.9 ★</div>
            <div class="kkm-stat-label">Đánh Giá Hài Lòng</div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="kkm-values-wrap">
    <div style="text-align:center; max-width:700px; margin:0 auto;">
        <p class="kkm-section-kicker">GIÁ TRỊ CỐT LÕI</p>
        <h2 class="kkm-section-title">Tại sao bạn nên chọn KKM?</h2>
    </div>

    <div class="kkm-values-grid">
        <div class="kkm-value-card">
            <div class="kkm-value-icon"><i class="fa-solid fa-leaf"></i></div>
            <h3>100% Thiên Nhiên & Lành Tính</h3>
            <p>Tuyển chọn công thức dưỡng da dịu nhẹ, an toàn tối đa cho cả những làn da mẫn cảm và dễ kích ứng.</p>
        </div>

        <div class="kkm-value-card">
            <div class="kkm-value-icon"><i class="fa-solid fa-certificate"></i></div>
            <h3>Chính Hãng & Minh Bạch</h3>
            <p>Cam kết bồi hoàn 200% nếu phát hiện hàng giả, hàng nhái hoặc không rõ nguồn gốc xuất xứ.</p>
        </div>

        <div class="kkm-value-card">
            <div class="kkm-value-icon"><i class="fa-solid fa-heart-pulse"></i></div>
            <h3>Tư Vấn Chu Đáo 24/7</h3>
            <p>Đội ngũ chuyên viên am hiểu cấu trúc da, đồng hành gợi ý chu trình dưỡng da chuẩn chỉnh nhất cho bạn.</p>
        </div>
    </div>
</section>
@endsection
