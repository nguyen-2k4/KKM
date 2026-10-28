import { sampleBlogPosts } from './seedData';
import { slugify } from './slugify';

// Khởi tạo bộ nhớ với toàn bộ 5 bài viết phong phú nguyên bản của dự án
global.__memoryPosts = sampleBlogPosts.map((p, idx) => ({
  _id: (p.id || idx + 1).toString(),
  id: (p.id || idx + 1).toString(),
  ...p,
}));

if (!global.__memoryImages) {
  global.__memoryImages = [];
}

export const memoryStore = {
  getAll({ category, search, featured }) {
    let posts = [...global.__memoryPosts];
    if (category && category !== 'all') {
      posts = posts.filter((p) => p.category === category);
    }
    if (featured === 'true' || featured === '1') {
      posts = posts.filter((p) => p.is_featured);
    }
    if (search) {
      const q = search.toLowerCase();
      posts = posts.filter(
        (p) =>
          (p.title && p.title.toLowerCase().includes(q)) ||
          (p.excerpt && p.excerpt.toLowerCase().includes(q))
      );
    }
    return posts;
  },

  getOne(identifier) {
    const idStr = (identifier || '').toString();
    const post = global.__memoryPosts.find(
      (p) => p.slug === idStr || p.id === idStr || p._id === idStr || (p.id && p.id.toString() === idStr)
    );
    if (post) {
      post.views = (post.views || 0) + 1;
    }
    return post;
  },

  create(data) {
    const slug = data.slug ? slugify(data.slug) : slugify(data.title);
    const newId = (global.__memoryPosts.length + 1).toString() + '_' + Date.now().toString().slice(-4);
    const newPost = {
      _id: newId,
      id: newId,
      ...data,
      slug,
      views: 0,
      published_at: new Date(),
      createdAt: new Date(),
    };
    global.__memoryPosts.unshift(newPost);
    return newPost;
  },

  update(identifier, data) {
    const idStr = (identifier || '').toString();
    const idx = global.__memoryPosts.findIndex(
      (p) => p.slug === idStr || p.id === idStr || p._id === idStr || (p.id && p.id.toString() === idStr)
    );
    if (idx === -1) return null;
    const current = global.__memoryPosts[idx];
    global.__memoryPosts[idx] = {
      ...current,
      ...data,
      updatedAt: new Date(),
    };
    return global.__memoryPosts[idx];
  },

  delete(identifier) {
    const idStr = (identifier || '').toString();
    const idx = global.__memoryPosts.findIndex(
      (p) => p.slug === idStr || p.id === idStr || p._id === idStr || (p.id && p.id.toString() === idStr)
    );
    if (idx === -1) return false;
    global.__memoryPosts.splice(idx, 1);
    return true;
  },

  saveImage({ filename, contentType, data, size }) {
    const id = `img_${Date.now()}`;
    const imgObj = {
      _id: id,
      id,
      filename: filename || 'image.jpg',
      contentType: contentType || 'image/jpeg',
      data,
      size: size || (data ? data.length : 0),
      createdAt: new Date(),
    };
    global.__memoryImages.push(imgObj);
    return imgObj;
  },

  getImage(id) {
    const idStr = (id || '').toString();
    return global.__memoryImages.find((img) => img._id === idStr || img.id === idStr || img.filename === idStr) || null;
  },
};
