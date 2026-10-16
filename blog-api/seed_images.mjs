import mongoose from 'mongoose';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// Đọc MONGODB_URI từ .env.local
let mongoUri = 'mongodb://127.0.0.1:27017/kkm_blogs';
const envPath = path.join(__dirname, '.env.local');
if (fs.existsSync(envPath)) {
  const envContent = fs.readFileSync(envPath, 'utf8');
  const match = envContent.match(/MONGODB_URI=(.+)/);
  if (match && match[1]) {
    mongoUri = match[1].trim();
  }
}

console.log('Connecting to MongoDB:', mongoUri);

const BlogImageSchema = new mongoose.Schema(
  {
    filename: { type: String, required: true, trim: true, unique: true },
    contentType: { type: String, required: true, default: 'image/jpeg' },
    data: { type: String, required: true },
    size: { type: Number, default: 0 },
  },
  { timestamps: true }
);

const BlogImage = mongoose.models.BlogImage || mongoose.model('BlogImage', BlogImageSchema);

async function run() {
  try {
    await mongoose.connect(mongoUri, { serverSelectionTimeoutMS: 3000 });
    console.log('Connected to MongoDB successfully!');

    const imagesDir = path.resolve(__dirname, '..', 'public', 'images');
    if (!fs.existsSync(imagesDir)) {
      console.error('Directory not found:', imagesDir);
      process.exit(1);
    }

    const files = fs.readdirSync(imagesDir).filter(f => /\.(jpg|jpeg|png|webp|gif|svg)$/i.test(f));
    console.log(`Found ${files.length} images in ${imagesDir}. Starting import to MongoDB...`);

    let imported = 0;
    let skipped = 0;

    for (const file of files) {
      const filePath = path.join(imagesDir, file);
      const stat = fs.statSync(filePath);
      const ext = path.extname(file).toLowerCase();
      let mime = 'image/jpeg';
      if (ext === '.png') mime = 'image/png';
      if (ext === '.webp') mime = 'image/webp';
      if (ext === '.gif') mime = 'image/gif';
      if (ext === '.svg') mime = 'image/svg+xml';

      const fileBuffer = fs.readFileSync(filePath);
      const base64Data = fileBuffer.toString('base64');

      await BlogImage.findOneAndUpdate(
        { filename: file },
        {
          filename: file,
          contentType: mime,
          data: base64Data,
          size: stat.size,
        },
        { upsert: true, new: true }
      );

      imported++;
      if (imported % 20 === 0 || imported === files.length) {
        console.log(`[Import] Processed ${imported}/${files.length} images...`);
      }
    }

    console.log(`\nImport complete! Total imported/updated: ${imported} images into MongoDB.`);
    const count = await BlogImage.countDocuments();
    console.log(`Total documents in 'blogimages' collection: ${count}`);

    await mongoose.disconnect();
    process.exit(0);
  } catch (err) {
    console.error('Error during MongoDB import:', err.message);
    process.exit(1);
  }
}

run();
