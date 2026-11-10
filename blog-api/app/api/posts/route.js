import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import { slugify } from '@/lib/slugify';
import { sampleBlogPosts } from '@/lib/seedData';
import { memoryStore } from '@/lib/memoryStore';
import { verifyApiKey } from '@/lib/auth';
import { sanitizeHtml, sanitizeText, sanitizeUrl } from '@/lib/sanitize';
import { checkRateLimit } from '@/lib/rateLimit';

// #region Hàm Bổ trợ Chống NoSQL Injection & ReDoS
/**
 * Escape toàn bộ ký tự đặc biệt trong biểu thức chính quy (Regex)
 * Ngăn chặn triệt để tấn công Regular Expression Denial of Service (ReDoS)
 */
function escapeRegex(text) {
  return String(text).replace(/[-[\]{}()*+?.,\\^$|#\s]/g, '\\$&');
}
// #endregion

// #region API Lấy Danh sách & Tìm kiếm Bài viết (GET /api/posts)
export async function GET(request) {
  // 1. Áp dụng Rate Limiting (tối đa 80 requests / 1 phút / IP)
  const rateLimit = checkRateLimit(request, 80, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // 2. Ép kiểu chuỗi nghiêm ngặt & giới hạn độ dài tham số truy vấn (Chống NoSQL Injection)
  const { searchParams } = new URL(request.url);
  const rawCategory = searchParams.get('category');
  const rawSearch = searchParams.get('q');
  const rawFeatured = searchParams.get('featured');

  const category = rawCategory ? String(rawCategory).trim().slice(0, 100) : null;
  const search = rawSearch ? String(rawSearch).trim().slice(0, 100) : null;
  const featured = rawFeatured === 'true' || rawFeatured === '1';

  try {
    await connectToDatabase();

    // Tự động seed dữ liệu mẫu nếu collection đang hoàn toàn rỗng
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
    // Fallback siêu nhanh (<1ms): Dùng memory store khi MongoDB offline
    const posts = memoryStore.getAll({ category, search, featured });
    return NextResponse.json({
      success: true,
      data: posts,
      total: posts.length,
      source: 'memory_fallback',
    });
  }
}
// #endregion

// #region API Tạo Mới Bài viết có Xác thực & Khử trùng XSS (POST /api/posts)
export async function POST(request) {
  // 1. Giới hạn tần suất ghi dữ liệu (30 requests / phút)
  const rateLimit = checkRateLimit(request, 30, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // 2. Xác thực quyền truy cập qua API Key (Timing-Safe)
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  try {
    const body = await request.json();
    const { title, excerpt, content, thumbnail, category, author, author_avatar, read_time, is_featured } = body || {};

    if (!title || !content || typeof title !== 'string' || typeof content !== 'string') {
      return NextResponse.json(
        { success: false, message: 'Tiêu đề và nội dung bài viết hợp lệ là bắt buộc.' },
        { status: 400 }
      );
    }

    // 3. Làm sạch toàn diện dữ liệu đầu vào chống Stored XSS & DOM XSS
    const cleanTitle = sanitizeText(title, 300);
    const cleanExcerpt = sanitizeText(excerpt || '', 1000);
    const cleanContent = sanitizeHtml(content);
    const cleanAuthor = sanitizeText(author || 'KKM Beauty Specialist', 120);
    const cleanCategory = sanitizeText(category || 'Sản Phẩm Mới', 120);
    const cleanReadTime = sanitizeText(read_time || '5 phút đọc', 50);
    const cleanThumbnail = sanitizeUrl(thumbnail, 'kkm_prod_1.jpg');
    const cleanAvatar = sanitizeUrl(
      author_avatar,
      'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80'
    );

    if (!cleanTitle || !cleanContent) {
      return NextResponse.json(
        { success: false, message: 'Dữ liệu bài viết không hợp lệ sau khi kiểm duyệt bảo mật.' },
        { status: 400 }
      );
    }

    let slug = body.slug ? slugify(String(body.slug).slice(0, 300)) : slugify(cleanTitle);

    try {
      await connectToDatabase();
      const existing = await BlogPost.findOne({ slug: { $eq: slug } });
      if (existing) {
        slug = `${slug}-${Date.now().toString().slice(-4)}`;
      }

      const newPost = await BlogPost.create({
        title: cleanTitle,
        slug,
        excerpt: cleanExcerpt,
        content: cleanContent,
        thumbnail: cleanThumbnail,
        category: cleanCategory,
        author: cleanAuthor,
        author_avatar: cleanAvatar,
        read_time: cleanReadTime,
        is_featured: Boolean(is_featured),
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
        thumbnail: cleanThumbnail,
        category: cleanCategory,
        author: cleanAuthor,
        author_avatar: cleanAvatar,
        read_time: cleanReadTime,
        is_featured: Boolean(is_featured),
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
    console.error('[POST /api/posts] Internal Error:', error);
    return NextResponse.json(
      { success: false, message: 'Đã xảy ra lỗi khi xử lý dữ liệu bài viết.' },
      { status: 500 }
    );
  }
}
// #endregion
