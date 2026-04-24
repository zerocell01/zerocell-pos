<div align="center">
  <h1 align="center">📱 ZeroCell POS</h1>
  <p align="center">
    <strong>A Modern Point of Sale & Cash Management System for Cellular Retailers</strong>
  </p>
</div>

<hr />

## 🌟 Tentang Proyek Ini

**ZeroCell POS** adalah aplikasi manajemen *Point of Sale* (POS) dan pembukuan kasir yang dirancang secara khusus untuk toko konter HP dan pulsa. Berbeda dengan aplikasi POS biasa, ZeroCell fokus pada pelacakan **uang tunai fisik** (pecahan laci) dan memisahkan uang digital (ATM, Pulsa, Paket Data) secara terperinci untuk mencegah kebocoran dana.

Dibangun menggunakan **Laravel**, sistem ini memiliki antarmuka (UI) premium dengan gaya *glassmorphism* modern dan mode gelap (Dark Mode) untuk kenyamanan penggunaan berjam-jam oleh kasir maupun pemilik toko.

## 🚀 Fitur Utama

### 📊 1. Dashboard Analitik & Laba
- **Kalender Laba (Profit Calendar)**: Visualisasi keuntungan/kerugian harian dalam bentuk kalender interaktif. Hari untung ditandai warna hijau, rugi warna merah.
- **Tracker Target**: Memantau perkembangan laba harian dan bulanan terhadap target yang ditentukan secara *real-time*.
- **Ringkasan Komprehensif**: Menampilkan total barang, pemasukan, pengeluaran, dan laba bersih secara langsung.

### 💰 2. Advanced Cash Management (Kasir)
- **Pelacakan Pecahan Uang Fisik**: Menghitung secara otomatis total kas dengan menginput lembaran uang tunai (Rp 2.000 hingga Rp 100.000).
- **Kategori Dana Terpisah**: Pelacakan dana khusus untuk **Uang Pulsa**, **Uang Paket Data**, dan **Uang Tabungan** untuk mencegah uang modal terpakai.
- **Pelacakan Hutang & ATM**: Mengakomodasi transaksi *cashless* via ATM dan pelacakan dana tertahan karena hutang pelanggan.

### 📦 3. Manajemen Stok (Inventory)
- **Status Stok Cerdas**: Memantau *Produk Terlaris* (paling banyak terjual) dan peringatan *Stok Menipis* dengan filter yang mudah.
- **Kategorisasi Mendalam**: Mengelompokkan barang berdasarkan Merk, Tipe, dan Kategori.

## 🛠️ Teknologi yang Digunakan

- **Backend**: [Laravel](https://laravel.com/) (PHP)
- **Frontend**: Blade Templating, HTML5, Vanilla CSS
- **Framework CSS**: Bootstrap 5 (dengan kustomisasi *Glassmorphism* & CSS *Gradients* khusus)
- **Ikonografi**: Bootstrap Icons
- **Database**: MySQL

## 💻 Instalasi & Menjalankan Lokal

Jika Anda ingin menjalankan aplikasi ini di komputer lokal Anda:

1. **Clone repository ini**
   ```bash
   git clone https://github.com/zerocell01/zerocell-pos.git
   cd zerocell-pos
   ```

2. **Install dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Install dependensi Node.js (NPM)**
   ```bash
   npm install
   npm run build
   ```

4. **Konfigurasi Environment**
   - Salin file `.env.example` menjadi `.env`.
   - Buka file `.env` dan atur koneksi *database* MySQL Anda (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

5. **Generate App Key & Jalankan Migrasi**
   ```bash
   php artisan key:generate
   php artisan migrate
   ```

6. **Jalankan Server**
   ```bash
   php artisan serve
   ```
   Aplikasi bisa diakses melalui browser pada `http://localhost:8000`.

## 🎨 UI/UX Highlight
Desain antarmuka (UI) dikembangkan dengan memperhatikan ergonomi visual:
- Palet warna terspesialisasi (Emerald, Indigo, Rose, Amber) untuk pembedaan kategori kartu kasir.
- Efek bayangan (*box-shadow*) dengan opasitas spesifik warna untuk memberikan efek menyala (*glowing*).
- Responsif di perangkat layar lebar (*desktop*) maupun *mobile* (smartphone).

---
*Dikembangkan secara eksklusif untuk operasional **ZeroCell**.*
