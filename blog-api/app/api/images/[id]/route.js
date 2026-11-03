import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogImage from '@/models/BlogImage';
import mongoose from 'mongoose';
import { memoryStore } from '@/lib/memoryStore';
import fs from 'fs';
import path from 'path';

export async function GET(request, { params }) {
  const { id } = params;

  try {
    let imageRecord = null;
    let connected = false;

    // 1. Thử lấy từ MongoDB theo _id hoặc filename
    try {
      await connectToDatabase();
      connected = true;

      if (mongoose.Types.ObjectId.isValid(id)) {
        imageRecord = await BlogImage.findById(id);
      }
      if (!imageRecord) {
        imageRecord = await BlogImage.findOne({ filename: id });
      }
    } catch (dbErr) {
      // MongoDB offline hoặc chưa khởi động
    }

    // 2. Thử lấy từ Memory Store
    if (!imageRecord) {
      imageRecord = memoryStore.getImage(id);
    }

    // 3. Nếu chưa có trong MongoDB/Memory, tự động nạp từ kho ảnh public/images/ và lưu trực tiếp vào MongoDB
    if (!imageRecord) {
      const candidatePaths = [
        path.join(process.cwd(), '..', 'public', 'images', id),
        path.join(process.cwd(), 'public', 'images', id),
        path.resolve('c:/xampp/htdocs/kkm_clean/public/images', id),
      ];

      let publicPath = null;
      for (const p of candidatePaths) {
        if (fs.existsSync(p)) {
          publicPath = p;
          break;
        }
      }

      if (publicPath) {
        const fileBuffer = fs.readFileSync(publicPath);
        const base64Data = fileBuffer.toString('base64');
        const ext = path.extname(id).toLowerCase();
        let mime = 'image/jpeg';
        if (ext === '.png') mime = 'image/png';
        if (ext === '.webp') mime = 'image/webp';
        if (ext === '.gif') mime = 'image/gif';
        if (ext === '.svg') mime = 'image/svg+xml';

        // Lưu vào MongoDB nếu có kết nối
        if (connected) {
          try {
            imageRecord = await BlogImage.findOneAndUpdate(
              { filename: id },
              {
                filename: id,
                contentType: mime,
                data: base64Data,
                size: fileBuffer.length,
              },
              { upsert: true, new: true }
            );
          } catch (e) {}
        }

        // Lưu vào memory store dự phòng
        if (!imageRecord) {
          imageRecord = memoryStore.saveImage({
            filename: id,
            contentType: mime,
            data: base64Data,
            size: fileBuffer.length,
          });
        }
      }
    }

    if (!imageRecord || !imageRecord.data) {
      return NextResponse.json(
        { success: false, message: `Không tìm thấy hình ảnh ${id} trong MongoDB.` },
        { status: 404 }
      );
    }

    const buffer = Buffer.from(imageRecord.data, 'base64');

    return new NextResponse(buffer, {
      status: 200,
      headers: {
        'Content-Type': imageRecord.contentType || 'image/jpeg',
        'Content-Length': buffer.length.toString(),
        'Cache-Control': 'public, max-age=31536000, immutable',
        'X-Image-Source': 'MongoDB-Blog-API',
        'X-Content-Type-Options': 'nosniff',
        'Content-Security-Policy': "default-src 'none'",
      },
    });
  } catch (error) {
    return NextResponse.json(
      { success: false, message: 'Lỗi đọc ảnh từ MongoDB: ' + error.message },
      { status: 500 }
    );
  }
}
