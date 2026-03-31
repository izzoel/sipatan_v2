# 🚨 BPBD Disaster Report System - Backend API

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/Filament-3.3-orange.svg" alt="Filament Version">
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
</p>

## 📖 Tentang Sistem

**BPBD Disaster Report System** adalah aplikasi backend berbasis Laravel yang dirancang khusus untuk Badan Penanggulangan Bencana Daerah (BPBD) dalam mengelola pelaporan dan penanganan bencana secara terpadu.

Sistem ini menyediakan:

-   ✅ Manajemen laporan bencana real-time dari masyarakat
-   ✅ Sistem identifikasi bencana dengan validasi multi-level
-   ✅ Laporan pasca bencana dengan klasifikasi kerusakan
-   ✅ Manajemen logistik dengan tracking inventori otomatis
-   ✅ Penugasan tim lapangan dan koordinasi operasional
-   ✅ **Verifikasi nomor telepon via WhatsApp (WAHA OTP)**
-   ✅ Export laporan ke PDF, Excel, dan Word
-   ✅ RESTful API untuk integrasi dengan aplikasi mobile
-   ✅ Admin panel dengan Filament v3 (100% Bahasa Indonesia)

---

## 🎯 Fitur Utama

### 1. **Manajemen Bencana**

-   **Identifikasi Bencana**: Validasi laporan dengan sistem approve/reject
-   **Laporan Bencana**: Pelaporan dari masyarakat dengan geolokasi
-   **Laporan Pasca Bencana**: Penilaian kerusakan terstruktur per sektor
-   **Kategori Bencana**: Master data jenis-jenis bencana

### 2. **Manajemen Logistik**

-   **Barang Logistik**: Master data inventori dengan peringatan stok
-   **Transaksi Logistik**: Tracking stok masuk/keluar dengan audit trail
-   **Sistem Peringatan**: Notifikasi stok rendah & barang kadaluarsa
-   **Dokumentasi Bukti**: Upload foto untuk setiap transaksi

📘 **[Baca Dokumentasi Lengkap Sistem Logistik →](DOKUMENTASI_LOGISTIK.md)**

### 3. **Master Data Pasca Bencana**

Sistem klasifikasi kerusakan berjenjang:

-   **Sektor** → **Sub-Sektor** → **Fasilitas (Sarana)** → **Infrastruktur (Prasarana)**
-   Dropdown dinamis dan relasional
-   Penilaian kerusakan (Ringan, Sedang, Berat)
-   Estimasi biaya kerusakan dan kerugian

### 4. **Penugasan & Koordinasi**

-   Penugasan tim lapangan per laporan
-   Tracking status real-time (Terkirim → Dalam Perjalanan → Dalam Proses → Selesai)
-   Manajemen anggota tim (Ketua & Anggota)
-   Laporan feedback dari lapangan

### 5. **Konten & Informasi**

-   Berita bencana
-   Peringatan dini
-   Buku saku kebencanaan
-   Banner informasi
-   Profil instansi BPBD
-   Kontak penting darurat

### 6. **Verifikasi Nomor Telepon (WAHA OTP)** 🔐

-   **Verifikasi via WhatsApp**: OTP dikirim langsung ke WhatsApp pengguna
-   **Authentication Required**: Semua endpoint OTP memerlukan token autentikasi
-   **Automatic Phone Detection**: Sistem otomatis menggunakan nomor telepon dari user yang login
-   **Dual Mode System**: Dynamic OTP (online) dan Static OTP (fallback offline)
-   **Rate Limiting**: Pembatasan pengiriman OTP per hari (mencegah abuse)
-   **Security Features**: Max attempt limiting, TTL expiration, Redis caching
-   **Phone Verification Tracking**: Tracking `phone_verified_at` untuk audit trail
-   **Self-hosted WAHA**: WhatsApp API yang di-host sendiri untuk keamanan maksimal

📘 **[Baca Dokumentasi Lengkap WAHA Setup →](WAHA_SETUP.md)**
📘 **[Baca Update Authentication OTP →](OTP_AUTHENTICATION_UPDATE.md)**

