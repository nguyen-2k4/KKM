import { NextResponse } from 'next/server';

const ipRequests = new Map();

/**
 * Giới hạn tần suất gọi API (Rate Limiting) trên bộ nhớ Edge/Serverless
 * Mặc định: tối đa 60 requests / 1 phút cho mỗi địa chỉ IP
 */
export function checkRateLimit(request, limit = 60, windowMs = 60000) {
  const forwardedFor =
    request.headers.get('x-forwarded-for') ||
    request.headers.get('x-real-ip') ||
    'unknown-ip';
  const ip = forwardedFor.split(',')[0].trim();

  const now = Date.now();
  const record = ipRequests.get(ip) || { count: 0, resetTime: now + windowMs };

  if (now > record.resetTime) {
    record.count = 1;
    record.resetTime = now + windowMs;
  } else {
    record.count += 1;
  }

  ipRequests.set(ip, record);

  // Tự động dọn dẹp các IP đã hết hạn khi danh sách vượt quá 2000 mục
  if (ipRequests.size > 2000) {
    for (const [k, v] of ipRequests.entries()) {
      if (now > v.resetTime) ipRequests.delete(k);
    }
  }

  if (record.count > limit) {
    return {
      allowed: false,
      response: NextResponse.json(
        {
          success: false,
          message: 'Bạn đã gửi quá nhiều yêu cầu. Vui lòng thử lại sau ít phút (429 Too Many Requests).',
        },
        { status: 429 }
      ),
    };
  }

  return { allowed: true };
}

