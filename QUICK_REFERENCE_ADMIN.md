# QUICK REFERENCE GUIDE - ADMIN BPBD
## Panduan Cepat Penggunaan Dashboard

---

## 🚀 AKSES CEPAT

### Login Dashboard
```
URL: https://[domain]/admin
Email: admin@bpbd.go.id
Password: [password-anda]
```

### Keyboard Shortcuts
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl + K` / `Cmd + K` | Global Search |
| `Ctrl + /` | Toggle Sidebar |
| `Esc` | Close Modal |

---

## 📊 WORKFLOW PENANGANAN BENCANA

### Alur Lengkap (5 Tahap)

```
┌─────────────────────────────────────────────────────────────┐
│ 1. LAPORAN MASUK (Status: Sent)                             │
│    ↓ Verifikasi dalam 15-60 menit                           │
│    ↓ Cek validitas, duplikasi, prioritas                    │
└─────────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────────┐
│ 2. PENUGASAN TIM (Status: OTW)                              │
│    ↓ Buat Field Assignment                                  │
│    ↓ Pilih team leader & members                            │
│    ↓ Update status laporan → OTW                            │
└─────────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────────┐
│ 3. ASESMEN LAPANGAN (Status: Process)                       │
│    ↓ Tim ke lokasi                                          │
│    ↓ Buat Identifikasi Bencana                              │
│    ↓ Data korban per KK                                     │
│    ↓ Dokumentasi foto/video                                 │
└─────────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────────┐
│ 4. PENILAIAN KERUSAKAN (Status: Accepted)                   │
│    ↓ Buat Laporan Pasca Bencana                             │
│    ↓ Klasifikasi: Sektor → Subsektor → Fasilitas           │
│    ↓ Checklist Assessment                                   │
│    ↓ Hitung nilai kerusakan & kerugian                      │
└─────────────────────────────────────────────────────────────┘
                          ↓
┌─────────────────────────────────────────────────────────────┐
│ 5. SELESAI (Status: Finish)                                 │
│    ↓ Distribusi logistik (jika perlu)                       │
│    ↓ Export laporan final                                   │
│    ↓ Arsip dan dokumentasi                                  │
└─────────────────────────────────────────────────────────────┘
```

---

## ⚡ TINDAKAN CEPAT

### 1. Menangani Laporan Baru (< 1 jam)

**Checklist:**
```
□ Login dashboard
□ Buka "Laporan Bencana"
□ Filter status: "Sent"
□ Klik laporan → Lihat detail
□ Verifikasi:
  □ Foto valid (bukan dari internet)
  □ Lokasi GPS reasonable
  □ Pelapor credible
□ Tentukan prioritas:
  □ Darurat (korban jiwa) → Segera
  □ Mendesak (ancaman) → < 2 jam
  □ Normal → < 24 jam
□ Update status atau assign tim
```

**Cepat Assign Tim:**
1. Di detail laporan → Klik "Assign Team"
2. Pilih Team Leader (dropdown)
3. Pilih Members (multi-select)
4. Isi Equipment: "1 motor, 2 HT, tenda"
5. Save → Otomatis ubah status → OTW

---

### 2. Distribusi Logistik Darurat (< 2 jam)

**Checklist:**
```
□ Buka "Transaksi Logistik" → Create
□ Pilih Type: OUT
□ Pilih referensi laporan
□ Isi data penerima:
  □ NIK
  □ Nama
  □ Alamat
  □ No. HP
  □ Upload foto KTP
□ Tambah item:
  □ Pilih barang (contoh: Beras)
  □ Jumlah (validasi stok)
  □ Sistem auto-calculate nilai
□ Upload foto serah terima
□ Save → Stok otomatis berkurang
```

---

### 3. Buat Peringatan Dini (< 30 menit)

**Checklist:**
```
□ Buka "Peringatan Dini" → Create
□ Judul: "Potensi Banjir di [Lokasi]"
□ Pilih kategori bencana
□ Deskripsi: Detail + langkah antisipasi
□ Tanggal prakiraan: [pilih dari kalender]
□ Multi-select kecamatan terdampak
□ Tambah lokasi terdampak (repeater):
  □ Klik "Add item"
  □ Ketik nama desa
  □ Ulangi untuk desa lain
