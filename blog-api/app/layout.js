export const metadata = {
  title: 'KKM Blog API - Next.js & MongoDB',
  description: 'REST API service for KKM Cosmetics blog posts powered by Next.js and MongoDB',
};

export default function RootLayout({ children }) {
  return (
    <html lang="vi">
      <body style={{ fontFamily: 'system-ui, sans-serif', margin: 0, padding: 0, background: '#f8fafc', color: '#1e293b' }}>
        {children}
      </body>
    </html>
  );
}
