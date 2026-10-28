@echo off
title KKM Blog API (Node.js + MongoDB)
echo ====================================================
echo   DANG KHOI DONG KKM BLOG API TREN CONG 3000...
echo   KET NOI MONGODB: mongodb://127.0.0.1:27017/kkm_blogs
echo ====================================================
cd /d "%~dp0\blog-api"
npm run dev
pause
