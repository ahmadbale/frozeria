# Diagram Alur Frozeria (Lengkap)

Dokumen ini menjelaskan alur aplikasi Frozeria dari sisi user, admin panel Filament, proses CRUD, hingga penyimpanan file.

## 1) Alur utama aplikasi

```mermaid
flowchart TB
    User((User)) --> Browser[Browser]
    Browser -->|HTTP| Laravel[Laravel App]

    subgraph Filament_Admin[Filament Admin Panel]
        Login[Login/Session]
        Dashboard[Dashboard Widgets]
        BarangRes[Barang Resource]
        KategoriRes[Kategori Resource]
        UserRes[User Resource]
    end

    Laravel --> Filament_Admin

    BarangRes -->|Create/Update| DB[(Database)]
    KategoriRes -->|Create/Update| DB
    UserRes -->|Create/Update| DB
    Dashboard -->|Aggregate| DB

    BarangRes -->|Upload Foto| Storage[(storage/app/public/barang)]
    Storage --> PublicStorage[public/storage]
    PublicStorage --> Browser
```

## 2) Alur CRUD Barang (detail)

```mermaid
sequenceDiagram
    participant Admin as Admin User
    participant UI as Filament UI
    participant App as Laravel App
    participant DB as Database
    participant FS as Storage Disk (public)

    Admin->>UI: Buka menu Data Barang
    UI->>App: Request list barang
    App->>DB: Query barang + kategori
    DB-->>App: Data barang
    App-->>UI: Tabel barang

    Admin->>UI: Klik Tambah Barang
    UI->>App: Submit form (data + foto)
    App->>FS: Simpan foto ke storage/app/public/barang
    App->>DB: Simpan data barang (path foto)
    DB-->>App: OK
    App-->>UI: Redirect ke list
```

## 3) Alur akses gambar

```mermaid
flowchart LR
    Upload[FileUpload Filament] --> Storage[(storage/app/public)]
    Storage --> Link[public/storage]
    Link --> Browser[Browser meminta gambar]
```

## 4) Komponen utama Filament

- **Resources**
  - `BarangResource` → form, tabel, view, edit.
  - `KategoriResource` → form, tabel, view, edit.
  - `UserResource` (jika diaktifkan) → manajemen user.

- **Widgets**
  - Statistik total barang, stok menipis, dsb.
  - Tabel ringkas barang terakhir.

- **Pages**
  - Dashboard.
  - Halaman panduan (jika ada).

## 5) Fungsi detail setiap struktur

Bagian ini menjelaskan peran folder/kelas utama agar mudah dipahami tim non-teknis.

### A. `app/Filament/Resources`
Resource adalah “paket CRUD” untuk satu data utama. Contoh: `BarangResource`.
- Menghubungkan **Model** (data di database) dengan **UI admin**.
- Menentukan halaman list, tambah, edit, dan detail.
- Menyusun form dan tabel untuk data tersebut.

### B. `app/Filament/Resources/.../Pages`
Pages adalah halaman-halaman yang otomatis dibuat oleh Filament untuk tiap resource.
- **List**: daftar data (tabel).
- **Create**: tambah data baru.
- **Edit**: ubah data.
- **View**: detail data.

### C. `app/Filament/Resources/.../Schemas`
Schema adalah blueprint tampilan input dan detail.
- **Form schema**: field input seperti nama, harga, stok, foto.
- **Infolist schema**: tampilan detail saat melihat satu item.

### D. `app/Filament/Resources/.../Tables`
Table adalah blueprint daftar data (list page).
- Menentukan kolom yang muncul.
- Atur sorting, pencarian, dan tampilan gambar.

### E. `app/Filament/Pages`
Halaman admin khusus yang bukan CRUD standar.
- Contoh: Dashboard, Panduan Sistem.
- Biasanya berisi widget atau konten informatif.

### F. `app/Filament/Widgets`
Komponen kecil untuk dashboard.
- Statistik total barang.
- Tabel ringkas barang terbaru.
- Indikator stok menipis.

### G. `app/Models`
Model adalah representasi tabel database.
- `Barang.php` mewakili tabel `barangs`.
- `Kategori.php` mewakili tabel `kategoris`.
- Model dipakai resource untuk CRUD.

### H. `database/migrations`
Migrations adalah definisi struktur tabel.
- Menentukan kolom, tipe data, relasi.
- Dipakai saat `php artisan migrate`.

### I. `resources/views`
Blade view custom (di luar Filament).
- Cocok untuk halaman panduan atau landing page.

### J. `public/` dan `storage/`
- `public/` berisi file yang diakses browser.
- `storage/app/public` tempat file upload (foto barang).
- `public/storage` adalah link ke storage agar bisa diakses web.

## 6) Titik integrasi penting

- **Storage link**: `public/storage` harus terhubung ke `storage/app/public`.
- **Disk upload**: file upload menggunakan disk `public` dan folder `barang`.
- **Database**: semua data CRUD tersimpan di tabel `barangs` & `kategoris`.
