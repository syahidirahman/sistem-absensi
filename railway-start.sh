
#!/bin/bash

set -e

echo "Menjalankan startup SENSI..."

# Jalankan migrasi kecuali dinonaktifkan
if [ "$RAILPACK_SKIP_MIGRATIONS" != "true" ]; then
    echo "Menjalankan migrasi database..."
    php artisan migrate --force
fi

# Membuat atau memperbarui symbolic link storage
echo "Menghubungkan storage..."
php artisan storage:link --force

# Membersihkan dan membangun cache Laravel
echo "Membersihkan cache..."
php artisan optimize:clear

echo "Mengoptimalkan Laravel..."
php artisan optimize

# Menjalankan Laravel pada port Railway
echo "Menjalankan server SENSI..."

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
