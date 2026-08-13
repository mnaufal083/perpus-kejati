@extends('layouts.app')

@section('content')
<div class="auth-card" style="max-width: 560px; text-align: center;">
    <h1>{{ __('Selamat datang, ') }}{{ Auth::user()->name }} 👋</h1>

    @if (session('status'))
        <div class="auth-status">{{ session('status') }}</div>
    @endif

    <p style="color: var(--text-muted); font-size: 14.5px; margin: 0 0 26px 0;">
        {{ __('Kamu sudah login. Gunakan menu di bawah untuk mengelola koleksi buku dan data peminjaman.') }}
    </p>

    <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('data_buku') }}" class="auth-btn" style="display:inline-block;">{{ __('Data Buku') }}</a>
        <a href="{{ route('data_peminjaman') }}" class="auth-btn" style="display:inline-block; background-color: var(--ink);">{{ __('Data Peminjaman') }}</a>
    </div>
</div>
@endsection
