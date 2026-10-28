export default function HomePage() {
  return (
    <div style={{ maxWidth: '800px', margin: '60px auto', padding: '32px', background: '#fff', borderRadius: '12px', boxShadow: '0 4px 20px rgba(0,0,0,0.06)' }}>
      <div style={{ display: 'flex', alignItems: 'center', gap: '14px', marginBottom: '20px' }}>
        <div style={{ width: '44px', height: '44px', borderRadius: '8px', background: '#588B83', display: 'flex', alignItems: 'center', justifyContent: 'center', color: '#fff', fontSize: '20px', fontWeight: 'bold' }}>
          KKM
        </div>
        <div>
          <h1 style={{ margin: 0, fontSize: '24px', color: '#2D3A37' }}>KKM Blog REST API Service</h1>
          <p style={{ margin: '4px 0 0', color: '#64748b', fontSize: '14px' }}>Powered by Next.js 14 & MongoDB</p>
        </div>
      </div>

      <div style={{ padding: '16px', background: '#ecfdf5', borderRadius: '8px', border: '1px solid #a7f3d0', color: '#065f46', marginBottom: '24px', fontSize: '14px' }}>
        <strong>🟢 API Service đang hoạt động!</strong> Laravel có thể kết nối tới các endpoint bên dưới để lấy và quản lý bài viết.
      </div>

      <h3 style={{ fontSize: '16px', color: '#334155', borderBottom: '1px solid #e2e8f0', paddingBottom: '8px' }}>Danh sách Endpoints:</h3>
      <ul style={{ lineHeight: '1.9', fontSize: '14px', color: '#475569' }}>
        <li><code style={{ background: '#f1f5f9', padding: '3px 8px', borderRadius: '4px', color: '#0f766e' }}>GET /api/posts</code> - Lấy danh sách bài viết (Hỗ trợ <code>?category=...&q=...</code>)</li>
        <li><code style={{ background: '#f1f5f9', padding: '3px 8px', borderRadius: '4px', color: '#0f766e' }}>POST /api/posts</code> - Thêm bài viết mới vào MongoDB</li>
        <li><code style={{ background: '#f1f5f9', padding: '3px 8px', borderRadius: '4px', color: '#0f766e' }}>GET /api/posts/:slugOrId</code> - Lấy chi tiết bài viết và tự động tăng lượt xem</li>
        <li><code style={{ background: '#f1f5f9', padding: '3px 8px', borderRadius: '4px', color: '#0f766e' }}>PUT /api/posts/:slugOrId</code> - Chỉnh sửa thông tin bài viết</li>
        <li><code style={{ background: '#f1f5f9', padding: '3px 8px', borderRadius: '4px', color: '#0f766e' }}>DELETE /api/posts/:slugOrId</code> - Xóa bài viết khỏi MongoDB</li>
        <li><code style={{ background: '#f1f5f9', padding: '3px 8px', borderRadius: '4px', color: '#0f766e' }}>POST /api/seed</code> - Tái tạo 5 bài blog mẫu chất lượng cao</li>
      </ul>
    </div>
  );
}
