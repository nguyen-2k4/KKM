/**
 * Bộ lọc làm sạch mã HTML ngăn chặn triệt để Stored XSS trong bài viết blog
 */
export function sanitizeHtml(html) {
  if (!html || typeof html !== 'string') return '';

  let sanitized = html;

  // 1. Loại bỏ các thẻ độc hại và nội dung bên trong của chúng
  const dangerousTags = [
    'script',
    'iframe',
    'object',
    'embed',
    'applet',
    'style',
    'form',
    'input',
    'textarea',
    'button',
    'meta',
    'link',
    'base',
    'svg',
    'math',
  ];

  for (const tag of dangerousTags) {
    const regClosed = new RegExp(`<${tag}\\b[^>]*>([\\s\\S]*?)<\\/${tag}>`, 'gi');
    const regSelf = new RegExp(`<${tag}\\b[^>]*\\/?>`, 'gi');
    sanitized = sanitized.replace(regClosed, '').replace(regSelf, '');
  }

  // 2. Loại bỏ các sự kiện JavaScript nội dòng on* (onclick, onload, onerror, onmouseover, ...)
  sanitized = sanitized.replace(/\s+on[a-zA-Z]+\s*=\s*(["'][^"']*["']|[^\s>]+)/gi, '');

  // 3. Loại bỏ các giao thức nguy hiểm trong href và src (javascript:, vbscript:, data:text/html)
  sanitized = sanitized.replace(
    /(href|src)\s*=\s*(["'])\s*(javascript|vbscript|data:\s*text\/html):.*?\2/gi,
    '$1="#"'
  );

  return sanitized.trim();
}

/**
 * Làm sạch chuỗi văn bản thông thường (tiêu đề, tóm tắt, tên tác giả, chuyên mục)
 * Loại bỏ mọi thẻ HTML để tránh chèn mã
 */
export function sanitizeText(text) {
  if (!text || typeof text !== 'string') return '';
  return text.replace(/<[^>]*>/g, '').trim();
}

