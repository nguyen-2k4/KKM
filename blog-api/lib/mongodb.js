import mongoose from 'mongoose';
import net from 'net';

// #region Khởi tạo Biến Môi trường & Bộ nhớ Đệm Kết nối (Global Connection Cache)
const MONGODB_URI = process.env.MONGODB_URI || 'mongodb://127.0.0.1:27017/kkm_blogs';

let cached = global.mongoose;
if (!cached) {
  cached = global.mongoose = { conn: null, promise: null, lastFailedAt: 0 };
}
// #endregion

// #region Kiểm tra Nhanh Socket Nội bộ (Fast Local Port Probe)
/**
 * Kiểm tra nhanh socket TCP port để tránh chờ Mongoose timeout 5s khi MongoDB chưa bật
 */
function isPortReachable(host = '127.0.0.1', port = 27017, timeoutMs = 250) {
  return new Promise((resolve) => {
    const socket = new net.Socket();

    socket.setTimeout(timeoutMs);

    socket.on('connect', () => {
      socket.destroy();
      resolve(true);
    });

    socket.on('timeout', () => {
      socket.destroy();
      resolve(false);
    });

    socket.on('error', () => {
      socket.destroy();
      resolve(false);
    });

    socket.connect(port, host);
  });
}
// #endregion

// #region Quản lý Connection Pool & Circuit Breaker cho Serverless MongoDB
export async function connectToDatabase() {
  if (cached.conn) {
    return cached.conn;
  }

  // Circuit breaker: Nếu vừa kết nối thất bại trong vòng 20 giây, bỏ qua thử lại ngay lập tức
  const now = Date.now();
  if (cached.lastFailedAt && now - cached.lastFailedAt < 20000) {
    throw new Error('MongoDB circuit open: using fast in-memory store');
  }

  // Nếu là localhost / 127.0.0.1, kiểm tra socket siêu nhanh trong 250ms
  if (MONGODB_URI.includes('127.0.0.1') || MONGODB_URI.includes('localhost')) {
    const reachable = await isPortReachable('127.0.0.1', 27017, 250);
    if (!reachable) {
      cached.lastFailedAt = Date.now();
      throw new Error('MongoDB service is not listening on port 27017');
    }
  }

  if (!cached.promise) {
    const opts = {
      bufferCommands: false,
      serverSelectionTimeoutMS: 2000,
      maxPoolSize: 10, // Giới hạn tối đa 10 kết nối ấm trên mỗi container Serverless chống quá tải Atlas
      minPoolSize: 1,
      socketTimeoutMS: 20000,
      maxIdleTimeMS: 30000, // Tự động giải phóng kết nối nhàn rỗi sau 30 giây
    };

    cached.promise = mongoose
      .connect(MONGODB_URI, opts)
      .then((mongooseInstance) => {
        // Không in MONGODB_URI ra console.log để tránh lộ thông tin tài khoản/mật khẩu DB trên Vercel Logs
        console.log('[MongoDB] Connected successfully to database cluster.');
        cached.lastFailedAt = 0;
        return mongooseInstance;
      })
      .catch((err) => {
        console.warn('[MongoDB] Connection failed.');
        cached.lastFailedAt = Date.now();
        cached.promise = null;
        throw err;
      });
  }

  try {
    cached.conn = await cached.promise;
  } catch (e) {
    cached.promise = null;
    cached.lastFailedAt = Date.now();
    throw e;
  }

  return cached.conn;
}
// #endregion
