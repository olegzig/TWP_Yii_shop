@echo off
chcp 65001
echo Starting Yii2 Shop Server...

REM Создаем папки для логов если их нет
if not exist "logs" mkdir logs

REM Запускаем PHP-FPM
echo Starting PHP-FPM...
start "PHP-FPM" /D "C:/php8.4" php-cgi.exe -b 127.0.0.1:9000 -c php.ini

REM Ждем секунду чтобы PHP успел запуститься
timeout /t 1

REM Запускаем Nginx
echo Starting Nginx...
cd /D "D:/nginx-1.28.0"
nginx.exe -p "E:/MyFiles/yii-shop"

echo Server started!
echo Frontend: http://yii-shop.local
echo Alternative: http://localhost:8080
echo Press any key to stop servers...
pause >nul

echo Stopping servers...
nginx.exe -p "E:/MyFiles/yii-shop" -s stop
taskkill /f /im php-cgi.exe >nul
echo Servers stopped.