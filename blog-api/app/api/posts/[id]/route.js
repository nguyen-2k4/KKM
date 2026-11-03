import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import mongoose from 'mongoose';
import { slugify } from '@/lib/slugify';
import { memoryStore } from '@/lib/memoryStore';
import { verifyApiKey } from '@/lib/auth';
import { sanitizeHtml, sanitizeText } from '@/lib/sanitize';
import { checkRateLimit } from '@/lib/rateLimit';

export async function GET(request, { params }) {
  // Áp dụng Rate Limiting chống DoS
  const rateLimit = checkRateLimit(request, 80, 60000);
  if (!rateLimit.allowed) {
    return rateLimit.response;
  }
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
    const post = memoryStore.getOne(id);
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

export async function PUT(request, { params }) {
  // Xác thực quyền truy cập qua API Key
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  const safeId = String(params?.id || '').trim().slice(0, 150);

  try {
    const body = await request.json();

    try {
      await connectToDatabase();

      const isObjectId = mongoose.Types.ObjectId.isValid(safeId);
      let query = isObjectId ? { _id: safeId } : { slug: { $eq: safeId } };
      const post = await BlogPost.findOne(query);

      if (!post) {
        return NextResponse.json(
          { success: false, message: 'Không tìm thấy bài viết để cập nhật.' },
          { status: 404 }
        );
      }

      if (body.title && body.title !== post.title) {
        post.title = sanitizeText(body.title);
        if (!body.slug) post.slug = slugify(post.title);
      }
      if (body.slug) post.slug = slugify(body.slug);
      if (body.excerpt !== undefined) post.excerpt = sanitizeText(body.excerpt);
      if (body.content !== undefined) post.content = sanitizeHtml(body.content);
      if (body.thumbnail !== undefined) post.thumbnail = body.thumbnail;
      if (body.category !== undefined) post.category = sanitizeText(body.category);
      if (body.author !== undefined) post.author = sanitizeText(body.author);
      if (body.read_time !== undefined) post.read_time = sanitizeText(body.read_time);
      if (body.is_featured !== undefined) post.is_featured = !!body.is_featured;

      await post.save();

      return NextResponse.json({
        success: true,
        message: 'Cập nhật bài viết thành công trên MongoDB.',
        data: post,
      });
    } catch (dbErr) {
      const sanitizedBody = { ...body };
      if (body.title) sanitizedBody.title = sanitizeText(body.title);
      if (body.excerpt) sanitizedBody.excerpt = sanitizeText(body.excerpt);
      if (body.content) sanitizedBody.content = sanitizeHtml(body.content);
      if (body.category) sanitizedBody.category = sanitizeText(body.category);
      if (body.author) sanitizedBody.author = sanitizeText(body.author);
      const updated = memoryStore.update(id, sanitizedBody);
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
    return NextResponse.json(
      { success: false, message: 'Lỗi: ' + error.message },
      { status: 500 }
    );
  }
}

export async function DELETE(request, { params }) {
  // Xác thực quyền truy cập qua API Key
  const auth = verifyApiKey(request);
  if (!auth.authorized) {
    return auth.response;
  }

  const safeId = String(params?.id || '').trim().slice(0, 150);

  try {
    try {
      await connectToDatabase();
      const isObjectId = mongoose.Types.ObjectId.isValid(safeId);
      let query = isObjectId ? { _id: safeId } : { slug: { $eq: safeId } };
      const deleted = await BlogPost.findOneAndDelete(query);
      if (deleted) {
        return NextResponse.json({
          success: true,
          message: 'Đã xóa bài viết thành công khỏi MongoDB.',
        });
      }
    } catch (dbErr) {}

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
    return NextResponse.json(
      { success: false, message: 'Lỗi xóa bài viết: ' + error.message },
      { status: 500 }
    );
  }
}
