import mongoose from 'mongoose';

// #region Định nghĩa Schema Lưu trữ Hình ảnh Blog (MongoDB Base64 Storage)
const BlogImageSchema = new mongoose.Schema(
  {
    filename: {
      type: String,
      required: true,
      trim: true,
      maxlength: 255,
    },
    contentType: {
      type: String,
      required: true,
      default: 'image/jpeg',
      enum: ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
    },
    data: {
      type: String, // Chuỗi nhị phân ảnh đã mã hóa Base64
      required: true,
    },
    size: {
      type: Number,
      default: 0,
      max: 3145728, // Tối đa 3MB (3 * 1024 * 1024 bytes)
    },
  },
  // #endregion

  // #region Ẩn Trường Nội bộ MongoDB (_id, __v) Khi Trả Về JSON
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
  }
  // #endregion
);

export default mongoose.models.BlogImage || mongoose.model('BlogImage', BlogImageSchema);
