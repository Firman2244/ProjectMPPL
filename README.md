# System Reservation Cafe Lugo

Sistem Informasi Manajemen Reservasi Tempat dan Layanan Kuliner berbasis Web Dinamis untuk **Angkringan / Cafe Lugo (Tulungagung)**. Proyek ini dibangun memanfaatkan **Framework Laravel (MVC Architecture)** dan **Tailwind CSS** sebagai pemenuhan luaran tugas akademik utama pada mata kuliah Rekayasa Perangkat Lunak, Program Studi Teknik Informatika, Fakultas Teknik, Universitas Muhammadiyah Malang.

---

## 👥 Tim Proyek & Alokasi Peran (Role Assignment)

| Nama | NIM | Peran |
|---|---|---|
| Achmad Titan Dewa Ruci | 202310370311394 | *Project Manager & Closer* (Manajemen cakupan proyek, administrasi, dan koordinasi klien) |
| Ahmad Aditia Pranata | 202310370311376 | *Project Planner & Inisiator* (Perancangan arsitektur data, *wireframing*, dan analisis kebutuhan) |
| Firman Maulana Bhagaskara | 202310370311355 | *Technical Executor / Developer* (Konstruksi kode basis data, implementasi sistem keamanan, otomasi *backend*, dan penataan antarmuka) |

---

## 🎨 Dokumen Desain Antarmuka (UI/UX Prototyping)

Seluruh rancangan visual, peta situs (*sitemap*), pilihan palet warna, tata letak responsif, hingga alur prototipe interaktif dapat ditinjau langsung melalui tautan eksternal berikut:

