import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogImage from '@/models/BlogImage';
import { memoryStore } from '@/lib/memoryStore';
import { verifyApiKey } from '@/lib/auth';
import path from 'path';

const MAX_FILE_SIZE = 3 * 1024 * 1024; // 3MB tối đa
const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

export async function POST(request) {
  // Xác thực quyền truy cập qua API Key
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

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
      mimeType = (file.type || 'image/jpeg').toLowerCase();
      fileSize = file.size;

      if (fileSize > MAX_FILE_SIZE) {
        return NextResponse.json(
          { success: false, message: 'Kích thước file vượt quá giới hạn 3MB.' },
          { status: 400 }
        );
      }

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
      mimeType = (body.contentType || 'image/jpeg').toLowerCase();
      
      let rawData = body.data;
      if (rawData.startsWith('data:')) {
        const parts = rawData.split(',');
        const mimeMatch = parts[0].match(/:(.*?);/);
        if (mimeMatch) mimeType = mimeMatch[1].toLowerCase();
        rawData = parts[1] || '';
      }
      base64Data = rawData;
      fileSize = Buffer.from(base64Data, 'base64').length;

      if (fileSize > MAX_FILE_SIZE) {
        return NextResponse.json(
          { success: false, message: 'Kích thước file Base64 vượt quá giới hạn 3MB.' },
          { status: 400 }
        );
      }
    }

    // Kiểm tra định dạng MIME cho phép (chống SVG XSS và file giả mạo)
    if (!ALLOWED_MIME_TYPES.includes(mimeType)) {
      return NextResponse.json(
        { success: false, message: 'Định dạng ảnh không được hỗ trợ. Chỉ chấp nhận JPG, PNG, WEBP.' },
        { status: 400 }
      );
    }

    // Làm sạch tên file chống Path Traversal
    const safeFilename = path.basename(filename).replace(/[^a-zA-Z0-9._-]/g, '_');

    // 1. Thử lưu vào MongoDB
    try {
      await connectToDatabase();
      const newImage = await BlogImage.create({
        filename: safeFilename,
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
          filename: safeFilename,
          source: 'mongodb',
        },
        { status: 201 }
      );
    } catch (dbErr) {
      // 2. Fallback memory store khi MongoDB chưa khởi động
      const saved = memoryStore.saveImage({
        filename: safeFilename,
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
          filename: safeFilename,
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
