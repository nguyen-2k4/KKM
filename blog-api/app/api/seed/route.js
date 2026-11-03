import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import { sampleBlogPosts } from '@/lib/seedData';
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

    // 1. Nạp lại bài viết mẫu
    await BlogPost.deleteMany({});
    const inserted = await BlogPost.insertMany(sampleBlogPosts);

    // 2. Nạp toàn bộ ảnh từ public/images vào MongoDB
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

    let imageCount = 0;
    if (imagesDir) {
      const files = fs.readdirSync(imagesDir).filter((f) => /\.(jpg|jpeg|png|webp|gif|svg)$/i.test(f));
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
    console.error('Error seeding database:', error);
    return NextResponse.json(
      { success: false, message: 'Lỗi nạp dữ liệu: ' + error.message },
      { status: 500 }
    );
  }
}

export async function GET(request) {
  return POST(request);
}
