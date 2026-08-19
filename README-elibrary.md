# E-Library — Sistem Informasi Perpustakaan Kejaksaan Tinggi Jawa Tengah

Sistem informasi perpustakaan berbasis web untuk Perpustakaan Kejaksaan Tinggi Jawa
Tengah. Proyek ini merupakan hasil modernisasi dari sistem serupa yang sebelumnya
dibangun di atas Laravel 9, mencakup migrasi kerangka kerja, perbaikan struktural,
perancangan ulang antarmuka, serta penambahan sejumlah fitur baru.

Dokumen ini menggambarkan **kondisi terkini** proyek dan dimaksudkan sebagai acuan
teknis, termasuk sebagai bahan penyusunan laporan magang/PKL.

---

## 1. Ringkasan Teknologi

| Komponen              | Teknologi                                   |
|------------------------|----------------------------------------------|
| Framework backend      | Laravel 13 (PHP ^8.3)                        |
| Basis data             | MySQL                                         |
| Autentikasi            | Laravel UI (`laravel/ui` ^4.6)               |
| Pembuatan PDF          | `barryvdh/laravel-dompdf` ^3.1                |
| Tabel data (admin)     | `yajra/laravel-datatables-oracle` ^13.0 (dipakai terbatas — lihat catatan performa) |
| Build asset front-end  | Vite + Sass (Bootstrap 5, untuk halaman auth) |
| Font & ikon            | Google Fonts (Poppins, Inter), Material Symbols, Font Awesome (admin) |

---

## 2. Struktur Peran Pengguna

Sistem tidak memiliki fitur pendaftaran akun publik (`Auth::routes(['register' => false])`).
Ada dua jenis akses:

- **Pengunjung (tanpa akun/login)** — dapat menelusuri katalog, mencari/menyaring
  buku, dan mengajukan peminjaman buku sepenuhnya tanpa perlu login.
- **Staf/Admin (akun tetap)** — login untuk mengelola koleksi buku dan data
  peminjaman melalui panel admin. Akun disediakan lewat *database seeder*
  (`database/seeders/DatabaseSeeder.php`), bukan pendaftaran mandiri.

---

## 3. Fitur Sisi Pengunjung (Publik)

### 3.1 Beranda / Katalog Buku (`/` atau `/mainpage`)
- Pencarian buku berdasarkan judul, pengarang, penerbit, tahun terbit, dan jenis buku.
- Filter cepat berupa chip kategori (jenis buku) yang dapat langsung diklik.
- Statistik ringkas: total koleksi dan jumlah kategori tersedia.
- Sorotan **"Baru Ditambahkan"** — 4 buku dengan ID tertinggi (input terbaru).
- Tabel katalog dengan paginasi sisi server (bukan memuat seluruh data sekaligus),
  penting karena basis data berisi ±4.000 judul buku data riil.
- Tampilan tabel otomatis berubah jadi kartu bertumpuk pada layar ponsel.

### 3.2 Peminjaman Buku (`/peminjamanpage`)
- Tabel katalog yang sama, dengan kolom tambahan berupa kotak centang "Pinjam".
- Pemilihan buku disimpan di `localStorage` (bertahan lintas halaman/paginasi),
  diperbarui secara instan lewat JavaScript tanpa memuat ulang halaman.
- Ringkasan "buku dipilih" yang tampil otomatis sebelum formulir.
- Formulir data diri peminjam (nama, NIP, email, no. HP) dalam kartu dua panel
  (panel info di kiri, formulir di kanan).

### 3.3 Konfirmasi & Invoice Peminjaman
- Setelah formulir dikirim (`POST /pinjam`), sistem:
  - Menyimpan satu baris data peminjaman per buku ke tabel `peminjaman`.
  - Mengurangi stok (`jumlah`) tiap buku yang dipinjam secara otomatis.
  - Menandai seluruh baris dalam satu transaksi dengan `kode_peminjaman` yang sama
    (format: `PMJ-YmdHis-XXXX`), sehingga transaksi multi-buku dapat dikenali sebagai
    satu kesatuan.
  - Mengalihkan ke halaman konfirmasi (`/peminjaman/sukses/{ids}`) yang menampilkan
    data peminjam, daftar buku, dan tanggal & jam peminjaman aktual (WIB).
- Tombol **Cetak Invoice** membuka PDF (`/peminjaman/invoice/{ids}`) bergaya invoice
  modern (bukan format surat resmi): kop biru dongker dengan logo instansi (disisipkan
  sebagai base64 agar selalu tampil), tabel buku, ringkasan (jumlah buku/tanggal &
  jam pinjam/batas kembali), dan catatan ketentuan peminjaman. Nama berkas otomatis:
  `Invoice-Peminjaman-<Nama>-<Tanggal>.pdf`.

### 3.4 FAQ (`/faqpage`)
Halaman accordion berisi pertanyaan umum seputar aturan peminjaman.

---

## 4. Fitur Sisi Admin (Login Diperlukan)

### 4.1 Dashboard / Redirect Login
Setelah login, pengguna langsung diarahkan ke halaman **Daftar Buku**
(`HomeController::index()` redirect ke `data_buku`) — tidak ada halaman
"selamat datang" perantara.

### 4.2 Kelola Buku (`/data_buku`, `/create_buku`, `/edit_buku/{id}`)
- Daftar buku dengan pencarian (judul/pengarang/no rak/penerbit) dan paginasi
  sisi server (25/50/100 data per halaman) — **bukan** DataTables client-side,
  karena volume data riil terlalu besar untuk dimuat sekaligus di browser.
