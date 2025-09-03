@echo off
echo Starting Pastry Shop MVC...
echo.
echo Starting MySQL...
start "MySQL" C:\xampp\mysql_start.bat
echo Waiting for MySQL to start...
timeout /t 5 /nobreak >nul
echo.
echo Starting PHP Development Server...
echo Application will be available at: http://localhost:8000
echo.
echo Press Ctrl+C to stop the server
echo.
C:\xampp\php\php.exe -S localhost:8000 -t public