□ Upload gambar/peta (opsional)
□ Save → Notifikasi otomatis terkirim
```

---

## 📋 CHECKLIST HARIAN

### Pagi (08:00 - 10:00)
```
□ Login dashboard
□ Cek laporan baru (filter: Sent)
□ Cek notifikasi & alert
□ Review assignment tim (filter: Process)
□ Prioritaskan laporan darurat
□ Koordinasi tim via WA grup
```

### Siang (10:00 - 16:00)
```
□ Monitor status penugasan
□ Follow up tim lapangan
□ Update status laporan
□ Input data identifikasi
□ Proses assessment kerusakan
□ Distribusi logistik
```

### Sore (16:00 - 17:00)
```
□ Recap laporan hari ini
□ Close assignment selesai
□ Update dashboard stats
□ Backup data penting
□ Catat follow up besok
```

---

## 🎯 PRIORITAS TANGGAP DARURAT

### Level Darurat (Immediate Response)

| Kondisi | Tindakan | Waktu |
|---------|----------|-------|
| **Ada korban jiwa** | Deploy tim + ambulans + SAR | < 15 menit |
| **Ancaman meningkat** | Evakuasi + early warning | < 30 menit |
| **Infrastruktur kritis rusak** | Koordinasi instansi terkait | < 1 jam |

### Level Mendesak (Urgent)

| Kondisi | Tindakan | Waktu |
|---------|----------|-------|
| **5-50 KK terdampak** | Assign 2-3 tim + posko | < 2 jam |
| **Jalan terputus** | Koordinasi PU + Polisi | < 2 jam |
| **Pengungsi butuh bantuan** | Distribusi logistik | < 4 jam |

### Level Normal

| Kondisi | Tindakan | Waktu |
|---------|----------|-------|
| **< 5 KK terdampak** | Assign 1 tim | < 24 jam |
| **Kerusakan ringan** | Verifikasi + dokumentasi | < 48 jam |
| **Tidak ada korban** | Assessment standar | 3-7 hari |

---

## 🔢 FORMULA PENTING

### 1. Perhitungan Nilai Kerusakan (Damage)
```
Nilai = Jumlah Komponen × (Bobot % ÷ 100) × Multiplier

Contoh:
- 10 dinding rusak
- Bobot 50% (Rusak Sedang)
- Multiplier Rp 30.000

Nilai = 10 × (50 ÷ 100) × 30.000 = Rp 150.000
```

**Kategori Bobot:**
- **Rusak Ringan (RR)**: 0-29%
- **Rusak Sedang (RS)**: 30-69%
- **Rusak Berat (RB)**: 70-100%

### 2. Perhitungan Nilai Kerugian (Loss)
```
Nilai = Quantity × Unit Price × Duration

Contoh:
- Kehilangan pendapatan
- Rp 4.000.000/bulan
- Durasi 3 bulan

Nilai = 1 × 4.000.000 × 3 = Rp 12.000.000
```

### 3. Total Penilaian
```
Total = Σ(Nilai Kerusakan) + Σ(Nilai Kerugian)

Breakdown:
- Kerusakan Fisik: Rp 50.000.000
- Kerugian Ekonomi: Rp 30.000.000
- Total: Rp 80.000.000
```

---

## 📊 FILTER & SEARCH TIPS

### Filter Laporan Bencana

**Cepat Filter by Status:**
```
Menu: Laporan Bencana
↓
Filter Icon (🔽)
↓
Status: Pilih "Sent" / "Process" / "Finish"
Apply
```

**Filter Multiple Criteria:**
```
Filter:
├─ Status: Process
├─ Kategori: Banjir
├─ Tanggal: 01/11/2025 - 30/11/2025
└─ Kecamatan: Tapin Utara

→ Klik Apply
```

### Search Global (Ctrl+K)

**Format Pencarian:**
```
Laporan Bencana: "banjir"
User: "@nama"
Identifikasi: "#ID123"
Logistik: "beras"
```

---

## 🗺️ CASCADING DROPDOWN

### Cara Kerja Dropdown Bertingkat

**Laporan Pasca Bencana:**
```
1. Pilih SEKTOR (contoh: Permukiman)
   ↓
2. Dropdown SUBSEKTOR otomatis filter
   → Pilih: Perumahan
   ↓
3. Dropdown FASILITAS otomatis filter
   → Pilih: Rumah Tinggal
   ↓
4. Dropdown INFRASTRUKTUR otomatis filter
   → Pilih: Bangunan Rumah
