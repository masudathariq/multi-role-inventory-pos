@extends('layouts.guest')

@section('content')

{{-- Brand Tag --}}
<div class="login-header">
    <div class="login-tag">
        <span class="login-tag-dot"></span>
        <span>POS System</span>
    </div>
    <h2 class="login-heading">Masuk ke akun</h2>
    <p class="login-sub">Gunakan username &amp; password Anda untuk melanjutkan.</p>
</div>

<form method="POST" action="{{ route('login') }}" class="login-form">
    @csrf

    {{-- Username --}}
    <div class="login-field">
        <label for="username" class="login-label">Username</label>
        <div class="login-inp-wrap">
            <span class="login-inp-icon" id="iconUser">
                <i class="ri-user-line"></i>
            </span>
            <input id="username" name="username" type="text"
                   value="{{ old('username') }}" required autofocus
                   placeholder="Masukkan username"
                   class="login-inp"
                   onfocus="focusField('iconUser',this)"
                   onblur="blurField('iconUser',this)">
        </div>
        @error('username')
            <p class="login-error"><i class="ri-error-warning-line"></i> {{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div class="login-field">
        <label for="password" class="login-label">Password</label>
        <div class="login-inp-wrap">
            <span class="login-inp-icon" id="iconLock">
                <i class="ri-lock-line"></i>
            </span>
            <input id="password" name="password" type="password" required
                   placeholder="••••••••"
                   class="login-inp login-inp-pw"
                   onfocus="focusField('iconLock',this)"
                   onblur="blurField('iconLock',this)">
            <button type="button" class="login-eye" onclick="togglePassword()" title="Tampilkan password">
                <i id="eyeIcon" class="ri-eye-line"></i>
            </button>
        </div>
        @error('password')
            <p class="login-error"><i class="ri-error-warning-line"></i> {{ $message }}</p>
        @enderror
    </div>

    {{-- Remember --}}
    <div class="login-remember-row" onclick="toggleRemember()">
        <div class="login-chk" id="customCheck">
            <svg id="checkMark" style="display:none;" width="10" height="10" viewBox="0 0 12 12"
                 fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="2,6 5,9 10,3"/>
            </svg>
        </div>
        <input type="checkbox" name="remember" id="rememberInput" style="display:none;">
        <span class="login-remember-text">Ingat saya di perangkat ini</span>
    </div>

    {{-- Submit --}}
    <button type="submit" class="login-btn">
        <span style="position:relative;z-index:1;">Masuk ke Sistem</span>
        <span class="login-btn-shine"></span>
    </button>

    {{-- Divider --}}
    <div class="login-divider">
        <div class="login-divline"></div>
        <span class="login-divtxt">atau</span>
        <div class="login-divline"></div>
    </div>

    <p class="login-footer">Butuh bantuan? Hubungi administrator sistem</p>
</form>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap');

    /* ── Login CSS Variables — sync dengan html.light di guest.blade.php ── */
    :root {
        --lc-card:      #0d0d0d;
        --lc-card-bd:   #1c1c1c;
        --lc-card-sh:   0 0 60px rgba(0,0,0,.8);
        --lc-label:     #16a34a;
        --lc-inp-bg:    #0a0a0a;
        --lc-inp-bd:    #1c1c1c;
        --lc-inp-text:  #e5e7eb;
        --lc-inp-ph:    #2e2e2e;
        --lc-icon:      #4b5563;
        --lc-heading:   #f0f0f0;
        --lc-sub:       #6b7280;
        --lc-remember:  #6b7280;
        --lc-chk-bg:    #0a0a0a;
        --lc-chk-bd:    #1c1c1c;
        --lc-divline:   #1a1a1a;
        --lc-divtxt:    #2e2e2e;
        --lc-footer:    #2e2e2e;
    }
    html.light {
        --lc-card:      #ffffff;
        --lc-card-bd:   #e5e5e5;
        --lc-card-sh:   0 4px 40px rgba(0,0,0,.06), 0 1px 3px rgba(0,0,0,.04);
        --lc-label:     #16a34a;
        --lc-inp-bg:    #ffffff;
        --lc-inp-bd:    #e0e0e0;
        --lc-inp-text:  #0a0a0a;
        --lc-inp-ph:    #b0b0b0;
        --lc-icon:      #16a34a;
        --lc-heading:   #0a0a0a;
        --lc-sub:       #374151;
        --lc-remember:  #374151;
        --lc-chk-bg:    #ffffff;
        --lc-chk-bd:    #d0d0d0;
        --lc-divline:   #e0e0e0;
        --lc-divtxt:    #b0b0b0;
        --lc-footer:    #b0b0b0;
    }

    /* ── Card ── */
    .panel-right-inner > * { position: relative; }

    .login-header {
        margin-bottom: 28px;
    }

    .login-tag {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 10px; border-radius: 20px; margin-bottom: 14px;
        background: rgba(22,163,74,0.08); border: 1px solid rgba(22,163,74,0.15);
    }
    .login-tag-dot {
        width: 6px; height: 6px; border-radius: 50%; background: #22c55e;
        animation: dot-pulse 2s infinite;
    }
    .login-tag span { font-size: 10px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: #16a34a; }

    .login-heading {
        font-family: 'Syne', sans-serif;
        font-size: 22px; font-weight: 700;
        letter-spacing: -0.5px; line-height: 1.2;
        color: var(--lc-heading);
        transition: color .3s;
    }
    .login-sub {
        margin-top: 6px; font-size: 13px; font-weight: 300; line-height: 1.55;
        color: var(--lc-sub); transition: color .3s;
    }

    .login-form { display: flex; flex-direction: column; gap: 0; }

    .login-field { margin-bottom: 16px; }

    .login-label {
        display: block; font-size: 10px; font-weight: 700;
        letter-spacing: .1em; text-transform: uppercase; margin-bottom: 7px;
        color: var(--lc-label); transition: color .3s;
    }

    .login-inp-wrap { position: relative; }

    .login-inp-icon {
        position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
        pointer-events: none; font-size: 15px;
        color: var(--lc-icon); transition: color .2s;
    }

    .login-inp {
        width: 100%; border-radius: 12px;
        padding: 11px 14px 11px 38px;
        font-size: 13.5px; font-family: 'DM Sans', sans-serif;
        background: var(--lc-inp-bg);
        border: 1px solid var(--lc-inp-bd);
        color: var(--lc-inp-text);
        outline: none;
        transition: border-color .2s, box-shadow .2s, background .3s, color .3s;
    }
    .login-inp::placeholder { color: var(--lc-inp-ph); }
    .login-inp-pw { padding-right: 40px; }

    .login-eye {
        position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
        background: none; border: none; cursor: pointer;
        font-size: 15px; color: var(--lc-icon);
        transition: color .2s; padding: 2px;
    }
    .login-eye:hover { color: #16a34a; }

    .login-error {
        margin-top: 6px; display: flex; align-items: center; gap: 4px;
        font-size: 11px; color: #f87171;
    }

    .login-remember-row {
        display: flex; align-items: center; gap: 8px;
        cursor: pointer; user-select: none;
        margin: 2px 0 18px;
    }
    .login-chk {
        width: 16px; height: 16px; border-radius: 5px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        background: var(--lc-chk-bg); border: 1px solid var(--lc-chk-bd);
        transition: all .15s;
    }
    .login-remember-text {
        font-size: 12px; color: var(--lc-remember); transition: color .3s;
    }

    .login-btn {
        width: 100%; border-radius: 12px; padding: 13px;
        font-size: 14px; font-weight: 600; font-family: 'DM Sans', sans-serif;
        color: #fff; border: none; cursor: pointer;
        background: #16a34a; position: relative; overflow: hidden;
        letter-spacing: .01em;
        transition: background .2s, transform .1s, box-shadow .2s;
    }
    .login-btn:hover {
        background: #15803d;
        transform: translateY(-1px);
        box-shadow: 0 4px 20px rgba(22,163,74,.3);
    }
    .login-btn:active { transform: translateY(0); }
    .login-btn-shine {
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,.08) 0%, transparent 60%);
        pointer-events: none;
    }

    .login-divider {
        display: flex; align-items: center; gap: 12px; margin: 18px 0;
    }
    .login-divline { flex: 1; height: 1px; background: var(--lc-divline); transition: background .3s; }
    .login-divtxt { font-size: 11px; color: var(--lc-divtxt); transition: color .3s; }

    .login-footer {
        text-align: center; font-size: 11px; line-height: 1.6;
        color: var(--lc-footer); transition: color .3s;
    }

    @keyframes dot-pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.35; }
    }
</style>

<script>
    let pwVisible = false;
    function togglePassword() {
        pwVisible = !pwVisible;
        const inp = document.getElementById('password');
        const ico = document.getElementById('eyeIcon');
        inp.type = pwVisible ? 'text' : 'password';
        ico.className = pwVisible ? 'ri-eye-off-line' : 'ri-eye-line';
    }

    function focusField(iconId, input) {
        document.getElementById(iconId).style.color = '#16a34a';
        input.style.borderColor = '#16a34a';
        input.style.boxShadow   = '0 0 0 3px rgba(22,163,74,0.1)';
    }
    function blurField(iconId, input) {
        document.getElementById(iconId).style.color = '';
        input.style.borderColor = '';
        input.style.boxShadow   = 'none';
    }

    let rememberChecked = false;
    function toggleRemember() {
        rememberChecked = !rememberChecked;
        const box   = document.getElementById('customCheck');
        const mark  = document.getElementById('checkMark');
        const input = document.getElementById('rememberInput');
        box.style.background  = rememberChecked ? '#16a34a' : '';
        box.style.borderColor = rememberChecked ? '#16a34a' : '';
        mark.style.display    = rememberChecked ? 'block' : 'none';
        input.checked         = rememberChecked;
    }
</script>
@endsection