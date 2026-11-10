import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import mongoose from 'mongoose';
import { slugify } from '@/lib/slugify';
import { memoryStore } from '@/lib/memoryStore';
import { verifyApiKey } from '@/lib/auth';
import { sanitizeHtml, sanitizeText, sanitizeUrl } from '@/lib/sanitize';
import { checkRateLimit } from '@/lib/rateLimit';

// #region API Lấy Chi tiết Bài viết theo ID hoặc Slug (GET /api/posts/[id])
export async function GET(request, { params }) {
  // 1. Áp dụng Rate Limiting chống DoS
  const rateLimit = checkRateLimit(request, 80, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // 2. Chuẩn hóa & giới hạn độ dài định danh bài viết (Chống NoSQL Injection)
  const safeId = String(params?.id || '').trim().slice(0, 150);

  if (!safeId) {
    return NextResponse.json(
      { success: false, message: 'Tham số bài viết không hợp lệ.' },
      { status: 400 }
    );
  }

  try {
    await connectToDatabase();

    const isObjectId = mongoose.Types.ObjectId.isValid(safeId);
    let post = null;

    if (isObjectId) {
      post = await BlogPost.findById(safeId);
    }
    if (!post) {
      post = await BlogPost.findOne({ slug: { $eq: safeId } });
    }

    if (!post) {
      return NextResponse.json(
        { success: false, message: 'Không tìm thấy bài viết.' },
        { status: 404 }
      );
    }

    post.views = (post.views || 0) + 1;
    await post.save();

    return NextResponse.json({
      success: true,
      data: post,
      source: 'mongodb',
    });
  } catch (error) {
    // Sử dụng đúng biến safeId (khắc phục lỗi ReferenceError khi fallback sang memoryStore)
    const post = memoryStore.getOne(safeId);
    if (post) {
      return NextResponse.json({
        success: true,
        data: post,
        source: 'memory_fallback',
      });
    }
    return NextResponse.json(
      { success: false, message: 'Không tìm thấy bài viết.' },
      { status: 404 }
    );
  }
}
// #endregion

// #region API Cập nhật Bài viết có Xác thực & Khử trùng XSS (PUT /api/posts/[id])
export async function PUT(request, { params }) {
  const rateLimit = checkRateLimit(request, 30, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // Xác thực quyền truy cập qua API Key (Timing-Safe)
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  const safeId = String(params?.id || '').trim().slice(0, 150);
  if (!safeId) {
    return NextResponse.json(
      { success: false, message: 'Mã bài viết không hợp lệ.' },
      { status: 400 }
    );
  }

  try {
    const body = (await request.json()) || {};

    try {
      await connectToDatabase();

      const isObjectId = mongoose.Types.ObjectId.isValid(safeId);
      const query = isObjectId ? { _id: safeId } : { slug: { $eq: safeId } };
      const post = await BlogPost.findOne(query);

      if (!post) {
        return NextResponse.json(
          { success: false, message: 'Không tìm thấy bài viết để cập nhật.' },
          { status: 404 }
        );
      }

      if (body.title && typeof body.title === 'string' && body.title !== post.title) {
        post.title = sanitizeText(body.title, 300);
        if (!body.slug) post.slug = slugify(post.title);
      }
      if (body.slug && typeof body.slug === 'string') {
        post.slug = slugify(body.slug.slice(0, 300));
      }
      if (body.excerpt !== undefined) post.excerpt = sanitizeText(String(body.excerpt), 1000);
      if (body.content !== undefined) post.content = sanitizeHtml(String(body.content));
      if (body.thumbnail !== undefined) post.thumbnail = sanitizeUrl(String(body.thumbnail), post.thumbnail);
      if (body.author_avatar !== undefined) post.author_avatar = sanitizeUrl(String(body.author_avatar), post.author_avatar);
      if (body.category !== undefined) post.category = sanitizeText(String(body.category), 120);
      if (body.author !== undefined) post.author = sanitizeText(String(body.author), 120);
      if (body.read_time !== undefined) post.read_time = sanitizeText(String(body.read_time), 50);
      if (body.is_featured !== undefined) post.is_featured = Boolean(body.is_featured);

      await post.save();

      return NextResponse.json({
        success: true,
        message: 'Cập nhật bài viết thành công trên MongoDB.',
        data: post,
      });
    } catch (dbErr) {
      const sanitizedBody = {};
      if (body.title) sanitizedBody.title = sanitizeText(String(body.title), 300);
      if (body.slug) sanitizedBody.slug = slugify(String(body.slug).slice(0, 300));
      if (body.excerpt !== undefined) sanitizedBody.excerpt = sanitizeText(String(body.excerpt), 1000);
      if (body.content !== undefined) sanitizedBody.content = sanitizeHtml(String(body.content));
      if (body.thumbnail !== undefined) sanitizedBody.thumbnail = sanitizeUrl(String(body.thumbnail));
      if (body.category !== undefined) sanitizedBody.category = sanitizeText(String(body.category), 120);
      if (body.author !== undefined) sanitizedBody.author = sanitizeText(String(body.author), 120);
      if (body.read_time !== undefined) sanitizedBody.read_time = sanitizeText(String(body.read_time), 50);
      if (body.is_featured !== undefined) sanitizedBody.is_featured = Boolean(body.is_featured);

      // Sử dụng safeId (khắc phục lỗi ReferenceError khi fallback sang memoryStore)
      const updated = memoryStore.update(safeId, sanitizedBody);
      if (updated) {
        return NextResponse.json({
          success: true,
          message: 'Cập nhật bài viết thành công (bộ nhớ tạm).',
          data: updated,
        });
      }
      return NextResponse.json(
        { success: false, message: 'Không tìm thấy bài viết.' },
        { status: 404 }
      );
    }
  } catch (error) {
    console.error('[PUT /api/posts/[id]] Internal Error:', error);
    return NextResponse.json(
      { success: false, message: 'Đã xảy ra lỗi khi cập nhật bài viết.' },
      { status: 500 }
    );
  }
}
// #endregion

// #region API Xóa Bài viết có Xác thực API Key (DELETE /api/posts/[id])
export async function DELETE(request, { params }) {
  const rateLimit = checkRateLimit(request, 30, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }

  // Xác thực quyền truy cập qua API Key (Timing-Safe)
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  const safeId = String(params?.id || '').trim().slice(0, 150);
  if (!safeId) {
    return NextResponse.json(
      { success: false, message: 'Mã bài viết không hợp lệ.' },
      { status: 400 }
    );
  }

  try {
    try {
      await connectToDatabase();
      const isObjectId = mongoose.Types.ObjectId.isValid(safeId);
      const query = isObjectId ? { _id: safeId } : { slug: { $eq: safeId } };
      const deleted = await BlogPost.findOneAndDelete(query);
      if (deleted) {
        return NextResponse.json({
          success: true,
          message: 'Đã xóa bài viết thành công khỏi MongoDB.',
        });
      }
    } catch (dbErr) {
      // Fallback sang memoryStore nếu MongoDB offline
    }

    const deleted = memoryStore.delete(safeId);
    if (deleted) {
      return NextResponse.json({
        success: true,
        message: 'Đã xóa bài viết thành công.',
      });
    }

    return NextResponse.json(
      { success: false, message: 'Không tìm thấy bài viết để xóa.' },
      { status: 404 }
    );
  } catch (error) {
    console.error('[DELETE /api/posts/[id]] Internal Error:', error);
    return NextResponse.json(
      { success: false, message: 'Đã xảy ra lỗi khi xóa bài viết.' },
      { status: 500 }
    );
  }
}
// #endregion
