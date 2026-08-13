<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Perpustakaan Kejati Jawa Tengah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        :root {
            --ink: #14213D;
            --ink-soft: #1E2E52;
            --gold: #B8873B;
            --paper: #FAF7F2;
            --surface: #FFFFFF;
            --line: #E7E2D8;
            --text: #232323;
            --text-muted: #6B7280;
            --radius: 14px;
            --radius-sm: 9px;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background-color: var(--paper);
            color: var(--text);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        h1, h2, h3, h4 { font-family: 'Poppins', sans-serif; }
        a { text-decoration: none; }

        .auth-nav {
            background-color: var(--ink);
            padding: 16px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .auth-nav img { height: 54px; }

        .auth-nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .auth-nav-links a, .auth-nav-links .dropdown-toggle {
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 14.5px;
            font-weight: 500;
            color: #EDEFF4;
            transition: background-color .15s ease;
            cursor: pointer;
        }

        .auth-nav-links a:hover, .auth-nav-links .dropdown-toggle:hover {
            background-color: rgba(255,255,255,0.10);
        }

        .auth-nav-links a.gold-btn {
            background-color: var(--gold);
            color: #fff;
            font-weight: 600;
        }

        .auth-main {
            display: flex;
            justify-content: center;
            padding: 64px 5% 80px 5%;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: 0 12px 32px -12px rgba(20,33,61,.22);
            padding: 36px 34px;
        }

        .auth-card h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
            margin: 0 0 26px 0;
            text-align: center;
        }

        .auth-field { margin-bottom: 18px; }

        .auth-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .auth-field input {
            width: 100%;
            height: 42px;
            border: 1.5px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 0 14px;
            font-size: 14px;
            font-family: inherit;
            background: var(--paper);
        }

        .auth-field input:focus {
            outline: none;
            border-color: var(--gold);
            background: #fff;
        }

        .auth-field input.is-invalid { border-color: #C0392B; }

        .auth-error {
            display: block;
            color: #C0392B;
            font-size: 12.5px;
            margin-top: 5px;
        }

        .auth-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .auth-submit-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .auth-btn {
            background-color: var(--gold);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 11px 30px;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .auth-btn:hover { filter: brightness(0.95); }

        .auth-link {
            font-size: 13px;
            color: var(--text-muted);
        }

        .auth-link:hover { color: var(--ink); text-decoration: underline; }

        .auth-status {
            background: #EAF6EC;
            color: #1F6D2C;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            margin-bottom: 18px;
        }
    </style>
</head>

<body>
    <nav class="auth-nav">
        <a href="{{ url('/') }}">
            <img src="/images/logo-kejati.png" alt="Logo Kejati Jawa Tengah">
        </a>

        <div class="auth-nav-links">
            @guest
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">{{ __('Register') }}</a>
                @endif
                @if (Route::has('login'))
                    <a class="gold-btn" href="{{ route('login') }}">{{ __('Login') }}</a>
                @endif
            @else
                <span class="dropdown-toggle" onclick="document.getElementById('auth-dropdown').classList.toggle('show')" style="position: relative;">
                    {{ Auth::user()->name }}
                    <div id="auth-dropdown" class="show" style="display:none; position:absolute; right:0; top:38px; background:#fff; border-radius:10px; box-shadow:0 8px 24px -8px rgba(20,33,61,.3); min-width:160px; padding:6px; z-index:20;">
                        <a href="{{ route('home') }}" style="display:block; padding:9px 14px; color:#232323; border-radius:6px; font-weight:500;">
                            {{ __('Dashboard') }}
                        </a>
                        <a href="{{ route('logout') }}" style="display:block; padding:9px 14px; color:#232323; border-radius:6px; font-weight:500;"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </div>
                </span>
            @endguest
        </div>
    </nav>

    <main class="auth-main">
        @yield('content')
    </main>

    <style>
        #auth-dropdown.show { display: none; }
        .dropdown-toggle:focus + #auth-dropdown,
        #auth-dropdown.open { display: block !important; }
    </style>
    <script>
        document.addEventListener('click', function (e) {
            const dd = document.getElementById('auth-dropdown');
            if (!dd) return;
            const toggle = e.target.closest('.dropdown-toggle');
            if (toggle) {
                dd.classList.toggle('open');
            } else if (!e.target.closest('#auth-dropdown')) {
                dd.classList.remove('open');
            }
        });
    </script>
</body>

</html>
