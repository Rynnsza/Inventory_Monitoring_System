# MARKET REQUIREMENTS DOCUMENT (MRD)
## Produk: RynCode Inventory Monitoring System (IMS)
**Disiapkan oleh:** Senior B2B Product Manager & Market Researcher  
**Tanggal:** 30 Mei 2026

---

## 1. Executive Summary

### 1.1. Visi Produk
Visi **RynCode Inventory Monitoring System (IMS)** adalah menjadi solusi manajemen inventaris kelas menengah (*mid-market*) terdepan yang menjembatani kesenjangan antara pencatatan manual yang tidak andal (Excel/Buku) dan sistem Enterprise Resource Planning (ERP) raksasa yang terlalu mahal dan kompleks. RynCode IMS dirancang untuk menghadirkan keandalan pencatatan data stok barang masuk, keluar, retur, dan penyesuaian (*adjustment*) secara *real-time* dengan antarmuka pengguna yang sangat modern, berkinerja tinggi, dan mudah dioperasikan tanpa pelatihan teknis yang rumit.

### 1.2. Peluang Pasar
Di era pasca-pandemi, efisiensi operasional menjadi kunci kelangsungan bisnis sektor Usaha Kecil Menengah (UKM) dan instansi lokal. Lebih dari **70% UKM ritel, distributor lokal, serta manajemen aset sekolah/fasilitas sosial** masih mengandalkan sistem pencatatan manual atau semimanual berbasis *spreadsheet* (Microsoft Excel atau Google Sheets). Kelemahan sistem ini mencakup tingginya *human error*, kebocoran aset tak terdeteksi, selisih stok fisik, hingga pelaporan lambat yang menghambat pengambilan keputusan bisnis. RynCode IMS hadir untuk mendistribusikan teknologi monitoring stok canggih berbasis arsitektur **Laravel & MySQL** dengan biaya implementasi yang terjangkau, performa cepat, dan kustomisasi fleksibel.

---

## 2. Target Market & User Personas

RynCode IMS difokuskan pada dua segmen pasar utama yang menghadapi masalah serupa dalam manajemen inventaris namun memiliki karakteristik operasional yang berbeda.

### 2.1. Segmentasi Pasar (Target Market)
1. **Sektor Usaha Kecil Menengah (UKM):**
   - Toko Ritel Lokal & Minimarket Mandiri.
   - Distributor & Grosir Skala Menengah.
   - Bisnis e-Commerce lokal dengan gudang mandiri.
2. **Sektor Instansi & Fasilitas:**
   - Manajemen Aset Sekolah & Lembaga Pendidikan.
   - Manajemen Inventaris Kantor Korporat & Fasilitas Kesehatan Lokal.

---

### 2.2. User Personas

Untuk memahami pengguna secara mendalam, kami mendefinisikan dua profil persona utama yang mewakili pembeli pengambil keputusan (*Buyer Persona*) dan pengguna operasional harian (*User Persona*).

```carousel
#### 👤 BUYER PERSONA: Pak Hendra (42 Tahun)
* **Peran:** Pemilik UKM & Distributor Bahan Makanan (12 Karyawan)
* **Karakteristik:** Berorientasi pada profitabilitas, efisiensi waktu, dan kontrol operasional. Kurang memiliki keahlian teknis pemrograman IT.
* **Tujuan (Goals):**
  - Mengurangi selisih stok bulanan hingga di bawah 1%.
  - Memantau perputaran stok barang dari mana saja tanpa harus menanyakan staf gudang secara berulang kali.
  - Memiliki laporan arus aset yang rapi untuk audit keuangan internal.
* **Pain Points:**
  - Mengalami kerugian Rp5.000.000 - Rp10.000.000 setiap bulan akibat barang hilang, rusak, atau kedaluwarsa yang tidak terdeteksi sejak dini.
  - Frustrasi dengan sistem ERP besar yang menawarkan harga berlangganan mahal (Rp2.000.000+/bulan) dan fitur terlalu rumit yang tidak pernah digunakan.
<!-- slide -->
#### 👤 USER PERSONA: Rian (26 Tahun)
* **Peran:** Admin Gudang & Operator Inventaris Harian
* **Karakteristik:** Gesit, akrab dengan smartphone dan aplikasi media sosial, namun mudah lelah dengan entry data yang monoton dan rumit di Excel.
* **Tujuan (Goals):**
  - Mencatat barang masuk (*Stock In*) dan barang keluar (*Stock Out*) dengan cepat (kurang dari 10 detik per transaksi).
  - Mendapat peringatan instan jika stok barang tertentu mulai menipis sehingga bisa segera melapor ke bagian pembelian (*procurement*).
  - Mengurangi waktu pencatatan stok fisik mingguan (*stock opname*).
* **Pain Points:**
  - Lelah menginput data SKU manual di Excel yang rentan salah ketik dan sering terhapus secara tidak sengaja oleh staf lain.
  - Kesulitan mencari riwayat mutasi barang ketika pemilik menanyakan mengapa stok fisik tidak sesuai dengan catatan penjualan.
```

