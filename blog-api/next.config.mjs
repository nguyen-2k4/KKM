// #region Cấu hình Bảo mật HTTP Headers & Chính sách CORS (Chống Rò rỉ Thông tin & Clickjacking)
const allowedOrigin = process.env.ALLOWED_ORIGIN || '';

/** @type {import('next').NextConfig} */
const nextConfig = {
  reactStrictMode: true,
  poweredByHeader: false, // Ẩn header X-Powered-By: Next.js để chống trinh sát phiên bản framework

  async headers() {
    const corsHeaders = [
      { key: 'Access-Control-Allow-Origin', value: allowedOrigin || '*' },
      { key: 'Access-Control-Allow-Methods', value: 'GET,POST,PUT,DELETE,OPTIONS' },
      { key: 'Access-Control-Allow-Headers', value: 'X-API-Key, Authorization, Content-Type, Accept' },
      { key: 'X-Content-Type-Options', value: 'nosniff' },
      { key: 'X-Frame-Options', value: 'DENY' },
      { key: 'Referrer-Policy', value: 'strict-origin-when-cross-origin' },
      { key: 'Permissions-Policy', value: 'camera=(), microphone=(), geolocation=()' },
    ];

    // Chỉ bật Allow-Credentials khi ALLOWED_ORIGIN được cấu hình cụ thể (khác '*'), tuân thủ chuẩn W3C CORS
    if (allowedOrigin && allowedOrigin !== '*') {
      corsHeaders.push({ key: 'Access-Control-Allow-Credentials', value: 'true' });
    }

    return [
      {
        source: '/api/:path*',
        headers: corsHeaders,
      },
    ];
  },
};

export default nextConfig;
// #endregion
