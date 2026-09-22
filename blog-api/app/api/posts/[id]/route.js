import { NextResponse } from 'next/server';
import { connectToDatabase } from '@/lib/mongodb';
import BlogPost from '@/models/BlogPost';
import mongoose from 'mongoose';
import { slugify } from '@/lib/slugify';
import { memoryStore } from '@/lib/memoryStore';

export async function GET(request, { params }) {
  const { id } = params;

  try {
    await connectToDatabase();

    const isObjectId = mongoose.Types.ObjectId.isValid(id);
    let post = null;

    if (isObjectId) {
      post = await BlogPost.findById(id);
    }
    if (!post) {
      post = await BlogPost.findOne({ slug: id });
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
  const { id } = params;

  try {
    const body = await request.json();

    try {
      await connectToDatabase();

      const isObjectId = mongoose.Types.ObjectId.isValid(id);
      let query = isObjectId ? { _id: id } : { slug: id };
      const post = await BlogPost.findOne(query);

      if (!post) {
        return NextResponse.json(
          { success: false, message: 'Không tìm thấy bài viết để cập nhật.' },
          { status: 404 }
        );
      }

      if (body.title && body.title !== post.title) {
        post.title = body.title;
        if (!body.slug) post.slug = slugify(body.title);
      }
      if (body.slug) post.slug = slugify(body.slug);
      if (body.excerpt !== undefined) post.excerpt = body.excerpt;
      if (body.content !== undefined) post.content = body.content;
      if (body.thumbnail !== undefined) post.thumbnail = body.thumbnail;
      if (body.category !== undefined) post.category = body.category;
      if (body.author !== undefined) post.author = body.author;
      if (body.read_time !== undefined) post.read_time = body.read_time;
      if (body.is_featured !== undefined) post.is_featured = !!body.is_featured;

      await post.save();

      return NextResponse.json({
        success: true,
        message: 'Cập nhật bài viết thành công trên MongoDB.',
        data: post,
      });
    } catch (dbErr) {
      const updated = memoryStore.update(id, body);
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
  const { id } = params;

  try {
    try {
      await connectToDatabase();
      const isObjectId = mongoose.Types.ObjectId.isValid(id);
      let query = isObjectId ? { _id: id } : { slug: id };
      const deleted = await BlogPost.findOneAndDelete(query);
      if (deleted) {
        return NextResponse.json({
          success: true,
          message: 'Đã xóa bài viết thành công khỏi MongoDB.',
        });
      }
    } catch (dbErr) {}

    const deleted = memoryStore.delete(id);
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