```

**Tips:**
- Pilih dari atas ke bawah (hierarki)
- Jika ubah parent, child akan reset
- Refresh halaman jika dropdown kosong

---

## 📤 EXPORT DATA

### Quick Export

**Dari Tabel:**
```
1. Pilih data (checkbox) - opsional
2. Klik "Export" button
3. Pilih format:
   □ Excel (.xlsx) - untuk analisis
   □ PDF (.pdf) - untuk print
   □ CSV (.csv) - untuk import
4. Download otomatis
```

**Laporan Lengkap:**
```
Detail Laporan Pasca Bencana
↓
Klik "Export Full Report"
↓
Pilih format: Excel / PDF / Word
↓
Konten include:
- Info dasar
- Klasifikasi kerusakan
- Data pemilik
- Breakdown RR/RS/RB
- Assessment details
- Foto dokumentasi
```

---

## 🔐 KEAMANAN & BACKUP

### Password Policy
```
□ Minimal 12 karakter
□ Kombinasi huruf besar + kecil + angka + simbol
□ Ubah setiap 3 bulan
□ Jangan bagikan ke siapapun
□ Gunakan password manager
```

### Data Backup
```
Harian (Otomatis):
- Database backup jam 02:00 WIB
- Simpan di server backup

Mingguan (Manual):
- Export data penting (Excel)
- Simpan di cloud (Google Drive)

Bulanan (Arsip):
- Export semua laporan selesai
- Burn ke DVD untuk arsip fisik
```

### Data Privacy
```
⚠️ PERHATIAN:
- Data korban = RAHASIA
- NIK & data pribadi = LINDUNGI
- Jangan screenshot data sensitif
- Blur wajah di foto yang dipublikasi
- Tidak boleh disebarkan tanpa izin
```

---

## 🚨 ERROR HANDLING

### Error Messages Common

| Error Code | Penyebab | Solusi Cepat |
|------------|----------|--------------|
| **403** | No access | Login sebagai admin |
| **404** | Data deleted | Refresh halaman |
| **419** | Session expired | Refresh & login ulang |
| **422** | Validation error | Cek pesan error, perbaiki input |
| **500** | Server error | Screenshot → Hubungi IT support |

### Troubleshooting Checklist

**Login Gagal:**
```
□ Email & password benar?
□ Caps Lock off?
□ Coba "Forgot Password"
□ Clear browser cache
□ Coba browser lain (Chrome/Firefox)
```

**Form Tidak Bisa Submit:**
```
□ Semua field required sudah diisi?
□ Format data sudah benar?
□ File upload tidak > max size?
□ Koordinat format benar? (lat,long)
□ Koneksi internet stabil?
```

**Data Tidak Muncul:**
```
□ Filter aktif? → Reset filter
□ Pagination? → Cek page number
□ Sort berubah? → Reset sort
□ Refresh halaman
```

---

## 📞 KONTAK DARURAT

### Koordinasi Internal

| Role | Kontak | Fungsi |
|------|--------|--------|
| **Kepala BPBD** | 08XX-XXXX-XXXX | Keputusan strategis |
| **Kasi Kedaruratan** | 08XX-XXXX-XXXX | Koordinasi tanggap darurat |
| **Admin IT** | 08XX-XXXX-XXXX | Technical support |
| **Logistik** | 08XX-XXXX-XXXX | Distribusi bantuan |

### Koordinasi Eksternal

| Instansi | Nomor | Kegunaan |
|----------|-------|----------|
| **BPBD Provinsi** | 0511-XXXXXXX | Koordinasi & bantuan |
| **BMKG** | 021-XXXXXXX | Data cuaca & gempa |
| **BNPB** | 021-XXXXXXX | Bencana skala besar |
| **PMI** | 0511-XXXXXXX | Evakuasi & medis |
| **SAR** | 115 | Search & rescue |
| **TNI/Polri** | Kodim/Polres | Keamanan & evakuasi |

---

## 💡 TIPS & TRICKS

### Productivity Hacks

**1. Gunakan Bookmark Browser:**
```
Bookmark halaman yang sering diakses:
- Dashboard
- Laporan Bencana (filter: Sent)
- Field Assignment
- Transaksi Logistik
```

**2. Keyboard Shortcuts:**
```
Ctrl + K → Global search (cari apa saja)
Ctrl + Click → Buka link di tab baru
Shift + Click → Multiple select
Tab → Next field di form
Shift + Tab → Previous field
```

**3. Browser Extensions Berguna:**
```
- LastPass → Password manager
- Google Translate → Terjemah cepat
- Screenshot tools → Dokumentasi
```

**4. Dual Monitor Setup:**
```
Monitor 1: Dashboard admin
Monitor 2: WhatsApp Web (koordinasi tim)
```

### Best Practices

**Data Entry:**
```
✅ DO:
- Verifikasi data sebelum save
- Upload foto high quality
- Isi semua field yang ada
- Cross-check dengan sumber lain

