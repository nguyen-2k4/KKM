import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import { slugify } from '@/lib/slugify';
import { sampleBlogPosts } from '@/lib/seedData';
import { memoryStore } from '@/lib/memoryStore';

export async function GET(request) {
  const { searchParams } = new URL(request.url);
  const category = searchParams.get('category');
  const search = searchParams.get('q');
  const featured = searchParams.get('featured');

  try {
    await connectToDatabase();

    // Tự động seed nếu collection đang hoàn toàn rỗng
    const count = await BlogPost.countDocuments();
    if (count === 0) {
      await BlogPost.insertMany(sampleBlogPosts);
    }

    const filter = {};
    if (category && category !== 'all') {
      filter.category = category;
    }
    if (featured === 'true' || featured === '1') {
      filter.is_featured = true;
    }
    if (search) {
      filter.$or = [
        { title: { $regex: search, $options: 'i' } },
        { excerpt: { $regex: search, $options: 'i' } },
      ];
    }

    const posts = await BlogPost.find(filter).sort({ published_at: -1, createdAt: -1 });

    return NextResponse.json({
      success: true,
      data: posts,
      total: posts.length,
      source: 'mongodb',
    });
  } catch (error) {
    // Siêu nhanh (<1ms): Dùng memory store khi MongoDB offline
    const posts = memoryStore.getAll({ category, search, featured });
    return NextResponse.json({
      success: true,
      data: posts,
      total: posts.length,
      source: 'memory_fallback',
    });
  }
}

export async function POST(request) {
  try {
    const body = await request.json();
    const { title, excerpt, content, thumbnail, category, author, read_time, is_featured } = body;

    if (!title || !content) {
      return NextResponse.json(
        { success: false, message: 'Tiêu đề và nội dung bài viết không được để trống.' },
        { status: 400 }
      );
    }

    let slug = body.slug ? slugify(body.slug) : slugify(title);

    try {
      await connectToDatabase();
      const existing = await BlogPost.findOne({ slug });
      if (existing) {
        slug = `${slug}-${Date.now().toString().slice(-4)}`;
      }

      const newPost = await BlogPost.create({
        title,
        slug,
        excerpt: excerpt || '',
        content,
        thumbnail: thumbnail || 'kkm_prod_1.jpg',
        category: category || 'Sản Phẩm Mới',
        author: author || 'KKM Beauty Specialist',
        read_time: read_time || '5 phút đọc',
        is_featured: !!is_featured,
        published_at: new Date(),
      });

      return NextResponse.json(
        {
          success: true,
          message: 'Thêm bài viết mới thành công vào MongoDB.',
          data: newPost,
        },
        { status: 201 }
      );
    } catch (dbError) {
      // Lưu vào memory store khi DB offline
      const newPost = memoryStore.create({
        title,
        slug,
        excerpt: excerpt || '',
        content,
        thumbnail: thumbnail || 'kkm_prod_1.jpg',
        category: category || 'Sản Phẩm Mới',
        author: author || 'KKM Beauty Specialist',
        read_time: read_time || '5 phút đọc',
        is_featured: !!is_featured,
      });

      return NextResponse.json(
        {
          success: true,
          message: 'Thêm bài viết thành công (lưu bộ nhớ tạm do MongoDB chưa khởi động).',
          data: newPost,
        },
        { status: 201 }
      );
    }
  } catch (error) {
    return NextResponse.json(
      { success: false, message: 'Lỗi: ' + error.message },
      { status: 500 }
    );
  }
}