**Flow Penggunaan:**
```
1. User register/login → Dapat token
2. User request OTP (dengan token) → OTP dikirim ke WhatsApp user
3. User verify OTP (dengan token) → phone_verified_at updated
```

**API Endpoints:**
```bash
# Semua endpoint memerlukan header: Authorization: Bearer {token}

POST /api/otp/send           # Kirim OTP ke nomor user yang login
POST /api/otp/verify         # Verifikasi OTP untuk user yang login
GET  /api/otp/check-number   # Cek nomor WhatsApp user yang login
POST /api/otp/set-static     # Set static OTP (Admin only)
GET  /api/otp/get-otp        # Get OTP untuk support (Admin only)
```

**Format Nomor Telepon:**
- Gunakan format internasional tanpa tanda +
- Contoh: `6285895226892` atau `081234567890`
- Sistem otomatis menghilangkan prefix + jika ada

---

## 🛠️ Tech Stack

| Teknologi             | Versi | Keterangan                          |
| --------------------- | ----- | ----------------------------------- |
| **Laravel**           | 11.x  | Framework PHP modern                |
| **PHP**               | 8.2+  | Bahasa pemrograman                  |
| **Filament**          | 3.3   | Admin panel framework               |
| **MySQL**             | 8.0+  | Database management                 |
| **Redis**             | 7.0+  | Cache & session storage             |
| **WAHA**              | -     | WhatsApp HTTP API (self-hosted)     |
| **Spatie Permission** | -     | Role & permission management        |
| **PhpSpreadsheet**    | -     | Export Excel                        |
| **DomPDF**            | -     | Export PDF                          |
| **PHPWord**           | -     | Export Word                         |

---

## 📦 Instalasi

### Prasyarat

-   PHP 8.2 atau lebih tinggi
-   Composer
-   MySQL/MariaDB
-   Node.js & NPM (untuk asset compilation)
-   Redis (recommended untuk OTP caching)
-   Docker (optional, untuk WAHA WhatsApp API)

### Langkah Instalasi

1. **Clone Repository**

```bash
git clone <repository-url>
cd laravel-bpbd-disaster-report-be-master1
```

2. **Install Dependencies**

```bash
composer install
npm install && npm run build
```

3. **Konfigurasi Environment**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Setup Database**

Edit file `.env` sesuai konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bpbd_disaster_report
DB_USERNAME=root
DB_PASSWORD=
```

**Optional: Setup WAHA (WhatsApp OTP)**

Jika Anda ingin mengaktifkan fitur verifikasi nomor telepon via WhatsApp:

```env
# WAHA (WhatsApp HTTP API) Configuration
WAHA_URL=http://localhost:3000
WAHA_API_KEY=your-waha-api-key-here
WAHA_SESSION=default

# OTP Configuration
OTP_EXPIRE_MINUTES=5
OTP_DAILY_LIMIT=5
OTP_MAX_ATTEMPTS=5
STATIC_OTP_DEFAULT=9876

# Cache Configuration (Redis recommended for OTP)
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

📘 **[Baca Panduan Lengkap Setup WAHA →](WAHA_SETUP.md)**

5. **Migrasi Database & Seeder**

```bash
php artisan migrate --seed
```

6. **Storage Link**

```bash
php artisan storage:link
```

7. **Jalankan Server**

```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

### Akun Default

Setelah seeding, gunakan akun berikut untuk login:

**Admin Panel**: `http://localhost:8000/admin`

-   **Email**: admin@bpbd.com
-   **Password**: password

---

## 📚 Dokumentasi

### 📘 Dokumentasi Sistem Logistik

Untuk memahami cara kerja sistem manajemen logistik secara mendalam, silakan baca dokumentasi lengkapnya:

**👉 [DOKUMENTASI_LOGISTIK.md](DOKUMENTASI_LOGISTIK.md)**

Dokumentasi mencakup:

