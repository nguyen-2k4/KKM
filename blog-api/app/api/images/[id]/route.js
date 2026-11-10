import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogImage from '@/models/BlogImage';
import mongoose from 'mongoose';
import { memoryStore } from '@/lib/memoryStore';
import { checkRateLimit } from '@/lib/rateLimit';
import fs from 'fs';
import path from 'path';

// #region Cấu hình Danh sách Trắng Định dạng Ảnh & Chống Path Traversal
const SAFE_IMAGE_FILENAME_REGEX = /^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp|gif)$/i;
const ALLOWED_MIME_MAP = {
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.png': 'image/png',
  '.webp': 'image/webp',
  '.gif': 'image/gif',
};
// #endregion

// #region API Phục vụ Hình ảnh An toàn từ MongoDB & Thư mục Tĩnh (GET /api/images/[id])
export async function GET(request, { params }) {
  // 1. Áp dụng Rate Limiting (tối đa 120 requests / phút / IP)
  const rateLimit = checkRateLimit(request, 120, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // 2. Làm sạch tham số id và cắt bỏ mọi ký tự điều hướng thư mục (Chống Path Traversal & NoSQL Injection)
  const rawId = String(params?.id || '').trim().slice(0, 150);
  const safeBasename = path.basename(rawId);

  if (!safeBasename || safeBasename !== rawId || rawId.includes('..')) {
    return NextResponse.json(
      { success: false, message: 'Tên file hoặc mã hình ảnh không hợp lệ.' },
      { status: 400 }
    );
  }

  try {
    let imageRecord = null;
    let connected = false;

    // 3. Thử lấy từ MongoDB theo _id hoặc filename (sử dụng toán tử an toàn $eq)
    try {
      await connectToDatabase();
      connected = true;

      if (mongoose.Types.ObjectId.isValid(safeBasename)) {
        imageRecord = await BlogImage.findById(safeBasename);
      }
      if (!imageRecord) {
        imageRecord = await BlogImage.findOne({ filename: { $eq: safeBasename } });
      }
    } catch (dbErr) {
      // MongoDB offline hoặc chưa khởi động
    }

    // 4. Thử lấy từ Memory Store
    if (!imageRecord) {
      imageRecord = memoryStore.getImage(safeBasename);
    }

    // 5. Chỉ tìm đọc trong kho ảnh public/images/ nếu tên file khớp hoàn toàn Regex ảnh an toàn (Cấm tuyệt đối .svg, .env, ..)
    if (!imageRecord && SAFE_IMAGE_FILENAME_REGEX.test(safeBasename)) {
      const candidateDirs = [
        path.resolve(process.cwd(), '..', 'public', 'images'),
        path.resolve(process.cwd(), 'public', 'images'),
        path.resolve('c:/xampp/htdocs/kkm_clean/public/images'),
      ];

      let validPublicFilePath = null;
      for (const baseDir of candidateDirs) {
        const resolvedCandidate = path.resolve(baseDir, safeBasename);
        // Kiểm tra Directory Jail: đường dẫn sau khi phân giải bắt buộc phải nằm bên trong baseDir
        if (
          resolvedCandidate.startsWith(baseDir + path.sep) &&
          fs.existsSync(resolvedCandidate) &&
          fs.statSync(resolvedCandidate).isFile()
        ) {
          validPublicFilePath = resolvedCandidate;
          break;
        }
      }

      if (validPublicFilePath) {
        const fileBuffer = fs.readFileSync(validPublicFilePath);
        const base64Data = fileBuffer.toString('base64');
        const ext = path.extname(safeBasename).toLowerCase();
        const mime = ALLOWED_MIME_MAP[ext] || 'image/jpeg';

        if (connected) {
          try {
            imageRecord = await BlogImage.findOneAndUpdate(
              { filename: { $eq: safeBasename } },
              {
                filename: safeBasename,
                contentType: mime,
                data: base64Data,
                size: fileBuffer.length,
              },
              { upsert: true, new: true }
            );
          } catch (e) {}
        }

        if (!imageRecord) {
          imageRecord = memoryStore.saveImage({
            filename: safeBasename,
            contentType: mime,
            data: base64Data,
            size: fileBuffer.length,
          });
        }
      }
    }

    if (!imageRecord || !imageRecord.data) {
      return NextResponse.json(
        { success: false, message: 'Không tìm thấy hình ảnh yêu cầu.' },
        { status: 404 }
      );
    }

    const buffer = Buffer.from(imageRecord.data, 'base64');
    const responseMime = ALLOWED_MIME_TYPES_OUTPUT(imageRecord.contentType);

    return new NextResponse(buffer, {
      status: 200,
      headers: {
        'Content-Type': responseMime,
        'Content-Length': buffer.length.toString(),
        'Cache-Control': 'public, max-age=31536000, immutable',
        'X-Content-Type-Options': 'nosniff',
        'Content-Security-Policy': "default-src 'none'; style-src 'unsafe-inline'; sandbox",
      },
    });
  } catch (error) {
    console.error('[GET /api/images/[id]] Internal Error:', error);
    return NextResponse.json(
      { success: false, message: 'Đã xảy ra lỗi khi tải hình ảnh.' },
      { status: 500 }
    );
  }
}

/**
 * Đảm bảo Content-Type trả về luôn thuộc danh sách ảnh nhị phân an toàn (không bao giờ trả về image/svg+xml hay text/html)
 */
function ALLOWED_MIME_TYPES_OUTPUT(mime) {
  const safeList = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
  const normalized = String(mime || '').toLowerCase();
  return safeList.includes(normalized) ? normalized : 'image/jpeg';
}
// #endregion
