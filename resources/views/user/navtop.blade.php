<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Kejati Jawa Tengah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @if (Route::current()->getName() == 'mainpage')
    <style>
        .top-page {
            margin: 0;
            padding: 0 0 220px 0;
            background-image: linear-gradient(180deg, rgba(20, 33, 61, 0.78) 0%, rgba(20, 33, 61, 0.55) 45%, rgba(20, 33, 61, 0.92) 100%), url(images/FotoDepanKejatiJateng.jpg);
            background-size: cover;
            background-position: center;
            position: relative;
        }
    </style>
    @else
    <style>
        .top-page {
            margin: 0;
            background: var(--ink);
        }
    </style>
    @endif

    <style>
        :root {
            --ink: #14213D;
            --ink-soft: #1E2E52;
            --gold: #B8873B;
            --gold-dark: #96692A;
            --paper: #FAF7F2;
            --surface: #FFFFFF;
            --line: #E7E2D8;
            --text: #232323;
            --text-muted: #6B7280;
            --radius: 14px;
            --radius-sm: 9px;
            --shadow: 0 12px 32px -12px rgba(20, 33, 61, 0.28);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background-color: var(--paper);
            color: var(--text);
        }

        body, input, button, select, th, td, p, li {
            font-family: 'Inter', sans-serif;
        }

        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Poppins', sans-serif;
        }

        button { cursor: pointer; font-family: inherit; }
        a { color: inherit; text-decoration: none; }

        /* ===== Top nav ===== */
        .navbar-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 6%;
        }

        .navbar-row img.brand-logo {
            height: 56px;
            width: auto;
            display: block;
        }

        .top-right-contents {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .top-right-content {
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 14.5px;
            font-weight: 500;
            color: #EDEFF4;
            transition: background-color .15s ease, color .15s ease;
        }

        .top-right-content:hover {
            background-color: rgba(255, 255, 255, 0.10);
        }

        .top-right-content.active {
            background-color: var(--gold);
            color: #1B1305;
            font-weight: 600;
        }

        .top-right-content.login-btn {
            border: 1.5px solid rgba(255, 255, 255, 0.55);
        }

        /* ===== Hero (mainpage only) ===== */
        .hero-inner {
            max-width: 780px;
            margin: 60px auto 0 auto;
            text-align: center;
            padding: 0 5%;
        }

        .hero-eyebrow {
            display: inline-block;
            color: var(--gold);
            font-weight: 600;
            font-size: 13px;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .koleksi-buku-text {
            font-size: 40px;
            font-weight: 800;
            color: #fff;
            margin: 0 0 12px 0;
            line-height: 1.15;
        }

        .koleksi-buku-text .teks-ungu {
            color: var(--gold);
        }

        .hero-sub {
            color: #D6DAE6;
            font-size: 15.5px;
            margin: 0;
            font-weight: 400;
        }

        /* ===== Page header band (secondary pages: peminjaman, faq) ===== */
        .page-header-band {
            background: var(--ink);
            padding: 44px 6% 92px 6%;
            text-align: center;
        }

        .page-header-band .page-title {
            font-size: 32px;
            font-weight: 800;
            color: #fff;
            margin: 0 0 10px 0;
            line-height: 1.15;
        }

        .page-header-band .page-title .accent {
            color: var(--gold);
        }

        .page-header-band .page-sub {
            color: #D6DAE6;
            font-size: 14.5px;
            margin: 0;
            font-weight: 400;
        }

        /* ===== How it works (3-step guide) ===== */
        .how-it-works {
            max-width: 1180px;
            margin: 28px auto 0 auto;
            padding: 0 5%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .how-step {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            background: var(--surface);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: 0 1px 0 var(--line), 0 8px 24px -16px rgba(20,33,61,.15);
        }

        .how-step-number {
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--ink);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .how-step h4 {
            margin: 0 0 4px 0;
            font-size: 14.5px;
            color: var(--ink);
        }

        .how-step p {
            margin: 0;
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        @media (max-width: 760px) {
            .how-it-works { grid-template-columns: 1fr; }
        }

        /* ===== Selected books summary ===== */
        .selected-summary-wrap {
            max-width: 1180px;
            margin: 18px auto 0 auto;
            padding: 0 5%;
        }

        .selected-summary {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #FBF7EE;
            border: 1.5px dashed var(--line);
            border-radius: var(--radius-sm);
            padding: 14px 18px;
            transition: border-color .15s ease, background-color .15s ease;
        }

        .selected-summary p {
            margin: 0;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .selected-summary.has-selection {
            border: 1.5px solid var(--gold);
            background: #FBF0DC;
        }

        .selected-summary.has-selection p {
            color: var(--text);
            font-weight: 500;
        }

        /* ===== Floating search card ===== */
        .search-card-wrap {
            max-width: 1180px;
            margin: -170px auto 0 auto;
            padding: 0 5%;
            position: relative;
            z-index: 5;
        }

        .search-card-wrap.compact {
            margin-top: -56px;
        }

        .search-card {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 28px 30px 22px 30px;
        }

        .text-pencarian {
            margin: 0 0 16px 0;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .08em;
            color: var(--text-muted);
        }

        .search-fields {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .searches {
            flex: 1 1 150px;
            min-width: 140px;
        }

        .search-text {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-muted);
            margin: 0 0 6px 2px;
        }

        .search-field {
            width: 100%;
            height: 40px;
            border: 1.5px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 0 12px;
            font-size: 14px;
            background: var(--paper);
            transition: border-color .15s ease;
        }

        .search-field:focus {
            outline: none;
            border-color: var(--gold);
            background: #fff;
        }

        .search-buttons {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            margin: 20px 0 0 0;
        }

        .search-button {
            height: 40px;
            padding: 0 22px;
            border-radius: var(--radius-sm);
            border: none;
            font-size: 14px;
            font-weight: 600;
            transition: filter .15s ease;
        }

        .search-button:hover { filter: brightness(0.94); }

        #search-button-search {
            background-color: var(--gold);
            color: #ffffff;
        }

        #search-button-reset {
            background-color: var(--paper);
            color: var(--text);
            border: 1.5px solid var(--line);
        }

        /* ===== Category filter chips ===== */
        .kategori-chip-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
        }

        .kategori-chip-label {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-muted);
            margin-right: 4px;
        }

        .kategori-chip {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 999px;
            border: 1.5px solid var(--line);
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text);
            background: var(--paper);
            transition: all .15s ease;
        }

        .kategori-chip:hover { border-color: var(--gold); color: var(--ink); }

        .kategori-chip.active {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
        }

        /* ===== Stat row & Buku Terbaru (Beranda) ===== */
        .beranda-extra {
            max-width: 1180px;
            margin: 36px auto 0 auto;
            padding: 0 5%;
        }

        .stat-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--surface);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: 0 1px 0 var(--line), 0 8px 24px -16px rgba(20,33,61,.15);
        }

        .stat-box .material-symbols-outlined {
            color: var(--gold);
            font-size: 26px;
        }

        .stat-box strong {
            display: block;
            font-size: 18px;
            color: var(--ink);
            font-family: 'Poppins', sans-serif;
        }

        .stat-box span {
            font-size: 12px;
            color: var(--text-muted);
        }

        .newest-books-heading {
            font-size: 15px;
            color: var(--ink);
            margin: 0 0 12px 0;
        }

        .newest-books-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .newest-book-card {
            background: var(--surface);
            border-radius: var(--radius-sm);
            padding: 16px;
            box-shadow: 0 1px 0 var(--line), 0 6px 18px -14px rgba(20,33,61,.15);
        }

        .newest-book-badge {
            display: inline-block;
            background: #FBF0DC;
            color: var(--gold-dark);
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }

        .newest-book-title {
            margin: 0 0 2px 0;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text);
        }

        .newest-book-author {
            margin: 0;
            font-size: 12px;
            color: var(--text-muted);
        }

        @media (max-width: 760px) {
            .stat-row { grid-template-columns: 1fr; }
            .newest-books-grid { grid-template-columns: 1fr 1fr; }
        }

        /* ===== Book listing section ===== */
        .tabel-buku {
            max-width: 1180px;
            margin: 36px auto 0 auto;
            padding: 0 5% 20px 5%;
        }

        .daftar-buku {
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 4px 0;
        }

        .daftar-buku-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin: 0 0 4px 0;
        }

        .daftar-buku { margin: 0; }

        .total-koleksi-badge {
            display: inline-block;
            background: #FBF0DC;
            color: var(--gold-dark);
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
        }

        .listing-toolbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin: 8px 0 18px 0;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .listing-toolbar select {
            border: 1.5px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 6px 10px;
            font-size: 13.5px;
            background: #fff;
            margin: 0 4px;
        }

        .book-table-wrap {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: 0 1px 0 var(--line), 0 8px 24px -16px rgba(20,33,61,.18);
            overflow-x: auto;
            overflow-y: hidden;
        }

        table.book-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        .book-table thead th {
            text-align: left;
            font-size: 12px;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 700;
            padding: 14px 16px;
            border-bottom: 1.5px solid var(--line);
            background: #FBFAF7;
            white-space: nowrap;
        }

        .book-table td {
            padding: 14px 16px;
            font-size: 14px;
            border-bottom: 1px solid var(--line);
            color: var(--text);
        }

        .book-table tbody tr:last-child td { border-bottom: none; }
        .book-table tbody tr:hover { background: #FBF7EE; }
        .book-table td.center, .book-table th.center { text-align: center; }

        /* Mobile card fallback */
        @media (max-width: 760px) {
            .book-table thead { display: none; }
            .book-table, .book-table tbody, .book-table tr, .book-table td {
                display: block;
                width: 100%;
            }
            .book-table { min-width: 0; }
            .book-table tr {
                padding: 14px 16px;
                border-bottom: 1px solid var(--line);
            }
            .book-table td {
                border: none;
                padding: 3px 0;
            }
            .book-table td::before {
                content: attr(data-label);
                display: block;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .05em;
                color: var(--text-muted);
                margin-bottom: 2px;
            }
        }

        .bottom-buttons {
            margin: 22px 0 60px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: space-between;
            align-items: center;
        }

        #peminjaman-buku {
            background-color: var(--ink);
            padding: 11px 28px;
            color: #fff;
            border: none;
            border-radius: 999px;
            font-weight: 600;
            font-size: 14px;
        }

        #peminjaman-buku:hover { background-color: var(--ink-soft); }

        #bottom-right {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 4px;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        #bottom-right p { margin: 0 10px 0 0; }

        .tabel-nomor {
            border: none;
            background-color: transparent;
            font-weight: 600;
            color: var(--text);
            padding: 6px 10px;
            border-radius: 8px;
        }

        .tabel-nomor:hover { background-color: var(--line); }

        #nomor-terpilih {
            background-color: var(--gold);
            color: #fff;
        }

        #tabel-selanjutnya, #tabel-sebelumnya {
            border-radius: 999px;
            border: 1.5px solid var(--line);
            background: #fff;
            padding: 7px 16px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text);
        }

        #tabel-selanjutnya:hover, #tabel-sebelumnya:hover { border-color: var(--gold); }

        /* ===== Form Peminjaman (peminjamanpage) ===== */
        .form-peminjaman {
            background-color: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .form-peminjaman-split {
            background-color: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            display: grid;
            grid-template-columns: 300px 1fr;
            overflow: hidden;
        }

        .form-side-panel {
            background: linear-gradient(160deg, var(--ink) 0%, var(--ink-soft) 100%);
            color: #fff;
            padding: 34px 28px;
            display: flex;
            flex-direction: column;
        }

        .form-side-icon {
            font-size: 34px;
            color: var(--gold);
            margin-bottom: 14px;
        }

        .form-side-panel h3 {
            margin: 0 0 8px 0;
            font-size: 19px;
        }

        .form-side-panel p {
            margin: 0 0 22px 0;
            font-size: 13.5px;
            color: #C7CCDA;
            line-height: 1.6;
        }

        .form-side-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-side-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12.5px;
            color: #D6DAE6;
            line-height: 1.5;
        }

        .form-side-list .material-symbols-outlined {
            color: var(--gold);
            font-size: 19px;
            flex-shrink: 0;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-with-icon .material-symbols-outlined {
            position: absolute;
            left: 12px;
            font-size: 18px;
            color: var(--text-muted);
            pointer-events: none;
        }

        .input-with-icon .isian-peminjaman {
            padding-left: 40px;
        }

        @media (max-width: 760px) {
            .form-peminjaman-split { grid-template-columns: 1fr; }
        }

        .peminjaman-contents {
            max-width: 760px;
            margin: 0 auto;
            padding: 34px 5% 40px 5%;
        }

        .peminjaman-contents h2 {
            font-size: 20px;
            margin: 0 0 22px 0;
            color: var(--ink);
        }

        .peminjaman-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 20px;
        }

        .field-group {
            display: flex;
            flex-direction: column;
        }

        .teks-peminjaman {
            font-weight: 600;
            color: var(--text-muted);
            font-size: 12.5px;
            margin: 0 0 6px 2px;
        }

        .isian-peminjaman {
            width: 100%;
            height: 42px;
            border-radius: var(--radius-sm);
            padding: 0 14px;
            border: 1.5px solid var(--line);
            font-size: 14px;
            background: var(--paper);
        }

        .isian-peminjaman:focus {
            outline: none;
            border-color: var(--gold);
            background: #fff;
        }

        /* Book selection checkbox */
        .book-checkbox {
            width: 18px;
            height: 18px;
            accent-color: var(--gold);
            cursor: pointer;
        }

        #kirim-placement {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 12px;
        }

        #kirim-peminjaman {
            border: none;
            margin: 20px 0 30px 0;
            border-radius: 999px;
            background-color: var(--gold);
            color: #fff;
            font-size: 14.5px;
            font-weight: 600;
            padding: 11px 28px;
        }

        .reset-peminjaman {
            border: 1.5px solid var(--line);
            margin: 20px 0 30px 0;
            border-radius: 999px;
            background-color: #fff;
            font-size: 14.5px;
            font-weight: 600;
            padding: 11px 28px;
        }

        /* ===== FAQ ===== */
        #pertanyaans {
            margin: 60px 15%;
        }

        .pertanyaans {
            width: 100%;
            box-sizing: border-box;
            border: none;
            min-height: 56px;
            margin: 14px 0;
            padding: 14px 22px;
            background-color: var(--surface);
            box-shadow: 0 1px 0 var(--line), 0 8px 24px -16px rgba(20,33,61,.15);
            border-radius: var(--radius-sm);
            font-weight: 600;
            color: var(--text);
        }

        /* ===== Footer ===== */
        footer {
            padding: 0;
            background-color: var(--ink);
            color: #EDEFF4;
        }

        .footer-content {
            margin: 0 auto;
            max-width: 1100px;
            padding: 48px 5% 26px 5%;
        }

        .footer-top-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .footer-brand img { height: 44px; width: auto; }

        .footer-org-name {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 18px;
            color: #fff;
        }

        .footer-social {
            display: flex;
            gap: 10px;
        }

        .footer-social a {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: .92;
            transition: opacity .15s ease, transform .15s ease;
        }

        .footer-social a:hover {
            opacity: 1;
            transform: translateY(-2px);
        }

        .footer-social a img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .footer-tagline {
            margin: 18px 0 0 0;
            color: #B7BCCB;
            font-size: 14px;
            font-style: italic;
            max-width: 560px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 30px;
            margin-top: 34px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.14);
        }

        .footer-map-card { display: flex; flex-direction: column; }

        .footer-map-frame {
            border-radius: var(--radius);
            overflow: hidden;
            height: 220px;
            width: 100%;
        }

        .footer-map-frame iframe { width: 100%; height: 100%; border: 0; }

        .footer-map-caption {
            margin: 10px 0 0 2px;
            font-size: 12.5px;
            color: #9CA3B4;
        }

        .footer-contact-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .footer-contact-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .footer-contact-item .material-symbols-outlined {
            color: var(--gold);
            font-size: 20px;
            margin-top: 2px;
        }

        .footer-contact-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #9CA3B4;
            margin-bottom: 2px;
        }

        .footer-contact-item p {
            margin: 0;
            font-size: 14px;
            color: #EDEFF4;
            line-height: 1.5;
        }

        .footer-contact-item p a { color: #EDEFF4; text-decoration: underline; }

        .footer-bottom-bar {
            margin-top: 36px;
            padding-top: 18px;
            border-top: 1px solid rgba(255,255,255,0.14);
            font-size: 12.5px;
            color: #8891A3;
        }

        @media (max-width: 720px) {
            .footer-grid { grid-template-columns: 1fr; }
        }

        /* ===== Utility ===== */
        .text-center { text-align: center; }
        .display-flex-center { display: flex; justify-content: center; }
        .display-flex-between { display: flex; justify-content: space-between; align-items: center; }
        .no-margin { margin: 0; }
        .underline { text-decoration: underline; }
    </style>
</head>

<body class="antialiased">
    <div class="no-margin">
        <div class="top-page">
            <div class="navbar-row">
                <div>
                    <a href='/mainpage'>
                        <img class="brand-logo" src="images/logo-kejati.png" alt="Logo Kejati Jawa Tengah">
                    </a>
                </div>
                <div class="top-right-contents">
                    <a class="top-right-content {{ Route::current()->getName() == 'mainpage' ? 'active' : '' }}" href="/mainpage">Beranda</a>
                    <a class="top-right-content {{ Request::is('peminjamanpage*') ? 'active' : '' }}" id="btn-delete-storage" href="/peminjamanpage">Peminjaman</a>
                    <a class="top-right-content {{ Request::is('faqpage*') ? 'active' : '' }}" href="/faqpage">FAQ</a>
                    @guest
                        <a class="top-right-content login-btn" href="/login">Login</a>
                    @else
                        <span class="top-right-content login-btn" style="position: relative; cursor: pointer;" onclick="document.getElementById('public-auth-dropdown').classList.toggle('open')">
                            {{ Auth::user()->name }}
                            <div id="public-auth-dropdown" style="display:none; position:absolute; right:0; top:38px; background:#fff; border-radius:10px; box-shadow:0 8px 24px -8px rgba(20,33,61,.3); min-width:160px; padding:6px; z-index:20;">
                                <a href="{{ route('home') }}" style="display:block; padding:9px 14px; color:#232323; border-radius:6px; font-weight:500;">Dashboard</a>
                                <a href="{{ route('logout') }}" style="display:block; padding:9px 14px; color:#232323; border-radius:6px; font-weight:500;"
                                    onclick="event.preventDefault(); document.getElementById('public-logout-form').submit();">Logout</a>
                                <form id="public-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                                    @csrf
                                </form>
                            </div>
                        </span>
                    @endguest
                </div>
            </div>

            @if (Route::current()->getName() == 'mainpage')
            <div class="hero-inner">
                <span class="hero-eyebrow">Perpustakaan Digital</span>
                <h2 class="koleksi-buku-text">KOLEKSI <span class="teks-ungu">BUKU</span></h2>
                <p class="hero-sub">Kejaksaan Tinggi Jawa Tengah — cari dan ajukan peminjaman buku dari katalog kami.</p>
            </div>
            @endif
        </div>
    </div>

    @yield('content')

    <footer class="no-margin">
        <div class="footer-content">
            <div class="footer-top-row">
                <div class="footer-brand">
                    <img src="images/logo-kejati-footer.png" alt="Logo Kejaksaan Tinggi Jawa Tengah">
                    <span class="footer-org-name">Kejaksaan Tinggi Jawa Tengah</span>
                </div>
                <div class="footer-social">
                    <a href="https://www.facebook.com/KejatiJateng/" target="_blank" aria-label="Facebook"><img src="images/Facebook.png" alt="Facebook"></a>
                    <a href="https://mobile.twitter.com/kejati_jateng" target="_blank" aria-label="Twitter"><img src="images/Twitter.png" alt="Twitter"></a>
                    <a href='https://www.instagram.com/kejatijateng' target="_blank" aria-label="Instagram"><img src="images/Instagram.png" alt="Instagram"></a>
                    <a href='https://youtube.com/@kejaksaantinggijawatengah2021' target="_blank" aria-label="Youtube"><img src="images/Youtube.png" alt="Youtube"></a>
                </div>
            </div>

            <p class="footer-tagline">"Menjadi Lembaga Penegak Hukum yang Profesional, Proporsional, dan Akuntabel"</p>

            <div class="footer-grid">
                <div class="footer-map-card">
                    <div class="footer-map-frame">
                        <iframe frameborder="0"
                            src="https://www.google.com/maps/embed/v1/place?q=Kejaksaan+Tinggi+Jawa+Tengah,+Jalan+Pahlawan,+Pleburan,+Semarang+City,+Central+Java,+Indonesia&key=AIzaSyBFw0Qbyq9zTFTd-tUY6dZWTgaQzuU17R8"></iframe>
                    </div>
                    <p class="footer-map-caption">Kejaksaan Tinggi Jawa Tengah — Jl. Pahlawan No.14, Semarang</p>
                </div>

                <div class="footer-contact-list">
                    <div class="footer-contact-item">
                        <span class="material-symbols-outlined">location_on</span>
                        <div>
                            <span class="footer-contact-label">Alamat</span>
                            <p>Jl. Pahlawan No.14, Pleburan, Kec. Semarang Sel., Kota Semarang, Jawa Tengah 50241</p>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <span class="material-symbols-outlined">call</span>
                        <div>
                            <span class="footer-contact-label">Telepon</span>
                            <p>(024) 8413-985</p>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <span class="material-symbols-outlined">print</span>
                        <div>
                            <span class="footer-contact-label">Fax</span>
                            <p>(024) 8311-850</p>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <span class="material-symbols-outlined">language</span>
                        <div>
                            <span class="footer-contact-label">Website</span>
                            <p><a href="https://kejati-jawatengah.kejaksaan.go.id" target="_blank">kejati-jawatengah.kejaksaan.go.id</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom-bar">
                <span>&copy; {{ date('Y') }} Perpustakaan Kejaksaan Tinggi Jawa Tengah</span>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById("btn-delete-storage").addEventListener("click", function(){
            localStorage.removeItem("selected_ids");
            location.reload();
        });
    </script>

    <style>
        #public-auth-dropdown.open { display: block !important; }
    </style>
    <script>
        document.addEventListener('click', function (e) {
            const dd = document.getElementById('public-auth-dropdown');
            if (!dd) return;
            if (!e.target.closest('.login-btn')) {
                dd.classList.remove('open');
            }
        });
    </script>
</body>
</html>