-   Tujuan dan fungsi sistem logistik
-   Struktur data barang & transaksi
-   Alur kerja Stock IN dan Stock OUT
-   Logika bisnis dan validasi
-   Fitur keamanan (row locking, transaction, immutability)
-   Use case dan contoh penggunaan
-   Troubleshooting

### 📗 API Documentation

API endpoints tersedia untuk integrasi dengan aplikasi mobile Flutter.

**Base URL**: `http://localhost:8000/api`

#### Endpoints Utama:

**Authentication**

```bash
POST   /api/register/user         # Registrasi user baru (role: user)
POST   /api/register/admin        # Registrasi admin (role: admin)
POST   /api/register/tim          # Registrasi tim (role: tim/ketua)
POST   /api/login                 # Login user → Returns token
POST   /api/logout                # Logout user (requires token)
POST   /api/userUpdate            # Update profile (requires token)
POST   /api/update-fcm            # Update FCM token (requires token)
PATCH  /api/update-latlong        # Update user location (requires token)
```

**OTP Verification (WhatsApp)** ⚠️ **Requires Authentication Token**

```bash
# Semua endpoint OTP memerlukan Bearer token di header
# Phone number otomatis diambil dari authenticated user

POST   /api/otp/send              # Kirim OTP ke nomor user yang login
       Request: { "mode": "auto" }  # mode: auto|dynamic|static (optional)
       Headers: Authorization: Bearer {token}

POST   /api/otp/verify            # Verifikasi kode OTP user yang login
       Request: { "otp": "1234" }
       Headers: Authorization: Bearer {token}

GET    /api/otp/check-number      # Cek nomor WhatsApp user yang login terdaftar
       Headers: Authorization: Bearer {token}

# Admin only endpoints
POST   /api/otp/set-static        # Set custom static OTP untuk phone number
       Request: { "phone": "628xxx", "static_otp": "9876", "use_static_when_offline": true }
       Headers: Authorization: Bearer {admin-token}

GET    /api/otp/get-otp           # Get OTP user (emergency support)
       Query: ?phone=628xxx
       Headers: Authorization: Bearer {admin-token}
```

📘 **[Dokumentasi Lengkap WAHA OTP →](WAHA_SETUP.md)**
📘 **[Dokumentasi Authentication Update →](OTP_AUTHENTICATION_UPDATE.md)**

**Flow OTP:**
```
Step 1: Register/Login
  POST /api/register/user atau /api/login
  Response: { "token": "xxx", "user": {...} }

Step 2: Send OTP (with token)
  POST /api/otp/send
  Headers: Authorization: Bearer xxx
  Response: { "success": true, "expires_at": "...", "used_static": false }

Step 3: Verify OTP (with token)
  POST /api/otp/verify
  Headers: Authorization: Bearer xxx
  Body: { "otp": "1234" }
  Response: { "success": true, "verified": true }
  → phone_verified_at updated in users table
```

**Disaster Reports**

```
GET    /api/disaster-reports             # List laporan bencana
GET    /api/disaster-reports/{id}        # Detail laporan
POST   /api/disaster-reports             # Buat laporan baru
PUT    /api/disaster-reports/{id}        # Update laporan
DELETE /api/disaster-reports/{id}        # Hapus laporan
```

**Disaster Identification**

```
GET    /api/disaster-identifications     # List identifikasi bencana
POST   /api/disaster-identifications     # Buat identifikasi baru
GET    /api/disaster-identifications/{id} # Detail identifikasi
```

**Post Disaster Reports**

```
GET    /api/post-disaster-reports        # List laporan pasca bencana
POST   /api/post-disaster-reports        # Buat laporan pasca bencana
GET    /api/post-disaster-reports/{id}   # Detail laporan pasca
```

**Logistics**

```
GET    /api/logistics-items              # List barang logistik
GET    /api/logistics-items/{id}         # Detail barang
GET    /api/logistics-items/low-stock    # Barang stok rendah
GET    /api/logistics-items/expiring     # Barang akan kadaluarsa
GET    /api/logistics-items/expired      # Barang sudah kadaluarsa

GET    /api/logistic-transactions        # List transaksi
POST   /api/logistic-transactions        # Buat transaksi
GET    /api/logistic-transactions/{id}   # Detail transaksi
```

