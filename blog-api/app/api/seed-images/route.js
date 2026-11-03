import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogImage from '@/models/BlogImage';
import fs from 'fs';
import path from 'path';
import { verifyApiKey } from '@/lib/auth';

export async function POST(request) {
  // Xác thực quyền truy cập qua API Key
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  try {
    await connectToDatabase();

    const candidateDirs = [
      path.join(process.cwd(), '..', 'public', 'images'),
      path.join(process.cwd(), 'public', 'images'),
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
        { success: false, message: 'Không tìm thấy thư mục public/images' },
        { status: 404 }
      );
    }

    const files = fs.readdirSync(imagesDir).filter((f) => /\.(jpg|jpeg|png|webp|gif|svg)$/i.test(f));
    let imported = 0;

    for (const file of files) {
      const filePath = path.join(imagesDir, file);
      const stat = fs.statSync(filePath);
      const ext = path.extname(file).toLowerCase();
      let mime = 'image/jpeg';
      if (ext === '.png') mime = 'image/png';
      if (ext === '.webp') mime = 'image/webp';
      if (ext === '.gif') mime = 'image/gif';
      if (ext === '.svg') mime = 'image/svg+xml';

      const fileBuffer = fs.readFileSync(filePath);
      const base64Data = fileBuffer.toString('base64');

      await BlogImage.findOneAndUpdate(
        { filename: file },
        {
          filename: file,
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
      message: `Đã nạp thành công toàn bộ ${imported} file ảnh từ public/images vào MongoDB!`,
      importedCount: imported,
      totalInDatabase: total,
    });
  } catch (error) {
    return NextResponse.json(
      { success: false, message: 'Lỗi nạp ảnh vào MongoDB: ' + error.message },
      { status: 500 }
    );
  }
}

export async function GET(request) {
  return POST(request);
}
