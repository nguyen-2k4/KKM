import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogImage from '@/models/BlogImage';
import { memoryStore } from '@/lib/memoryStore';
import { verifyApiKey } from '@/lib/auth';
import { checkRateLimit } from '@/lib/rateLimit';
import path from 'path';

// #region Cấu hình Giới hạn Kích thước & Kiểm định Chữ ký Nhị phân (Magic Bytes Inspection)
const MAX_FILE_SIZE = 3 * 1024 * 1024; // Giới hạn tối đa 3MB mỗi ảnh
const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

/**
 * Kiểm tra Magic Bytes thực tế của Buffer ảnh để chống giả mạo Content-Type Header
 * - JPEG: FF D8 FF
 * - PNG : 89 50 4E 47 0D 0A 1A 0A
 * - WEBP: "RIFF" (0..3) + "WEBP" (8..11)
 */
function detectMimeFromMagicBytes(buffer) {
  if (!buffer || !Buffer.isBuffer(buffer) || buffer.length < 12) {
    return null;
  }

  // 1. Kiểm tra chữ ký JPEG (FF D8 FF)
  if (buffer[0] === 0xff && buffer[1] === 0xd8 && buffer[2] === 0xff) {
    return 'image/jpeg';
  }

  // 2. Kiểm tra chữ ký PNG (89 50 4E 47 0D 0A 1A 0A)
  if (
    buffer[0] === 0x89 &&
    buffer[1] === 0x50 &&
    buffer[2] === 0x4e &&
    buffer[3] === 0x47 &&
    buffer[4] === 0x0d &&
    buffer[5] === 0x0a &&
    buffer[6] === 0x1a &&
    buffer[7] === 0x0a
  ) {
    return 'image/png';
  }

  // 3. Kiểm tra chữ ký WEBP ("RIFF" .... "WEBP")
  if (
    buffer.toString('ascii', 0, 4) === 'RIFF' &&
    buffer.toString('ascii', 8, 12) === 'WEBP'
  ) {
    return 'image/webp';
  }

  return null;
}
// #endregion

// #region API Tải Ảnh Lên MongoDB có Kiểm tra API Key & Magic Bytes (POST /api/upload)
export async function POST(request) {
  // 1. Giới hạn tần suất Upload (tối đa 20 lần / phút / IP) chống làm đầy bộ nhớ
  const rateLimit = checkRateLimit(request, 20, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // 2. Xác thực quyền truy cập qua API Key (Timing-Safe)
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  try {
    const contentType = request.headers.get('content-type') || '';
    let filename = 'blog_image.jpg';
    let buffer = null;

    if (contentType.includes('multipart/form-data')) {
      const formData = await request.formData();
      const file = formData.get('file') || formData.get('image') || formData.get('thumbnail');

      if (!file) {
        return NextResponse.json(
          { success: false, message: 'Vui lòng chọn file hình ảnh để tải lên.' },
          { status: 400 }
        );
      }

      filename = file.name || 'uploaded_image.jpg';
      if (file.size > MAX_FILE_SIZE) {
        return NextResponse.json(
          { success: false, message: 'Kích thước file vượt quá giới hạn tối đa 3MB.' },
          { status: 400 }
        );
      }

      const arrayBuffer = await file.arrayBuffer();
      buffer = Buffer.from(arrayBuffer);
    } else {
      const body = (await request.json()) || {};
      if (!body.data || typeof body.data !== 'string') {
        return NextResponse.json(
          { success: false, message: 'Dữ liệu ảnh không hợp lệ (thiếu trường data).' },
          { status: 400 }
        );
      }

      filename = String(body.filename || 'image.jpg');
      let rawData = body.data;
      if (rawData.startsWith('data:')) {
        const parts = rawData.split(',');
        rawData = parts[1] || '';
      }

      buffer = Buffer.from(rawData, 'base64');
    }

    // 3. Kiểm tra kích thước thực tế của Buffer nhị phân
    if (!buffer || buffer.length === 0 || buffer.length > MAX_FILE_SIZE) {
      return NextResponse.json(
        { success: false, message: 'Dung lượng ảnh không hợp lệ hoặc vượt quá giới hạn 3MB.' },
        { status: 400 }
      );
    }

    // 4. Xác thực định dạng thực tế bằng Magic Bytes (Chặn triệt để file SVG/HTML/Script giả mạo đuôi .jpg)
    const detectedMime = detectMimeFromMagicBytes(buffer);
    if (!detectedMime || !ALLOWED_MIME_TYPES.includes(detectedMime)) {
      return NextResponse.json(
        {
          success: false,
          message: 'Nội dung nhị phân của file không phải là ảnh hợp lệ. Chỉ chấp nhận JPG, PNG, WEBP chuẩn.',
        },
        { status: 400 }
      );
    }

    const base64Data = buffer.toString('base64');
    const fileSize = buffer.length;

    // 5. Làm sạch tên file chống Path Traversal
    const baseNameOnly = path.basename(filename).replace(/[^a-zA-Z0-9._-]/g, '_').slice(0, 120);
    const safeFilename = baseNameOnly || `img_${Date.now()}.jpg`;

    // 6. Lưu vào MongoDB (hoặc Memory Store nếu DB chưa sẵn sàng)
    try {
      await connectToDatabase();
      const newImage = await BlogImage.create({
        filename: safeFilename,
        contentType: detectedMime,
        data: base64Data,
        size: fileSize,
      });

      const imageId = (newImage.id || newImage._id).toString();
      return NextResponse.json(
        {
          success: true,
          message: 'Tải ảnh lên MongoDB thành công.',
          url: `/api/images/${imageId}`,
          id: imageId,
          filename: safeFilename,
          source: 'mongodb',
        },
        { status: 201 }
      );
    } catch (dbErr) {
      const saved = memoryStore.saveImage({
        filename: safeFilename,
        contentType: detectedMime,
        data: base64Data,
        size: fileSize,
      });

      return NextResponse.json(
        {
          success: true,
          message: 'Đã lưu ảnh tạm vào bộ nhớ (MongoDB chưa sẵn sàng).',
          url: `/api/images/${saved.id}`,
          id: saved.id,
          filename: safeFilename,
          source: 'memory_fallback',
        },
        { status: 201 }
      );
    }
  } catch (error) {
    console.error('[POST /api/upload] Internal Error:', error);
    return NextResponse.json(
      { success: false, message: 'Đã xảy ra lỗi khi xử lý tải ảnh lên.' },
      { status: 500 }
    );
  }
}
// #endregion