**Master Data**

```
GET    /api/disaster-categories          # Kategori bencana
GET    /api/subdistricts                 # Kecamatan
GET    /api/villages                     # Desa/Kelurahan
GET    /api/post-disaster-sectors        # Sektor pasca bencana
GET    /api/post-disaster-subsectors     # Sub-sektor
GET    /api/post-disaster-facilities     # Fasilitas/Sarana
GET    /api/post-disaster-infrastructures # Infrastruktur/Prasarana
```

**Content**

```
GET    /api/disaster-news                # Berita bencana
GET    /api/early-warnings               # Peringatan dini
GET    /api/banners                      # Banner
GET    /api/saku-books                   # Buku saku
GET    /api/important-contacts           # Kontak penting
GET    /api/company-profile              # Profil BPBD
```

#### Export Endpoints:

```
GET    /api/disaster-reports/export/pdf?ids={ids}       # Export PDF
GET    /api/disaster-reports/export/excel?ids={ids}     # Export Excel
GET    /api/disaster-reports/export/word?ids={ids}      # Export Word

GET    /api/post-disaster-reports/export/pdf?ids={ids}  # Export PDF
GET    /api/post-disaster-reports/export/excel?ids={ids} # Export Excel
GET    /api/post-disaster-reports/export/word?ids={ids} # Export Word
```

**Note**: Semua endpoint yang memerlukan autentikasi harus menyertakan token Bearer di header:

```
Authorization: Bearer {your-token-here}
```

---

## 🗂️ Struktur Database

### Tabel Utama

#### **users**

Menyimpan data pengguna dengan role: masyarakat, anggota tim, ketua tim, admin

**Kolom penting:**
- `phone`: Nomor telepon user (format: 6285895226892 atau 081234567890)
- `phone_verified_at`: Timestamp verifikasi nomor telepon (NULL = belum terverifikasi)
- `fcm_id`: Firebase Cloud Messaging token untuk push notification
- `roles`: Role user (user, tim, ketua, admin)

#### **phone_otps**

Menyimpan metadata OTP dan konfigurasi static OTP untuk fallback offline

**Kolom penting:**
- `phone`: Nomor telepon
- `verified`: Status verifikasi (boolean)
- `static_otp`: OTP static untuk fallback saat WAHA offline (4 digit)
- `use_static_when_offline`: Flag untuk enable/disable static OTP fallback
- `send_count`: Counter jumlah OTP yang dikirim
- `expires_at`: Waktu kadaluarsa OTP
- `last_sent_at`: Timestamp terakhir OTP dikirim

**Note**: OTP aktual disimpan di Redis cache (tidak di database) untuk keamanan

#### **disaster_reports**

Laporan bencana dari masyarakat dengan geolokasi dan status tracking

#### **disaster_identifications**

Identifikasi bencana dengan validasi dan approval workflow

#### **post_disaster_reports**

Laporan pasca bencana dengan penilaian kerusakan terstruktur

#### **post_disaster_sectors**

Master data sektor (Permukiman, Pendidikan, Kesehatan, dll)

#### **post_disaster_subsectors**

Master data sub-sektor (Rumah, Sekolah, Puskesmas, dll)

#### **post_disaster_facilities**

Master data fasilitas/sarana (Bangunan, Peralatan, dll)

#### **post_disaster_infrastructures**

Master data infrastruktur/prasarana (Pondasi, Atap, dll)

#### **logistics_items**

Master data barang logistik dengan tracking stok dan expired date

#### **logistic_transactions**

Transaksi stok IN/OUT dengan audit trail lengkap

#### **field_assignments**

Penugasan tim lapangan per laporan bencana

### Relasi Database

