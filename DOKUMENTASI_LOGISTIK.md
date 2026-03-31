# Dokumentasi Sistem Manajemen Logistik BPBD

## Daftar Isi

1. [Pengenalan](#pengenalan)
2. [Barang Logistik (Logistics Items)](#barang-logistik)
3. [Transaksi Logistik (Logistic Transactions)](#transaksi-logistik)
4. [Alur Kerja Sistem](#alur-kerja-sistem)
5. [Logika Bisnis](#logika-bisnis)
6. [Fitur Keamanan](#fitur-keamanan)

---

## Pengenalan

Sistem Manajemen Logistik BPBD dirancang untuk mengelola inventori barang-barang yang digunakan dalam respons dan pemulihan bencana. Sistem ini terdiri dari dua komponen utama:

1. **Barang Logistik**: Master data untuk semua item yang tersedia
2. **Transaksi Logistik**: Pencatatan semua pergerakan stok (masuk/keluar)

---

## Barang Logistik

### Tujuan

Barang Logistik adalah master data yang menyimpan informasi tentang semua item yang digunakan dalam operasi tanggap bencana dan pemulihan.

### Fungsi Utama

-   Menyimpan informasi detail tentang setiap barang logistik
-   Mengelola stok saat ini (current stock)
-   Memantau tanggal kadaluarsa
-   Memberikan peringatan stok rendah
-   Memberikan peringatan barang yang akan atau sudah kadaluarsa

### Struktur Data

| Field           | Tipe    | Deskripsi                                                                       |
| --------------- | ------- | ------------------------------------------------------------------------------- |
| `name`          | String  | Nama barang (contoh: Air Mineral, Mie Instan, Selimut)                          |
| `category`      | Enum    | Kategori barang: `makanan`, `minuman`, `obat-obatan`, `perlengkapan`, `lainnya` |
| `unit`          | String  | Satuan barang (contoh: liter, karton, buah, dus)                                |
| `current_stock` | Integer | Jumlah stok saat ini (otomatis diupdate dari transaksi)                         |
| `min_stock`     | Integer | Batas minimum stok untuk peringatan                                             |
| `unit_price`    | Decimal | Harga per unit (opsional, untuk estimasi nilai)                                 |
| `expired_date`  | Date    | Tanggal kadaluarsa (opsional, untuk barang yang mudah rusak)                    |
| `description`   | Text    | Deskripsi tambahan tentang barang                                               |
| `images`        | JSON    | Array path gambar barang                                                        |

### Contoh Data

```json
{
    "name": "Air Mineral Kemasan 600ml",
    "category": "minuman",
    "unit": "dus (24 botol)",
    "current_stock": 150,
    "min_stock": 50,
    "unit_price": 50000,
    "expired_date": "2025-12-31",
    "description": "Air mineral untuk korban bencana"
}
```

### Fitur Peringatan

#### 1. Peringatan Stok Rendah

-   **Kondisi**: `current_stock <= min_stock`
-   **Badge**: Merah dengan ikon peringatan
-   **Tujuan**: Memberitahu admin untuk melakukan pengadaan ulang

#### 2. Peringatan Akan Kadaluarsa (30 Hari)

-   **Kondisi**: `expired_date` antara hari ini dan 30 hari ke depan
-   **Badge**: Kuning/Warning
-   **Tujuan**: Barang harus segera didistribusikan sebelum kadaluarsa

#### 3. Peringatan Sudah Kadaluarsa

-   **Kondisi**: `expired_date < hari ini`
-   **Badge**: Merah dengan tanda silang
-   **Tujuan**: Barang tidak boleh digunakan dan harus dibuang

---

## Transaksi Logistik

### Tujuan

Transaksi Logistik mencatat semua pergerakan stok barang, baik yang masuk (IN) maupun keluar (OUT), dengan tujuan:

-   Menciptakan jejak audit lengkap (audit trail)
-   Memastikan akurasi stok
-   Mendokumentasikan penggunaan barang dengan bukti
-   Mengintegrasikan dengan sistem pelaporan bencana

### Jenis Transaksi

#### 1. Stock IN (Masuk)

Transaksi yang **menambah** stok barang:

-   Pembelian/pengadaan baru
-   Donasi dari pihak eksternal
-   Transfer dari gudang lain
-   Pengembalian barang

**Dampak**: `current_stock` bertambah

#### 2. Stock OUT (Keluar)

Transaksi yang **mengurangi** stok barang:

-   Distribusi ke korban bencana
-   Penggunaan dalam operasi darurat
-   Transfer ke lokasi lain
-   Pembuangan barang kadaluarsa

**Dampak**: `current_stock` berkurang

### Struktur Data

| Field               | Tipe        | Deskripsi                                                              |
| ------------------- | ----------- | ---------------------------------------------------------------------- |
| `logistics_item_id` | Foreign Key | ID barang yang ditransaksikan                                          |
| `type`              | Enum        | Jenis transaksi: `in` atau `out`                                       |
| `quantity`          | Integer     | Jumlah barang yang ditransaksikan                                      |
| `unit_price`        | Decimal     | Harga per unit saat transaksi                                          |
| `total_price`       | Decimal     | Total harga (quantity × unit_price)                                    |
| `reference_type`    | String      | Jenis referensi: `post_disaster_report`, `disaster_report`, `donation` |
| `reference_id`      | Integer     | ID dari referensi terkait                                              |
| `note`              | Text        | Catatan transaksi                                                      |
| `proof_images`      | JSON        | Array path gambar bukti transaksi                                      |
| `created_by`        | Foreign Key | User yang membuat transaksi                                            |
| `created_at`        | Timestamp   | Waktu transaksi dibuat                                                 |

### Penjelasan Field Informasi Referensi

Bagian **Informasi Referensi** dalam transaksi logistik berfungsi untuk **menghubungkan transaksi dengan sistem lain** di aplikasi BPBD, sehingga setiap penggunaan atau penerimaan barang dapat dilacak dengan lengkap.

#### 1. reference_type (Jenis Referensi)

**Tujuan**: Menentukan sistem/modul mana yang terkait dengan transaksi ini.

**Pilihan yang tersedia**:

-   **`post_disaster_report`** (Laporan Pasca Bencana)

    -   Digunakan ketika logistik didistribusikan sebagai bagian dari bantuan pasca bencana
    -   Contoh: distribusi air mineral, selimut, makanan untuk korban setelah bencana terjadi
    -   Biasanya untuk transaksi OUT

-   **`disaster_report`** (Laporan Bencana)

    -   Digunakan ketika logistik terkait dengan laporan bencana yang sedang berjalan/tanggap darurat
    -   Contoh: pengiriman logistik saat tim evakuasi masih bekerja di lokasi bencana
    -   Biasanya untuk transaksi OUT

-   **`donation`** (Donasi)
    -   Digunakan ketika barang masuk (stock IN) berasal dari donasi pihak ketiga
    -   Contoh: PT ABC mendonasikan 100 dus air mineral
    -   Selalu untuk transaksi IN

**Catatan**: Field ini **OPSIONAL** - tidak wajib diisi jika transaksi bersifat umum (misalnya pembelian rutin tanpa kaitannya dengan bencana tertentu).

#### 2. reference_id (ID Referensi)

**Tujuan**: Menyimpan ID spesifik dari record di sistem yang direferensikan.

**Contoh penggunaan**:

-   Jika `reference_type` = `post_disaster_report` dan `reference_id` = `45`, artinya transaksi ini terkait dengan **Laporan Pasca Bencana dengan ID 45**
-   Jika `reference_type` = `donation` dan `reference_id` = `12`, artinya barang ini berasal dari **Donasi dengan ID 12**
-   Jika `reference_type` = `disaster_report` dan `reference_id` = `8`, artinya logistik ini digunakan untuk **Laporan Bencana dengan ID 8**

**Catatan**: Field ini juga **OPSIONAL** - biasanya diisi bersamaan dengan `reference_type` untuk membuat link yang lengkap.

#### 3. note (Catatan Transaksi)

**Tujuan**: Field text bebas untuk mencatat informasi tambahan tentang transaksi.

**Contoh isi**:

-   "Distribusi untuk 100 KK di Desa Sukamaju, Kecamatan Cipanas"
-   "Donasi dari PT Sumber Rezeki untuk korban banjir"
-   "Pengadaan rutin untuk stok gudang utama"
-   "Barang rusak saat transportasi, dikurangi 5 unit dari total"

**Maksimal karakter**: 65,535 karakter (sangat panjang, cukup untuk catatan detail)

**Catatan**: Field ini **OPSIONAL** tapi **sangat direkomendasikan** untuk keperluan audit dan dokumentasi.

#### 4. proof_images (Gambar Bukti)

**Tujuan**: Upload foto/gambar sebagai bukti fisik transaksi untuk transparansi dan akuntabilitas.

**Karakteristik**:

-   Multiple upload: Bisa upload lebih dari 1 gambar
-   Format: Hanya file gambar (jpg, png, dll)
-   Maksimal ukuran: 5 MB per gambar
-   Lokasi penyimpanan: `storage/app/public/logistics/transactions/`

**Contoh gambar yang diupload**:

**Untuk Stock IN**:

-   Foto nota pembelian
-   Surat jalan dari supplier
-   Foto barang yang diterima
-   Surat donasi resmi

**Untuk Stock OUT**:

-   Foto saat distribusi
-   Tanda terima dari penerima
-   Foto barang yang dikirim
-   Berita acara serah terima

**Catatan**: Field ini **OPSIONAL** tapi **sangat penting** untuk audit trail dan verifikasi.

#### Mengapa Informasi Referensi Penting?

1. **Traceability (Penelusuran)**

    - Melacak barang digunakan untuk bencana apa
    - Melacak distribusi untuk laporan pasca bencana yang mana
    - Melacak donasi dari siapa

2. **Audit Trail (Jejak Audit)**

    - Bukti tertulis (note)
    - Bukti visual (proof_images)
    - Link ke sistem lain (reference_type + reference_id)

3. **Integrasi Sistem**

    - Menghubungkan sistem logistik dengan sistem pelaporan bencana
    - Menghubungkan dengan sistem pelaporan pasca bencana
    - Menghubungkan dengan sistem donasi

4. **Akuntabilitas**
    - Membuktikan kemana barang didistribusikan
    - Membuktikan dari mana barang diterima
    - Bukti fisik transaksi tersebut

### Contoh Transaksi

#### Stock IN (Donasi)

```json
{
    "logistics_item_id": 5,
    "type": "in",
    "quantity": 100,
    "unit_price": 50000,
    "total_price": 5000000,
    "reference_type": "donation",
    "reference_id": 12,
    "note": "Donasi air mineral dari PT XYZ untuk korban banjir",
    "proof_images": ["proof1.jpg", "proof2.jpg"]
}
```

**Penjelasan**:

-   `reference_type: "donation"` → Transaksi ini adalah donasi
-   `reference_id: 12` → Terhubung dengan data donasi ID 12
-   `note` → Catatan detail tentang donasi
-   `proof_images` → Bukti foto nota dan surat donasi

#### Stock OUT (Distribusi)

```json
{
    "logistics_item_id": 5,
    "type": "out",
    "quantity": 50,
    "unit_price": 50000,
    "total_price": 2500000,
    "reference_type": "post_disaster_report",
    "reference_id": 45,
    "note": "Distribusi untuk korban banjir di Desa ABC",
    "proof_images": ["delivery1.jpg", "receipt.jpg"]
}
```

**Penjelasan**:

-   `reference_type: "post_disaster_report"` → Transaksi ini terkait laporan pasca bencana
-   `reference_id: 45` → Terhubung dengan Laporan Pasca Bencana ID 45
-   `note` → Catatan detail distribusi
-   `proof_images` → Bukti foto distribusi dan tanda terima

#### Stock IN Pembelian Rutin (Tanpa Referensi)

```json
{
    "logistics_item_id": 3,
    "type": "in",
    "quantity": 500,
    "unit_price": 3000,
    "total_price": 1500000,
    "reference_type": null,
    "reference_id": null,
    "note": "Pembelian rutin 500 bungkus mie instan untuk stok gudang",
    "proof_images": ["nota-pembelian.jpg", "faktur.pdf"]
}
```

**Penjelasan**:

-   `reference_type` dan `reference_id` → Tidak diisi karena transaksi rutin tidak terkait bencana spesifik
-   `note` → Tetap ada untuk dokumentasi
-   `proof_images` → Tetap ada untuk bukti pembelian

---

## Alur Kerja Sistem

### 1. Alur Stock IN (Barang Masuk)

```
┌─────────────────┐
│  Admin membuat  │
│  transaksi IN   │
└────────┬────────┘
         │
         ▼
┌─────────────────────────┐
│  Pilih barang logistik  │
│  Input jumlah & harga   │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│  Upload bukti transaksi │
│  (foto, nota, dll)      │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│  SISTEM VALIDASI:       │
│  - Jumlah > 0           │
│  - Data lengkap         │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│  DATABASE TRANSACTION   │
│  1. Lock row barang     │
│  2. +quantity ke stock  │
│  3. Simpan transaksi    │
│  4. Commit              │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│  Stok berhasil          │
│  ditambahkan            │
└─────────────────────────┘
```

### 2. Alur Stock OUT (Barang Keluar)

```
┌─────────────────┐
│  Admin membuat  │
│  transaksi OUT  │
└────────┬────────┘
         │
         ▼
┌─────────────────────────┐
│  Pilih barang logistik  │
│  Tampilkan stok saat ini│
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│  Input jumlah keluar    │
│  Link ke laporan (opt)  │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│  Upload bukti distribusi│
│  (foto, tanda terima)   │
└────────┬────────────────┘
         │
         ▼
┌──────────────────────────┐
│  SISTEM VALIDASI:        │
│  - Jumlah > 0            │
│  - Stok mencukupi        │
│  - Barang tidak expired  │
└────────┬─────────────────┘
         │
         ▼
┌─────────────────────────┐
│  DATABASE TRANSACTION   │
│  1. Lock row barang     │
│  2. -quantity dari stock│
│  3. Simpan transaksi    │
│  4. Commit              │
└────────┬────────────────┘
         │
         ▼
┌─────────────────────────┐
│  Stok berhasil          │
│  dikurangi              │
└─────────────────────────┘
```

### 3. Integrasi dengan Sistem Lain

```
┌──────────────────────┐
│  Laporan Bencana     │
│  (Disaster Report)   │
└──────────┬───────────┘
           │
           │ distribusi logistik
           │
           ▼
┌──────────────────────┐      ┌─────────────────┐
│  Transaksi OUT       │◄─────│  Barang         │
│  reference_type:     │      │  Logistik       │
│  'disaster_report'   │      └─────────────────┘
└──────────┬───────────┘
           │
           │ kurangi stok
           │
           ▼
┌──────────────────────┐
│  Update current_stock│
└──────────────────────┘
```

---

## Logika Bisnis

### 1. Validasi Transaksi

#### A. Validasi Stock OUT

```php
// Cek stok mencukupi
if ($transaction->quantity > $logisticsItem->current_stock) {
    throw new Exception("Stok tidak mencukupi");
}

// Cek barang tidak kadaluarsa
if ($logisticsItem->expired_date &&
    Carbon::parse($logisticsItem->expired_date)->isPast()) {
    throw new Exception("Barang sudah kadaluarsa");
}

// Cek quantity valid
if ($transaction->quantity <= 0) {
    throw new Exception("Jumlah harus lebih dari 0");
}
```

#### B. Validasi Stock IN

```php
// Cek quantity valid
if ($transaction->quantity <= 0) {
    throw new Exception("Jumlah harus lebih dari 0");
}

// Validasi data lengkap
if (!$transaction->logistics_item_id || !$transaction->type) {
    throw new Exception("Data tidak lengkap");
}
```

### 2. Update Stok dengan Database Transaction

```php
DB::transaction(function () use ($transaction, $logisticsItem) {
    // Lock row untuk mencegah race condition
    $item = LogisticsItem::lockForUpdate()->find($logisticsItem->id);

    // Update stok berdasarkan tipe transaksi
    if ($transaction->type === 'in') {
        $item->current_stock += $transaction->quantity;
    } else {
        $item->current_stock -= $transaction->quantity;
    }

    $item->save();

    // Simpan transaksi
    $transaction->save();
});
```

**Penjelasan**:

-   `DB::transaction()`: Memastikan atomicity (semua berhasil atau semua gagal)
-   `lockForUpdate()`: Mengunci row agar tidak ada transaksi lain yang mengubah stok secara bersamaan
-   Race condition prevention: Mencegah 2 admin melakukan transaksi bersamaan yang bisa menyebabkan stok tidak akurat

### 3. Kalkulasi Harga Otomatis

Di form Filament, terdapat reaktivitas untuk menghitung total harga:

```php
Forms\Components\TextInput::make('quantity')
    ->reactive()
    ->afterStateUpdated(function ($state, callable $get, callable $set) {
        $unitPrice = $get('unit_price');
        if ($state && $unitPrice) {
            $set('total_price', $state * $unitPrice);
        }
    }),

Forms\Components\TextInput::make('unit_price')
    ->reactive()
    ->afterStateUpdated(function ($state, callable $get, callable $set) {
        $quantity = $get('quantity');
        if ($state && $quantity) {
            $set('total_price', $state * $quantity);
        }
    }),
```

**Logika**: Ketika `quantity` atau `unit_price` berubah, `total_price` otomatis dikalkulasi.

### 4. Tampilan Stok Real-Time

```php
Forms\Components\Placeholder::make('current_stock_display')
    ->label('Current Stock')
    ->content(fn ($get) => $get('current_stock_display') ?? 'Select an item first'),
```

Ketika admin memilih barang, stok saat ini langsung ditampilkan untuk membantu pengambilan keputusan.

### 5. Sistem Peringatan (Alert System)

#### Badge Stok Rendah

```php
Tables\Columns\TextColumn::make('stock_status')
    ->badge()
    ->getStateUsing(function ($record) {
        if ($record->current_stock <= $record->min_stock) {
            return 'Stok Rendah';
        }
        return 'Stok Cukup';
    })
    ->colors([
        'danger' => 'Stok Rendah',
        'success' => 'Stok Cukup',
    ]);
```

#### Badge Expired

```php
Tables\Columns\TextColumn::make('expiry_status')
    ->badge()
    ->getStateUsing(function ($record) {
        if (!$record->expired_date) return 'Tidak ada';

        $expiredDate = Carbon::parse($record->expired_date);
        if ($expiredDate->isPast()) {
            return 'Kadaluarsa';
        }
        if ($expiredDate->diffInDays(now()) <= 30) {
            return 'Akan Kadaluarsa';
        }
        return 'Aman';
    })
    ->colors([
        'danger' => 'Kadaluarsa',
        'warning' => 'Akan Kadaluarsa',
        'success' => 'Aman',
        'gray' => 'Tidak ada',
    ]);
```

---

## Fitur Keamanan

### 1. Immutability (Tidak Dapat Dihapus)

Transaksi logistik **TIDAK DAPAT DIHAPUS** untuk menjaga integritas audit trail:

```php
public static function canDelete($record): bool
{
    // Prevent deletion to maintain stock history integrity
    return false;
}
```

**Alasan**:

-   Menjaga jejak audit lengkap
-   Mencegah manipulasi data stok
-   Memenuhi requirement akuntabilitas

Jika ada kesalahan, admin harus membuat transaksi koreksi (reversal).

### 2. Row Locking

Menggunakan `lockForUpdate()` untuk mencegah race condition:

```php
$item = LogisticsItem::lockForUpdate()->find($id);
```

**Skenario yang Dicegah**:

-   Admin A mengecek stok: 100 unit
-   Admin B mengecek stok: 100 unit
-   Admin A OUT 50 → stok jadi 50
-   Admin B OUT 60 → tanpa lock, stok bisa jadi -10 (INVALID)

Dengan lock, Admin B harus menunggu Admin A selesai.

### 3. Database Transaction

Semua operasi update stok dibungkus dalam DB transaction:

```php
DB::transaction(function () {
    // Update stock
    // Save transaction
});
```

Jika salah satu operasi gagal, semua akan di-rollback.

### 4. Permission & Authorization

Sistem menggunakan Filament Shield untuk role-based access:

-   **Super Admin**: Full access
-   **Admin Logistik**: Create, read, view transactions (no delete)
-   **Viewer**: Read only

### 5. Dokumentasi Bukti

Setiap transaksi dapat dilengkapi dengan bukti gambar:

-   Nota pembelian (untuk IN)
-   Foto tanda terima (untuk OUT)
-   Dokumentasi distribusi

File disimpan di `storage/app/public/logistics/transactions/`

---

## Use Case & Contoh Penggunaan

### Use Case 1: Donasi Masuk

**Skenario**: PT ABC mendonasikan 200 dus air mineral untuk korban bencana

**Langkah**:

1. Admin masuk ke menu **Transaksi Logistik**
2. Klik **Create Transaction**
3. Pilih **Logistics Item**: Air Mineral 600ml
4. Tampil **Current Stock**: 150 dus
5. Pilih **Type**: Stock IN
6. Input **Quantity**: 200
7. Input **Unit Price**: 50000
8. **Total Price** otomatis: 10.000.000
9. Pilih **Reference Type**: Donation
10. Input **Reference ID**: (ID donasi)
11. Input **Note**: "Donasi dari PT ABC untuk korban banjir"
12. Upload **Proof Images**: Foto nota, surat donasi
13. Submit

**Hasil**:

-   Stok Air Mineral bertambah dari 150 → 350 dus
-   Transaksi tercatat dengan bukti lengkap
-   Total nilai inventori bertambah Rp 10.000.000

### Use Case 2: Distribusi ke Korban

**Skenario**: Mendistribusikan 100 dus air mineral untuk korban banjir di Desa XYZ

**Langkah**:

1. Admin masuk ke **Transaksi Logistik**
2. Klik **Create Transaction**
3. Pilih **Logistics Item**: Air Mineral 600ml
4. Tampil **Current Stock**: 350 dus
5. Pilih **Type**: Stock OUT
6. Input **Quantity**: 100
7. Pilih **Reference Type**: Post Disaster Report
8. Pilih **Reference ID**: (ID laporan pasca bencana)
9. Input **Note**: "Distribusi untuk 100 KK di Desa XYZ"
10. Upload **Proof Images**: Foto distribusi, tanda terima
11. Submit

**Hasil**:

-   Stok Air Mineral berkurang dari 350 → 250 dus
-   Transaksi tercatat dengan link ke laporan bencana
-   Dokumentasi distribusi tersimpan

### Use Case 3: Peringatan Stok Rendah

**Skenario**: Stok selimut mencapai batas minimum

**Sistem Otomatis**:

1. Current stock selimut: 30 buah
2. Min stock: 50 buah
3. Badge **merah** muncul di tabel dengan text "Stok Rendah"
4. Admin melihat peringatan
5. Admin melakukan pengadaan ulang atau menghubungi supplier

### Use Case 4: Barang Akan Kadaluarsa

**Skenario**: Obat-obatan akan kadaluarsa dalam 20 hari

**Sistem Otomatis**:

1. Expired date obat: 2025-10-31
2. Hari ini: 2025-10-11
3. Selisih: 20 hari (< 30 hari)
4. Badge **kuning** "Akan Kadaluarsa" muncul
5. Admin segera mendistribusikan obat tersebut
6. Atau membuat transaksi OUT untuk pembuangan jika tidak terpakai

---

## Keuntungan Sistem

### 1. Transparansi & Akuntabilitas

-   Setiap pergerakan stok tercatat dengan lengkap
-   Bukti transaksi terdokumentasi
-   Jejak audit tidak dapat diubah atau dihapus

### 2. Akurasi Stok Real-Time

-   Update otomatis setiap transaksi
-   Mencegah stok negatif
-   Mencegah race condition dengan database locking

### 3. Pencegahan Kerugian

-   Peringatan stok rendah → mencegah kehabisan
-   Peringatan expired → mencegah pemborosan
-   Validasi stok mencukupi → mencegah over-distribution

### 4. Integrasi Sistem

-   Terhubung dengan laporan bencana
-   Terhubung dengan sistem donasi
-   Data terpusat dan konsisten

### 5. Pelaporan & Analisis

-   Histori lengkap pergerakan barang
-   Tracking nilai inventori
-   Analisis penggunaan per jenis bencana
-   Analisis efisiensi distribusi

---

## Troubleshooting

### Problem 1: Stok Tidak Sesuai

**Gejala**: Current stock tidak match dengan perhitungan manual

**Solusi**:

1. Cek semua transaksi di tabel `logistic_transactions`
2. Hitung manual: `SUM(IN) - SUM(OUT)`
3. Jika tidak match, kemungkinan ada bug di kode update stok
4. Periksa log database transaction
5. Buat transaksi koreksi (adjustment) jika diperlukan

### Problem 2: Race Condition Tetap Terjadi

**Gejala**: 2 transaksi bersamaan menyebabkan stok incorrect

**Solusi**:

1. Pastikan `lockForUpdate()` digunakan
2. Pastikan semua dalam `DB::transaction()`
3. Periksa isolation level database (should be READ COMMITTED)
4. Test dengan concurrent requests

### Problem 3: Tidak Bisa Submit Transaksi OUT

**Gejala**: Error "Stok tidak mencukupi" padahal stok ada

**Kemungkinan Penyebab**:

1. Barang sudah kadaluarsa → ganti dengan barang yang belum expired
2. Ada transaksi lain yang sedang berjalan → tunggu sebentar, retry
3. Current stock tidak terupdate → refresh halaman

---

## API Endpoints (Untuk Referensi)

Berikut endpoint yang dapat digunakan untuk integrasi:

### Logistics Items

```
GET    /api/logistics-items              # List semua barang
GET    /api/logistics-items/{id}         # Detail barang
POST   /api/logistics-items              # Create barang (admin only)
PUT    /api/logistics-items/{id}         # Update barang (admin only)
DELETE /api/logistics-items/{id}         # Delete barang (admin only)

GET    /api/logistics-items/low-stock    # List barang stok rendah
GET    /api/logistics-items/expiring     # List barang akan expired
GET    /api/logistics-items/expired      # List barang sudah expired
```

### Logistic Transactions

```
GET    /api/logistic-transactions        # List semua transaksi
GET    /api/logistic-transactions/{id}   # Detail transaksi
POST   /api/logistic-transactions        # Create transaksi
GET    /api/logistic-transactions/item/{itemId}  # Transaksi per barang

# Filter by type
GET    /api/logistic-transactions?type=in
GET    /api/logistic-transactions?type=out

# Filter by date
GET    /api/logistic-transactions?start_date=2025-01-01&end_date=2025-12-31
```

### Stock Calculation

```
GET    /api/logistics-items/{id}/stock-history    # Histori stok per barang
GET    /api/logistics-items/{id}/stock-summary    # Ringkasan IN/OUT/Current
```

---

## Kesimpulan

Sistem Manajemen Logistik BPBD dirancang untuk:

✅ **Akurat**: Stok real-time dengan validasi ketat
✅ **Aman**: Database locking, transaction, immutable audit trail
✅ **Terintegrasi**: Terhubung dengan sistem bencana dan donasi
✅ **Informatif**: Peringatan stok rendah dan expired
✅ **Akuntabel**: Jejak lengkap dengan bukti dokumentasi
✅ **Efisien**: Otomasi kalkulasi dan update stok

Sistem ini memastikan bahwa bantuan logistik untuk korban bencana dapat dikelola dengan baik, tepat waktu, dan terdokumentasi dengan lengkap.

---

**Dibuat**: 11 Oktober 2025
**Untuk**: BPBD Disaster Report System
**Tech Stack**: Laravel 11, Filament v3, MySQL
