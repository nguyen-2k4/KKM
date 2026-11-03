import mongoose from 'mongoose';
import net from 'net';

const MONGODB_URI = process.env.MONGODB_URI || 'mongodb://127.0.0.1:27017/kkm_blogs';

let cached = global.mongoose;
if (!cached) {
  cached = global.mongoose = { conn: null, promise: null, lastFailedAt: 0 };
}

/**
 * Kiểm tra nhanh socket TCP port để tránh chờ Mongoose timeout 5s khi MongoDB chưa bật
 */
function isPortReachable(host = '127.0.0.1', port = 27017, timeoutMs = 250) {
  return new Promise((resolve) => {
    const socket = new net.Socket();
    let isConnected = false;

    socket.setTimeout(timeoutMs);

    socket.on('connect', () => {
      isConnected = true;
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

export async function connectToDatabase() {
  if (cached.conn) {
    return cached.conn;
  }

  // Circuit breaker: Nếu vừa kết nối thất bại trong vòng 20 giây, bỏ qua thử lại ngay lập tức
  const now = Date.now();
  if (cached.lastFailedAt && now - cached.lastFailedAt < 20000) {
    throw new Error('MongoDB circuit open: recently unreachable, using fast in-memory store');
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
      maxPoolSize: 10, // Tối ưu connection pool cho Serverless Function (chống cạn kiệt connection)
      minPoolSize: 1,
      socketTimeoutMS: 20000,
    };

    cached.promise = mongoose
      .connect(MONGODB_URI, opts)
      .then((mongooseInstance) => {
        console.log('[MongoDB] Connected successfully to', MONGODB_URI);
        cached.lastFailedAt = 0;
        return mongooseInstance;
      })
      .catch((err) => {
        console.warn('[MongoDB] Connection failed:', err.message);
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
