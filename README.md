# Frozeria — Sistem Gudang (Laravel + Filament)

Frozeria adalah aplikasi manajemen gudang berbasis Laravel 12 + Filament v4. Aplikasi ini menyediakan panel admin untuk mengelola **Kategori** dan **Barang**, lengkap dengan upload foto, stok, harga, dan laporan ringkas di dashboard.

## Ringkasan fitur
- Panel admin Filament (`/admin`).
- CRUD barang & kategori.
- Upload gambar barang (disk `public`).
- Dashboard statistik & tabel ringkasan.

## Struktur proyek (ringkas)
- `app/Filament/Resources` — definisi CRUD Filament (form, table, halaman).
- `app/Filament/Pages` — halaman khusus (contoh: dashboard/panduan).
- `app/Filament/Widgets` — widget dashboard (statistik & tabel).
- `app/Models` — model Eloquent (`Barang`, `Kategori`, `User`).
- `database/migrations` — skema tabel.
- `resources/views` — halaman Blade custom.
- `public/` — aset publik, termasuk `public/storage` untuk gambar.

## Prasyarat
- PHP ^8.2
- Composer
- Node.js + npm
- Database (SQLite default tersedia di `database/database.sqlite`)

## Build & jalankan dari awal (Windows/Laragon)
1) **Install dependency**

```powershell
cd d:\laragon\www\frozeria
composer install
npm install
```

2) **Siapkan env & key**

```powershell
copy .env.example .env
php artisan key:generate
```

3) **Migrasi database**

```powershell
php artisan migrate
```

4) **Buat link storage untuk gambar**

```powershell
php artisan storage:link
```

5) **Build asset frontend**

```powershell
npm run build
```

6) **Jalankan aplikasi**

```powershell
php artisan serve
```

Admin panel tersedia di: `http://127.0.0.1:8000/admin`

## Build cepat untuk development
Jika ingin dev server Vite + Laravel jalan bareng, gunakan:

```powershell
composer run dev
```

## Diagram flow (ringkas)
Diagram lengkap tersedia di `docs/flow-diagram.md`.

```mermaid
flowchart TB
	User((User)) --> Browser[Browser]
	Browser -->|HTTP| Laravel[Laravel App]

	subgraph Filament_Admin[Filament Admin]
		Dashboard[Dashboard Widgets]
		BarangRes[Barang Resource]
		KategoriRes[Kategori Resource]
	end

	Laravel --> Filament_Admin

	BarangRes -->|Form Upload| Storage[(storage/app/public)]
	Storage --> PublicStorage[public/storage]
	PublicStorage --> Browser

	BarangRes --> DB[(Database)]
	KategoriRes --> DB
	Dashboard --> DB
```

## Catatan penting
- Gambar barang disimpan di `storage/app/public/barang` dan diakses via `public/storage`.
- Pastikan `php artisan storage:link` sudah sukses agar gambar tampil.

## Troubleshooting singkat
- **Gambar tidak tampil**: pastikan `public/storage` terhubung ke `storage/app/public`.
- **Migrasi gagal**: cek koneksi DB di `.env`.
