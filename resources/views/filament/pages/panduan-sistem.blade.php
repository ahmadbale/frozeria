<x-filament-panels::page>
    <style>
        .panduan-container {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .panduan-welcome {
            padding: 1.75rem;
            border-radius: 1rem;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a78bfa 100%);
            color: #fff;
            box-shadow: 0 4px 24px rgba(99,102,241,0.15);
        }

        .panduan-welcome h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .panduan-welcome p {
            font-size: 0.95rem;
            opacity: 0.92;
            line-height: 1.6;
        }

        .panduan-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        @media (min-width: 768px) {
            .panduan-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .panduan-card {
            padding: 1.5rem;
            border-radius: 0.875rem;
            background: #fff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .panduan-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        }

        .dark .panduan-card {
            background: #1f2937;
            border-color: #374151;
        }

        .panduan-card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .panduan-card-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.625rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .panduan-card-icon svg {
            width: 1.25rem;
            height: 1.25rem;
            color: #fff;
        }

        .panduan-card-icon.indigo { background: linear-gradient(135deg, #6366f1, #818cf8); }
        .panduan-card-icon.emerald { background: linear-gradient(135deg, #10b981, #34d399); }
        .panduan-card-icon.amber { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
        .panduan-card-icon.rose { background: linear-gradient(135deg, #f43f5e, #fb7185); }
        .panduan-card-icon.cyan { background: linear-gradient(135deg, #06b6d4, #22d3ee); }
        .panduan-card-icon.violet { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }

        .panduan-card-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #111827;
        }

        .dark .panduan-card-title {
            color: #f3f4f6;
        }

        .panduan-card-badge {
            font-size: 0.65rem;
            padding: 0.15rem 0.5rem;
            border-radius: 999px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .panduan-steps {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.625rem;
        }

        .panduan-step {
            display: flex;
            align-items: flex-start;
            gap: 0.625rem;
            font-size: 0.875rem;
            color: #4b5563;
            line-height: 1.5;
        }

        .dark .panduan-step {
            color: #d1d5db;
        }

        .panduan-step-number {
            width: 1.375rem;
            height: 1.375rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }

        .panduan-step-number.indigo { background: #6366f1; }
        .panduan-step-number.emerald { background: #10b981; }
        .panduan-step-number.amber { background: #f59e0b; }
        .panduan-step-number.rose { background: #f43f5e; }
        .panduan-step-number.cyan { background: #06b6d4; }
        .panduan-step-number.violet { background: #8b5cf6; }

        .panduan-step strong {
            color: #111827;
            font-weight: 600;
        }

        .dark .panduan-step strong {
            color: #e5e7eb;
        }

        .panduan-info {
            padding: 1.25rem 1.5rem;
            border-radius: 0.875rem;
            background: #ffff;
            border: 1px solid #bfdbfe;
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
        }

        .dark .panduan-info {
            background: rgba(99, 102, 241, 0.08);
            border-color: rgba(99, 102, 241, 0.25);
        }

        .panduan-info-icon {
            color: #3b82f6;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }

        .panduan-info-icon svg {
            width: 1.25rem;
            height: 1.25rem;
        }

        .panduan-info h4 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e40af;
            margin-bottom: 0.25rem;
        }

        .dark .panduan-info h4 {
            color: #93c5fd;
        }

        .panduan-info p {
            font-size: 0.825rem;
            color: #1e3a5f;
            line-height: 1.55;
        }

        .dark .panduan-info p {
            color: #93c5fd;
        }

        .panduan-card-full {
            grid-column: 1 / -1;
        }

        .panduan-tips-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        @media (min-width: 768px) {
            .panduan-tips-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        .panduan-tip {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.75rem;
            border-radius: 0.5rem;
            background: #f9fafb;
            border: 1px solid #f3f4f6;
            font-size: 0.825rem;
            color: #4b5563;
            line-height: 1.45;
        }

        .dark .panduan-tip {
            background: #111827;
            border-color: #374151;
            color: #d1d5db;
        }

        .panduan-tip-icon {
            flex-shrink: 0;
            margin-top: 0.05rem;
        }
    </style>

    <div class="panduan-container">
        {{-- Welcome Banner --}}
        <div class="panduan-welcome">
            <h2>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:1.5rem;height:1.5rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                </svg>
                Panduan Penggunaan Sistem Frozeria
            </h2>
            <p>Halaman ini berisi panduan lengkap tentang cara menggunakan seluruh fitur di dalam Sistem Frozeria. Ikuti langkah-langkah di bawah ini untuk mengelola data <strong>Kategori</strong> dan <strong>Barang</strong> dengan benar.</p>
        </div>

        <div class="panduan-grid">
            {{-- 1. Manajemen Kategori --}}
            <div class="panduan-card">
                <div class="panduan-card-header">
                    <div class="panduan-card-icon indigo">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="panduan-card-title">Cara menambah barang baru</div>
                    </div>
                </div>
                <ul class="panduan-steps">
                    <li class="panduan-step">
                        <span class="panduan-step-number indigo">1</span>
                        <span>Buka Halaman <strong>Data Barang</strong> klik tombol Tambah Barang di kanan atas</span>
                    </li>
                    <li class="panduan-step">
                        <span class="panduan-step-number indigo">2</span>
                        <span><strong>Unggah </strong> foto barang (opsional), lalu isi formulir: kategori, nama barang, satuan, jumlah stok, harga jual, harga beli, dan lainnya.</span>
                    </li>
                    <li class="panduan-step">
                        <span class="panduan-step-number indigo">3</span>
                        <span>Klik <strong>Create.</strong> Barang akan muncul di daftar tabel Data Barang.</span>
                    </li>
                </ul>
            </div>

            {{-- 2. Manajemen Barang --}}
            <div class="panduan-card">
                <div class="panduan-card-header">
                    <div class="panduan-card-icon emerald">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                        </svg>
                    </div>
                    <div>
                        <div class="panduan-card-title">Cara Update stok barang masuk</div>
                    </div>
                </div>
                <ul class="panduan-steps">
                    <li class="panduan-step">
                        <span class="panduan-step-number emerald">1</span>
                        <span>Temukan barang di halaman <strong>Data Barang</strong> menggunakan kolom pencarian atau filter kategori.</span>
                    </li>
                    <li class="panduan-step">
                        <span class="panduan-step-number emerald">2</span>
                        <span>Klik tombol <strong>Edit</strong> pada baris barang tersebut</span>
                    </li>
                    <li class="panduan-step">
                        <span class="panduan-step-number emerald">3</span>
                        <span>Ubah nilai <strong>Jumlah Stok</strong> sesuai kondisi saat ini, lalu klik Save Changes.</span>
                    </li>
                </ul>
            </div>

            {{-- 3. Pencarian & Filter --}}
            <div class="panduan-card">
                <div class="panduan-card-header">
                    <div class="panduan-card-icon cyan">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="panduan-card-title">Cara mengelola kategori</div>
                    </div>
                </div>
                <ul class="panduan-steps">
                    <li class="panduan-step">
                        <span class="panduan-step-number cyan">1</span>
                        <span>Buka halaman <strong>Data Kategori</strong> dari Menu di atas</span>
                    </li>
                    <li class="panduan-step">
                        <span class="panduan-step-number cyan">2</span>
                        <span>Tambah, edit, atau hapus kategori sesuai kebutuhan gudang.</span>
                    </li>
                    <li class="panduan-step">
                        <span class="panduan-step-number cyan">3</span>
                        <span>Menghapus kategori tidak akan menghapus barang — barang akan menjadi tidak berkategori.</span>
                    </li>
                </ul>
            </div>

        {{-- Tips --}}
        <div class="panduan-card panduan-card-full">
            <div class="panduan-card-header">
                <div class="panduan-card-icon amber">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                    </svg>
                </div>
                <div class="panduan-card-title">Tips Penggunaan</div>
            </div>
            <div class="panduan-tips-grid">
                <div class="panduan-tip">
                    <span class="panduan-tip-icon">💡</span>
                    <span>Buat <strong>Kategori</strong> terlebih dahulu sebelum menambahkan barang agar data terorganisir.</span>
                </div>
                <div class="panduan-tip">
                    <span class="panduan-tip-icon">📦</span>
                    <span>Isi <strong>Lokasi Simpan</strong> dengan detail (misal: Rak A1) agar barang mudah ditemukan di gudang.</span>
                </div>
                <div class="panduan-tip">
                    <span class="panduan-tip-icon">⚠️</span>
                    <span>Atur <strong>Stok Minimum</strong> untuk memudahkan monitoring barang yang hampir habis.</span>
                </div>
            </div>
        </div>

        {{-- Info Box --}}
        <div class="panduan-info">
            <div class="panduan-info-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                </svg>
            </div>
            <div>
                <h1>Nama : Ahmad Iqbal Firmansyah</h1>
                <h1>NIM : 2241760097</h1>
                <h1>Kelas : 4D</h1>        
                <h1>Alamat : Perum Asrikaton Indah Blok K5 no 6</h1>
                <h1>Nomor Telepon : 0821 3870 0196</h1>
                <h1>Email : ahmadfirmansyah385@gmail.com</h1>
            </div>
        </div>
    </div>
</x-filament-panels::page>