- Form tambah & edit buku dalam tata letak grid dua kolom.
- Hapus buku dengan modal konfirmasi.

### 4.3 Kelola Peminjaman (`/data_peminjaman`)
- Transaksi peminjaman **dikelompokkan per `kode_peminjaman`**: satu transaksi
  (bisa berisi beberapa buku) ditampilkan sebagai satu baris ringkas, dengan
  tautan "+N buku lainnya" untuk membuka rincian per buku.
- Status ditampilkan sebagai badge berwarna: **Dipinjam** (emas), **Diperpanjang**
  (biru), **Kembali** (hijau); pada level transaksi turut ditampilkan status
  gabungan (mis. "2/3 Kembali") bila sebagian buku sudah dikembalikan.
- Aksi level transaksi: cetak invoice gabungan, **Kembali Semua** (menandai
  seluruh buku dalam transaksi sebagai dikembalikan sekaligus, menambah stok
  balik untuk masing-masing buku).
- Aksi level per-buku (dalam rincian yang diperluas): cetak invoice satu buku,
  perpanjang (extend), tandai kembali, hapus.
- Perpanjangan (`/edit_peminjaman/{id}`) hanya dapat diakses selama status
  peminjaman belum "Kembali"; percobaan mengakses/mengirim setelah buku
  dikembalikan akan ditolak oleh controller.
- Tabel Kelola Peminjaman (jumlah baris relatif kecil) masih menggunakan
  DataTables client-side untuk pencarian & paginasi instan.

---

## 5. Struktur Basis Data

| Tabel         | Keterangan singkat |
|---------------|---------------------|
| `users`       | Akun staf/admin (bawaan Laravel UI), tanpa pendaftaran publik |
| `buku`        | Koleksi buku: judul, no_rak, no_klasifikasi (nullable — data riil hasil impor tidak selalu memilikinya), pengarang, penerbit, tahun_terbit, jumlah (stok), jenis_buku |
| `peminjaman`  | Satu baris per buku yang dipinjam dalam satu transaksi; kolom kunci: `kode_peminjaman` (pengelompokan transaksi), `buku_id`, `nama`/`nip`/`email`/`telepon`, `tanggal_pinjam` (**datetime**, menyimpan jam aktual WIB), `tanggal_pengembalian` (date, batas kembali +14 hari), `status` |

Catatan riwayat migrasi penting:
- Migrasi awal tabel `peminjaman` sempat tidak benar-benar membuat kolom `buku_id`
  meski dirujuk oleh kode — sudah diperbaiki.
- Kolom `tanggal_pinjam` semula bertipe `date` (jam selalu hilang) — sudah diubah
  ke `datetime` agar jam peminjaman aktual tersimpan dan tampil akurat.
- Kolom `kode_peminjaman` ditambahkan lewat migrasi tambahan (bukan mengubah
  migrasi awal) agar dapat dijalankan dengan `php artisan migrate` biasa tanpa
  menghapus data yang sudah ada.

---

## 6. Desain Antarmuka

Sistem desain kustom bertema **navy (`#14213D`) dan emas (`#B8873B`)** di atas
latar krem hangat (`#FAF7F2`), dibangun dengan CSS murni (tanpa framework CSS di
sisi publik) menggunakan variabel CSS (`:root`) terpusat di `resources/views/user/navtop.blade.php`.
Tipografi: Poppins untuk judul, Inter untuk isi. Halaman admin memakai Bootstrap 5
(CDN) dengan lapisan tema kustom di atasnya (`resources/views/admin/layouts/main.blade.php`).

Elemen visual utama: kartu pencarian mengambang di atas foto gedung institusi
(halaman Beranda), badge status berwarna, kartu statistik, dan panel form
dua-kolom dengan ikon.

---

## 7. Keamanan & Praktik yang Diterapkan

- Registrasi publik dinonaktifkan; akses admin hanya lewat akun yang di-seed.
- Path aset gambar menggunakan alamat mutlak (`/images/...`), bukan relatif,
  untuk menghindari kegagalan pemuatan pada rute bertingkat (mis. `/peminjaman/sukses/...`).
- Logo pada dokumen PDF disisipkan sebagai base64, bukan bergantung pada path
  berkas lokal yang tidak selalu terbaca oleh mesin render PDF (dompdf).
- Penomoran baris tabel berpaginasi menggunakan `perPage()`, bukan `count()`
  hasil halaman saat ini, agar penomoran tetap berurutan lintas halaman.

---

## 8. Menjalankan Proyek Secara Lokal

```bash
composer install
npm install
cp .env.example .env        # sesuaikan kredensial database (DB_DATABASE=dbperpus, dst.)
php artisan key:generate
php artisan migrate --seed  # akun admin default dibuat lewat seeder
npm run build
php artisan serve
```

---

## 9. Potensi Pengembangan Lanjutan

- Kolom `no_klasifikasi` kosong untuk seluruh data hasil impor riil (skema data
  sumber tidak menyediakan nilai tersebut) — dapat diisi manual atau dipetakan
  dari sumber lain bila tersedia.
- Belum ada pembedaan level admin (mis. staf vs. kepala perpustakaan) — saat ini
  seluruh akun staf memiliki hak akses yang sama.
- Perpanjangan peminjaman saat ini hanya berlaku per buku, belum ada opsi
  perpanjang seluruh transaksi sekaligus.
