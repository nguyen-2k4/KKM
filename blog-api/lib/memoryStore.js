import { sampleBlogPosts } from './seedData';
import { slugify } from './slugify';

if (!global.__memoryPosts) {
  global.__memoryPosts = sampleBlogPosts.map((p, idx) => ({
    _id: `mem_${idx + 1}`,
    id: `mem_${idx + 1}`,
    ...p,
  }));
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
    const post = global.__memoryPosts.find(
      (p) => p.slug === identifier || p.id === identifier || p._id === identifier
    );
    if (post) {
      post.views = (post.views || 0) + 1;
    }
    return post;
  },

  create(data) {
    const slug = data.slug ? slugify(data.slug) : slugify(data.title);
    const newPost = {
      _id: `mem_${Date.now()}`,
      id: `mem_${Date.now()}`,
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
    const idx = global.__memoryPosts.findIndex(
      (p) => p.slug === identifier || p.id === identifier || p._id === identifier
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
    const idx = global.__memoryPosts.findIndex(
      (p) => p.slug === identifier || p.id === identifier || p._id === identifier
    );
    if (idx === -1) return false;
    global.__memoryPosts.splice(idx, 1);
    return true;
  },
};
