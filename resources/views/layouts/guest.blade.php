<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Portal — {{ config('app.name', 'GymPulse') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; height: 100vh; display: flex; }
        .left-panel {
            width: 44%;
            background: #141410;
            display: flex;
            flex-direction: column;
            padding: 32px 40px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 20% 80%, rgba(74,103,65,0.3) 0%, transparent 60%);
        }
        .logo-area { display: flex; align-items: center; gap: 10px; position: relative; z-index: 1; }
        .logo-mark { width: 36px; height: 36px; background: #4a6741; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: #fff; }
        .logo-name { font-size: 15px; font-weight: 600; color: #fff; }
        .quote-area { margin-top: auto; margin-bottom: auto; position: relative; z-index: 1; }
        .quote-line { width: 32px; height: 2px; background: #4a6741; margin-bottom: 28px; }
        .quote-text { font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 400; line-height: 1.4; color: #f0ede6; }
        .quote-author { font-size: 10.5px; font-weight: 600; letter-spacing: 0.12em; color: #6b6b5e; text-transform: uppercase; margin-top: 20px; }
        .right-panel {
            flex: 1;
            background: #fafaf7;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .login-box { width: 100%; max-width: 440px; }
        .portal-label { font-size: 10px; font-weight: 600; letter-spacing: 0.14em; color: #9b9b8e; text-transform: uppercase; margin-bottom: 14px; }
        .login-title { font-family: 'Playfair Display', serif; font-size: 40px; font-weight: 700; color: #1a1a18; line-height: 1.1; margin-bottom: 10px; }
        .login-subtitle { font-size: 14px; color: #6b6b67; margin-bottom: 36px; }
        .form-label { font-size: 12.5px; font-weight: 500; color: #3a3a36; display: block; margin-bottom: 7px; }
        .form-input {
            width: 100%; padding: 12px 15px; border: 1px solid #e0ddd7; border-radius: 8px;
            background: #fff; font-size: 13.5px; color: #1a1a18; outline: none;
            transition: border-color 0.15s;
        }
        .form-input:focus { border-color: #4a6741; box-shadow: 0 0 0 3px rgba(74,103,65,0.1); }
        .form-input::placeholder { color: #b0b0aa; }
        .password-wrap { position: relative; }
        .password-toggle { position: absolute; right: 13px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #9b9b8e; }
        .forgot-link { font-size: 12.5px; color: #6b6b67; text-decoration: none; }
        .forgot-link:hover { color: #4a6741; }
        .btn-signin {
            width: 100%; padding: 13px; background: #4a6741; color: #fff; border: none;
            border-radius: 8px; font-size: 14.5px; font-weight: 500; cursor: pointer;
            margin-top: 24px; display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background 0.15s;
        }
        .btn-signin:hover { background: #3d5636; }
        .demo-box { margin-top: 20px; padding: 14px 18px; background: #f5f5f0; border: 1px solid #e5e5e0; border-radius: 8px; font-size: 12.5px; color: #6b6b67; line-height: 1.7; }
        .back-link { display: block; text-align: center; margin-top: 28px; font-size: 12.5px; color: #9b9b8e; text-decoration: none; }
        .back-link:hover { color: #4a6741; }
        .error-msg { font-size: 12px; color: #c0392b; margin-top: 5px; }
    </style>
</head>
<body>
    <!-- Left Panel -->
    <div class="left-panel">
        <div class="logo-area">
            <div class="logo-mark">GP</div>
            <span class="logo-name">GymPulse</span>
        </div>
        <div class="quote-area">
            <div class="quote-line"></div>
            <p class="quote-text">"The best investment you can make is in yourself."</p>
            <p class="quote-author">— Warren Buffett</p>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="login-box">
            <p class="portal-label">Admin Portal</p>
            <h1 class="login-title">Welcome back.</h1>
            <p class="login-subtitle">Sign in to your dashboard.</p>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div style="margin-bottom:18px;">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="form-input" placeholder="your email">
                    @error('email')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:7px;">
                        <label for="password" class="form-label" style="margin-bottom:0;">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                        @endif
                    </div>
                    <div class="password-wrap">
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            class="form-input" placeholder="••••••••" style="padding-right:42px;">
                        <button type="button" class="password-toggle" onclick="togglePw()">
                            <svg id="eye-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-signin">
                    Sign in
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>
`
            <a href="{{ route('home') }}" class="back-link">← Back to GymPulse</a>
        </div>
    </div>

    <script>
        function togglePw() {
            const pw = document.getElementById('password');
            pw.type = pw.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
