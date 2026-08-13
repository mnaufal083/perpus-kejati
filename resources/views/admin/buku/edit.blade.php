@extends('admin.layouts.main')
@section('container')
<!-- Main Content -->
<div id="content" style="width: 100%">
    <!-- Begin Page Content -->

    <div class="create-main">
        <h3 class="title">Edit Data <span class="teks-ungu">Buku</span></h3>
        <form class="entri" action="{{ route('update_buku', $buku->id) }}" method="POST" enctype="multipart/form-data">
            <h5 class="title">Update Data Buku</h5>
            <hr style="border: none; border-top: 1px solid var(--line); margin: 10px 0 22px 0;">
            @csrf

            <div class="entri-grid">
                <div class="entri-field entri-field-full">
                    <label for="jenis_buku" class="form-label">Jenis Buku</label>
                    <select class="form-select entri" id="jenis_buku" name="jenis_buku" aria-label="Default select example">
                        <option selected>{{ $buku->jenis_buku }}</option>
                        <option value="HUKUM PIDANA">HUKUM PIDANA</option>
                        <option value="HUKUM PERDATA">HUKUM PERDATA</option>
                        <option value="AGAMA ISLAM">AGAMA ISLAM</option>
                        <option value="ILMU HUKUM">ILMU HUKUM</option>
                        <option value="BAHASA INGGRIS">BAHASA INGGRIS</option>
                        <option value="UMUM">UMUM</option>
                        <option value="MAJALAH">MAJALAH</option>
                        <option value="HPPRI">HPPRI</option>
                        <option value="YURISPRUDENSI">YURISPRUDENSI</option>
                        <option value="UNDANG-UNDANG">UNDANG-UNDANG</option>
                        <option value="KEJAKSAAN">KEJAKSAAN</option>
                        <option value="PERUNDANG-UNDANGAN">PERUNDANG-UNDANGAN</option>
                        <option value="PERATURAN DAERAH">PERATURAN DAERAH</option>
                        <option value="UU">UU</option>
                    </select>
                </div>

                <div class="entri-field">
                    <label for="judul" class="form-label">Judul Buku</label>
                    <input type="text" name="judul_buku" class="form-control entri" id="judul" value="{{ $buku->judul_buku }}">
                </div>
                <div class="entri-field">
                    <label for="nama_pengarang" class="form-label">Nama Pengarang</label>
                    <input type="text" name="nama_pengarang" class="form-control entri" id="nama_pengarang" value="{{ $buku->nama_pengarang }}">
                </div>

                <div class="entri-field">
                    <label for="penerbit" class="form-label">Penerbit Buku</label>
                    <input type="text" name="penerbit" class="form-control entri" id="penerbit" value="{{ $buku->penerbit }}">
                </div>
                <div class="entri-field">
                    <label for="no_rak" class="form-label">Nomor Rak</label>
                    <input type="text" name="no_rak" class="form-control entri" id="no_rak" value="{{ $buku->no_rak }}">
                </div>

                <div class="entri-field">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control entri" id="tahun_terbit" value="{{ $buku->tahun_terbit }}">
                </div>
                <div class="entri-field">
                    <label for="jumlah" class="form-label">Jumlah Buku</label>
                    <input type="number" name="jumlah" class="form-control entri" id="jumlah" value="{{ $buku->jumlah }}">
                </div>

                <div class="entri-field entri-field-full">
                    <label for="no_klasifikasi" class="form-label">Nomor Klasifikasi</label>
                    <input type="text" name="no_klasifikasi" class="form-control entri" id="no_klasifikasi" value="{{ $buku->no_klasifikasi }}">
                </div>
            </div>

            <div class="entri-submit-row" style="justify-content: space-between;">
                <a href="{{ route('data_buku') }}" class="btn"
                    style="background-color: var(--paper); border:1.5px solid var(--line); color: var(--text); font-size: 13.5px; border-radius: 999px; padding: 10px 26px; font-weight: 600;">
                    Batal
                </a>
                <div style="display: flex; gap: 10px;">
                    <button type="reset" class="btn"
                        style="background-color: var(--ink); border:none; color: white; font-size: 13.5px; border-radius: 999px; padding: 10px 26px; font-weight: 600;">
                        Reset Data
                    </button>
                    <button type="submit" class="btn submit-entri entri">Simpan data buku</button>
                </div>
            </div>
        </form>
    </div>
    <!-- End of Main Content -->
    @endsection
