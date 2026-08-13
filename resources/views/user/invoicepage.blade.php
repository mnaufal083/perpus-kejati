<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body,
        table,
        th,
        td {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #232323;
        }

        body { padding: 20px 30px; }

        .invoice-text { text-align: center; margin-bottom: 6px; }
        .invoice-text h1 { font-size: 16px; margin: 0 0 4px 0; }
        .invoice-text h5 { font-size: 11px; font-weight: normal; margin: 2px 0; color: #555; }

        table {
            border: 1px solid #d9d9d9;
            border-collapse: collapse;
            width: 100%;
            margin: 18px 0;
        }

        th, td {
            border: 1px solid #d9d9d9;
            padding: 8px 10px;
            font-size: 12px;
            text-align: left;
        }

        th { width: 28%; background-color: #f4f1ea; }

        #judul-invoice { text-align: center; font-size: 14px; margin: 0; }

        .even-table { background-color: #faf7f2; }

        .bold { font-weight: bold; }

        #tanggal-invoice {
            text-align: right;
            margin-top: 40px;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="invoice-text">
        <h1>PEMINJAMAN BUKU PERPUSTAKAAN KEJAKSAAN TINGGI JAWA TENGAH</h1>
        <h5>Jl. Pahlawan No.14, Pleburan, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50241</h5>
    </div>

    <table>
        <tr>
            <td colspan="2"><h2 id="judul-invoice">DATA PEMINJAMAN</h2></td>
        </tr>
        <tr class="even-table">
            <th>Nama Peminjam</th>
            <td>{{ $peminjaman->nama }}</td>
        </tr>
        <tr>
            <th>NIP</th>
            <td>{{ $peminjaman->nip }}</td>
        </tr>
        <tr class="even-table">
            <th>Tanggal Pinjam</th>
            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d M Y') }}</td>
        </tr>
        <tr>
            <th>Judul Buku (No Klasifikasi) / Rak Buku</th>
            <td>
                @foreach ($peminjamans as $i => $bk)
                <div>{{ $i + 1 }}. {{ $bk->judul }} ({{ $bk->klasifikasi }}) / <span class="bold">{{ $bk->rak }}</span></div>
                @endforeach
            </td>
        </tr>
        <tr class="even-table">
            <th>Jumlah Buku</th>
            <td>{{ $peminjamans->count() }}</td>
        </tr>
        <tr>
            <th>Batas Kembali</th>
            <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->translatedFormat('d M Y') }}</td>
        </tr>
    </table>

    <div id="tanggal-invoice">
        Semarang, {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d M Y') }}<br><br><br>
        Kepala Perpustakaan
    </div>
</body>

</html>