```
users (1) ----< (N) disaster_reports
users (1) ----< (N) disaster_identifications
users (1) ----< (N) post_disaster_reports
users (1) ----< (N) logistic_transactions

disaster_categories (1) ----< (N) disaster_reports
disaster_categories (1) ----< (N) post_disaster_reports

post_disaster_sectors (1) ----< (N) post_disaster_subsectors
post_disaster_subsectors (1) ----< (N) post_disaster_facilities
post_disaster_facilities (1) ----< (N) post_disaster_infrastructures

logistics_items (1) ----< (N) logistic_transactions

subdistricts (1) ----< (N) villages
subdistricts (1) ----< (N) users
villages (1) ----< (N) users
```

---

## 🎨 Admin Panel (Filament)

Admin panel dapat diakses di: `http://localhost:8000/admin`

### Fitur Admin Panel:

-   **Dashboard**: Statistik real-time sistem
-   **User Management**: Kelola pengguna dan role
-   **Disaster Management**: Kelola semua laporan bencana
-   **Logistics Management**: Kelola inventori dan transaksi
-   **Master Data**: Kelola semua master data
-   **Content Management**: Kelola konten publikasi
-   **Export Tools**: Export laporan dalam berbagai format

### Navigasi Grup:

1. **Manajemen Bencana**

    - Identifikasi Bencana
    - Laporan Pasca Bencana

2. **Manajemen Logistik**

    - Barang Logistik
    - Transaksi Logistik

3. **Master Data Pasca Bencana**

    - Sektor
    - Sub-Sektor
    - Sarana
    - Prasarana

4. **Master Data Bencana**

    - Kategori Bencana
    - Berita Bencana
    - Laporan Bencana

5. **Master Data Wilayah**

    - Kecamatan
    - Desa/Kelurahan

6. **Penugasan**

    - Penugasan Lapangan

7. **Pengguna**

    - Manajemen Pengguna

8. **Peringatan**

    - Peringatan Dini

9. **Konten Publikasi**

    - Banner

10. **Profil Instansi**

    - Profil Instansi
    - Kontak Penting

11. **Buku Pedoman**
    - Buku Saku

**✨ Semua label dalam admin panel sudah 100% menggunakan Bahasa Indonesia!**

---

## 🔐 Keamanan

Sistem ini menerapkan beberapa fitur keamanan:

### 1. **Authentication & Authorization**

-   Token-based authentication (Laravel Sanctum)
-   Role-based access control (Spatie Permission)
-   Middleware protection untuk semua routes

### 2. **Database Security**

-   Row-level locking untuk transaksi logistik
-   Database transactions untuk atomicity
-   Prepared statements (SQL injection prevention)

### 3. **Logistic Transaction Security**

-   Immutable transactions (tidak dapat dihapus)
-   Audit trail lengkap dengan timestamp
-   Creator tracking untuk accountability
-   Validation untuk prevent negative stock

### 4. **File Upload Security**

-   File type validation (image/pdf only)
-   Maximum file size limit (5-15MB)
-   Secure file storage dengan visibility control
-   Organized directory structure

### 5. **API Security**

-   Rate limiting
-   CORS configuration
-   Input validation & sanitization
-   Error handling tanpa expose sensitive data

### 6. **OTP & Phone Verification Security**

-   Redis-based OTP caching (no plaintext in database)
-   Rate limiting (daily send limit per phone)
-   Attempt limiting (max verification attempts)
-   TTL expiration for OTP codes
-   Static OTP fallback with controlled access
-   No OTP logging in production
-   Middleware protection for verified-phone-only routes

---

## 🧪 Testing

Untuk menjalankan test:

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=LogisticTransactionTest