- **Link Figma Workspace:** [Figma - System Reservasi Lugo Caffe] (https://www.figma.com/design/vp1i2O9jVKhCcMYRr7PFSj/System-Reservasi-Lugo-Caffe?node-id=0-1)

---

## 💡 Kebijakan Pengujian & Penyuntikan Data (Database Seeder)

> ⚠️ **CATATAN PENTING UNTUK DOSEN PENGAMPU / ASISTEN LABORATORIUM:**
>
> **Anda TIDAK PERLU melakukan input data master secara manual satu per satu dari nol.** Project ini telah mengintegrasikan fitur **Database Seeder** bawaan Laravel. Cukup dengan mengeksekusi satu baris perintah migrasi, sistem akan secara otomatis melakukan injeksi data siap pakai ke dalam database MySQL lokal Anda, yang meliputi:
>
> 1. **Otentikasi Akun Pengujian:** Akun tingkat akses *Admin* untuk pengelolaan pesanan dan akun tingkat akses *Member (Customer)* untuk simulasi transaksi.
> 2. **Katalog Menu Autentik:** Seluruh item makanan, minuman, dan menu spesial milik Cafe Lugo lengkap dengan rincian harga asli, kategori, dan deskripsi produk.
> 3. **Log Notifikasi Sistem:** Riwayat pesan otomatis awal untuk memverifikasi fungsionalitas antrean *dashboard*.

---

## 🛠️ Panduan Lengkap Instalasi & Konfigurasi Sistem dari Nol

### Langkah 1: Prasyarat Perangkat Lunak (System Prerequisites)

Sebelum memulai instalasi, pastikan komputer Anda telah terpasang komponen berikut:

- **PHP >= 8.1** (Lengkap dengan ekstensi `pdo`, `openssl`, `mbstring`, `xml`, `ctype`, `bcmatch`)
- **Composer** (Manajer dependensi pustaka PHP)
- **Node.js & NPM** (Untuk kompilasi dan optimasi aset *frontend* Tailwind)
- **Database Server** (MySQL / MariaDB bawaan Laragon atau XAMPP)

---

### Langkah 2: Opsi Pengambilan Kode Sumber (Source Code Acquisition)

Anda dapat memilih salah satu dari dua metode di bawah ini untuk mendapatkan file proyek:

#### PILIHAN A: Menggunakan Kloning Git dari GitHub (Rekomendasi Utama)

1. Buka aplikasi terminal (Git Bash, Command Prompt, atau Terminal VS Code).
2. Arahkan direktori terminal ke folder server lokal Anda.
   - Jika menggunakan **Laragon:** `cd C:\laragon\www`
   - Jika menggunakan **XAMPP:** `cd C:\xampp\htdocs`
3. Jalankan perintah klon berikut:
   ```bash
   git clone https://github.com/username-github-anda/cafelugo.git
   ```
4. Masuk ke folder proyek yang berhasil diklon:
   ```bash
   cd cafelugo
   ```

#### PILIHAN B: Menggunakan Berkas Kompresi Ekstrak (.zip)

1. Ekstrak berkas arsip `cafelugo.zip` yang telah diunduh.
2. Pindahkan folder hasil ekstraksi tersebut ke direktori root server lokal Anda:
   - Jika menggunakan **Laragon:** Letakkan di `C:\laragon\www\cafelugo`
   - Jika menggunakan **XAMPP:** Letakkan di `C:\xampp\htdocs\cafelugo`
3. Buka terminal, lalu arahkan posisi direktori kerja ke folder tersebut:
   ```bash
   cd C:\laragon\www\cafelugo
   ```

---

### Langkah 3: Instalasi Pustaka Dependensi (Pustaka Vendor & Node)

Jalankan perintah berikut di dalam terminal proyek untuk mengunduh seluruh dependensi kode inti dan menyusun file aset visual:

```bash
# Mengunduh dan menyelaraskan seluruh core framework Laravel dan paket vendor PHP
composer install

# Mengunduh paket modul Javascript dan menyusun berkas Tailwind CSS untuk mode produksi
npm install
npm run build
```

---

### Langkah 4: Konfigurasi Berkas Lingkungan Kerja (.env)

Duplikat berkas konfigurasi bawaan cetakan Laravel untuk membuat berkas konfigurasi lingkungan lokal yang baru:

```bash
cp .env.example .env
```

Buka berkas `.env` yang baru saja terbentuk menggunakan penyunting kode (seperti Visual Studio Code). Temukan blok konfigurasi basis data dan sesuaikan nilainya dengan konfigurasi server MySQL lokal Anda (di bawah ini merupakan konfigurasi standar bawaan Laragon/XAMPP):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cafelugo
DB_USERNAME=root
DB_PASSWORD=
```

Simpan perubahan berkas, kemudian kembali ke jendela terminal untuk membuat kunci enkripsi unik aplikasi baru:

```bash
php artisan key:generate
```

---

### Langkah 5: Pembuatan Basis Data & Eksekusi Migrasi + Seeder

1. Jalankan peramban web (browser), akses halaman kontrol basis data lokal Anda melalui alamat: `http://localhost/phpmyadmin`
2. Buat sebuah basis data kosong baru bernama `cafelugo` (pastikan penulisan nama sama persis dengan variabel `DB_DATABASE` pada berkas `.env`).
3. Kembali ke jendela terminal proyek Anda, lalu jalankan perintah pemetaan skema database dan injeksi data otomatis:

```bash
php artisan migrate:refresh --seed
```

> Perintah di atas akan menghapus seluruh tabel lama (jika ada), menggambar ulang arsitektur tabel yang baru, dan langsung memuat data master menu serta akun.

---

### Langkah 6: Mengaktifkan Layanan Otomasi Latar Belakang (Task Scheduling)

Sistem reservasi ini dibekali fitur keamanan finansial berupa pembatalan otomatis jika pelanggan tidak melakukan pembayaran dalam tenggat waktu 1 jam. Agar fungsi pemantau ini berjalan aktif pada lingkungan localhost:

1. Buka **jendela terminal baru** secara terpisah (jangan ditumpuk dengan terminal utama).
2. Posisikan kursor terminal ke dalam folder proyek, lalu eksekusi perintah pemantau jadwal:

```bash
php artisan schedule:work
```

> ⚠️ Pastikan jendela terminal peninjau ini dibiarkan tetap **terbuka dan berjalan aktif** di latar belakang sistem.

---

### Langkah 7: Peluncuran Server Aplikasi Laravel

Kembali ke jendela terminal utama proyek Anda, lalu jalankan perintah untuk menyalakan server lokal bawaan Laravel:

```bash
php artisan serve
```

✅ Proses instalasi telah selesai secara paripurna! Buka peramban web Anda dan ketikkan alamat URL resmi lokal untuk mulai menguji aplikasi:

```
http://127.0.0.1:8000
```

---

## 🚀 Fitur Fungsional Utama & Arsitektur Keamanan Sistem

Aplikasi ini mengadopsi pola desain arsitektur **MVC (Model-View-Controller)** untuk menegakkan prinsip *Separation of Concerns* (pemisahan tanggung jawab kode antara data basis data, pengendali alur logika, dan visualisasi halaman web).

### 1. Engine Reservasi Multi-Tahap Berkelanjutan

Pelanggan dipandu melalui formulir reservasi dinamis terintegrasi untuk menetapkan tanggal kunjungan, jam kedatangan, durasi peminjaman slot meja, kalkulasi kuantitas tamu, pemilihan area lantai (Lantai 1 atau Lantai 2), posisi meja spesifik, hingga penentuan paket makanan dan minuman pembuka dalam satu kali siklus kirim (*request submission*). Aturan bisnis menegakkan sistem pemesanan wajib dilakukan selambat-lambatnya **8 jam (H-8 Jam)** sebelum kunjungan.

### 2. Validasi Keamanan Berkas Berlapis (Strict MIME-Type File Validation)

Pada modul `processPayment` di dalam `ReservationController`, sistem mengabaikan pemeriksaan ekstensi luar file konvensional (`getClientOriginalExtension`) yang rawan dimanipulasi dengan taktik *double-extension* (seperti berkas `malware.php.jpg`). Sistem menggantinya dengan pemanggilan fungsi `$file->extension()` yang bertugas membongkar biner dokumen secara langsung guna mendeteksi MIME-Type asli berkas. Sistem diperkuat pengamanan lapis kedua lewat konfigurasi berkas `.htaccess` di dalam direktori penyimpanan publik untuk mematikan seluruh engine pengeksekusi skrip PHP secara mutlak.

### 3. Otomasi Batas Waktu Transaksi (Automated Cron Job Timeout)

Sistem meniadakan risiko kerugian operasional akibat meja menggantung (*no-show risk*) yang disebabkan oleh pemesanan fiktif. Melalui integrasi Task Scheduling Laravel di `routes/console.php`, sistem secara berjadwal mengecek basis data setiap menit. Transaksi berstatus `awaiting_payment` yang telah melampaui batas waktu pembuatan nominal **60 menit** akan dialihkan statusnya secara otomatis menjadi `cancelled` demi memulihkan kuota ketersediaan kapasitas meja secara *real-time*.

### 4. Notifikasi Instan Pengelola (Direct WhatsApp Gateway)

Admin dibekali *dashboard* peninjau antrean transaksi masuk yang responsif. Ketika bukti bayar diunggah oleh pelanggan, sistem memicu notifikasi visual internal dan menyediakan tombol jalan pintas komunikasi langsung (*Direct Link DM*) menuju WhatsApp nomor pelanggan menggunakan enkripsi string komponen URL teks dinamis berdasarkan status persetujuan (`approved`) atau penolakan (`rejected`).

### 5. Evaluasi Ulasan Autentik Terkunci (Verified Reviews Evaluation)

Sistem mencegah masuknya ulasan palsu (*fake reviews*) dari pihak eksternal atau kompetitor bisnis yang berniat menjatuhkan kredibilitas merek kafe. Antarmuka pemberian ulasan dan pengisian rating bintang dikunci total oleh sistem, dan baru akan terbuka secara eksklusif bagi akun pelanggan yang memiliki relasi basis data 1:1 dengan nomor kode reservasi unik yang telah dinyatakan lunas atau sukses (`paid`).

---

## 🧪 Otomasi Pengujian Logika Kode (Automated Feature Testing)

Untuk menjamin keandalan seluruh fungsi matematis akumulasi perhitungan total harga menu, relasi data antartabel basis data, hingga pencegahan kondisi balapan data (*race condition*), proyek ini telah dibekali dengan modul pengujian unit otomatis (*automated quality control*).

Pengujian dikonfigurasi secara mandiri menggunakan pengarah basis data virtual terisolasi di dalam memori (`SQLite :memory:`). Mekanisme ini menjamin aktivitas pengujian tidak akan memodifikasi, mengosongkan, mengubah, atau merusak data riil yang tersimpan di dalam database MySQL utama Anda.

Guna menjalankan pengujian otomatis ini, ketikkan perintah berikut pada terminal proyek:

```bash
php artisan test
```

Jika seluruh komponen logika alur transaksi aman dari kegagalan sinkronisasi, layar terminal akan memunculkan indikator laporan berwarna hijau bertuliskan **PASS**.