---

## 3. Market Problem (Pain Points)

Berdasarkan riset pasar terhadap UKM dan instansi lokal, berikut adalah lima masalah utama (*core pain points*) yang dihadapi target pasar saat ini:

1. **Selisih Stok Fisik & Catatan (Stock Discrepancy):**  
   Pencatatan manual di buku besar atau Excel menyebabkan jeda waktu (*delay*) antara transaksi aktual dan pembaharuan data. Hilangnya nota barang masuk/keluar berujung pada selisih jumlah stok yang signifikan di akhir bulan.
2. **Kebocoran Aset Tak Terdeteksi (Asset Shrinkage & Leakage):**  
   Tanpa pencatatan *real-time* yang diikat ke akun pengguna tertentu (*audit trail*), tindakan pencurian internal atau kelalaian staf yang merusak barang sulit diidentifikasi dan ditindaklanjuti.
3. **Keterlambatan Pengisian Stok (Stockout & Lost Sales):**  
   Absennya sistem notifikasi batas stok minimum (*low stock alert*) membuat bisnis terlambat melakukan pemesanan ulang (*reorder*) ke supplier. Akibatnya, barang kosong saat pelanggan ingin membeli (*lost sales*).
4. **Penumpukan Modal pada Stok Mati (Dead Stock Excess):**  
   Pemilik bisnis kesulitan mengidentifikasi barang mana yang kurang laku (*slow-moving*) karena tidak adanya analisis grafik tren mutasi. Hal ini menyebabkan penumpukan modal kerja pada stok mati yang terancam usang.
5. **Kurva Pembelajaran Aplikasi yang Curam (Over-complexity):**  
   Sebagian besar software akuntansi/inventaris komersial memiliki UI yang membingungkan bagi staf lulusan SMA/sederajat. Staf sering menolak menggunakan sistem komputerisasi baru karena terlalu sulit dioperasikan.

---

## 4. Market Opportunity & Size

### 4.1. Total Addressable Market (TAM)
TAM mencakup seluruh UKM formal di Indonesia yang terdaftar dan instansi pendidikan yang berjumlah lebih dari **64 juta unit usaha** (data Kementerian Koperasi dan UKM). Potensi pasar digitalisasi sangat masif seiring dorongan pemerintah untuk "UKM Go Digital".

### 4.2. Serviceable Addressable Market (SAM)
SAM difokuskan pada UKM ritel, distributor, agen grosir, serta sekolah swasta/yayasan di kota-kota Tier-2 dan Tier-3 yang memiliki koneksi internet stabil dan setidaknya satu unit komputer/laptop operasional. Diperkirakan terdapat sekitar **1,2 juta unit usaha** di segmen ini yang aktif mencari solusi IT lokal terjangkau.

### 4.3. Serviceable Obtainable Market (SOM)
SOM merupakan target realistis RynCode IMS dalam 3 tahun pertama pasca-peluncuran, dengan menyasar **5.000 hingga 10.000 klien aktif** melalui kemitraan lokal, agensi IT on-premise, dan pemasaran digital B2B bertarget.

---

## 5. Competitive Landscape

