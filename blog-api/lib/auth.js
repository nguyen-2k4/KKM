import { NextResponse } from 'next/server';
import crypto from 'crypto';

// #region Xác thực Server-to-Server qua Shared API Key (Chống BOLA & Timing Attack)
/**
 * So sánh 2 chuỗi khóa bí mật bằng thuật toán hằng số thời gian (Constant-Time Comparison)
 * Ngăn chặn triệt để tấn công đo thời gian phản hồi (Timing Side-Channel Attack)
 */
function safeCompareKeys(providedKey, secretKey) {
  if (typeof providedKey !== 'string' || typeof secretKey !== 'string') {
    return false;
  }

  const bufA = Buffer.from(providedKey, 'utf8');
  const bufB = Buffer.from(secretKey, 'utf8');

  // Nếu độ dài khác nhau, vẫn thực hiện timingSafeEqual trên chính bufB để giữ thời gian xử lý đồng nhất
  if (bufA.length !== bufB.length) {
    crypto.timingSafeEqual(bufB, bufB);
    return false;
  }

  return crypto.timingSafeEqual(bufA, bufB);
}

/**
 * Xác thực API Key cho các request ghi/biến đổi dữ liệu (POST, PUT, DELETE)
 * Hỗ trợ nhận qua header 'x-api-key' hoặc 'authorization: Bearer <key>'
 */
export function verifyApiKey(request) {
  const secretKey = process.env.BLOG_API_KEY;

  if (!secretKey || secretKey.trim().length < 16) {
    return {
      authorized: false,
      response: NextResponse.json(
        {
          success: false,
          message: 'Lỗi cấu hình bảo mật máy chủ: Khóa xác thực chưa sẵn sàng.',
        },
        { status: 500 }
      ),
    };
  }

  const rawHeader =
    request.headers.get('x-api-key') ||
    request.headers.get('authorization')?.replace(/^Bearer\s+/i, '') ||
    '';

  const apiKeyHeader = String(rawHeader).trim();

  if (!apiKeyHeader || !safeCompareKeys(apiKeyHeader, secretKey.trim())) {
    return {
      authorized: false,
      response: NextResponse.json(
        {
          success: false,
          message: 'Truy cập bị từ chối: Thiếu hoặc sai API Key (401 Unauthorized).',
        },
        { status: 401 }
      ),
    };
  }

  return { authorized: true };
}
// #endregion
