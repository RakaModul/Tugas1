# SPK Penerimaan Beasiswa Cerdas Humanis - Metode MOORA

Aplikasi Laravel 3-tier untuk seleksi beasiswa berbasis peran PMB, LKM, dan Kaprodi.

## Struktur Folder Laravel
```text
app/
  Http/
    Controllers/
    Middleware/
  Models/
  Providers/
  Services/
bootstrap/
  app.php
  providers.php
config/
database/
  migrations/
  seeders/
public/
resources/
  views/
  css/
  js/
routes/
  web.php
  api.php
  console.php
storage/
  app/public/
  framework/
  logs/
tests/
```

## Fitur Utama
- Multi-role authentication (`PMB`, `LKM`, `KAPRODI`) dengan pembatasan akses middleware role.
- PMB menginput calon mahasiswa + data ekonomi + upload berkas persyaratan.
- LKM memverifikasi dokumen, mengelola master kriteria/sub-kriteria skor range, dan menjalankan MOORA.
- Kaprodi melihat ranking per prodi, mematuhi kuota prodi, dan menetapkan keputusan akhir.
- Implementasi MOORA: konversi skor, normalisasi, pembobotan benefit/cost, nilai akhir Yi, ranking otomatis.

## Struktur Database (migration)
- users
- prodi
- calon_mahasiswa
- dokumen
- kriteria
- sub_kriteria
- nilai
- hasil_moora
- keputusan

## Seed Awal
- 14 program studi + kuota sesuai spesifikasi.
- 4 kriteria MOORA.
- User default:
  - `pmb@kampus.ac.id / password`
  - `lkm@kampus.ac.id / password`
  - `kaprodi{id}@kampus.ac.id / password`

## Menjalankan
```bash
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