| Aspek | Excel / Spreadsheet Manual | Software Akuntansi Mahal (ERP/SaaS Corp) | **RynCode IMS (Laravel/MySQL)** |
| :--- | :--- | :--- | :--- |
| **Biaya** | Gratis / Sangat Rendah | Sangat Tinggi (Model Langganan Mengikat) | Terjangkau (Beli Putus atau SaaS UKM) |
| **Kemudahan Pengoperasian** | Mudah, tetapi rentan rusak/terhapus | Sangat Rumit (Butuh training bersertifikat) | **Sangat Mudah & Intuitif (Zero-Learning Curve)** |
| **Keamanan Data** | Sangat Rendah (File mudah dikopi/dihapus) | Tinggi (Cloud Corp) | **Tinggi (Enkripsi database lokal / hosting aman)** |
| **Riwayat Mutasi (Audit Trail)** | Tidak Ada (Hanya angka total) | Lengkap, tetapi navigasinya membingungkan | **Lengkap, Erat ke Operator & Mudah Diakses** |
| **Fleksibilitas Kustomisasi** | Fleksibel, tapi merusak rumus makro | Sangat Kaku (Butuh biaya kustomisasi tinggi) | **Sangat Fleksibel (Arsitektur Open-Source Laravel)** |

### Celah Pasar yang Diisi RynCode IMS:
RynCode IMS mengambil posisi di "Golden Mean" (Titik Tengah Terbaik). Sistem ini memberikan kestabilan database relasional (MySQL) dan proteksi multi-user yang tidak dimiliki Excel, namun dengan kesederhanaan alur kerja dan harga yang jauh di bawah sistem ERP korporat yang kaku.

---

## 6. Unique Value Proposition (UVP)

RynCode IMS menawarkan proposisi nilai yang unik dan berdaya saing tinggi:

> **"Sistem pemantauan stok modern yang seindah aplikasi kelas dunia, secepat kalkulator fisik, dan seaman brankas bank—tanpa biaya bulanan yang mencekik bisnis Anda."**

* **Keindahan Desain Premium (Aesthetic-First UX):** Mengusung antarmuka *Sleek Dark Mode* modern dengan sentuhan efek glassmorphism, visualisasi data interaktif, dan layout responsif yang membuat staf gudang bangga dan betah menggunakannya setiap hari.
* **Performa Kecepatan Tinggi:** Dibangun di atas Laravel 11 teroptimasi dan kompilasi Vite, menghasilkan respon navigasi instan kurang dari 0.5 detik pada setiap klik transaksi.
* **Penyesuaian Stok Sekali-Klik (One-Click Adjustment):** Fitur *quick-adjust* langsung di tabel daftar produk mengeliminasi alur yang bertele-tele, memungkinkan admin gudang mencatat mutasi masuk/keluar secara *real-time* dalam waktu di bawah 5 detik.
* **Biaya Fleksibel & Bebas Kunci Vendor (No Vendor Lock-In):** Menawarkan opsi pembelian lisensi satu kali (beli putus on-premise) untuk instansi/sekolah yang tidak menyukai model langganan bulanan.

---

## 7. High-Level Market Requirements

Untuk memenangkan pasar B2B ini, produk wajib mengintegrasikan fitur-fitur penting berikut secara berkelanjutan:

```mermaid
mindmap
  root((RynCode IMS))
    Autentikasi & Keamanan
      Akses Multi-User
      Log Operator Penyesuaian
      Middleware Keamanan Sesi
    Visual Dashboard
      Metrik Ringkasan Aset
      Grafik Tren Mutasi 7 Hari
      Indikator Donut Kategori
    Manajemen Stok Terpusat
      Auto SKU & Upload Foto
      Filter Status Dinamis
      Batas Minimal & Alert Stok
    Alur Mutasi Efisien
      Modul Quick Adjust Stok In/Out
      Reason-tagged Transaction
      Log Mutasi Audit Trail
```

### 7.1. Kelompok Kebutuhan Fungsional Utama:
1. **Sistem Keamanan Operator:**  
   Setiap transaksi mutasi stok masuk dan keluar harus mencatat data `user_id` (siapa staf yang melakukan transaksi) beserta tanggal, waktu, dan alasan tertulis guna keperluan audit internal jika terjadi selisih di kemudian hari.
