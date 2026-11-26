#!/bin/bash

# Cara pakai: ./sync.sh [nama_anggota]
# Contoh: ./sync.sh yafi

MEMBER=$1

case $MEMBER in
"yafi")
    BRANCH="feature/rest-api-endpoints"
    ALLOWED_PATTERN="^(resources/views/layouts/|routes/api.php|app/Http/Controllers/Api/|app/Http/Resources/)"
    ;;
"bagas")
    BRANCH="feature/movie-crud-wysiwyg"
    ALLOWED_PATTERN="^(database/|app/Models/|app/Http/Controllers/Admin/Movie|app/Http/Controllers/Admin/Showtime|resources/views/admin/movies/|resources/views/admin/showtimes/|resources/views/movies/)"
    ;;
"kezia")
    BRANCH="feature/auth-booking-datatables"
    ALLOWED_PATTERN="^(app/Http/Controllers/Auth/|app/Http/Middleware/|app/Http/Controllers/Booking|app/Http/Controllers/Admin/Transaction|resources/views/auth/|resources/views/bookings/|resources/views/admin/transactions/)"
    ;;
"alfin")
    BRANCH="feature/pdf-excel-export"
    ALLOWED_PATTERN="^(app/Http/Controllers/Report|app/Exports/|app/Imports/|resources/views/pdf/)"
    ;;
  *)
    echo "Penggunaan tidak valid. Ketik: ./sync.sh [yafi|bagas|kezia|alfin]"
    exit 1
    ;;
esac

echo "=== 1. Mengambil pembaruan terbaru dari branch dev ==="
git checkout dev
git pull origin dev

echo "=== 2. Beralih ke branch $BRANCH dan menggabungkan dev ==="
git checkout $BRANCH 2>/dev/null || git checkout -b $BRANCH
git merge dev

echo "=== 3. Menyelaraskan dependency & database lokal ==="
composer install --no-interaction --quiet
php artisan migrate --quiet
php artisan optimize:clear

echo "=== 4. Memeriksa batas kepemilikan file ==="
CHANGED_FILES=$(git diff --name-only dev)
CONFLICT_FOUND=0

for FILE in $CHANGED_FILES; do
if [[ ! $FILE =~ $ALLOWED_PATTERN ]] && [[ $FILE != "routes/web.php" ]]; then
    echo "[PERINGATAN] File di luar wilayah tugasmu ikut berubah: $FILE"
    CONFLICT_FOUND=1
fi
done

if [ $CONFLICT_FOUND -eq 0 ]; then
echo "[AMAN] Seluruh perubahan sesuai dengan batas tugas $MEMBER."
else
echo "Harap periksa peringatan di atas sebelum melakukan git push agar tidak terjadi merge conflict."
fi