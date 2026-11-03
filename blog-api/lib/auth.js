import { NextResponse } from 'next/server';

/**
 * Xác thực API Key cho các request ghi dữ liệu (POST, PUT, DELETE)
 * Hỗ trợ nhận qua header 'x-api-key' hoặc 'authorization: Bearer <key>'
 */
export function verifyApiKey(request) {
  const secretKey = process.env.BLOG_API_KEY;

  if (!secretKey) {
    return {
      authorized: false,
      response: NextResponse.json(
        {
          success: false,
          message: 'Lỗi cấu hình: Máy chủ chưa thiết lập biến môi trường BLOG_API_KEY.',
        },
        { status: 500 }
      ),
    };
  }

  const apiKeyHeader =
    request.headers.get('x-api-key') ||
    request.headers.get('authorization')?.replace(/^Bearer\s+/i, '');

  if (!apiKeyHeader || apiKeyHeader !== secretKey) {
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

