import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import { sampleBlogPosts } from '@/lib/seedData';
import BlogImage from '@/models/BlogImage';
import fs from 'fs';
import path from 'path';
import { verifyApiKey } from '@/lib/auth';
import { checkRateLimit } from '@/lib/rateLimit';

// #region API Khởi tạo Dữ liệu Mẫu có Bảo vệ API Key & Rate Limit (POST /api/seed)
export async function POST(request) {
  // 1. Giới hạn tần suất gọi lệnh Seed tối đa 5 lần / phút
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

    // 3. Nạp lại bài viết mẫu
    await BlogPost.deleteMany({});
    const inserted = await BlogPost.insertMany(sampleBlogPosts);

    // 4. Nạp các ảnh định dạng an toàn (JPG, PNG, WEBP, GIF - Loại bỏ SVG) từ public/images vào MongoDB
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

    let imageCount = 0;
    if (imagesDir) {
      const files = fs
        .readdirSync(imagesDir)
        .filter((f) => /\.(jpg|jpeg|png|webp|gif)$/i.test(f));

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
        imageCount++;
      }
    }

    return NextResponse.json({
      success: true,
      message: `Đã nạp thành công ${inserted.length} bài viết và ${imageCount} file hình ảnh vào MongoDB!`,
      postsCount: inserted.length,
      imagesCount: imageCount,
    });
  } catch (error) {
    console.error('[POST /api/seed] Internal Error:', error);
    return NextResponse.json(
      { success: false, message: 'Đã xảy ra lỗi khi khởi tạo dữ liệu mẫu.' },
      { status: 500 }
    );
  }
}
// #endregion
