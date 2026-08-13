@extends('admin.layouts.main')
@section('container')
<!-- Main Content -->
<div id="content" style="width: 100%">
    <!-- Begin Page Content -->

    <div class="create-main">
        <h3 class="title">Entri <span class="teks-ungu">Buku</span></h3>
        <form class="entri" action="{{ route('store_buku') }}" method="POST" enctype="multipart/form-data">
            <h5 class="title">Masukkan Buku Baru</h5>
            <hr style="border: none; border-top: 1px solid var(--line); margin: 10px 0 22px 0;">
            @csrf

            <div class="entri-grid">
                <div class="entri-field entri-field-full">
                    <label for="jenis_buku" class="form-label">Jenis Buku</label>
                    <select class="form-select entri" id="jenis_buku" name="jenis_buku" aria-label="Default select example">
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
                    <input type="text" name="judul_buku" class="form-control entri" id="judul">
                </div>
                <div class="entri-field">
                    <label for="nama_pengarang" class="form-label">Nama Pengarang</label>
                    <input type="text" name="nama_pengarang" class="form-control entri" id="nama_pengarang">
                </div>

                <div class="entri-field">
                    <label for="penerbit" class="form-label">Penerbit Buku</label>
                    <input type="text" name="penerbit" class="form-control entri" id="penerbit">
                </div>
                <div class="entri-field">
                    <label for="no_rak" class="form-label">Nomor Rak</label>
                    <input type="text" name="no_rak" class="form-control entri" id="no_rak">
                </div>

                <div class="entri-field">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control entri" id="tahun_terbit">
                </div>
                <div class="entri-field">
                    <label for="jumlah" class="form-label">Jumlah Buku</label>
                    <input type="number" name="jumlah" class="form-control entri" id="jumlah">
                </div>

                <div class="entri-field entri-field-full">
                    <label for="no_klasifikasi" class="form-label">Nomor Klasifikasi</label>
                    <input type="text" name="no_klasifikasi" class="form-control entri" id="no_klasifikasi">
                </div>
            </div>

            <div class="entri-submit-row">
                <button type="submit" class="btn submit-entri entri">Simpan data buku</button>
            </div>
        </form>
    </div>
    <!-- End of Main Content -->

    <script>
        @if(Session::has('success'))
            toastr.success("{{ Session::get('success') }}")
        @endif
    </script>
    @endsection