2. **Dashboard Pemantauan Visual:**  
   Menyajikan grafik interaktif *real-time* menggunakan library Chart.js untuk menampilkan tren kenaikan/penurunan mutasi stok harian serta persentase sebaran kategori barang.
3. **Sistem Peringatan Dini (Early Warning System):**  
   Adanya badge indikator otomatis: **In Stock** (Hijau), **Low Stock** (Kuning) saat stok <= batas minimum, dan **Out of Stock** (Merah) saat stok habis, lengkap dengan akumulasi jumlah *low stock* di bagian atas dashboard sebagai pengingat utama pemilik.
4. **Manajemen Hubungan Entitas (Relational Data):**  
   Pengelompokan produk secara rapi yang terikat kuat ke entitas Kategori (Category) dan Kontak Pemasok (Supplier) untuk mempermudah pelacakan asal-usul barang saat melakukan restock pembelian.

---

## 8. Go-to-Market (GTM) Strategy & Pricing Model

### 8.1. Strategi Pemasaran & Distribusi (GTM)
Untuk penetrasi pasar yang efektif, kami merekomendasikan tiga pilar saluran distribusi:
1. **Saluran Agensi & Software House Lokal (Channel Partnership):**  
   Bekerja sama dengan konsultan IT lokal dan kontraktor sistem POS gudang ritel untuk menyertakan RynCode IMS sebagai modul pelengkap mereka.
2. **Pendekatan On-Premise untuk Sekolah & Instansi (B2B Direct Selling):**  
   Melakukan pendekatan langsung ke yayasan sekolah, pesantren, dan kantor korporat lokal dengan menawarkan solusi *hosting mandiri* di jaringan intranet mereka untuk menjamin privasi data 100%.
3. **Pemasaran Konten & Studi Kasus (Content Marketing):**  
   Membuat video demonstrasi kegagalan pencatatan manual vs kemudahan RynCode IMS di platform profesional seperti LinkedIn dan TikTok Bisnis, berfokus pada visualisasi UI-nya yang menawan.

### 8.2. Model Bisnis & Skema Harga (Pricing Model)

Kami menyusun tiga opsi paket harga yang fleksibel untuk merangkul seluruh spektrum pelanggan potensial:

* **Paket LISENSI BELI PUTUS (On-Premise) - IDR 4.900.000 (Sekali Bayar):**  
  *Cocok untuk Sekolah, Yayasan, dan Kantor Swasta.*  
  Satu kali bayar untuk pemasangan di server lokal/hosting mandiri milik klien. Garansi perbaikan bug gratis selama 1 tahun pertama dan pembaruan sistem berkala. Tanpa biaya bulanan tambahan.
* **Paket LANGGANAN SAAS (Cloud Hosting) - IDR 199.000 / Bulan:**  
  *Cocok untuk Toko Ritel Baru, UKM Rintisan, & e-Commerce.*  
  Aplikasi di-host secara aman di cloud RynCode. Termasuk backup data otomatis harian, dukungan teknis 24/7 via WhatsApp, dan performa server berkecepatan tinggi terkelola.
* **Paket CUSTOM ENTERPRISE - Mulai dari IDR 12.000.000:**  
  *Cocok untuk Distributor Besar.*  
  Pengembangan fitur tambahan secara kustom (misal: integrasi mesin barcode scanner fisik, integrasi API sistem POS kasir, atau pelaporan multi-cabang gudang).

---

## 9. Kesimpulan & Langkah Strategis Selanjutnya
RynCode Inventory Monitoring System memiliki keunggulan kompetitif yang kuat di pasar UKM Indonesia berkat keseimbangan antara **keindahan estetika modern, kemudahan penggunaan ekstrim, keandalan sistem berbasis Laravel/MySQL, dan struktur biaya yang fleksibel**. 

Dokumen ini menjadi acuan utama bagi tim pengembang (*Developer*) untuk memastikan bahwa setiap fitur teknis yang dibangun secara konsisten menjawab kebutuhan riil dan *pain points* pelaku bisnis di pasar lapangan.