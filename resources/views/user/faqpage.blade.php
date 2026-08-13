@extends('user.navtop')
@section('content')

<div class="page-header-band">
    <h2 class="page-title">FREQUENTLY <span class="accent">ASKED QUESTIONS</span></h2>
    <p class="page-sub">Hal-hal yang sering ditanyakan seputar layanan peminjaman buku.</p>
</div>

<div id="pertanyaans" style="max-width: 820px; margin: -40px auto 90px auto; padding: 0 5%; position: relative; z-index: 5;">
    <style>
        .accordion {
            background-color: #fff;
            cursor: pointer;
            padding: 18px 22px;
            width: 100%;
            text-align: left;
            border: none;
            outline: none;
            font-size: 15px;
            font-weight: 700;
            color: #14213D;
            border-radius: 12px;
            box-shadow: 0 1px 0 #E7E2D8, 0 8px 24px -16px rgba(20,33,61,.18);
            transition: background-color .15s ease;
        }

        .accordion:hover {
            background-color: #FBF7EE;
        }

        .accordion.active {
            border-radius: 12px 12px 0 0;
            box-shadow: none;
            border: 1.5px solid #E7E2D8;
            border-bottom: none;
        }

        .panel {
            padding: 0 22px;
            background-color: #fff;
            max-height: 0;
            overflow: hidden;
            border-radius: 0 0 12px 12px;
            border: 1.5px solid #E7E2D8;
            border-top: none;
            transition: max-height 0.2s ease-out;
        }

        .panel p {
            margin: 16px 0;
            font-size: 14px;
            line-height: 1.65;
            color: #4B5160;
        }

        .accordion-item {
            margin-bottom: 16px;
        }
    </style>

    <div class="accordion-item">
        <button class="accordion">PEMINJAMAN</button>
        <div class="panel">
            <p>Alur Peminjaman
                <br> 1. Peminjaman dapat dilakukan dengan mengisi form peminjaman pada tab "PEMINJAMAN"
                <br> 2. Setelah selesai mengisi form, klik "kirim"
                <br> 3. Akan muncul invoice yang harus kita tunjukkan pada petugas perpustakaan kejati.
                <br> Catatan:
                <br> Jumlah buku yang dapat dipinjam maksimal sebanyak 3 (tiga) buku.
            </p>
        </div>
    </div>

    <div class="accordion-item">
        <button class="accordion">MASA PEMINJAMAN</button>
        <div class="panel">
            <p>Lama peminjaman buku berlaku 14 (empat belas) hari. Apabila peminjam masih memerlukan koleksi tersebut,
                dapat
                memperpanjang masa peminjaman untuk 7 (tujuh) hari berkutnya dengan menghubungi petugas perpustakaan
                kejati.
            </p>
        </div>
    </div>

    <div class="accordion-item">
        <button class="accordion">PENGEMBALIAN PEMINJAMAN BUKU</button>
        <div class="panel">
            <p>Alur Pengembalian
                <br> 1. Pengembalian hanya bisa dilakukan secara offline dengan mendatangi langsung perpustakaan kejati.
                <br> 2. Pengembalian buku pada petugas piket perpustakaan kejati.
                <br> 3. Harap mengecek kelengkapan buku yang hendak dikembalikan.
                <br> Catatan:
                <br> Buku yang hilang, rusak atau terlambat dikembalikan akan dikenai denda sesuai aturan yang berlaku..
            </p>
        </div>
    </div>

    <div class="accordion-item">
        <button class="accordion">DENDA KETERLAMBATAN</button>
        <div class="panel">
            <p>Apabila peminjam terlambat mengembalikan buku, maka akan dikenai denda yang ditentukan oleh
                atasan langsung perpustakaan atau sekurang-kurangnya pejabat eselon III.

                Peminjam yang belum mengembalikan pinjamannya tidak diperkenankan untuk melakukan peminjaman lagi,
                sampai
                dikembalikannya koleksi tersebut dan denda harus dibayar lunas.</p>
        </div>
    </div>

    <div class="accordion-item">
        <button class="accordion">BUKU HILANG</button>
        <div class="panel">
            <p>Apabila peminjam menghilangkan buku yang dipinjam, maka harus mengembalikan atau mengganti dengan buku
                yang
                sama.</p>
        </div>
    </div>

    <script>
        var acc = document.getElementsByClassName("accordion");
        var i;

        for (i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function() {
                this.classList.toggle("active");
                var panel = this.nextElementSibling;
                if (panel.style.maxHeight) {
                    panel.style.maxHeight = null;
                } else {
                    panel.style.maxHeight = panel.scrollHeight + "px";
                }
            });
        }
    </script>
</div>
@endsection
