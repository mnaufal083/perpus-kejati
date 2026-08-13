@extends('layouts.app')

@section('content')
<div class="auth-card">
    <h1>{{ __('Buat Akun') }}</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-field">
            <label for="name">{{ __('Nama') }}</label>
            <input id="name" type="text" class="@error('name') is-invalid @enderror" name="name"
                value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nama lengkap">
            @error('name')
                <span class="auth-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="email">{{ __('Email') }}</label>
            <input id="email" type="email" class="@error('email') is-invalid @enderror" name="email"
                value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
            @error('email')
                <span class="auth-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">{{ __('Password') }}</label>
            <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password"
                required autocomplete="new-password" placeholder="Minimal 8 karakter">
            @error('password')
                <span class="auth-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password-confirm">{{ __('Konfirmasi Password') }}</label>
            <input id="password-confirm" type="password" name="password_confirmation" required
                autocomplete="new-password" placeholder="Ulangi password">
        </div>

        <div class="auth-submit-row" style="justify-content: flex-end;">
            <button type="submit" class="auth-btn">{{ __('Register') }}</button>
        </div>
    </form>
</div>
@endsection
