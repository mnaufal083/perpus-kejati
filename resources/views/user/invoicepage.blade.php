<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0; }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #232323;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
        }

        table { border-collapse: collapse; width: 100%; }

        .content-wrap { padding: 0 34px; }

        /* ===== Header band ===== */
        .header-band { background-color: #14213D; padding: 26px 34px; }
        .header-band td { border: none; vertical-align: middle; }
        .header-logo { width: 50px; }
        .header-logo img { width: 42px; }

        .header-brand-name {
            color: #ffffff;
            font-size: 15px;
            font-weight: bold;
            margin: 0 0 2px 0;
        }

        .header-brand-sub {
            color: #B7BCCB;
            font-size: 9.5px;
            margin: 0;
        }

        .header-right { text-align: right; }

        .header-invoice-label {
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0 0 6px 0;
        }

        .status-chip {
            display: inline-block;
            background-color: #B8873B;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            padding: 3px 12px;
            border-radius: 3px;
        }

        /* ===== Peminjam info ===== */
        .info-section { padding: 22px 0 18px 0; }
        .info-table td { border: none; padding: 0; vertical-align: top; width: 50%; }
        .info-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #8A8578;
            margin: 0 0 2px 0;
        }
        .info-value { font-size: 12px; color: #232323; margin: 0 0 14px 0; }

        /* ===== Books table ===== */
        .buku-table { margin-bottom: 18px; }
        .buku-table th {
            background-color: #FAF7F2;
            border-bottom: 1.5px solid #14213D;
            padding: 8px 10px;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #6B6558;
            text-align: left;
        }
        .buku-table td {
            padding: 9px 10px;
            font-size: 11.5px;
            border-bottom: 1px solid #EDE9DE;
        }
        .buku-table td.center, .buku-table th.center { text-align: center; }
        .buku-table tr.even td { background-color: #FBF9F4; }

        /* ===== Summary boxes ===== */
        .summary-table { margin-bottom: 22px; }
        .summary-table td {
            border: 1px solid #EDE9DE;
            padding: 12px 14px;
            width: 33.33%;
        }
        .summary-label {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #8A8578;
            margin: 0 0 3px 0;
        }
        .summary-value { font-size: 12.5px; font-weight: bold; color: #14213D; margin: 0; }

        /* ===== Footer note ===== */
        .footer-note {
            border-top: 1px solid #EDE9DE;
            padding-top: 10px;
            margin-top: 4px;
        }

        .footer-note p {
            font-size: 9.5px;
            font-style: italic;
            color: #6B6558;
            margin: 0 0 4px 0;
        }

        .footer-note ol {
            margin: 4px 0 0 16px;
            padding: 0;
        }

        .footer-note li {
            font-size: 9.5px;
            font-style: italic;
            color: #6B6558;
            margin-bottom: 3px;
            line-height: 1.5;
        }
    </style>
</head>

<body>

    <table class="header-band">
        <tr>
            @if ($logoBase64)
            <td class="header-logo"><img src="{{ $logoBase64 }}"></td>
            @endif
            <td>
                <p class="header-brand-name">Perpustakaan Kejaksaan Tinggi Jawa Tengah</p>
                <p class="header-brand-sub">Jl. Pahlawan No.14, Pleburan, Semarang &nbsp;&middot;&nbsp; (024) 8413-985</p>
            </td>
            <td class="header-right">
                <p class="header-invoice-label">INVOICE PEMINJAMAN</p>
                <span class="status-chip">DIPINJAM</span>
            </td>
        </tr>
    </table>

    <div class="content-wrap">

        <div class="info-section">
            <table class="info-table">
                <tr>
                    <td>
                        <p class="info-label">Nama Peminjam</p>
                        <p class="info-value">{{ $peminjaman->nama }}</p>
                    </td>
                    <td>
                        <p class="info-label">NIP</p>
                        <p class="info-value">{{ $peminjaman->nip }}</p>
                    </td>
                </tr>
                <tr>
                    <td>
                        <p class="info-label">Email</p>
                        <p class="info-value">{{ $peminjaman->email }}</p>
                    </td>
                    <td>
                        <p class="info-label">No. HP</p>
                        <p class="info-value">{{ $peminjaman->telepon }}</p>
                    </td>
                </tr>
            </table>
        </div>

        <table class="buku-table">
            <thead>
                <tr>
                    <th style="width: 8%;">No</th>
                    <th>Judul Buku</th>
                    <th style="width: 20%;">No. Rak</th>
                    <th style="width: 22%;" class="center">No. Klasifikasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($peminjamans as $i => $bk)
                <tr class="{{ $i % 2 == 1 ? 'even' : '' }}">
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $bk->judul }}</td>
                    <td>{{ $bk->rak }}</td>
                    <td class="center">{{ $bk->klasifikasi }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $tglPinjam = \Carbon\Carbon::parse($peminjaman->tanggal_pinjam);
            $tglKembali = \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian);
        @endphp
        <table class="summary-table">
            <tr>
                <td>
                    <p class="summary-label">Jumlah Buku</p>
                    <p class="summary-value">{{ $peminjamans->count() }} Buku</p>
                </td>
                <td>
                    <p class="summary-label">Tanggal &amp; Jam Pinjam</p>
                    <p class="summary-value">{{ $tglPinjam->translatedFormat('d M Y, H:i') }} WIB</p>
                </td>
                <td>
                    <p class="summary-label">Batas Kembali</p>
                    <p class="summary-value">{{ $tglKembali->translatedFormat('d M Y') }}</p>
                </td>
            </tr>
        </table>

        <div class="footer-note">
            <p>Ketentuan Peminjaman:</p>
            <ol>
                <li>Invoice ini adalah bukti sah peminjaman &mdash; wajib dibawa saat mengambil dan mengembalikan buku.</li>
                <li>Masa peminjaman berlaku 14 (empat belas) hari sejak tanggal peminjaman.</li>
                <li>Buku yang hilang, rusak, atau terlambat dikembalikan akan dikenakan denda sesuai ketentuan yang berlaku.</li>
            </ol>
        </div>

    </div>

</body>

</html>
