#!/bin/bash
DIR="$(cd "$(dirname "$0")" && pwd)"
cd "$DIR"

echo ""
echo "Starting Sara & Issac Dev Servers..."
echo "======================================"

pkill -f "artisan serve" 2>/dev/null
pkill -f "vite" 2>/dev/null
sleep 1

php artisan config:clear -q
php artisan view:clear -q
php artisan route:clear -q

php artisan serve --host=127.0.0.1 --port=8000 > /tmp/laravel-serve.log 2>&1 &
echo $! > /tmp/laravel.pid

npm run dev > /tmp/vite-serve.log 2>&1 &
echo $! > /tmp/vite.pid

echo "Waiting for servers to boot (5s)..."
sleep 5

if php -r "exit(file_get_contents('http://127.0.0.1:8000/') !== false ? 0 : 1);" 2>/dev/null; then
    echo "[OK] Laravel  -> http://127.0.0.1:8000"
else
    echo "[FAIL] Laravel failed! Run: cat /tmp/laravel-serve.log"
fi

if ss -tlnp | grep -q 5173; then
    echo "[OK] Vite     -> http://localhost:5173"
else
    echo "[FAIL] Vite failed! Run: cat /tmp/vite-serve.log"
fi

echo ""
echo "======================================"
echo "Open site: http://localhost:8000"
echo "Product:   http://localhost:8000/shop/1"
echo "Admin:     http://localhost:8000/dashboard"
echo "======================================"
echo "Press Ctrl+C to stop both servers"
echo ""
wait
