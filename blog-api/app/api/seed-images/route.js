import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogImage from '@/models/BlogImage';
import fs from 'fs';
import path from 'path';
import { verifyApiKey } from '@/lib/auth';
import { checkRateLimit } from '@/lib/rateLimit';

// #region API Đồng bộ Kho Ảnh Tĩnh vào MongoDB (POST /api/seed-images)
export async function POST(request) {
  // 1. Giới hạn tần suất gọi tối đa 5 lần / phút
  const rateLimit = checkRateLimit(request, 5, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // 2. Xác thực quyền truy cập qua API Key (Timing-Safe)
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  try {
    await connectToDatabase();

    const candidateDirs = [
      path.resolve(process.cwd(), '..', 'public', 'images'),
      path.resolve(process.cwd(), 'public', 'images'),
      path.resolve('c:/xampp/htdocs/kkm_clean/public/images'),
    ];

    let imagesDir = null;
    for (const dir of candidateDirs) {
      if (fs.existsSync(dir)) {
        imagesDir = dir;
        break;
      }
    }

    if (!imagesDir) {
      return NextResponse.json(
        { success: false, message: 'Không tìm thấy thư mục ảnh gốc.' },
        { status: 404 }
      );
    }

    // Chỉ chấp nhận định dạng ảnh raster an toàn, loại bỏ hoàn toàn .svg
    const files = fs
      .readdirSync(imagesDir)
      .filter((f) => /\.(jpg|jpeg|png|webp|gif)$/i.test(f));

    let imported = 0;

    for (const file of files) {
      const safeFile = path.basename(file);
      const filePath = path.join(imagesDir, safeFile);
      const stat = fs.statSync(filePath);
      if (!stat.isFile() || stat.size > 3 * 1024 * 1024) continue;

      const ext = path.extname(safeFile).toLowerCase();
      let mime = 'image/jpeg';
      if (ext === '.png') mime = 'image/png';
      if (ext === '.webp') mime = 'image/webp';
      if (ext === '.gif') mime = 'image/gif';

      const fileBuffer = fs.readFileSync(filePath);
      const base64Data = fileBuffer.toString('base64');

      await BlogImage.findOneAndUpdate(
        { filename: { $eq: safeFile } },
        {
          filename: safeFile,
          contentType: mime,
          data: base64Data,
          size: stat.size,
        },
        { upsert: true, new: true }
      );
      imported++;
    }

    const total = await BlogImage.countDocuments();

    return NextResponse.json({
      success: true,
      message: `Đã nạp thành công toàn bộ ${imported} file ảnh an toàn vào MongoDB!`,
      importedCount: imported,
      totalInDatabase: total,
    });
  } catch (error) {
    console.error('[POST /api/seed-images] Internal Error:', error);
    return NextResponse.json(
      { success: false, message: 'Đã xảy ra lỗi khi đồng bộ kho hình ảnh.' },
      { status: 500 }
    );
  }
}
// #endregion
