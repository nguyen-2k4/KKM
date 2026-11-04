import mongoose from 'mongoose';

// #region Định nghĩa Schema Bài viết Blog & Quy tắc Ràng buộc Dữ liệu
const BlogPostSchema = new mongoose.Schema(
  {
    title: {
      type: String,
      required: [true, 'Tiêu đề bài viết là bắt buộc'],
      trim: true,
      maxlength: 300,
    },
    slug: {
      type: String,
      required: true,
      unique: true,
      trim: true,
      lowercase: true,
      maxlength: 320,
    },
    excerpt: {
      type: String,
      trim: true,
      default: '',
      maxlength: 1000,
    },
    content: {
      type: String,
      required: [true, 'Nội dung bài viết là bắt buộc'],
      maxlength: 200000,
    },
    thumbnail: {
      type: String,
      default: 'kkm_prod_1.jpg',
      maxlength: 500,
    },
    category: {
      type: String,
      default: 'Sản Phẩm Mới',
      trim: true,
      maxlength: 120,
    },
    author: {
      type: String,
      default: 'KKM Beauty Specialist',
      trim: true,
      maxlength: 120,
    },
    author_avatar: {
      type: String,
      default: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
      maxlength: 500,
    },
    read_time: {
      type: String,
      default: '5 phút đọc',
      maxlength: 50,
    },
    views: {
      type: Number,
      default: 0,
    },
    is_featured: {
      type: Boolean,
      default: false,
    },
    published_at: {
      type: Date,
      default: Date.now,
    },
  },
  // #endregion

  // #region Chuyển đổi Dữ liệu Đầu ra (Data Sanitization & Information Hiding)
  {
    timestamps: true,
    toJSON: {
      virtuals: true,
      versionKey: false,
      transform: (_, ret) => {
        ret.id = ret._id ? ret._id.toString() : ret.id;
        delete ret._id;
        delete ret.__v;
        return ret;
      },
    },
    toObject: {
      virtuals: true,
      versionKey: false,
      transform: (_, ret) => {
        ret.id = ret._id ? ret._id.toString() : ret.id;
        delete ret._id;
        delete ret.__v;
        return ret;
      },
    },
  }
  // #endregion
);

// #region Chỉ mục Tìm kiếm Văn bản (Full-Text Search Index)
BlogPostSchema.index({ title: 'text', excerpt: 'text' });

export default mongoose.models.BlogPost || mongoose.model('BlogPost', BlogPostSchema);
// #endregion