# Run with coverage
php artisan test --coverage
```

---

## 📊 Export Features

Sistem mendukung export laporan dalam 3 format:

### 1. **PDF Export**

-   Layout profesional dengan logo instansi
-   Data terstruktur dan mudah dibaca
-   Cocok untuk arsip dan presentasi

### 2. **Excel Export**

-   Format spreadsheet dengan formula
-   Mudah untuk analisis data
-   Support multiple sheets

### 3. **Word Export**

-   Format dokumen editable
-   Template customizable
-   Cocok untuk laporan formal

### Cara Export:

-   **Single Record**: Klik action menu → pilih format export
-   **Multiple Records**: Select checkbox → bulk action → pilih format
-   **All Records**: Klik tombol "Export All" di header table

---

## 🚀 Deployment

### Persiapan Deployment

1. **Optimasi Laravel**

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

2. **Set Environment ke Production**

```env
APP_ENV=production
APP_DEBUG=false
```

3. **Database Migration**

```bash
php artisan migrate --force
```

4. **Queue Worker** (untuk background jobs)

```bash
php artisan queue:work --daemon
```

### Server Requirements

-   PHP 8.2+
-   MySQL 8.0+ / PostgreSQL 13+
-   Composer 2.x
-   Nginx / Apache dengan mod_rewrite
-   SSL Certificate (recommended)

---

## 🤝 Kontribusi

Untuk berkontribusi pada project ini:

1. Fork repository
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📝 Changelog

### Version 1.3.1 (Latest) 🔐

-   ✅ **BREAKING CHANGE**: OTP endpoints now require authentication token
-   ✅ Enhanced security: Phone number auto-detected from authenticated user
-   ✅ Automatic `phone_verified_at` update on successful verification
-   ✅ Added `phone_verified_at` to User model fillable & casts
-   ✅ User-specific OTP flow (prevent cross-user verification)
-   ✅ Enhanced audit trail with user_id in all OTP logs
-   ✅ Updated documentation for authentication-based OTP flow
-   ✅ Frontend/mobile apps must update to include auth token

### Version 1.3.0

-   ✅ **Verifikasi nomor telepon via WhatsApp (WAHA OTP)**
-   ✅ Dual mode OTP: Dynamic (online) & Static (offline fallback)
-   ✅ Redis-based secure OTP caching
-   ✅ Rate limiting & attempt limiting untuk keamanan
-   ✅ Phone verification middleware untuk protected routes
-   ✅ Dokumentasi lengkap WAHA setup & integration
-   ✅ Flutter sample code untuk mobile integration
-   ✅ Postman collection untuk testing

### Version 1.2.0

-   ✅ Sistem manajemen logistik lengkap dengan tracking inventori
-   ✅ Laporan pasca bencana dengan klasifikasi kerusakan berjenjang
-   ✅ Export ke PDF, Excel, dan Word untuk semua laporan
-   ✅ Admin panel 100% Bahasa Indonesia
-   ✅ Dokumentasi lengkap sistem logistik

### Version 1.1.0

-   ✅ Sistem identifikasi bencana dengan approval workflow
-   ✅ Master data pasca bencana (Sektor, Subsector, Facility, Infrastructure)
-   ✅ Penugasan tim lapangan

### Version 1.0.0

-   ✅ Sistem pelaporan bencana dasar
-   ✅ RESTful API
-   ✅ Filament admin panel
-   ✅ User management

---

## 📞 Support & Kontak

Jika Anda memiliki pertanyaan atau memerlukan bantuan:

-   **Email**: support@bpbd.com
-   **Documentation**: Lihat folder `/docs` atau file `DOKUMENTASI_LOGISTIK.md`
-   **Issues**: Gunakan GitHub Issues untuk melaporkan bug

---

## 📄 License

Project ini dilisensikan di bawah [MIT License](LICENSE).

---

## 🙏 Credits

Dikembangkan untuk BPBD (Badan Penanggulangan Bencana Daerah) Indonesia

**Tech Stack:**

-   [Laravel](https://laravel.com) - The PHP Framework
-   [Filament](https://filamentphp.com) - Admin Panel Framework
-   [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission) - Role & Permission Management

---

<p align="center">
  <strong>🚨 Sistem Pelaporan & Manajemen Bencana BPBD</strong><br>
  Membantu BPBD dalam merespons dan menangani bencana dengan lebih efektif
</p>

<p align="center">
  Made with ❤️ for Indonesia
</p>
