# Veloura Suit

Sistem manajemen penyewaan jas formal berbasis web dengan dukungan multi-cabang. Dibangun menggunakan framework Laravel dan MySQL.

---

## Tentang Proyek

Veloura Suit adalah aplikasi web yang dirancang untuk mendukung operasional bisnis penyewaan jas formal secara digital. Sistem ini memiliki halaman publik (landing page) dan halaman admin yang hanya dapat diakses oleh pengguna terdaftar. Dengan dukungan multi-cabang, satu sistem dapat mengelola beberapa cabang sekaligus dengan data yang terpisah per cabang.

---

## Fitur Utama

- Multi-role: Owner, Admin, Customer Service (CS)
- Multi-cabang dengan data terpisah per cabang
- Manajemen data jas dan ketersediaan per cabang
- Transaksi sewa dan pengembalian jas
- Sistem laundry untuk jas yang baru dikembalikan
- Verifikasi transaksi menggunakan token / QR code
- Laporan dengan ekspor Excel dan PDF
- Manajemen data customer
- Landing page publik
- Pengaturan aplikasi per cabang

---

## Teknologi yang Digunakan

| Teknologi | Fungsi |
|-----------|--------|
| Laravel (PHP) | Framework backend utama |
| MySQL | Database relasional |
| Blade | Template engine tampilan |
| Tailwind CSS | Framework styling |
| dompdf | Ekspor laporan ke PDF |
| Laravel Excel | Ekspor laporan ke Excel |

---

## Hak Akses per Role

| Fitur | Owner | Admin | CS |
|-------|-------|-------|----|
| Manajemen Cabang | ✅ | ❌ | ❌ |
| Manajemen Jas | ✅ | ✅ | ❌ |
| Manajemen Customer | ✅ | ✅ | ✅ |
| Transaksi Sewa & Kembali | ✅ | ✅ | ✅ |
| Sistem Laundry | ✅ | ✅ | ✅ |
| Pemindaian Token | ❌ | ✅ | ✅ |
| Laporan & Ekspor | ✅ | ✅ | ❌ |
| Pengaturan Aplikasi | ✅ | ✅ | ❌ |

---

## Cara Install & Menjalankan

### Prasyarat
- PHP >= 8.1
- Composer
- MySQL
- XAMPP / Laragon / server lokal lainnya

### Langkah Instalasi

**1. Clone repository**
```bash
git clone https://github.com/normalpeople024/Veloura-Suit.git
cd Veloura-Suit
```

**2. Install dependensi PHP**
```bash
composer install
```

**3. Salin file environment**
```bash
cp .env.example .env
```

**4. Generate application key**
```bash
php artisan key:generate
```

**5. Konfigurasi database**

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=veloura_suit
DB_USERNAME=root
DB_PASSWORD=

**6. Jalankan migrasi dan seeder**
```bash
php artisan migrate --seed
```

**7. Jalankan server lokal**
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

---

## Struktur Proyek

Veloura-suit/
├── app/
│   ├── Http/
│   │   ├── Controllers/    ← Semua controller per modul
│   │   └── Middleware/     ← Middleware autentikasi & role
│   └── Models/             ← Model Eloquent
├── database/
│   ├── migrations/         ← Struktur tabel database
│   └── seeders/            ← Data awal (user, cabang, dll)
├── resources/
│   └── views/              ← File Blade (tampilan)
├── routes/
│   └── web.php             ← Definisi semua route
├── public/                 ← Asset publik (CSS, JS, gambar)
└── .env.example            ← Template konfigurasi environment

---

## Known Issues

> ⚠️ **Bug Prioritas Tinggi — Form Tambah User**
>
> Form tambah user saat ini belum memiliki field untuk menentukan cabang dan role pengguna baru. Akibatnya user yang baru dibuat tidak terasosiasi dengan cabang manapun dan role-nya tidak terdefinisi dengan benar.
>
> **Solusi yang disarankan:** Tambahkan dropdown pilih cabang dan pilih role (Admin / CS) pada form tambah user, serta tambahkan validasi di controller store user.

---

## Kontributor

- **Pengembang Awal** — [pujamagang](https://github.com/pujamagang)
- **QC & Bug Fixing** — [Yoga Dwi Pratama](https://github.com/normalpeople024) *(Magang Seven INC 2026)*

---

## Lisensi

Proyek ini dikembangkan untuk keperluan internal Seven INC Yogyakarta.