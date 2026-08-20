# Paket Perbaikan e-Perpus (v5)

Paket ini **hanya berisi 1 file**:

```
resources/views/admin/peminjaman/index.blade.php
```

Tidak ada perubahan controller, route, atau database.

---

## Tombol "Kembali" disesuaikan dengan jumlah buku dalam 1 transaksi

**Sebelumnya:** tombol selalu berlabel **"Kembali Semua"**, bahkan untuk
transaksi yang cuma berisi 1 buku — jadi terasa aneh ("kembali semua"
padahal cuma ada 1 buku, tidak ada pilihan "kembali sebagian").

**Sekarang:**
- **1 buku dalam transaksi** → tombol berlabel **"Kembali"** saja (pakai
  ikon centang), langsung mengembalikan buku itu.
- **2 buku atau lebih dalam transaksi** → tombol tetap **"Kembali Semua"**
  (mengembalikan seluruh buku di transaksi itu sekaligus), plus tetap ada
  konfirmasi sebelum diproses.
- **Mau kembalikan cuma salah satu buku saja** (dari transaksi yang berisi
  2+ buku) → klik link **"+X buku lainnya"** di kolom "Buku Dipinjam" untuk
  membuka rincian per buku, lalu klik tombol centang **"Kembalikan buku
  ini"** di baris buku yang dimaksud. Fitur ini **sudah ada sebelumnya**,
  jadi tidak perlu perubahan tambahan — cuma dipastikan saja masih
  berfungsi dan sekarang lebih jelas guna tombol besar "Kembali Semua" vs
  tombol kecil per-buku di dalam rincian.

### Perubahan kode

**`resources/views/admin/peminjaman/index.blade.php`**
- Tombol aksi "Kembali" dibungkus kondisi `@if ($totalBuku > 1)`:
  - `> 1` → form ke `update_pengembalian_batch` (route yang sudah ada),
    label "Kembali Semua".
  - `== 1` → form ke `update_pengembalian` (route single-item yang sudah
    ada juga, dipakai juga oleh tombol per-buku di rincian), label
    "Kembali".
- Tidak ada route/controller baru — keduanya sudah ada sebelumnya, cuma
  logic pemilihan tombol & labelnya yang diperjelas.

---

## Cara pasang

1. Backup file yang mau ditimpa (opsional).
2. Copy file dari paket ini ke lokasi yang sama di project, timpa yang lama.
3. Tidak perlu migration, tidak perlu `npm run build`.
4. Clear cache view:
   ```bash
   php artisan view:clear
   ```
5. Uji di **Dashboard admin > Peminjaman**:
   - Transaksi dengan 1 buku → tombolnya sekarang "Kembali" (bukan
     "Kembali Semua"), klik → buku itu langsung tercatat dikembalikan.
   - Transaksi dengan 2+ buku → tombol "Kembali Semua" tetap ada dan
     bekerja seperti biasa (dengan modal konfirmasi, sesuai perbaikan
     sebelumnya).
   - Untuk transaksi 2+ buku, klik "+X buku lainnya" → tiap buku di rincian
     punya tombol centang sendiri untuk dikembalikan satu-satu.
