import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogImage from '@/models/BlogImage';
import { memoryStore } from '@/lib/memoryStore';

export async function POST(request) {
  try {
    const contentType = request.headers.get('content-type') || '';
    let filename = 'blog_image.jpg';
    let mimeType = 'image/jpeg';
    let base64Data = '';
    let fileSize = 0;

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
      mimeType = file.type || 'image/jpeg';
      fileSize = file.size;

      const arrayBuffer = await file.arrayBuffer();
      const buffer = Buffer.from(arrayBuffer);
      base64Data = buffer.toString('base64');
    } else {
      // JSON body format
      const body = await request.json();
      if (!body.data) {
        return NextResponse.json(
          { success: false, message: 'Dữ liệu ảnh không hợp lệ (thiếu trường data).' },
          { status: 400 }
        );
      }

      filename = body.filename || 'image.jpg';
      mimeType = body.contentType || 'image/jpeg';
      
      // Nếu data dạng data URL "data:image/png;base64,..."
      let rawData = body.data;
      if (rawData.startsWith('data:')) {
        const parts = rawData.split(',');
        const mimeMatch = parts[0].match(/:(.*?);/);
        if (mimeMatch) mimeType = mimeMatch[1];
        rawData = parts[1] || '';
      }
      base64Data = rawData;
      fileSize = Buffer.from(base64Data, 'base64').length;
    }

    // 1. Thử lưu vào MongoDB
    try {
      await connectToDatabase();
      const newImage = await BlogImage.create({
        filename,
        contentType: mimeType,
        data: base64Data,
        size: fileSize,
      });

      const imageUrl = `/api/images/${newImage._id}`;
      return NextResponse.json(
        {
          success: true,
          message: 'Tải ảnh lên MongoDB thành công.',
          url: imageUrl,
          id: newImage._id.toString(),
          filename,
          source: 'mongodb',
        },
        { status: 201 }
      );
    } catch (dbErr) {
      // 2. Fallback memory store khi MongoDB chưa khởi động
      const saved = memoryStore.saveImage({
        filename,
        contentType: mimeType,
        data: base64Data,
        size: fileSize,
      });

      return NextResponse.json(
        {
          success: true,
          message: 'Đã lưu ảnh tạm vào bộ nhớ (MongoDB chưa sẵn sàng).',
          url: `/api/images/${saved._id}`,
          id: saved._id,
          filename,
          source: 'memory_fallback',
        },
        { status: 201 }
      );
    }
  } catch (error) {
    return NextResponse.json(
      { success: false, message: 'Lỗi tải ảnh: ' + error.message },
      { status: 500 }
    );
  }
}
