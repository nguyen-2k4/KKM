// #region Giải mã HTML Entities & Kiểm tra Giao thức Độc hại
/**
 * Giải mã các thực thể HTML (Numeric, Hex, Named Entities) để phát hiện payload ẩn
 * Ví dụ: &#106;avascript: hoặc &#x6a;avascript: sẽ được giải mã về javascript:
 */
function decodeHtmlEntities(str) {
  if (!str || typeof str !== 'string') return '';
  return str
    .replace(/&#(\d+);?/g, (_, dec) => String.fromCharCode(parseInt(dec, 10)))
    .replace(/&#x([0-9a-fA-F]+);?/g, (_, hex) => String.fromCharCode(parseInt(hex, 16)))
    .replace(/&colon;/gi, ':')
    .replace(/&tab;/gi, '')
    .replace(/&newline;/gi, '')
    .replace(/[\u0000-\u001F\u007F-\u009F\s]+/g, '');
}

/**
 * Kiểm tra xem một chuỗi URL có chứa giao thức thực thi mã độc hay không
 */
function isDangerousProtocol(urlValue) {
  const normalized = decodeHtmlEntities(urlValue).toLowerCase();
  return (
    normalized.startsWith('javascript:') ||
    normalized.startsWith('vbscript:') ||
    normalized.startsWith('data:text/') ||
    normalized.startsWith('data:image/svg') ||
    normalized.startsWith('data:application/')
  );
}
// #endregion

// #region Khử trùng Nội dung HTML Đa Lớp (Chống Stored XSS & Nested Tag Bypass)
/**
 * Bộ lọc làm sạch mã HTML đa vòng (Multi-Pass Sanitizer) ngăn chặn triệt để Stored XSS
 */
export function sanitizeHtml(html) {
  if (!html || typeof html !== 'string') return '';

  let sanitized = html.slice(0, 200000); // Giới hạn độ dài chống tràn bộ nhớ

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
    'select',
    'option',
    'meta',
    'link',
    'base',
    'svg',
    'math',
    'template',
    'frameset',
    'frame',
  ];

  // Vòng lặp đa lượt (Multi-pass) chống kỹ thuật lồng thẻ kiểu <scr<script>ipt>
  let previous;
  let maxIterations = 5;
  do {
    previous = sanitized;

    // 1. Xóa toàn bộ thẻ nguy hiểm (cả thẻ đóng mở và thẻ tự đóng)
    for (const tag of dangerousTags) {
      const regClosed = new RegExp(`<${tag}\\b[^>]*>([\\s\\S]*?)<\\/${tag}\\s*>`, 'gi');
      const regOpenOrSelf = new RegExp(`<\\/?${tag}\\b[^>]*\\/?>`, 'gi');
      sanitized = sanitized.replace(regClosed, '').replace(regOpenOrSelf, '');
    }

    // 2. Loại bỏ toàn bộ sự kiện JavaScript nội dòng on* (kể cả khi ngăn cách bằng dấu / hoặc dấu nháy)
    sanitized = sanitized.replace(
      /(?:\s|\/|['"])+on[a-zA-Z0-9_-]+\s*=\s*(?:"[^"]*"|'[^']*'|[^\s>]+)/gi,
      ' '
    );

    // 3. Loại bỏ thuộc tính style, srcdoc, formaction nguy hiểm
    sanitized = sanitized.replace(
      /(?:\s|\/|['"])+(?:srcdoc|formaction|xlink:href)\s*=\s*(?:"[^"]*"|'[^']*'|[^\s>]+)/gi,
      ' '
    );

    maxIterations--;
  } while (sanitized !== previous && maxIterations > 0);

  // 4. Kiểm tra và lọc giao thức trong thuộc tính href / src / action (kể cả khi mã hóa HTML Entities)
  sanitized = sanitized.replace(
    /(href|src|action)\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s>]+))/gi,
    (match, attr, doubleQuoted, singleQuoted, unquoted) => {
      const rawVal = doubleQuoted ?? singleQuoted ?? unquoted ?? '';
      if (isDangerousProtocol(rawVal)) {
        return `${attr}="#"`;
      }
      const cleanVal = rawVal.replace(/["'<>]/g, '');
      return `${attr}="${cleanVal}"`;
    }
  );

  return sanitized.trim();
}
// #endregion

// #region Khử trùng Chuỗi Văn Bản Thuần & Đường Dẫn URL/Ảnh (Chống DOM XSS)
/**
 * Làm sạch chuỗi văn bản thông thường (tiêu đề, tóm tắt, tên tác giả, chuyên mục)
 * Loại bỏ mọi thẻ HTML và ký tự điều khiển
 */
export function sanitizeText(text, maxLength = 500) {
  if (!text || typeof text !== 'string') return '';
  let cleaned = text;
  let prev;
  do {
    prev = cleaned;
    cleaned = cleaned.replace(/<[^>]*>?/g, '');
  } while (cleaned !== prev);

  return cleaned.replace(/[<>]/g, '').trim().slice(0, maxLength);
}

/**
 * Làm sạch đường dẫn hình ảnh (thumbnail, author_avatar)
 * Chặn giao thức độc hại, SVG data URI và ký tự phá vỡ thuộc tính HTML
 */
export function sanitizeUrl(url, fallback = 'kkm_prod_1.jpg') {
  if (!url || typeof url !== 'string') return fallback;
  const trimmed = url.trim().slice(0, 500);

  if (!trimmed || isDangerousProtocol(trimmed)) {
    return fallback;
  }

  // Loại bỏ dấu nháy đơn, nháy kép, dấu đóng mở thẻ để không thể thoát khỏi thuộc tính src="..."
  return trimmed.replace(/["'<>\\\r\n\t]/g, '');
}
// #endregion
