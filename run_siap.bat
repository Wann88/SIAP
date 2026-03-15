@echo off
echo ======================================================
echo           SIAP-DPRD - SISTEM PELUNCUR CEPAT
echo ======================================================
echo.

:: 1. Jalankan Laravel di Window Baru
echo [1/2] Menjalankan Server Laravel (Web)...
start "Laravel Server" cmd /k "php artisan serve"

:: 2. Jalankan AI Service di Window Baru
echo [2/2] Menjalankan Python AI Service...
cd ai-service
start "AI Service" cmd /k "python app.py"

echo.
echo ------------------------------------------------------
echo BERHASIL! 
echo Website: http://127.0.0.1:8000
echo Kotak Pesan Mailtrap: (Cek di browser Anda)
echo ------------------------------------------------------
echo.
echo Pastikan XAMPP (Apache & MySQL) sudah AKTIF sebelum
echo menggunakan aplikasi ini.
echo.
pause
