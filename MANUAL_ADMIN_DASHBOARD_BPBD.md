# MANUAL ADMIN DASHBOARD BPBD KABUPATEN TAPIN
## Panduan Lengkap Penggunaan Sistem Admin Filament

---

## DAFTAR ISI

1. [Pendahuluan](#1-pendahuluan)
2. [Akses dan Login Dashboard](#2-akses-dan-login-dashboard)
3. [Navigasi Dashboard](#3-navigasi-dashboard)
4. [Dashboard & Statistik](#4-dashboard--statistik)
5. [Master Data Bencana](#5-master-data-bencana)
6. [Manajemen Laporan Bencana](#6-manajemen-laporan-bencana)
7. [Manajemen Identifikasi Bencana](#7-manajemen-identifikasi-bencana)
8. [Laporan Pasca Bencana](#8-laporan-pasca-bencana)
9. [Hasil Penilaian (Assessment)](#9-hasil-penilaian-assessment)
10. [Penugasan Tim Lapangan](#10-penugasan-tim-lapangan)
11. [Manajemen Logistik](#11-manajemen-logistik)
12. [Data Lokasi (Wilayah)](#12-data-lokasi-wilayah)
13. [Manajemen Pengguna](#13-manajemen-pengguna)
14. [Export Data & Laporan](#14-export-data--laporan)
15. [Tips & Best Practices](#15-tips--best-practices)
16. [Troubleshooting](#16-troubleshooting)

---

## 1. PENDAHULUAN

### 1.1 Tentang Dashboard Admin

Dashboard Admin BPBD Kabupaten Tapin adalah sistem manajemen berbasis web yang dibangun menggunakan **Laravel 11** dan **Filament v3**. Sistem ini dirancang khusus untuk:

- **Mengelola laporan bencana** dari masyarakat dan tim lapangan
- **Koordinasi tanggap darurat** melalui penugasan tim
- **Penilaian kerusakan dan kerugian** pasca bencana
- **Manajemen logistik** bantuan bencana
- **Analitik dan pelaporan** untuk pengambilan keputusan
- **Manajemen konten** (berita, peringatan dini, kontak penting)

### 1.2 Siapa yang Menggunakan Dashboard?

| Role | Hak Akses | Fungsi Utama |
|------|-----------|--------------|
| **Superadmin** | Full Access | Semua fitur termasuk manajemen pengguna dan konfigurasi sistem |
| **Admin BPBD** | Full Access | Manajemen operasional bencana, laporan, dan logistik |
| **Admin Terbatas** | Partial Access | Hanya fitur tertentu sesuai pembatasan |

### 1.3 Spesifikasi Teknis

- **Framework**: Laravel 11.9
- **Admin Panel**: Filament 3.3
- **Database**: MySQL
- **Browser**: Chrome, Firefox, Edge (versi terbaru)
- **Resolusi**: Minimal 1366x768px
- **Koneksi**: Diperlukan koneksi internet stabil

---

## 2. AKSES DAN LOGIN DASHBOARD

### 2.1 URL Akses

Dashboard dapat diakses melalui:
```
https://[domain-anda]/admin
```

Contoh:
```
https://bpbd.tapinkab.go.id/admin
```

### 2.2 Cara Login

1. **Buka URL Dashboard**
   - Masukkan URL di browser
   - Anda akan diarahkan ke halaman login

2. **Masukkan Kredensial**
   - **Email**: Alamat email terdaftar
   - **Password**: Password akun admin

3. **Klik "Sign In"**
   - Sistem akan memverifikasi kredensial
   - Jika valid, Anda akan masuk ke dashboard utama

### 2.3 Lupa Password

Jika lupa password:

1. Klik link **"Forgot your password?"**
2. Masukkan email terdaftar
3. Cek email untuk link reset password
4. Klik link dan buat password baru
5. Login dengan password baru

### 2.4 Keamanan Login

**Tips Keamanan:**
- Gunakan password minimal 12 karakter
- Kombinasi huruf besar, kecil, angka, dan simbol
- Jangan bagikan kredensial ke orang lain
- Logout setelah selesai bekerja
- Gunakan komputer yang aman (hindari warnet)

**Fitur Keamanan Sistem:**
- Session timeout otomatis setelah 2 jam idle
- Password terenkripsi dengan bcrypt
- CSRF protection
- Database session management

### 2.5 Logout

Untuk keluar dari sistem:

1. Klik **avatar/nama Anda** di pojok kanan atas
2. Pilih **"Sign out"**
3. Anda akan diarahkan kembali ke halaman login

---

## 3. NAVIGASI DASHBOARD

### 3.1 Struktur Menu Utama

Dashboard memiliki sidebar navigasi dengan struktur berikut:

```
📊 DASHBOARD
   └─ Dashboard (Halaman Utama)

📂 MASTER DATA BENCANA
   ├─ Laporan Bencana
   ├─ Peringatan Dini
   ├─ Berita Bencana
   ├─ Kategori Bencana
   ├─ Banner
   ├─ Kontak Penting
   ├─ Indikator Kerusakan
   └─ Buku SAKU

🎯 MANAJEMEN BENCANA
   ├─ Identifikasi Bencana
   ├─ Laporan Pasca Bencana
   ├─ Hasil Penilaian
   ├─ Penugasan Lapangan
   ├─ Sektor Pasca Bencana
   ├─ Subsektor Pasca Bencana
   ├─ Fasilitas
   └─ Infrastruktur

📦 MANAJEMEN LOGISTIK
   ├─ Item Logistik
   └─ Transaksi Logistik

📍 LOKASI
   ├─ Kecamatan
   └─ Desa/Kelurahan

👥 ADMIN
   └─ Pengguna
```

### 3.2 Elemen Interface

**A. Top Bar (Header)**
- Logo BPBD
- Global search (cari cepat)
- Notifikasi
- User menu (profile, logout)

**B. Sidebar**
- Menu navigasi (dapat di-collapse)
- Grouping berdasarkan fungsi
- Badge jumlah data (jika ada)

**C. Content Area**
- Breadcrumb navigasi
- Judul halaman
- Tombol aksi utama
- Tabel data / Form
- Pagination

**D. Footer**
- Copyright information
- Versi sistem

### 3.3 Fitur Global

**Search Global**
- Klik ikon search atau tekan `Ctrl + K` / `Cmd + K`
- Ketik kata kunci
- Hasil pencarian mencakup semua resource
- Klik hasil untuk langsung ke halaman detail

**Dark Mode**
- Klik ikon bulan/matahari untuk toggle mode
- Pengaturan tersimpan otomatis

**Responsive Design**
- Dashboard dapat diakses dari tablet dan mobile
- Menu otomatis collapse di layar kecil

---

## 4. DASHBOARD & STATISTIK

### 4.1 Halaman Dashboard Utama

Setelah login, Anda akan melihat halaman dashboard dengan berbagai widget statistik:

#### A. Disaster Stats Overview (6 KPI Cards)

| Metric | Deskripsi |
|--------|-----------|
| **Total Laporan Bencana** | Jumlah keseluruhan laporan yang masuk |
| **Laporan Terkirim** | Laporan baru yang belum ditindaklanjuti |
| **Laporan Dalam Proses** | Laporan yang sedang ditangani tim |
| **Laporan Selesai** | Laporan yang telah selesai ditangani |
| **Total Peringatan Dini** | Jumlah early warning yang aktif |
| **Total Kategori Bencana** | Jenis bencana yang terdaftar |

#### B. Disaster Reports Chart (Line Chart)
- **Fungsi**: Tren laporan bencana dari waktu ke waktu
- **Sumbu X**: Timeline (per hari/minggu/bulan)
- **Sumbu Y**: Jumlah laporan
- **Filter**: Dapat filter berdasarkan periode

#### C. Disaster Category Chart (Pie Chart)
- **Fungsi**: Distribusi laporan berdasarkan kategori bencana
- **Data**: Persentase setiap jenis bencana (Banjir, Longsor, dll)
- **Interaktif**: Hover untuk lihat detail angka

#### D. Disaster Status Chart (Bar Chart)
- **Fungsi**: Distribusi status laporan
- **Kategori**: Terkirim, OTW, Process, Accepted, Finish
- **Warna**: Color-coded untuk setiap status

#### E. Latest Disaster Reports (Tabel)
- **Fungsi**: 10 laporan terbaru
- **Kolom**: Judul, Kategori, Status, Tanggal, Aksi
- **Quick Action**: View, Edit, Delete

#### F. Early Warning Charts
- **Category Chart**: Distribusi peringatan per kategori
- **Subdistrict Chart**: Distribusi peringatan per wilayah

#### G. Latest Early Warnings (Tabel)
- Peringatan dini terbaru
- Quick access untuk edit/hapus

### 4.2 Refresh Data

- Widget otomatis refresh setiap 5 menit
- Klik tombol **"Refresh"** untuk update manual

### 4.3 Export Dashboard

- Klik tombol **"Export Dashboard"**
- Pilih format: PDF atau Excel
- Download laporan dashboard lengkap

---

## 5. MASTER DATA BENCANA

### 5.1 Kategori Bencana

**Lokasi Menu**: Master Data Bencana → Kategori Bencana

#### Fungsi:
Mengelola jenis-jenis bencana yang dapat dilaporkan di sistem.

#### Cara Menambah Kategori:

1. **Klik "Create"**
2. **Isi Form**:
   - **Nama**: Nama kategori (contoh: "Banjir")
   - **Deskripsi**: Penjelasan singkat tentang jenis bencana
   - **Icon/Gambar**: Upload icon kategori (PNG/JPG, max 2MB)

3. **Klik "Create"**

#### Fitur Tabel:
- Search: Cari kategori berdasarkan nama
- Sort: Urutkan berdasarkan nama/tanggal
- Actions: View, Edit, Delete

#### Tips:
- Gunakan icon yang jelas dan mudah dikenali
- Deskripsi singkat namun informatif
- Icon ukuran 512x512px untuk hasil terbaik

---

### 5.2 Laporan Bencana

**Lokasi Menu**: Master Data Bencana → Laporan Bencana

#### Fungsi:
Mengelola semua laporan bencana yang masuk dari masyarakat, tim lapangan, dan admin.

#### Kolom Tabel:

| Kolom | Keterangan |
|-------|-----------|
| **ID** | Nomor ID unik laporan |
| **Judul** | Ringkasan laporan |
| **Kategori** | Jenis bencana dengan badge warna |
| **Pelapor** | Nama user yang melaporkan |
| **Status** | Badge status (Sent/OTW/Process/Accepted/Finish) |
| **Lokasi** | Nama lokasi kejadian |
| **Jarak** | Jarak dari kantor BPBD (km) |
| **Sumber** | Aplikasi/WhatsApp/Telegram/Telepon |
| **Tanggal** | Waktu laporan dibuat |
| **Aksi** | View, Edit, Delete, Assign Tim |

#### Filter Data:

Gunakan filter untuk menyaring laporan:

1. **Status**: Pilih status tertentu
   - Terkirim (Sent)
   - Dalam Perjalanan (OTW)
   - Dalam Proses (Process)
   - Diterima (Accepted)
   - Selesai (Finish)

2. **Kategori**: Filter berdasarkan jenis bencana

3. **Tanggal**: Rentang waktu (dari-sampai)

4. **Kecamatan**: Filter per wilayah

5. **Sumber**: Filter berdasarkan sumber laporan

#### Cara Melihat Detail Laporan:

1. **Klik tombol "View" (mata)** pada baris laporan
2. **Informasi yang ditampilkan**:
   - Informasi pelapor (nama, email, phone, NIK)
   - Detail lokasi (nama lokasi, koordinat, jarak)
   - Deskripsi lengkap kejadian
   - Foto/video bukti (gallery)
   - Status dan timeline perubahan
   - Tim yang ditugaskan (jika ada)
   - Admin yang menangani

#### Cara Mengubah Status Laporan:

1. **Buka detail laporan** atau klik "Edit"
2. **Ubah field "Status"**:
   - **Sent → OTW**: Tim sudah diberangkatkan
   - **OTW → Process**: Tim sudah di lokasi, mulai asesmen
   - **Process → Accepted**: Laporan diverifikasi valid
   - **Accepted → Finish**: Penanganan selesai

3. **Isi field tambahan**:
   - **Admin ID**: Pilih admin yang menangani
   - **Tim ID**: Pilih ketua tim yang ditugaskan (jika ada)

4. **Klik "Save"**

#### Cara Menambah Laporan Manual (Admin):

1. **Klik "Create"**
2. **Isi Form**:
   - **Judul**: Ringkasan kejadian
   - **Kategori Bencana**: Pilih dari dropdown
   - **Deskripsi**: Detail kejadian
   - **Lokasi**:
     - Ketik koordinat (format: -3.123456, 115.123456)
     - Atau klik di peta untuk pin lokasi
   - **Nama Lokasi**: Nama jalan/desa
   - **Sumber**: Pilih (WhatsApp/Telegram/Telepon)
   - **Foto**: Upload bukti (bisa multiple files)
   - **User**: Pilih pelapor (jika dari masyarakat)
   - **Status**: Pilih status awal
   - **Admin**: Pilih admin penanggungjawab

3. **Klik "Create"**

#### Cara Menugaskan Tim (Assign):

**Opsi 1: Dari Tabel Laporan**
1. Klik icon **"Assign"** (icon orang) di kolom Aksi
2. Isi form penugasan (lihat bagian [Penugasan Tim Lapangan](#10-penugasan-tim-lapangan))

**Opsi 2: Dari Detail Laporan**
1. Buka detail laporan
2. Klik tombol **"Assign Team"**
3. Isi form penugasan

#### Bulk Actions:

Pilih multiple laporan dengan checkbox, lalu:
- **Update Status**: Ubah status sekaligus
- **Export Selected**: Export laporan terpilih
- **Delete Selected**: Hapus massal (hati-hati!)

---

### 5.3 Peringatan Dini (Early Warning)

**Lokasi Menu**: Master Data Bencana → Peringatan Dini

#### Fungsi:
Membuat dan mengelola peringatan dini tentang potensi bencana.

#### Cara Membuat Peringatan Dini:

1. **Klik "Create"**

2. **Isi Form**:
   - **Judul**: Judul peringatan (contoh: "Potensi Banjir di Tapin Utara")
   - **Kategori Bencana**: Pilih jenis bencana
   - **Deskripsi**: Detail peringatan, langkah antisipasi
   - **Tanggal Prakiraan**: Kapan bencana diprediksi terjadi
   - **Gambar**: Upload ilustrasi/peta (opsional)
   - **Kecamatan Terdampak**: Multi-select kecamatan yang berpotensi terkena
   - **Lokasi Terdampak**: Daftar desa/lokasi spesifik (array)

3. **Klik "Create"**

#### Menambah Lokasi Terdampak:

Field "Lokasi Terdampak" adalah repeater (dapat menambah banyak lokasi):

1. Klik **"Add item"**
2. Isi nama lokasi (contoh: "Desa Binuang")
3. Klik **"Add item"** lagi untuk lokasi tambahan
4. Klik **"Remove"** untuk hapus lokasi

#### Notifikasi Otomatis:

Setelah peringatan dini dibuat:
- Sistem akan mengirim **push notification** ke user di wilayah terdampak
- Peringatan muncul di **banner dashboard** aplikasi mobile

#### Kolom Tabel:

| Kolom | Keterangan |
|-------|-----------|
| **Judul** | Judul peringatan |
| **Kategori** | Jenis bencana |
| **Tanggal Prakiraan** | Waktu prediksi kejadian |
| **Kecamatan** | Wilayah terdampak |
| **Status** | Aktif/Nonaktif |
| **Tanggal Dibuat** | Waktu pembuatan |

#### Tips:
- Buat peringatan sesegera mungkin setelah dapat info dari BMKG
- Gunakan bahasa yang jelas dan tidak menimbulkan panik
- Berikan langkah antisipasi yang konkret
- Update peringatan jika ada perubahan informasi

---

### 5.4 Berita Bencana

**Lokasi Menu**: Master Data Bencana → Berita Bencana

#### Fungsi:
Publikasi berita dan informasi terkait bencana untuk masyarakat.

#### Jenis Konten Berita:
- Update penanganan bencana
- Edukasi mitigasi bencana
- Dokumentasi kegiatan BPBD
- Tips kesiapsiagaan

#### Cara Membuat Berita:

1. **Klik "Create"**

2. **Isi Form**:
   - **Judul**: Judul berita yang menarik
   - **Konten**: Editor rich text untuk isi berita lengkap
     - Gunakan formatting (bold, italic, list)
     - Bisa insert gambar di konten
   - **Gambar Thumbnail**: Upload gambar utama berita
   - **Kategori**: Pilih kategori (Berita/Edukasi/Update)
   - **Tanggal Publikasi**: Kapan berita dipublish
   - **Status**: Draft / Published

3. **Klik "Create"** atau **"Create & Create Another"**

#### Editor Konten:

Editor mendukung:
- **Bold**, *Italic*, Underline
- Heading (H1, H2, H3)
- Bullet list dan numbered list
- Link eksternal
- Insert gambar
- Blockquote
- Align text (left/center/right)

#### Tips Menulis Berita:

✅ **Do**:
- Judul singkat namun informatif (max 100 karakter)
- Paragraf pendek untuk mudah dibaca
- Gunakan foto berkualitas baik
- Sertakan sumber jika mengutip data
- Proofread sebelum publish

❌ **Don't**:
- Judul clickbait atau menyesatkan
- Konten terlalu panjang tanpa sub-heading
- Gambar blur atau watermark
- Informasi yang belum terverifikasi

---

### 5.5 Banner

**Lokasi Menu**: Master Data Bencana → Banner

#### Fungsi:
Mengelola banner promosi/informasi yang muncul di aplikasi mobile.

#### Cara Membuat Banner:

1. **Klik "Create"**
2. **Isi Form**:
   - **Judul**: Judul banner (untuk identifikasi admin)
   - **Gambar**: Upload gambar banner (1200x400px, max 2MB)
   - **Link**: URL tujuan saat banner diklik (opsional)
   - **Urutan**: Nomor urutan tampilan (1 = paling atas)
   - **Status**: Aktif / Nonaktif
   - **Tanggal Mulai**: Kapan banner mulai ditampilkan
   - **Tanggal Selesai**: Kapan banner berhenti ditampilkan

3. **Klik "Create"**

#### Tips Desain Banner:
- Resolusi optimal: 1200x400px (ratio 3:1)
- Format: JPG atau PNG
- Ukuran file max 2MB
- Teks di banner harus mudah dibaca
- Hindari terlalu banyak teks

#### Manajemen Banner:
- **Drag & Drop**: Ubah urutan banner dengan drag
- **Toggle Status**: Aktifkan/nonaktifkan dengan switch
- **Preview**: Lihat preview sebelum publish

---

### 5.6 Kontak Penting

**Lokasi Menu**: Master Data Bencana → Kontak Penting

#### Fungsi:
Mengelola daftar nomor telepon penting untuk keadaan darurat.

#### Cara Menambah Kontak:

1. **Klik "Create"**
2. **Isi Form**:
   - **Nama Instansi**: Nama lembaga (contoh: "Pemadam Kebakaran")
   - **Nomor Telepon**: Nomor yang dapat dihubungi
   - **Email**: Email instansi (opsional)
   - **Alamat**: Alamat kantor (opsional)
   - **Deskripsi**: Layanan yang disediakan
   - **Icon**: Upload icon instansi
   - **Kategori**: Darurat/Pemerintahan/Kesehatan/Utilitas
   - **Jam Operasional**: Waktu layanan

3. **Klik "Create"**

#### Kontak yang Harus Ada:

Minimal kontak yang perlu diinput:
- BPBD Kabupaten Tapin
- Pemadam Kebakaran (113)
- Polisi (110)
- Ambulans (118/119)
- SAR (115)
- PLN
- PDAM
- PMI (Palang Merah Indonesia)
- Rumah Sakit rujukan

---

### 5.7 Indikator Kerusakan

**Lokasi Menu**: Master Data Bencana → Indikator Kerusakan

#### Fungsi:
Template checklist untuk penilaian kerusakan dan kerugian pasca bencana berdasarkan standar BNPB.

#### Struktur Indikator:

Indikator kerusakan dikelompokkan berdasarkan hierarki:

```
Sektor (contoh: Permukiman)
  └─ Subsektor (contoh: Perumahan)
      └─ Fasilitas (contoh: Rumah Tinggal)
          └─ Infrastruktur (contoh: Bangunan Rumah)
              └─ Indikator (contoh: Kerusakan Dinding)
                  └─ Sub-Indikator (contoh: Retak Kecil, Retak Besar, Roboh)
```

#### Cara Menambah Indikator:

1. **Pastikan Hierarki Sudah Ada**:
   - Sektor sudah dibuat (di menu Sektor Pasca Bencana)
   - Subsektor sudah dibuat
   - Fasilitas sudah dibuat
   - Infrastruktur sudah dibuat

2. **Klik "Create" di Indikator Kerusakan**

3. **Isi Form**:
   - **Sektor**: Pilih dari dropdown
   - **Subsektor**: Auto-filtered berdasarkan sektor
   - **Fasilitas**: Auto-filtered berdasarkan subsektor
   - **Infrastruktur**: Auto-filtered berdasarkan fasilitas
   - **Komponen**: Nama komponen yang dinilai (contoh: "Dinding")
   - **Deskripsi**: Penjelasan detail komponen
   - **Jenis Pengukuran**: Pilih:
     - **Kerusakan**: Untuk kerusakan fisik (gunakan weight %)
     - **Kerugian**: Untuk kerugian ekonomi (gunakan harga satuan)
   - **Memiliki Sub-Indikator**: Toggle ON jika ada sub-kategori
   - **Bobot Kerusakan (%)**: Jika jenis = Kerusakan (contoh: 30 untuk rusak sedang)
   - **Satuan**: Unit pengukuran (unit, m², m³, LS)

4. **Klik "Create"**

#### Menambah Sub-Indikator:

Jika indikator memiliki sub-kategori (contoh: tingkat kerusakan):

1. **Buka detail Indikator** yang sudah dibuat
2. **Klik tab "Sub Indicators"** (Relation Manager)
3. **Klik "Create"**
4. **Isi Form Sub-Indikator**:
   - **Nama**: Nama sub-indikator (contoh: "Retak Ringan")
   - **Deskripsi**: Penjelasan kriteria
   - **Tingkat Keparahan**: Ringan/Sedang/Berat

5. **Klik "Create"**

#### Contoh Template Indikator:

**Sektor: Permukiman**
- Subsektor: Perumahan
  - Fasilitas: Rumah Tinggal
    - Infrastruktur: Bangunan Rumah
      - Indikator: Kerusakan Dinding
        - Sub: Retak Ringan (< 30%)
        - Sub: Retak Sedang (30-69%)
        - Sub: Roboh (≥ 70%)
      - Indikator: Kerusakan Atap
        - Sub: Bocor
        - Sub: Sebagian Rusak
        - Sub: Hilang Total

#### Relasi dengan Penilaian:

Template ini akan digunakan saat tim melakukan penilaian di menu **Hasil Penilaian**.

---

### 5.8 Buku SAKU Bencana

**Lokasi Menu**: Master Data Bencana → Buku SAKU

#### Fungsi:
Mengelola konten panduan kesiapsiagaan bencana untuk masyarakat.

#### Cara Menambah Konten Buku SAKU:

1. **Klik "Create"**
2. **Isi Form**:
   - **Judul**: Judul panduan (contoh: "Cara Menghadapi Banjir")
   - **Kategori Bencana**: Pilih jenis bencana terkait
   - **Konten**: Rich text editor dengan panduan lengkap
     - Sebelum bencana (mitigasi)
     - Saat bencana (tanggap darurat)
     - Setelah bencana (pemulihan)
   - **Gambar Sampul**: Upload cover
   - **File PDF**: Upload PDF untuk download offline (opsional)
   - **Urutan**: Nomor urutan tampilan

3. **Klik "Create"**

#### Struktur Konten yang Baik:

```markdown
## Sebelum Bencana
- Persiapan rumah tangga
- Tas siaga bencana
- Jalur evakuasi
- Titik kumpul aman

## Saat Bencana
- Langkah penyelamatan diri
- Prioritas keselamatan
- Yang boleh dan tidak boleh

## Setelah Bencana
- Kembali ke rumah dengan aman
- Cek kerusakan
- Kebersihan dan sanitasi

## Pertolongan Pertama
- Teknik P3K dasar
- Kontak darurat
```

---

## 6. MANAJEMEN LAPORAN BENCANA

Pengelolaan laporan bencana telah dijelaskan detail di [Bagian 5.2](#52-laporan-bencana).

### 6.1 Workflow Penanganan Laporan

```
1. LAPORAN MASUK (Status: Sent)
   ↓
   Admin verifikasi dan assign tim
   ↓
2. TIM DIBERANGKATKAN (Status: OTW)
   ↓
   Buat Field Assignment
   ↓
3. TIM DI LOKASI (Status: Process)
   ↓
   Tim buat Identifikasi Bencana
   ↓
4. LAPORAN DIVERIFIKASI (Status: Accepted)
   ↓
   Buat Laporan Pasca Bencana (jika perlu)
   ↓
   Lakukan Penilaian Kerusakan
   ↓
5. PENANGANAN SELESAI (Status: Finish)
   ↓
   Export laporan final
```

### 6.2 SOP Penanganan Laporan

**1. Laporan Baru Masuk (< 1 jam)**
- [ ] Verifikasi validitas laporan
- [ ] Cek duplikasi
- [ ] Tentukan tingkat prioritas (darurat/biasa)
- [ ] Update status jika perlu
- [ ] Assign admin penanggungjawab

**2. Penugasan Tim (< 2 jam untuk darurat)**
- [ ] Buat Field Assignment
- [ ] Pilih team leader dan anggota
- [ ] Tentukan peralatan yang dibawa
- [ ] Update status laporan → OTW
- [ ] Koordinasi via WhatsApp/telepon

**3. Tim di Lapangan**
- [ ] Update status → Process
- [ ] Tim buat Identifikasi Bencana via mobile app
- [ ] Dokumentasi foto/video
- [ ] Data korban (jika ada)

**4. Verifikasi & Penilaian**
- [ ] Admin verifikasi hasil identifikasi
- [ ] Update status → Accepted
- [ ] Jika perlu penilaian detail: buat Laporan Pasca Bencana
- [ ] Lakukan assessment kerusakan

**5. Tindak Lanjut**
- [ ] Tentukan bantuan yang diperlukan
- [ ] Distribusi logistik (jika perlu)
- [ ] Koordinasi dengan instansi terkait
- [ ] Update status → Finish
- [ ] Export dan arsipkan laporan

---

## 7. MANAJEMEN IDENTIFIKASI BENCANA

**Lokasi Menu**: Manajemen Bencana → Identifikasi Bencana

### 7.1 Fungsi

Identifikasi Bencana adalah hasil asesmen lapangan oleh tim BPBD yang berisi:
- Detail kondisi di lokasi bencana
- Penyebab dan kronologi kejadian
- Daftar kerusakan dan kerugian
- Korban yang terdampak (per KK)
- Kebutuhan mendesak
- Dokumentasi (foto/video)
- Tindakan yang sudah dilakukan

### 7.2 Cara Membuat Identifikasi (Manual via Dashboard)

Biasanya dibuat oleh Tim Lapangan via mobile app, namun admin juga bisa membuat manual:

1. **Klik "Create"**

2. **Isi Form Identifikasi**:

   **A. Referensi Laporan**
   - **Disaster Report**: Pilih laporan bencana terkait

   **B. Informasi Waktu & Lokasi**
   - **Tanggal**: Tanggal asesmen
   - **Waktu**: Jam asesmen (format HH:MM)
   - **Nama Lokasi**: Lokasi spesifik
   - **Latitude**: Koordinat lintang
   - **Longitude**: Koordinat bujur

   **C. Detail Kejadian**
   - **Penyebab**: Penyebab bencana (contoh: "Hujan deras selama 6 jam")
   - **Kronologi**: Urutan kejadian secara detail
   - **Tindakan yang Sudah Dilakukan**: Langkah penanganan awal
   - **Kebutuhan Mendesak**: Bantuan yang diperlukan segera

   **D. Kerusakan & Kerugian**
   - **Damages (JSON Array)**: Daftar kerusakan
     ```json
     [
       {"jenis": "Rumah", "jumlah": 15, "tingkat": "Rusak Ringan"},
       {"jenis": "Jembatan", "jumlah": 1, "tingkat": "Rusak Berat"}
     ]
     ```
   - **Losses**: Perkiraan kerugian dalam rupiah

   **E. Lampiran**
   - **Attachments (Array)**: Upload foto/video (multiple files)

3. **Klik "Create"**

### 7.3 Menambah Data Korban (Disaster Victim)

Setelah Identifikasi dibuat, tambahkan data korban per Kepala Keluarga:

1. **Buka detail Identifikasi**
2. **Klik tab "Victims"** (Relation Manager)
3. **Klik "Create"**
4. **Isi Form Korban**:
   - **Nomor KK**: Nomor Kartu Keluarga
   - **Nama Kepala Keluarga**: Nama lengkap KK
   - **Jumlah Jiwa**: Berapa orang dalam KK
   - **Alamat**: Alamat lengkap
   - **No. HP**: Nomor telepon yang bisa dihubungi
   - **Status**: Mengungsi/Tidak Mengungsi
   - **Lokasi Pengungsian**: Jika mengungsi, di mana

5. **Klik "Create"**
6. **Ulangi** untuk setiap KK terdampak

### 7.4 Kolom Tabel Identifikasi

| Kolom | Keterangan |
|-------|-----------|
| **ID** | ID unik identifikasi |
| **Laporan Bencana** | Referensi laporan awal |
| **Tanggal Asesmen** | Waktu tim di lapangan |
| **Lokasi** | Nama lokasi kejadian |
| **Jumlah Korban** | Total KK/jiwa terdampak |
| **Total Kerusakan** | Estimasi kerugian |
| **Status** | Draft/Final |
| **Dibuat Oleh** | Tim yang membuat |

### 7.5 Filter & Search

- **Filter by Laporan**: Cari berdasarkan laporan terkait
- **Filter by Tanggal**: Rentang waktu asesmen
- **Filter by Lokasi**: Wilayah tertentu
- **Search**: Pencarian keyword

---

## 8. LAPORAN PASCA BENCANA

**Lokasi Menu**: Manajemen Bencana → Laporan Pasca Bencana

### 8.1 Fungsi

Laporan Pasca Bencana adalah dokumen penilaian kerusakan dan kerugian yang lebih detail dan terstruktur, menggunakan template standar BNPB.

**Perbedaan dengan Identifikasi Bencana:**

| Aspek | Identifikasi Bencana | Laporan Pasca Bencana |
|-------|---------------------|----------------------|
| **Timing** | Segera setelah kejadian (1-3 hari) | Setelah kondisi stabil (3-7 hari) |
| **Detail** | General overview | Detail per komponen |
| **Metodologi** | Free-form assessment | Checklist terstruktur |
| **Output** | Narasi deskriptif | Angka kerusakan & kerugian |
| **Tujuan** | Tanggap darurat | Rehabilitasi & rekostruksi |

### 8.2 Cara Membuat Laporan Pasca Bencana

1. **Klik "Create"**

2. **Isi Form**:

   **A. Informasi Dasar**
   - **Judul Laporan**: Judul yang deskriptif
   - **Laporan Bencana**: Pilih referensi laporan awal
   - **Kategori Bencana**: Auto-fill dari laporan (dapat diubah)

   **B. Klasifikasi Kerusakan (Cascading Dropdown)**

   Pilih secara hierarkis:
   - **Sektor**: Contoh: Permukiman, Infrastruktur, Ekonomi, dll.
   - **Subsektor**: Auto-filter berdasarkan sektor (contoh: Perumahan)
   - **Fasilitas**: Auto-filter berdasarkan subsektor (contoh: Rumah Tinggal)
   - **Infrastruktur**: Auto-filter berdasarkan fasilitas (contoh: Bangunan Rumah)

   **C. Informasi Lokasi**
   - **Kecamatan**: Pilih dari dropdown
   - **Desa/Kelurahan**: Auto-filter berdasarkan kecamatan

   **D. Informasi Pemilik Aset** (Opsional kecuali nama)
   - **Nama Pemilik**: Nama lengkap
   - **NIK**: Nomor Induk Kependudukan
   - **Nomor KK**: Nomor Kartu Keluarga
   - **Alamat**: Alamat lengkap
   - **No. Telepon**: Kontak pemilik

   **E. Estimasi Kerusakan**

   Input jumlah dan nilai untuk 3 tingkat kerusakan:

   | Tingkat | Bobot | Field |
   |---------|-------|-------|
   | **Rusak Ringan (RR)** | < 30% | `rusak_ringan_count`, `rusak_ringan_value` |
   | **Rusak Sedang (RS)** | 30-69% | `rusak_sedang_count`, `rusak_sedang_value` |
   | **Rusak Berat (RB)** | ≥ 70% | `rusak_berat_count`, `rusak_berat_value` |

   Contoh:
   - Rusak Ringan: 10 unit, Rp 50.000.000
   - Rusak Sedang: 5 unit, Rp 100.000.000
   - Rusak Berat: 3 unit, Rp 200.000.000

   **F. Total Kerugian**
   - **Total Loss**: Jumlah total estimasi kerugian (Rp)
   - Sistem akan auto-sum dari nilai RR + RS + RB

   **G. Dokumentasi**
   - **Foto**: Upload multiple foto kerusakan
   - **KTP Pemilik**: Foto KTP (jika applicable)

3. **Klik "Create"**

### 8.3 Mengelola Damage Details (Relation Manager)

Setelah Laporan Pasca Bencana dibuat, tambahkan detail kerusakan per komponen:

1. **Buka detail Laporan Pasca Bencana**
2. **Klik tab "Damage Details"**
3. **Klik "Create"**
4. **Isi Form**:
   - **Komponen**: Nama komponen yang rusak (contoh: "Dinding Bagian Depan")
   - **Tingkat Kerusakan**: RR/RS/RB
   - **Jumlah**: Quantity
   - **Satuan**: Unit (unit, m², m³)
   - **Harga Satuan**: Harga per unit (Rp)
   - **Total**: Auto-calculate (Jumlah × Harga Satuan)
   - **Foto**: Upload foto detail kerusakan
   - **Keterangan**: Deskripsi tambahan

5. **Klik "Create"**

### 8.4 Kolom Tabel

| Kolom | Keterangan |
|-------|-----------|
| **Judul** | Judul laporan |
| **Laporan Bencana** | Referensi laporan awal |
| **Kategori** | Jenis bencana |
| **Sektor** | Sektor kerusakan |
| **Lokasi** | Kecamatan/Desa |
| **Pemilik** | Nama pemilik aset |
| **Total Kerusakan** | Total nilai kerusakan (Rp) |
| **Status** | Draft/Verified/Approved |
| **Tanggal** | Waktu pembuatan |

### 8.5 Export Laporan

Laporan Pasca Bencana dapat di-export dalam 3 format:

1. **Klik "Export"** di detail laporan
2. **Pilih Format**:
   - **PDF**: Laporan printable
   - **Excel**: Data tabular untuk analisis
   - **Word**: Dokumen editable

3. **Download**

Format export mencakup:
- Informasi dasar laporan
- Detail klasifikasi kerusakan
- Data pemilik aset
- Breakdown kerusakan RR/RS/RB
- Total kerugian
- Foto dokumentasi
- Damage details lengkap

---

## 9. HASIL PENILAIAN (ASSESSMENT)

**Lokasi Menu**: Manajemen Bencana → Hasil Penilaian

### 9.1 Fungsi

Hasil Penilaian adalah checklist assessment berdasarkan template Indikator Kerusakan yang telah dibuat sebelumnya.

**Relation:**
- 1 Laporan Pasca Bencana → Many Assessments (checklist items)

### 9.2 Cara Membuat Assessment

**Metode 1: Manual dari Dashboard**

1. **Klik "Create"**

2. **Pilih Laporan Pasca Bencana**:
   - Pilih laporan yang sudah dibuat
   - Sistem akan load data sektor/subsektor/fasilitas/infrastruktur dari laporan

3. **Pilih Indikator**:
   - **Indikator**: Pilih dari template yang sesuai dengan klasifikasi laporan
   - **Sub-Indikator**: Jika indikator memiliki sub, pilih satu atau lebih (multi-select)

4. **Tentukan Jenis Pengukuran**:

   **Opsi A: Kerusakan (Damage)**
   - **Measurement Type**: Kerusakan
   - **Jumlah Komponen**: Berapa komponen yang rusak (contoh: 10 dinding)
   - **Bobot Kerusakan (%)**: Tingkat kerusakan (0-100%)
     - 0-29%: Rusak Ringan
     - 30-69%: Rusak Sedang
     - 70-100%: Rusak Berat
   - **Damage Multiplier**: Pengali nilai (default: 1000)
   - **Nilai Kerusakan**: Auto-calculate
     ```
     Nilai = Jumlah Komponen × (Bobot % / 100) × Multiplier
     ```

   **Opsi B: Kerugian (Loss)**
   - **Measurement Type**: Kerugian
   - **Quantity**: Jumlah barang/volume
   - **Unit**: Satuan (unit, m², m³, LS)
   - **Unit Price**: Harga satuan (Rp)
   - **Duration**: Durasi (jika applicable, contoh: bulan sewa)
   - **Nilai Kerugian**: Auto-calculate
     ```
     Nilai = Quantity × Unit Price × Duration
     ```

5. **Centang "Is Checked"**: Tandai jika item ini terdampak

6. **Klik "Create"**

**Metode 2: Bulk Create (Recommended)**

Untuk efisiensi, gunakan form bulk:

1. **Dari detail Laporan Pasca Bencana**
2. **Klik "Create Assessment Form"**
3. **Sistem akan menampilkan semua indikator** yang sesuai dengan klasifikasi laporan
4. **Centang indikator** yang terdampak
5. **Isi nilai** untuk setiap indikator yang dicentang
6. **Klik "Save All"**

### 9.3 Contoh Penilaian

**Skenario:** Rumah rusak akibat gempa

**Laporan Pasca Bencana:**
- Sektor: Permukiman
- Subsektor: Perumahan
- Fasilitas: Rumah Tinggal
- Infrastruktur: Bangunan Rumah

**Assessment Checklist:**

| Indikator | Sub-Indikator | Jenis | Nilai | Formula |
|-----------|--------------|-------|-------|---------|
| Kerusakan Dinding | Retak Sedang | Kerusakan | Rp 15.000.000 | 10 unit × 50% × 30.000 |
| Kerusakan Atap | Bocor | Kerusakan | Rp 8.000.000 | 5 unit × 40% × 40.000 |
| Perabot Rumah Tangga | - | Kerugian | Rp 25.000.000 | 1 paket × 25.000.000 |
| Kehilangan Pendapatan | - | Kerugian | Rp 12.000.000 | 1 bulan × 4.000.000 × 3 |

**Total Penilaian**: Rp 60.000.000

### 9.4 Auto-Calculate Value (Observer)

Sistem memiliki Observer yang otomatis menghitung nilai saat data disimpan:

**Untuk Kerusakan:**
```php
$value = $component_count * ($damage_weight / 100) * $damage_multiplier;
```

**Untuk Kerugian:**
```php
$value = $quantity * $unit_price * $duration;
```

Nilai akan tersimpan di field `value` (integer, dalam rupiah).

### 9.5 Kolom Tabel Assessment

| Kolom | Keterangan |
|-------|-----------|
| **Laporan** | Referensi Laporan Pasca Bencana |
| **Indikator** | Komponen yang dinilai |
| **Sub-Indikator** | Sub-kategori (jika ada) |
| **Jenis** | Kerusakan / Kerugian |
| **Checked** | ✓ Terdampak / - Tidak |
| **Nilai** | Total nilai (Rp) |
| **Tanggal** | Waktu penilaian |

### 9.6 Filter & Report

**Filter:**
- By Laporan Pasca Bencana
- By Sektor
- By Jenis Pengukuran
- By Status (Checked/Unchecked)

**Bulk Export:**
- Export semua assessment untuk satu laporan
- Format: Excel, PDF, Word
- Summary total kerusakan dan kerugian

### 9.7 Tips Assessment

✅ **Best Practices:**
- Lakukan assessment setelah kondisi aman
- Gunakan template yang sudah standard
- Dokumentasi dengan foto untuk setiap indikator
- Verifikasi dengan pemilik aset
- Cek silang dengan data BPS/PUPR untuk harga satuan

❌ **Hindari:**
- Estimasi tanpa survei lapangan
- Nilai yang terlalu inflasi
- Duplikasi penilaian
- Lupa dokumentasi foto

---

## 10. PENUGASAN TIM LAPANGAN

**Lokasi Menu**: Manajemen Bencana → Penugasan Lapangan

### 10.1 Fungsi

Field Assignment adalah fitur untuk menugaskan tim lapangan BPBD ke lokasi bencana.

**Workflow:**
1. Admin buat penugasan
2. Tim leader menerima notifikasi push
3. Tim berangkat ke lokasi
4. Tim update status via mobile app
5. Tim kirim feedback report
6. Admin close assignment

### 10.2 Cara Membuat Penugasan

1. **Klik "Create"** atau assign dari detail Laporan Bencana

2. **Isi Form**:

   **A. Referensi Laporan**
   - **Report ID**: Pilih laporan bencana terkait

   **B. Tim**
   - **Team Leader**: Pilih ketua tim dari dropdown user (role: tim, status: leader)
   - **Team Members**: Multi-select anggota tim (role: tim, status: people)
     - Klik "Add" untuk pilih anggota
     - Dapat pilih multiple

   **C. Peralatan**
   - **Equipment Description**: Daftar peralatan yang dibawa
     - Contoh: "1 unit motor trail, 2 HT, 1 tenda darurat, 10 life vest"

   **D. Instruksi**
   - **Instructions**: Instruksi khusus untuk tim (opsional)
     - Contoh: "Prioritaskan evakuasi lansia, koordinasi dengan Pak RT"

   **E. Status**
   - **Status**: Process / Finish
     - Process: Tim sedang bertugas
     - Finish: Penugasan selesai

3. **Klik "Create"**

### 10.3 Notifikasi Otomatis

Setelah assignment dibuat:
- **Team Leader** dan **Team Members** menerima push notification (Firebase)
- Isi notif: "Anda ditugaskan ke laporan: [Judul Laporan]. Segera cek aplikasi."
- Data assignment langsung muncul di mobile app tim

### 10.4 Update dari Tim Lapangan

Tim dapat update via mobile app:

1. **Update Status Assignment**:
   - Process → Finish

2. **Kirim Feedback Report**:
   - Field: `feedback_report`
   - Berisi: Hasil asesmen, kondisi lapangan, tindakan yang dilakukan
   - Dapat attach foto

3. **Buat Identifikasi Bencana**:
   - Linked ke report ID
   - Data korban, kerusakan, dll.

### 10.5 Monitoring Penugasan (Admin)

**Dashboard View:**

Tabel menampilkan:

| Kolom | Keterangan |
|-------|-----------|
| **ID** | ID assignment |
| **Laporan** | Judul laporan terkait |
| **Team Leader** | Nama ketua tim |
| **Members** | Jumlah anggota (tooltip untuk lihat nama) |
| **Status** | Badge: Process (orange) / Finish (green) |
| **Feedback** | Preview feedback (truncated) |
| **Dibuat** | Waktu assignment dibuat |
| **Aksi** | View, Edit, Delete |

**Filter:**
- **Status**: Process / Finish
- **Team Leader**: Filter by ketua tim
- **Tanggal**: Rentang waktu penugasan

### 10.6 Melihat Detail Assignment

Klik "View" untuk melihat detail lengkap:

**Informasi Ditampilkan:**
- Laporan bencana terkait (dengan link)
- Data team leader (nama, phone, email)
- Daftar anggota tim (table)
- Peralatan yang dibawa
- Instruksi khusus
- Status dan timeline
- Feedback report dari tim
- Link ke Identifikasi Bencana (jika sudah dibuat)

### 10.7 Menutup Assignment

Setelah tim selesai bertugas:

1. **Buka detail assignment**
2. **Klik "Edit"**
3. **Update field**:
   - Status → Finish
   - Feedback Report → Isi jika tim belum kirim
4. **Klik "Save"**

### 10.8 Tips Penugasan

✅ **Do:**
- Assign segera setelah laporan masuk (< 2 jam untuk darurat)
- Pilih team leader berpengalaman
- Pastikan peralatan sesuai jenis bencana
- Berikan instruksi yang jelas
- Follow up via phone/WA

❌ **Don't:**
- Assign tim tanpa konfirmasi ketersediaan
- Lupa update status laporan bencana
- Duplikasi assignment untuk laporan yang sama
- Assign tim tanpa peralatan cukup

---

## 11. MANAJEMEN LOGISTIK

### 11.1 Item Logistik

**Lokasi Menu**: Manajemen Logistik → Item Logistik

#### Fungsi:
Mengelola inventory bantuan bencana (barang/logistik).

#### Cara Menambah Item:

1. **Klik "Create"**

2. **Isi Form**:
   - **Kode**: Kode unik item (contoh: LOG-001, BRS-BERAS-001)
   - **Nama**: Nama barang (contoh: "Beras Premium")
   - **Satuan**: Unit pengukuran (kg, pcs, box, liter, dll)
   - **Stok Awal**: Jumlah stok saat input pertama kali
   - **Stok Saat Ini**: Auto-update dari transaksi
   - **Stok Minimum**: Alert threshold (sistem akan warning jika stok < min)
   - **Tanggal Kadaluarsa**: Untuk barang yang expired (opsional)
   - **Deskripsi**: Spesifikasi barang
   - **Kategori**: Makanan/Minuman/Obat/Pakaian/Peralatan/Lainnya
   - **Foto**: Upload foto barang (opsional)

3. **Klik "Create"**

#### Kolom Tabel:

| Kolom | Keterangan |
|-------|-----------|
| **Kode** | Kode item |
| **Nama** | Nama barang |
| **Stok Saat Ini** | Jumlah tersedia (dengan badge: red jika < min) |
| **Satuan** | Unit |
| **Kategori** | Jenis barang |
| **Expired Date** | Tanggal kadaluarsa (highlight jika < 30 hari) |
| **Aksi** | View, Edit, Delete, View Transactions |

#### Auto Stock Management:

Stok otomatis update saat transaksi:
- **Transaksi IN**: Stok bertambah
- **Transaksi OUT**: Stok berkurang

Formula:
```php
current_stock = initial_stock + sum(IN) - sum(OUT)
```

#### Alert & Notification:

- **Low Stock Alert**: Badge merah jika stok < minimum
- **Expiring Soon**: Highlight kuning jika expired < 30 hari
- **Expired Items**: Badge merah jika sudah kadaluarsa

#### View Transaction History:

Klik "View Transactions" untuk melihat riwayat keluar-masuk item:

- Tanggal transaksi
- Tipe (IN/OUT)
- Quantity
- Penerima (jika OUT)
- Referensi (laporan terkait)

---

### 11.2 Transaksi Logistik

**Lokasi Menu**: Manajemen Logistik → Transaksi Logistik

#### Fungsi:
Mencatat keluar-masuk barang logistik.

#### Tipe Transaksi:

| Tipe | Kode | Fungsi | Stok |
|------|------|--------|------|
| **IN** | TRX-IN-XXXXX | Penerimaan/restok barang | ➕ Bertambah |
| **OUT** | TRX-OUT-XXXXX | Distribusi bantuan | ➖ Berkurang |

#### Cara Membuat Transaksi IN (Penerimaan):

1. **Klik "Create"**

2. **Pilih Type**: IN

3. **Isi Form**:
   - **Tanggal Transaksi**: Tanggal penerimaan
   - **Sumber**: Dari mana barang (donor/pemerintah/pembelian)
   - **Nomor Surat**: Nomor referensi dokumen (opsional)
   - **Keterangan**: Catatan tambahan
   - **Foto Bukti**: Upload foto penerimaan (multiple)

4. **Tambah Item** (Repeater):
   - Klik "Add Item"
   - **Item Logistik**: Pilih dari dropdown
   - **Jumlah**: Quantity yang diterima
   - **Harga Satuan**: Harga per unit (opsional, untuk valuasi)
   - **Total Harga**: Auto-calculate (Jumlah × Harga)
   - Klik "Add Item" lagi untuk item tambahan

5. **Klik "Create"**

6. **Sistem akan**:
   - Generate nomor transaksi
   - Update stok item (+)
   - Save bukti foto

#### Cara Membuat Transaksi OUT (Distribusi):

1. **Klik "Create"**

2. **Pilih Type**: OUT

3. **Isi Form**:
   - **Tanggal Transaksi**: Tanggal distribusi
   - **Referensi**: Pilih jenis referensi
     - **Post Disaster Report**: Jika terkait laporan bencana tertentu
     - **Other**: Distribusi umum
   - **Referensi ID**: Pilih laporan terkait (jika Post Disaster Report)
   - **Keterangan**: Tujuan distribusi

4. **Data Penerima**:
   - **NIK**: NIK penerima
   - **Nama Penerima**: Nama lengkap
   - **Alamat Penerima**: Alamat lengkap
   - **No. HP Penerima**: Kontak penerima
   - **Foto KTP**: Upload foto KTP penerima
   - **Foto Bukti**: Upload foto saat serah terima (multiple)

5. **Tambah Item Distribusi**:
   - Klik "Add Item"
   - **Item Logistik**: Pilih barang yang didistribusikan
   - **Jumlah**: Quantity
     - Sistem akan validasi: jumlah tidak boleh > stok tersedia
   - **Harga Satuan**: Auto-fill dari master (untuk valuasi)
   - **Total**: Auto-calculate
   - Ulangi untuk item lain

6. **Klik "Create"**

7. **Sistem akan**:
   - Validasi stok mencukupi
   - Update stok item (-)
   - Generate nomor transaksi
   - Save foto KTP dan bukti

#### Validasi Stok:

Saat transaksi OUT, sistem validasi:
```php
if ($quantity > $current_stock) {
    throw ValidationException("Stok tidak mencukupi!");
}
```

Error muncul jika stok tidak cukup.

#### Kolom Tabel Transaksi:

| Kolom | Keterangan |
|-------|-----------|
| **Nomor Transaksi** | ID unik transaksi |
| **Tipe** | Badge: IN (green) / OUT (red) |
| **Tanggal** | Tanggal transaksi |
| **Items** | Jumlah item dalam transaksi |
| **Total Nilai** | Total valuasi (Rp) |
| **Penerima** | Nama penerima (jika OUT) |
| **Referensi** | Link ke laporan terkait |
| **Aksi** | View, Edit, Delete, Print |

#### Filter & Search:

- **Tipe**: IN / OUT
- **Tanggal**: Rentang waktu
- **Item**: Filter by barang tertentu
- **Penerima**: Cari by nama/NIK
- **Referensi**: Filter by laporan terkait

#### Print/Export Transaksi:

Klik "Print" untuk cetak bukti distribusi/penerimaan:

**Format Cetak:**
- Nomor transaksi
- Tanggal
- Tipe
- Daftar barang (item, qty, satuan, nilai)
- Total nilai
- Data penerima (jika OUT)
- Tanda tangan penerima dan petugas
- Foto bukti

---

### 11.3 Laporan Logistik

#### Stock Report (Laporan Stok):

**Akses**: Item Logistik → Klik "Stock Report"

Menampilkan:
- Daftar semua item dengan stok
- Kategori barang
- Stok minimum vs current
- Item yang low stock (highlight)
- Item yang expired/hampir expired
- Total nilai inventory

Export format: PDF, Excel

#### Transaction Report (Laporan Transaksi):

**Akses**: Transaksi Logistik → Klik "Transaction Report"

Filter:
- Periode (tanggal dari-sampai)
- Tipe (IN/OUT/Semua)
- Item tertentu
- Penerima (jika OUT)

Output:
- Daftar transaksi dalam periode
- Total IN quantity
- Total OUT quantity
- Stock movement
- Total nilai keluar-masuk
- Chart: trend distribusi

Export format: PDF, Excel

#### Distribution by Disaster Report:

**Akses**: Transaksi Logistik → Filter by Reference

Melihat bantuan yang didistribusi untuk laporan bencana tertentu:
- Pilih laporan dari dropdown
- Sistem tampilkan semua transaksi OUT terkait laporan
- Summary total bantuan per item
- Total penerima (KK)

---

### 11.4 Tips Manajemen Logistik

✅ **Best Practices:**

**Stock Management:**
- Update stok real-time setiap terima/distribusi
- Set stok minimum 20% dari rata-rata distribusi bulanan
- FIFO (First In First Out) untuk barang expired
- Stock opname rutin (minimal bulanan)

**Distribusi:**
- Validasi data penerima dengan KTP
- Foto saat serah terima sebagai bukti
- Prioritas untuk penerima terdampak langsung
- Koordinasi dengan RT/RW untuk validasi penerima

**Dokumentasi:**
- Selalu upload foto penerimaan dan distribusi
- Simpan nomor surat jalan/BAST
- Arsipkan tanda tangan penerima
- Backup foto KTP penerima

❌ **Hindari:**
- Distribusi tanpa verifikasi penerima
- Lupa update stok
- Distribusi barang expired
- Tidak dokumentasi foto
- Duplikasi penerima

---

## 12. DATA LOKASI (WILAYAH)

### 12.1 Kecamatan (Subdistrict)

**Lokasi Menu**: Lokasi → Kecamatan

#### Fungsi:
Master data kecamatan di Kabupaten Tapin.

#### Cara Menambah Kecamatan:

1. **Klik "Create"**
2. **Isi**:
   - **Nama Kecamatan**: Nama resmi (contoh: "Tapin Utara")
   - **Kode**: Kode wilayah (opsional)
   - **Koordinat**: Lat/Long titik pusat kecamatan (opsional)
3. **Klik "Create"**

#### Relasi:
- 1 Kecamatan memiliki many Desa/Kelurahan
- 1 Kecamatan memiliki many User (yang beralamat di kecamatan tersebut)

---

### 12.2 Desa/Kelurahan (Village)

**Lokasi Menu**: Lokasi → Desa/Kelurahan

#### Fungsi:
Master data desa/kelurahan per kecamatan.

#### Cara Menambah Desa:

1. **Klik "Create"**
2. **Isi**:
   - **Kecamatan**: Pilih parent kecamatan
   - **Nama Desa/Kelurahan**: Nama resmi
   - **Kode**: Kode wilayah (opsional)
   - **Koordinat**: Lat/Long (opsional)
   - **Luas Wilayah**: Dalam km² (opsional)
   - **Jumlah Penduduk**: Data demografi (opsional)
3. **Klik "Create"**

#### Cascading Dropdown:

Saat pilih Kecamatan, dropdown Desa otomatis filter hanya desa di kecamatan tersebut.

Digunakan di form:
- Laporan Bencana
- Laporan Pasca Bencana
- User Registration
- Early Warning

---

### 12.3 Import Data Lokasi (Bulk)

Untuk efisiensi, import data lokasi via Excel:

1. **Download Template**:
   - Klik "Import" di halaman Kecamatan/Desa
   - Download template Excel

2. **Isi Template**:
   - Format sesuai kolom yang disediakan
   - Jangan ubah header

3. **Upload**:
   - Klik "Import"
   - Upload file Excel
   - Sistem validasi data

4. **Review & Confirm**:
   - Cek preview data
   - Klik "Import" untuk confirm

5. **Hasil**:
   - Sistem tampilkan jumlah sukses dan gagal
   - Download error log jika ada data gagal

---

## 13. MANAJEMEN PENGGUNA

**Lokasi Menu**: Admin → Pengguna

### 13.1 Role Pengguna

Sistem memiliki 3 role utama:

| Role | Kode | Akses | Fungsi |
|------|------|-------|--------|
| **User** | user | Mobile App Only | Masyarakat umum, melaporkan bencana |
| **Tim** | tim | Mobile App + Limited Dashboard | Petugas lapangan, asesmen dan identifikasi |
| **Admin** | admin | Full Dashboard Access | Koordinator, manajemen sistem |

### 13.2 Status Pengguna (untuk Tim)

| Status | Keterangan |
|--------|-----------|
| **Leader** | Ketua tim, dapat ditugaskan sebagai team leader |
| **People** | Anggota tim, dapat menjadi team member |

### 13.3 Cara Menambah Pengguna

1. **Klik "Create"**

2. **Isi Form**:

   **A. Informasi Dasar**
   - **Nama Lengkap**: Nama sesuai identitas
   - **Email**: Email unik (untuk login)
   - **Password**: Minimal 8 karakter (auto-hashed)
   - **Konfirmasi Password**: Ketik ulang password

   **B. Kontak**
   - **Nomor Telepon**: Format: 08xxxxxxxxxx
   - **NIK**: Nomor Induk Kependudukan

   **C. Alamat**
   - **Alamat**: Alamat lengkap
   - **Kecamatan**: Pilih dari dropdown
   - **Desa/Kelurahan**: Auto-filter berdasarkan kecamatan

   **D. Role & Status**
   - **Role**: Pilih user / tim / admin
   - **Status**: (Jika role = tim) Pilih leader / people
   - **Account Status**: Active / Inactive

   **E. Foto Profil**
   - Upload foto (opsional, max 2MB)

   **F. FCM ID (Firebase Cloud Messaging)**
   - Auto-fill dari mobile app
   - Untuk push notification

   **G. Koordinat**
   - **Lat/Long**: Koordinat rumah user (opsional)
   - Untuk perhitungan jarak laporan

3. **Klik "Create"**

### 13.4 Kolom Tabel Pengguna

| Kolom | Keterangan |
|-------|-----------|
| **Nama** | Nama lengkap dengan foto |
| **Email** | Email login |
| **Phone** | Nomor telepon |
| **Role** | Badge: Admin/Tim/User |
| **Status** | Active/Inactive |
| **Phone Verified** | ✓ Terverifikasi OTP / - Belum |
| **Lokasi** | Kecamatan, Desa |
| **Registered** | Tanggal registrasi |
| **Aksi** | View, Edit, Delete, Reset Password |

### 13.5 Filter & Search

**Filter:**
- **Role**: Admin / Tim / User
- **Status**: Active / Inactive
- **Phone Verified**: Yes / No
- **Kecamatan**: Filter by wilayah

**Search:**
- By nama
- By email
- By phone
- By NIK

### 13.6 Bulk Actions

Pilih multiple user dengan checkbox:

**Actions Available:**
- **Activate**: Aktifkan akun
- **Deactivate**: Nonaktifkan akun
- **Delete**: Hapus user (hati-hati!)
- **Send Notification**: Kirim push notif massal
- **Export**: Export data user (Excel/PDF)

### 13.7 Reset Password

Jika user lupa password:

1. **Buka detail user**
2. **Klik "Reset Password"**
3. **Pilih metode**:
   - **Set New Password**: Admin tentukan password baru
   - **Send Reset Link**: Kirim email reset password ke user

4. **Konfirm**

### 13.8 View User Activity

Klik "View" untuk melihat aktivitas user:

**Tab Activity:**
- Laporan yang dibuat
- Identifikasi yang dibuat
- Assignment yang diterima (jika tim)
- Login history
- Last active timestamp

**Tab Reports:**
- Daftar semua laporan user
- Status laporan
- Quick action ke detail

**Tab Assignments (jika tim):**
- Penugasan yang diterima
- Status penugasan
- Feedback yang dikirim

### 13.9 Tips Manajemen User

✅ **Best Practices:**

**Keamanan:**
- Password admin minimal 12 karakter
- Ubah password default setelah registrasi
- Deactivate akun yang sudah tidak digunakan
- Review user access secara berkala

**Organisasi:**
- Beri nama user sesuai format (contoh: "TIM - Nama")
- Kelompokkan user per kecamatan untuk koordinasi
- Verifikasi identitas untuk role tim/admin

**Koordinasi Tim:**
- Assign role leader untuk yang berpengalaman
- Pastikan tim punya phone verified (untuk notifikasi)
- Update data kontak tim secara berkala

❌ **Hindari:**
- Membagikan password admin
- Membuat banyak akun admin tanpa perlu
- Lupa nonaktifkan akun yang resign
- Tidak validasi identitas untuk role tim/admin

---

## 14. EXPORT DATA & LAPORAN

### 14.1 Export dari Tabel

Hampir semua tabel di dashboard memiliki fitur export:

#### Cara Export:

1. **Pilih Data** (opsional):
   - Centang checkbox untuk export data terpilih
   - Atau kosongkan untuk export semua (sesuai filter)

2. **Klik Tombol "Export"**

3. **Pilih Format**:
   - **Excel (.xlsx)**: Untuk analisis data, editable
   - **PDF (.pdf)**: Untuk print atau arsip
   - **CSV (.csv)**: Untuk import ke software lain

4. **Download**: File akan otomatis download

#### Data yang Dapat Di-export:

| Resource | Format | Include |
|----------|--------|---------|
| **Laporan Bencana** | Excel, PDF | Semua field + foto (link), pelapor, status |
| **Identifikasi** | Excel, PDF | Detail identifikasi + korban + damages |
| **Laporan Pasca Bencana** | Excel, PDF, Word | Full assessment + damage details + foto |
| **Hasil Penilaian** | Excel, PDF | Assessment checklist + nilai + total |
| **Transaksi Logistik** | Excel, PDF | Items + quantities + penerima + foto (link) |
| **Item Logistik** | Excel, PDF | Inventory dengan stok terkini |
| **Pengguna** | Excel, PDF | User data (tanpa password) |
| **Field Assignment** | Excel, PDF | Penugasan + tim + feedback |

---

### 14.2 Export Laporan Khusus

#### A. Export Post Disaster Report (Extended)

File: `/app/Http/Controllers/ExportControllers/PostDisasterReportExportController.php`

**Format:** Excel, PDF, Word

**Konten:**
1. **Cover Page** (Word/PDF):
   - Logo BPBD
   - Judul laporan
   - Tanggal penilaian

2. **Informasi Dasar**:
   - Judul laporan
   - Referensi laporan bencana
   - Kategori bencana
   - Tanggal kejadian

3. **Klasifikasi Kerusakan**:
   - Sektor
   - Subsektor
   - Fasilitas (Sarana)
   - Infrastruktur (Prasarana)

4. **Lokasi**:
   - Kecamatan
   - Desa/Kelurahan
   - Koordinat (jika ada)

5. **Data Pemilik Aset**:
   - Nama
   - NIK
   - Nomor KK
   - Alamat
   - No. Telepon

6. **Breakdown Kerusakan**:

   | Tingkat | Jumlah (unit) | Nilai (Rp) |
   |---------|--------------|-----------|
   | Rusak Ringan (< 30%) | ... | ... |
   | Rusak Sedang (30-69%) | ... | ... |
   | Rusak Berat (≥ 70%) | ... | ... |
   | **Total** | **...** | **...** |

7. **Assessment Details**:
   - Tabel checklist indikator
   - Sub-indikator yang dicek
   - Nilai per indikator
   - Subtotal kerusakan vs kerugian

8. **Total Kerugian**:
   - Total Kerusakan (Damage)
   - Total Kerugian (Loss)
   - **Grand Total**

9. **Dokumentasi**:
   - Foto kerusakan (embedded di PDF/Word)
   - Link foto di Excel

10. **Tanda Tangan**:
    - Petugas penilai
    - Kepala BPBD
    - Stempel

**Cara Export:**

1. Buka detail Laporan Pasca Bencana
2. Klik "Export Full Report"
3. Pilih format (Excel/PDF/Word)
4. Download

#### B. Export Logistic Transaction

**Format:** Excel, PDF

**Konten:**
- Nomor transaksi
- Tanggal
- Tipe (IN/OUT)
- Daftar barang dengan quantity dan nilai
- Data penerima (jika OUT)
- Referensi laporan terkait
- Total nilai transaksi
- Foto bukti (link atau embedded)

**Fitur Khusus:**
- Filter by periode
- Filter by tipe
- Filter by item
- Summary total IN vs OUT

#### C. Export Dashboard Stats

**Akses:** Dashboard → Klik "Export Dashboard"

**Format:** PDF, Excel

**Konten:**
- Snapshot semua KPI cards
- Chart: Disaster Reports Trend
- Chart: Category Distribution
- Chart: Status Distribution
- Top 10 latest reports
- Early Warning summary
- Periode: Custom atau preset (Hari ini, Minggu ini, Bulan ini)

---

### 14.3 Scheduled Reports (Optional)

Jika diaktifkan, sistem dapat mengirim laporan otomatis via email:

**Setup:**
1. **Admin → Settings → Scheduled Reports**
2. **Pilih Tipe Laporan**:
   - Dashboard Summary
   - Logistic Stock Report
   - Disaster Report Summary

3. **Frekuensi**:
   - Daily (setiap hari jam 08:00)
   - Weekly (setiap Senin)
   - Monthly (tanggal 1 setiap bulan)

4. **Penerima Email**:
   - Tambah email yang akan menerima laporan

5. **Save**

**Laporan akan otomatis dikirim** sesuai jadwal dalam format PDF attachment.

---

### 14.4 API Export (untuk Integrasi)

Jika perlu integrasi dengan sistem lain, gunakan API export:

**Endpoint:**
```
GET /api/export/disaster-reports?format=json
GET /api/export/logistics?format=json
```

**Authentication:** Bearer token (admin)

**Response:** JSON data mentah untuk diproses sistem eksternal

---

## 15. TIPS & BEST PRACTICES

### 15.1 Operasional Harian

**Pagi (08:00 - 10:00)**
- [ ] Login dashboard
- [ ] Cek laporan baru yang masuk overnight
- [ ] Review notifikasi dan alert
- [ ] Prioritaskan laporan darurat
- [ ] Assign tim untuk laporan mendesak

**Siang (10:00 - 16:00)**
- [ ] Monitor status penugasan tim
- [ ] Follow up tim lapangan via phone/WA
- [ ] Update status laporan sesuai progress
- [ ] Input data identifikasi dan penilaian
- [ ] Koordinasi distribusi logistik jika ada permintaan

**Sore (16:00 - 17:00)**
- [ ] Recap laporan hari ini
- [ ] Update dashboard stats
- [ ] Close assignment yang sudah selesai
- [ ] Backup data penting
- [ ] Buat catatan untuk follow up besok

### 15.2 SOP Tanggap Darurat

**Level 1: Bencana Kecil (< 5 KK terdampak)**
1. Verifikasi laporan (15 menit)
2. Assign tim lapangan (1 jam)
3. Tim ke lokasi dan buat identifikasi
4. Distribusi bantuan darurat jika perlu
5. Selesai dalam 1 hari

**Level 2: Bencana Sedang (5-50 KK terdampak)**
1. Verifikasi dan koordinasi dengan Camat (30 menit)
2. Assign 2-3 tim lapangan (1 jam)
3. Setup posko darurat jika perlu
4. Identifikasi dan data korban (1-2 hari)
5. Distribusi bantuan terkoordinasi
6. Laporan pasca bencana dan assessment (3-7 hari)

**Level 3: Bencana Besar (> 50 KK terdampak)**
1. Aktivasi command center (segera)
2. Koordinasi dengan Bupati dan BPBD Provinsi
3. Deploy semua tim available
4. Setup dapur umum dan posko
5. Evakuasi dan penanganan korban
6. Koordinasi dengan TNI/Polri/PMI/SAR
7. Assessment komprehensif (7-14 hari)
8. Rehabilitasi dan rekonstruksi (follow up jangka panjang)

### 15.3 Data Quality Management

**Validasi Data Laporan:**
- Cek foto laporan (jelas, sesuai lokasi, tidak dari internet)
- Verifikasi koordinat GPS (reasonable, tidak di tengah laut/luar negeri)
- Validasi pelapor (cek profil, riwayat laporan)
- Cross-check dengan sumber lain (media, polisi, kecamatan)

**Validasi Data Penilaian:**
- Nilai kerusakan reasonable (bandingkan dengan harga pasar)
- Jumlah korban sesuai data RT/RW
- Foto dokumentasi lengkap
- Tanda tangan pemilik aset

**Cleansing Data:**
- Hapus duplikasi laporan
- Merge laporan yang sama dari beda sumber
- Archive laporan lama (> 2 tahun)
- Backup database regular

### 15.4 Koordinasi Tim

**Komunikasi Efektif:**
- Gunakan grup WhatsApp untuk koordinasi cepat
- Update status di dashboard agar semua akses info yang sama
- Daily briefing pagi (online/offline)
- Weekly meeting untuk evaluasi

**Dokumentasi:**
- Semua keputusan penting dicatat di sistem
- Foto dan video disimpan dengan baik
- Nomor referensi dicatat lengkap
- Laporan akhir diarsipkan

### 15.5 Keamanan Sistem

**Password Policy:**
- Ubah password setiap 3 bulan
- Jangan bagikan kredensial
- Logout setelah selesai
- Gunakan password manager

**Data Privacy:**
- Data korban bersifat rahasia
- Tidak boleh disebarkan tanpa izin
- NIK dan data pribadi harus dilindungi
- Blur wajah di foto yang dipublikasikan

**Backup:**
- Database backup otomatis harian
- Export data penting mingguan
- Simpan backup di cloud dan lokal
- Test restore backup secara berkala

---

## 16. TROUBLESHOOTING

### 16.1 Masalah Login

**Problem:** Tidak bisa login
- **Cek:** Email dan password benar?
- **Solusi:** Gunakan "Forgot Password" untuk reset

**Problem:** "Email not found"
- **Cek:** Email sudah terdaftar?
- **Solusi:** Hubungi superadmin untuk cek database atau registrasi ulang

**Problem:** Session timeout terus
- **Cek:** Koneksi internet stabil?
- **Solusi:** Clear browser cache, gunakan Chrome/Firefox terbaru

### 16.2 Masalah Form

**Problem:** Dropdown kosong (subsektor, desa, dll)
- **Cek:** Parent sudah dipilih? (contoh: pilih sektor dulu sebelum subsektor)
- **Solusi:** Refresh halaman, pilih parent terlebih dahulu

**Problem:** Upload foto gagal
- **Cek:** Ukuran file > 6MB?
- **Solusi:** Kompres foto, gunakan format JPG/PNG

**Problem:** Koordinat tidak valid
- **Cek:** Format sudah benar? (lat,long)
- **Solusi:** Gunakan format: -3.123456, 115.123456 (tanpa spasi setelah koma)

### 16.3 Masalah Data

**Problem:** Data tidak muncul di tabel
- **Cek:** Filter aktif?
- **Solusi:** Reset filter, cek pagination

**Problem:** Stok logistik minus
- **Cek:** Ada transaksi OUT yang berlebihan?
- **Solusi:** Cek transaction history, koreksi data jika ada kesalahan input

**Problem:** Notifikasi tidak terkirim
- **Cek:** FCM ID user sudah terdaftar?
- **Solusi:** User harus login ulang di mobile app untuk update FCM token

### 16.4 Masalah Export

**Problem:** Export PDF timeout
- **Cek:** Data terlalu banyak?
- **Solusi:** Filter data terlebih dahulu, atau export per periode

**Problem:** Foto tidak muncul di export
- **Cek:** Foto masih ada di storage?
- **Solusi:** Cek folder storage, pastikan symbolic link sudah dibuat

### 16.5 Masalah Performance

**Problem:** Dashboard lambat load
- **Cek:** Koneksi internet?
- **Solusi:** Clear browser cache, disable extension browser, gunakan mode light

**Problem:** Search lambat
- **Cek:** Database terlalu besar?
- **Solusi:** Hubungi developer untuk optimasi index database

### 16.6 Error Messages

| Error | Penyebab | Solusi |
|-------|----------|--------|
| **403 Forbidden** | Tidak punya akses | Login dengan akun admin |
| **404 Not Found** | Data sudah dihapus | Refresh halaman |
| **419 Page Expired** | Session habis | Refresh halaman, login ulang |
| **422 Validation Error** | Data tidak valid | Cek pesan error, perbaiki input |
| **500 Internal Server Error** | Bug sistem | Screenshot error, hubungi developer |

### 16.7 Hubungi Support

Jika masalah tidak terselesaikan:

**Technical Support:**
- Email: support@bpbd-tapin.go.id
- WhatsApp: 08XX-XXXX-XXXX (Admin IT)
- Jam Kerja: Senin-Jumat, 08:00-16:00 WIB

**Informasi yang Harus Disiapkan:**
- Screenshot error (jika ada)
- Langkah yang sudah dilakukan
- Browser dan versi yang digunakan
- Akun yang digunakan (email)
- Waktu terjadinya error

---

## PENUTUP

Panduan ini dibuat untuk membantu Admin dan Superadmin BPBD Kabupaten Tapin dalam mengoperasikan dashboard sistem manajemen bencana.

### Checklist Administrator Handal

✅ **Skill Wajib:**
- [ ] Paham workflow penanganan bencana
- [ ] Bisa operasikan semua fitur dashboard
- [ ] Tahu cara assign dan monitor tim
- [ ] Mahir entry dan validasi data
- [ ] Bisa export dan buat laporan
- [ ] Paham manajemen logistik
- [ ] Koordinasi efektif dengan tim lapangan

✅ **Attitude:**
- [ ] Responsif (cepat tanggap)
- [ ] Teliti dalam input data
- [ ] Proaktif follow up
- [ ] Komunikatif dengan tim
- [ ] Bertanggung jawab atas data

✅ **Knowledge:**
- [ ] Memahami jenis-jenis bencana
- [ ] Tahu SOP penanganan darurat
- [ ] Familiar dengan wilayah Kabupaten Tapin
- [ ] Update dengan regulasi BPBD dan BNPB

---

**Semoga panduan ini bermanfaat!**

Untuk pertanyaan, saran, atau laporan bug, silakan hubungi:

**BPBD Kabupaten Tapin**
📧 Email: bpbd@tapinkab.go.id
📞 Telp: (0511) XXX-XXXX
📍 Alamat: [Alamat Kantor BPBD Kabupaten Tapin]

---

**Versi Manual**: 1.0
**Terakhir Diperbarui**: November 2025
**Disusun oleh**: Tim IT BPBD Kabupaten Tapin

---

**#SiagaBencana #BPBDTapin #TangguhBencana**
