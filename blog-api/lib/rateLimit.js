import { NextResponse } from 'next/server';

// #region Cấu hình Bộ nhớ Lưu trữ Rate Limit & Chống Tràn RAM (FIFO Eviction)
const ipRequests = new Map();
const MAX_TRACKED_IPS = 2000;

/**
 * Trích xuất địa chỉ IP thực tế của Client một cách an toàn
 * Ưu tiên các header xác thực từ hạ tầng Vercel / Cloudflare trước khi đọc x-forwarded-for
 */
function extractClientIp(request) {
  const vercelIp = request.headers.get('x-vercel-forwarded-for');
  if (vercelIp) {
    return vercelIp.split(',')[0].trim();
  }

  const cfIp = request.headers.get('cf-connecting-ip');
  if (cfIp) {
    return cfIp.trim();
  }

  const realIp = request.headers.get('x-real-ip');
  if (realIp) {
    return realIp.trim();
  }

  const forwardedFor = request.headers.get('x-forwarded-for');
  if (forwardedFor) {
    const parts = forwardedFor.split(',').map((ip) => ip.trim()).filter(Boolean);
    // Lấy IP cuối cùng được proxy ghi nhận để hạn chế giả mạo IP ở đầu chuỗi
    return parts[parts.length - 1] || 'unknown-ip';
  }

  return 'unknown-ip';
}

/**
 * Dọn dẹp bộ nhớ Map định kỳ và cưỡng bức xóa bản ghi cũ nhất (FIFO) nếu bị spam IP giả
 */
function enforceMemoryCap(now) {
  if (ipRequests.size < MAX_TRACKED_IPS) {
    return;
  }

  // Bước 1: Xóa các bản ghi đã hết hạn thời gian cửa sổ
  for (const [key, val] of ipRequests.entries()) {
    if (now > val.resetTime) {
      ipRequests.delete(key);
    }
  }

  // Bước 2: Nếu vẫn đầy do tấn công IP Spoofing đồng thời, xóa 20% bản ghi cũ nhất (FIFO)
  if (ipRequests.size >= MAX_TRACKED_IPS) {
    const toEvict = Math.ceil(MAX_TRACKED_IPS * 0.2);
    let removed = 0;
    for (const key of ipRequests.keys()) {
      ipRequests.delete(key);
      removed++;
      if (removed >= toEvict) break;
    }
  }
}
// #endregion

// #region Kiểm tra & Áp dụng Giới hạn Tần suất Gọi API (Rate Limiting Middleware)
/**
 * Giới hạn tần suất gọi API (Rate Limiting) trên bộ nhớ Edge/Serverless
 * Mặc định: tối đa 60 requests / 1 phút cho mỗi địa chỉ IP
 */
export function checkRateLimit(request, limit = 60, windowMs = 60000) {
  const ip = extractClientIp(request);
  const now = Date.now();

  enforceMemoryCap(now);

  const record = ipRequests.get(ip) || { count: 0, resetTime: now + windowMs };

  if (now > record.resetTime) {
    record.count = 1;
    record.resetTime = now + windowMs;
  } else {
    record.count += 1;
  }

  ipRequests.set(ip, record);

  const remaining = Math.max(0, limit - record.count);
  const retryAfterSeconds = Math.max(1, Math.ceil((record.resetTime - now) / 1000));

  if (record.count > limit) {
    return {
      allowed: false,
      response: NextResponse.json(
        {
          success: false,
          message: 'Bạn đã gửi quá nhiều yêu cầu. Vui lòng thử lại sau ít phút (429 Too Many Requests).',
          retry_after_seconds: retryAfterSeconds,
        },
        {
          status: 429,
          headers: {
            'Retry-After': String(retryAfterSeconds),
            'X-RateLimit-Limit': String(limit),
            'X-RateLimit-Remaining': '0',
          },
        }
      ),
    };
  }

  return {
    allowed: true,
    remaining,
  };
}
// #endregion
