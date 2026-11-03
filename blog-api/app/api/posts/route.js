import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import { slugify } from '@/lib/slugify';
import { sampleBlogPosts } from '@/lib/seedData';
import { memoryStore } from '@/lib/memoryStore';
import { verifyApiKey } from '@/lib/auth';
import { sanitizeHtml, sanitizeText } from '@/lib/sanitize';
import { checkRateLimit } from '@/lib/rateLimit';

// Hàm escape chuỗi regex an toàn, chống tấn công ReDoS và NoSQL Injection
function escapeRegex(text) {
  return String(text).replace(/[-[\]{}()*+?.,\\^$|#\s]/g, '\\$&');
}

export async function GET(request) {
  // Áp dụng Rate Limiting chống DoS
  const rateLimit = checkRateLimit(request, 80, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }
  const { searchParams } = new URL(request.url);
  const rawCategory = searchParams.get('category');
  const rawSearch = searchParams.get('q');
  const rawFeatured = searchParams.get('featured');

  // Ép kiểu chuỗi nghiêm ngặt (Strict String Casting)
  const category = rawCategory ? String(rawCategory).trim() : null;
  const search = rawSearch ? String(rawSearch).trim().slice(0, 100) : null;
  const featured = rawFeatured === 'true' || rawFeatured === '1';

  try {
    await connectToDatabase();

    // Tự động seed nếu collection đang hoàn toàn rỗng
    const count = await BlogPost.countDocuments();
    if (count === 0) {
      await BlogPost.insertMany(sampleBlogPosts);
    }

    const filter = {};
    if (category && category !== 'all') {
      filter.category = { $eq: category };
    }
    if (featured) {
      filter.is_featured = true;
    }
    if (search) {
      const safeSearchRegex = escapeRegex(search);
      filter.$or = [
        { title: { $regex: safeSearchRegex, $options: 'i' } },
        { excerpt: { $regex: safeSearchRegex, $options: 'i' } },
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
  // Xác thực quyền truy cập qua API Key
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  try {
    const body = await request.json();
    const { title, excerpt, content, thumbnail, category, author, read_time, is_featured } = body;

    if (!title || !content) {
      return NextResponse.json(
        { success: false, message: 'Tiêu đề và nội dung bài viết không được để trống.' },
        { status: 400 }
      );
    }

    // Làm sạch dữ liệu đầu vào chống Stored XSS
    const cleanTitle = sanitizeText(title);
    const cleanExcerpt = sanitizeText(excerpt || '');
    const cleanContent = sanitizeHtml(content);
    const cleanAuthor = sanitizeText(author || 'KKM Beauty Specialist');
    const cleanCategory = sanitizeText(category || 'Sản Phẩm Mới');

    let slug = body.slug ? slugify(body.slug) : slugify(cleanTitle);

    try {
      await connectToDatabase();
      const existing = await BlogPost.findOne({ slug });
      if (existing) {
        slug = `${slug}-${Date.now().toString().slice(-4)}`;
      }

      const newPost = await BlogPost.create({
        title: cleanTitle,
        slug,
        excerpt: cleanExcerpt,
        content: cleanContent,
        thumbnail: thumbnail || 'kkm_prod_1.jpg',
        category: cleanCategory,
        author: cleanAuthor,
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
        title: cleanTitle,
        slug,
        excerpt: cleanExcerpt,
        content: cleanContent,
        thumbnail: thumbnail || 'kkm_prod_1.jpg',
        category: cleanCategory,
        author: cleanAuthor,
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
