import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import { sampleBlogPosts } from '@/lib/seedData';

export async function POST(request) {
  try {
    await connectToDatabase();

    // Xóa và nạp lại dữ liệu chuẩn
    await BlogPost.deleteMany({});
    const inserted = await BlogPost.insertMany(sampleBlogPosts);

    return NextResponse.json({
      success: true,
      message: `Đã nạp thành công ${inserted.length} bài viết mẫu vào MongoDB!`,
      count: inserted.length,
      data: inserted,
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
