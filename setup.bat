@echo off

REM ===================================
REM Jadwal Solat Travel - Setup Script
REM ===================================

echo.
echo [32m================================[0m
echo [32m Jadwal Solat Travel Setup[0m
echo [32m================================[0m
echo.

REM Step 1: Install Composer Dependencies
echo [36m[1/5][0m Installing Composer dependencies...
call composer install
echo [32m✓ Composer dependencies installed[0m
echo.

REM Step 2: Generate App Key
echo [36m[2/5][0m Generating application key...
call php artisan key:generate
echo [32m✓ Application key generated[0m
echo.

REM Step 3: Install NPM Dependencies
echo [36m[3/5][0m Installing NPM dependencies...
call npm install
echo [32m✓ NPM dependencies installed[0m
echo.

REM Step 4: Build Assets
echo [36m[4/5][0m Building assets...
call npm run build
echo [32m✓ Assets built[0m
echo.

REM Step 5: Cache Clear
echo [36m[5/5][0m Clearing application cache...
call php artisan config:clear
call php artisan cache:clear
call php artisan route:clear
call php artisan view:clear
echo [32m✓ Cache cleared[0m
echo.

REM Success Message
echo [32m================================[0m
echo [32m Setup Complete![0m
echo [32m================================[0m
echo.

echo Next steps:
echo [33m1. Update .env file with your Google Maps API key:[0m
echo    GOOGLE_MAPS_API_KEY=your_api_key
echo.
echo [33m2. Run development server:[0m
echo    php artisan serve
echo.
echo [33m3. In another terminal, run Vite:[0m
echo    npm run dev
echo.
echo [33m4. Open browser:[0m
echo    http://localhost:8000
echo.
echo [32mHappy coding! [0m
pause