❌ DON'T:
- Copy-paste data tanpa validasi
- Upload foto blur/unclear
- Skip field penting
- Duplikasi data
```

**Koordinasi Tim:**
```
✅ DO:
- Update status real-time
- Komunikasi proaktif
- Dokumentasi semua keputusan
- Follow up konsisten

❌ DON'T:
- Lupa update status
- Komunikasi sepihak
- Keputusan lisan tanpa catat
- Assume tim sudah tahu
```

---

## 📈 KPI & METRICS

### Target Response Time

| Aktivitas | Target | Monitoring |
|-----------|--------|------------|
| **Verifikasi laporan** | < 1 jam | Dashboard: Latest Reports |
| **Assign tim darurat** | < 2 jam | Field Assignment table |
| **Tim ke lokasi** | < 4 jam | Update status: OTW → Process |
| **Distribusi logistik** | < 24 jam | Transaction log |
| **Laporan final** | < 7 hari | Export count |

### Performance Indicators

**Harian:**
```
- Jumlah laporan masuk
- Jumlah laporan ditangani (% completion)
- Response time rata-rata
- Tim assignment aktif
```

**Mingguan:**
```
- Total korban terdampak (KK/jiwa)
- Total nilai kerusakan (Rp)
- Distribusi logistik (item/quantity)
- Laporan final completed
```

**Bulanan:**
```
- Trend laporan per kategori bencana
- Wilayah paling terdampak
- Efektivitas penanganan (%)
- Stock logistik vs kebutuhan
```

---

## 🎓 TRAINING CHECKLIST

### Skill Requirement Admin Baru

**Basic (Week 1):**
```
□ Login & navigasi dashboard
□ Verifikasi laporan bencana
□ Update status laporan
□ Assign tim lapangan
□ Export data sederhana
```

**Intermediate (Week 2-3):**
```
□ Buat identifikasi bencana
□ Entry laporan pasca bencana
□ Klasifikasi kerusakan (cascading dropdown)
□ Transaksi logistik IN/OUT
□ Validasi stok
```

**Advanced (Week 4+):**
```
□ Assessment lengkap dengan formula
□ Analisis dashboard metrics
□ Export laporan komprehensif
□ Troubleshooting error
□ Koordinasi tim kompleks
```

---

## 📚 REFERENSI CEPAT

### Standar & Regulasi

- **BNPB Perka No. 5/2017**: Standar Penilaian Kerusakan & Kerugian
- **UU No. 24/2007**: Penanggulangan Bencana
- **PP No. 21/2008**: Penyelenggaraan Penanggulangan Bencana
- **Permen PUPR**: Harga Satuan Konstruksi

### Link Penting

```
Portal BNPB: https://bnpb.go.id
BMKG: https://bmkg.go.id
InaRISK: https://inarisk.bnpb.go.id
Magma Indonesia: https://magma.esdm.go.id (untuk gempa/gunung)
```

---

## ✅ RINGKASAN COMMAND

### Most Used Actions

```bash
# Login
URL: /admin → Email + Password

# Verifikasi Laporan Baru
Dashboard → Laporan Bencana → Filter: Sent → View

# Assign Tim
Detail Laporan → Assign Team → Pilih Leader/Members → Save

# Distribusi Logistik
Transaksi Logistik → Create → Type: OUT → Pilih items → Save

# Export Laporan
Detail → Export Full Report → Pilih Format → Download

# Update Status
Edit Laporan → Status: [pilih] → Save
```

---

**Quick Reference Guide v1.0**
**BPBD Kabupaten Tapin**
**Update: November 2025**

---

**Simpan dokumen ini untuk referensi cepat!**
**Print dan tempel di meja kerja Anda.**

**#SiagaBencana #BPBDTapin #QuickReference**
