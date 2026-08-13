@extends('admin.layouts.main')
@section('container')
<!-- Main Content -->
<div id="content" style="width: 100%">
    <!-- Begin Page Content -->
    @foreach ($peminjaman as $p)
    <div class="create-main">
        <h3 class="title">Extend <span class="teks-ungu">Peminjaman</span></h3>
        <form class="entri" action="{{ route('update_peminjaman', $p->id) }}" method="POST">
            <h5 class="title">Update Data Peminjaman Buku</h5>
            <hr style="border: none; border-top: 1px solid var(--line); margin: 10px 0 22px 0;">
            @csrf

            <div class="entri-grid">
                <div class="entri-field entri-field-full">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" class="form-control entri" id="judul" value="{{ $p->judul }}" disabled>
                </div>

                <div class="entri-field">
                    <label for="nama" class="form-label">Nama Peminjam</label>
                    <input type="text" class="form-control entri" id="nama" value="{{ $p->nama }}" disabled>
                </div>
                <div class="entri-field">
                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                    <input type="date" class="form-control entri" id="tanggal_pinjam" value="{{ $p->tanggal_pinjam }}" disabled>
                </div>

                @php
                $tanggal_pengembalian = new DateTime($p->tanggal_pengembalian);
                $tanggal_pengembalian->add(new DateInterval('P7D'));
                $tanggal_maksimal = $tanggal_pengembalian->format('Y-m-d');
                @endphp
                <div class="entri-field entri-field-full">
                    <label for="tanggal_pengembalian" class="form-label">Tanggal Kembali Baru</label>
                    <input type="date" name="tanggal_pengembalian" class="form-control entri" id="tanggal_pengembalian"
                        value="{{ $p->tanggal_pengembalian }}" max="{{ $tanggal_maksimal }}">
                </div>
            </div>

            <div class="entri-submit-row" style="justify-content: space-between;">
                <a href="{{ route('data_peminjaman') }}" class="btn"
                    style="background-color: var(--paper); border:1.5px solid var(--line); color: var(--text); font-size: 13.5px; border-radius: 999px; padding: 10px 26px; font-weight: 600;">
                    Kembali
                </a>
                <button type="submit" class="btn submit-entri entri">Simpan Data Peminjaman</button>
            </div>
        </form>
    </div>
    @endforeach

    <!-- End of Main Content -->
    @endsection
