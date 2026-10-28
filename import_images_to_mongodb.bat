@echo off
title KKM - Import Images to MongoDB
echo ====================================================
echo   DANG NAP TOAN BO ANH TU public/images VAO MONGODB...
echo ====================================================
cd /d "%~dp0\blog-api"
node seed_images.mjs
echo.
pause
