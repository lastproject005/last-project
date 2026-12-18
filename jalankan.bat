@echo off
REM Klik dua kali file ini untuk menjalankan situs. Pastikan MySQL di XAMPP sudah Start.
cd /d "%~dp0"
set PHP=php
where php >nul 2>nul
if errorlevel 1 set PHP=C:\xampp\php\php.exe
echo Situs berjalan di http://127.0.0.1:8000  (tutup jendela ini untuk berhenti)
start "" http://127.0.0.1:8000
"%PHP%" -S 127.0.0.1:8000 -t public server.php
pause
