<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'POS Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <style>
        /* ── CSS Variables ─────────────────────────────── */
        :root {
            --body-bg:      #0a0a0a;
            --left-bg:      #0d0d0d;
            --left-border:  #1f1f1f;
            --right-bg:     #0a0a0a;
            --brand-name:   #f0f0f0;
            --brand-desc:   #4b5563;
            --feat-icon-bg: #052e16;
            --feat-icon-bd: #166534;
            --feat-icon-cl: #22c55e;
            --feat-text:    #6b7280;
            --ver-text:     #1f2937;
        }
        html.light {
            --body-bg:      #f0f0f0;
            --left-bg:      #ffffff;
            --left-border:  #e8e8e8;
            --right-bg:     #f0f0f0;
            --brand-name:   #0a0a0a;
            --brand-desc:   #6b7280;
            --feat-icon-bg: rgba(22,163,74,0.08);
            --feat-icon-bd: rgba(22,163,74,0.2);
            --feat-icon-cl: #16a34a;
            --feat-text:    #52525b;
            --ver-text:     #9ca3af;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--body-bg);
            min-height: 100vh;
            transition: background 0.3s ease;
        }

        .guest-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
            overflow: hidden;
        }

        /* ── Panel Kiri ────────────────────────────────── */
        .panel-left {
            width: 41.666%;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px;
            background: var(--left-bg);
            border-right: 0.5px solid var(--left-border);
            transition: background 0.3s, border-color 0.3s;
        }

        .logo-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px; height: 48px;
            border-radius: 14px;
            background: #16a34a;
            margin-bottom: 20px;
            flex-shrink: 0;
        }

        .brand-title {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -0.8px;
            color: var(--brand-name);
            transition: color 0.3s;
        }

        .brand-desc {
            margin-top: 10px;
            font-size: 13px;
            line-height: 1.65;
            color: var(--brand-desc);
            max-width: 240px;
            font-weight: 300;
            transition: color 0.3s;
        }

        .feat-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 36px;
        }

        .feat-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feat-icon {
            width: 32px; height: 32px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            background: var(--feat-icon-bg);
            border: 0.5px solid var(--feat-icon-bd);
            color: var(--feat-icon-cl);
            transition: background 0.3s, border-color 0.3s, color 0.3s;
        }

        .feat-text {
            font-size: 13px;
            color: var(--feat-text);
            transition: color 0.3s;
        }

        .ver-badge {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .ver-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #16a34a;
        }
        .ver-label {
            font-size: 11px;
            color: var(--ver-text);
            transition: color 0.3s;
        }

        /* ── Panel Kanan ───────────────────────────────── */
        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
            background: var(--right-bg);
            transition: background 0.3s;
            position: relative;
        }

        .panel-right-inner {
            width: 100%;
            max-width: 360px;
        }

        /* ── Theme Toggle ──────────────────────────────── */
        #themeToggle {
            position: fixed;
            top: 20px; right: 20px;
            width: 38px; height: 38px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            z-index: 50;
            transition: all 0.2s;
        }
        html:not(.light) #themeToggle {
            background: #111;
            border: 1px solid #1c1c1c;
            color: #6b7280;
        }
        html.light #themeToggle {
            background: #fff;
            border: 1px solid #e0e0e0;
            color: #16a34a;
        }
        #themeToggle:hover {
            border-color: #16a34a !important;
            background: rgba(22,163,74,0.1) !important;
        }
        html:not(.light) #iconMoon { display: none; }
        html:not(.light) #iconSun  { display: block; }
        html.light #iconSun  { display: none; }
        html.light #iconMoon { display: block; }

        @keyframes dot-pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.35; }
        }
    </style>
</head>
<body class="antialiased">

    {{-- Theme Toggle (fixed, selalu terlihat) --}}
    <button id="themeToggle" onclick="toggleTheme()" title="Toggle tema">
        <svg id="iconSun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <circle cx="12" cy="12" r="5"/>
            <line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
            <line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
        </svg>
        <svg id="iconMoon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
    </button>

    <main class="guest-layout">

        {{-- Panel Kiri: Branding --}}
        <div class="panel-left">
            <div>
                <div class="logo-box">
                    <i class="ri-store-3-line text-2xl text-white"></i>
                </div>

                <h1 class="brand-title">POS<br>Laravel</h1>
                <p class="brand-desc">
                    Sistem kasir modern berbasis peran &amp; username. Kelola bisnis Anda dari satu dasbor terpadu.
                </p>

                <div class="feat-list">
                    @foreach([
                        ['ri-user-settings-line', 'Manajemen multi-role &amp; pengguna'],
                        ['ri-bar-chart-2-line',   'Laporan &amp; analitik real-time'],
                        ['ri-stack-line',          'Manajemen stok &amp; inventory'],
                        ['ri-calculator-line',     'Point of sale terintegrasi'],
                    ] as [$icon, $label])
                        <div class="feat-item">
                            <div class="feat-icon">
                                <i class="{{ $icon }}" style="font-size:14px;"></i>
                            </div>
                            <span class="feat-text">{!! $label !!}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="ver-badge">
                <div class="ver-dot"></div>
                <span class="ver-label">v1.0.0 · POS Laravel</span>
            </div>
        </div>

        {{-- Panel Kanan: Form --}}
        <div class="panel-right">
            <div class="panel-right-inner">
                @yield('content')
            </div>
        </div>

    </main>

    <script>
        function toggleTheme() {
            const isLight = document.documentElement.classList.toggle('light');
            localStorage.setItem('pos-theme', isLight ? 'light' : 'dark');
        }

        // Init
        if (localStorage.getItem('pos-theme') === 'light') {
            document.documentElement.classList.add('light');
        }
    </script>
</body>
</html>