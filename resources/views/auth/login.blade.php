<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#0B1E3D] flex items-center justify-center p-4 relative">
{{-- Top-Right Language Switcher --}}
<div class="fixed top-4 right-4 z-50" id="lang-wrapper">
    <button type="button" onclick="document.getElementById('lang-dropdown').classList.toggle('hidden')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#1E3A8A] bg-[#0F274D] hover:bg-[#1E3A8A]/60 text-xs font-semibold text-white shadow-md transition">
        <span id="current-lang-label">🌐 EN</span>
        <svg class="w-3.5 h-3.5 text-[#38BDF8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    <div id="lang-dropdown" class="hidden absolute right-0 mt-2 w-48 rounded-xl bg-[#0B1E3D] border border-[#1E3A8A] shadow-xl overflow-hidden z-50 text-slate-200">
        <button type="button" onclick="setLanguage('en')" class="w-full text-left px-3.5 py-2 text-xs hover:bg-[#1E3A8A]/60 hover:text-white flex items-center justify-between transition">
            <span>English</span><span class="text-[#38BDF8] font-bold">EN</span>
        </button>
        <button type="button" onclick="setLanguage('id')" class="w-full text-left px-3.5 py-2 text-xs hover:bg-[#1E3A8A]/60 hover:text-white flex items-center justify-between transition">
            <span>Bahasa Indonesia</span><span class="text-[#38BDF8] font-bold">ID</span>
        </button>
        <button type="button" onclick="setLanguage('zh')" class="w-full text-left px-3.5 py-2 text-xs hover:bg-[#1E3A8A]/60 hover:text-white flex items-center justify-between transition">
            <span>中文 (Mandarin)</span><span class="text-[#38BDF8] font-bold">ZH</span>
        </button>
    </div>
</div>
<div class="w-full max-w-md space-y-6">
    {{-- Brand Header --}}
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-[#2563EB] to-[#1D4ED8] text-white shadow-lg shadow-[#2563EB]/30 border border-[#38BDF8]/30 mb-3">
            <svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 3h6v3H9V3z" fill="currentColor"/>
                <path d="M6 6h12v4H6V6z" fill="currentColor" fill-opacity="0.9"/>
                <rect x="8" y="7.2" width="2" height="1.6" rx="0.4" fill="#2563eb"/>
                <rect x="11" y="7.2" width="2" height="1.6" rx="0.4" fill="#2563eb"/>
                <rect x="14" y="7.2" width="2" height="1.6" rx="0.4" fill="#2563eb"/>
                <path d="M3 10.5l9-2 9 2-2.2 5.8c-.4.9-1.3 1.4-2.3 1.2-1.2-.2-2.2-.8-3.5-.8s-2.3.6-3.5.8c-1 .2-1.9-.3-2.3-1.2L3 10.5z" fill="currentColor"/>
                <path d="M2 19.5c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white tracking-tight">CargoTrace</h1>
        <p class="text-sm text-slate-400 mt-1">Global Shipment Visibility & Tracking Platform</p>
    </div>

    {{-- Login Card --}}
    <div class="bg-white rounded-2xl shadow-xl p-6 sm:p-8">
        <h2 class="text-lg font-bold text-slate-800 mb-1" data-i18n="auth.login_heading">Sign In to Your Account</h2>
        <p class="text-xs text-slate-500 mb-5" data-i18n="auth.login_sub">Enter your registered email and password.</p>

        @if($errors->any())
            <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs px-3.5 py-2.5 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1" data-i18n="auth.email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="name@cargotrace.test"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1" data-i18n="auth.password">Password</label>
                <input id="password" type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span data-i18n="auth.remember">Remember me</span>
                </label>
            </div>

            <button type="submit" data-i18n="auth.sign_in"
                    class="w-full py-2.5 px-4 bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] hover:from-[#1D4ED8] hover:to-[#1E40AF] text-white font-semibold text-sm rounded-lg shadow-sm shadow-[#2563EB]/25 transition">
                Sign In
            </button>
        </form>

        {{-- Social Login Divider --}}
        <div class="relative my-5">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-slate-200"></div>
            </div>
            <div class="relative flex justify-center text-xs">
                <span class="bg-white px-3 text-slate-400 font-medium" data-i18n="auth.or_continue">or continue with</span>
            </div>
        </div>

        {{-- OAuth Simulation Notice --}}
        <div id="oauth-notice" class="hidden mb-3 rounded-lg border border-[#38BDF8]/50 bg-sky-50 px-3.5 py-2.5 text-xs text-slate-700 flex items-start justify-between gap-2">
            <span id="oauth-notice-text"></span>
            <button type="button" onclick="document.getElementById('oauth-notice').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 font-bold leading-none">&times;</button>
        </div>

        {{-- Social Login Buttons --}}
        <div class="grid grid-cols-2 gap-3">
            <button type="button" onclick="showOAuthNotice('Google')"
                    class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 text-slate-700 text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                <span>Continue with Google</span>
            </button>

            <button type="button" onclick="showOAuthNotice('Apple')"
                    class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg border border-slate-900 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4 shrink-0 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                </svg>
                <span>Continue with Apple</span>
            </button>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
            <span data-i18n="auth.no_account">Don't have an account?</span>
            <a href="{{ route('register') }}" data-i18n="auth.sign_up" class="font-semibold text-[#38BDF8] hover:text-[#2563EB] hover:underline">Sign up</a>
        </div>
    </div>

    {{-- Demo Accounts Helper Card --}}
    <div class="bg-[#0F274D] border border-[#1E3A8A] rounded-2xl p-4 text-xs text-slate-300">
        <p class="font-semibold text-white mb-2 flex items-center justify-between">
            <span>Akun Demo (Klik untuk isi otomatis)</span>
            <span class="text-[10px] text-slate-400 font-normal">Password: <code class="text-[#38BDF8]">password</code></span>
        </p>
        <div class="grid grid-cols-1 gap-2">
            <button type="button" onclick="fillDemo('admin@cargotrace.test')"
                    class="flex items-center justify-between px-3 py-2 rounded-lg bg-[#0B1E3D]/80 hover:bg-[#1E3A8A]/60 transition text-left">
                <span><strong class="text-indigo-300">Admin:</strong> admin@cargotrace.test</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-indigo-500/20 text-indigo-300">Full Access</span>
            </button>
            <button type="button" onclick="fillDemo('operator@cargotrace.test')"
                    class="flex items-center justify-between px-3 py-2 rounded-lg bg-[#0B1E3D]/80 hover:bg-[#1E3A8A]/60 transition text-left">
                <span><strong class="text-blue-300">Operator:</strong> operator@cargotrace.test</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-[#2563EB]/25 text-blue-300">Operations</span>
            </button>
            <button type="button" onclick="fillDemo('customer@cargotrace.test')"
                    class="flex items-center justify-between px-3 py-2 rounded-lg bg-[#0B1E3D]/80 hover:bg-[#1E3A8A]/60 transition text-left">
                <span><strong class="text-[#38BDF8]">Customer:</strong> customer@cargotrace.test</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded bg-[#38BDF8]/15 text-[#38BDF8]">My Shipments</span>
            </button>
        </div>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }

    function showOAuthNotice(provider) {
        const notice = document.getElementById('oauth-notice');
        const text = document.getElementById('oauth-notice-text');
        text.innerHTML = 'Autentikasi <strong>' + provider + ' OAuth</strong> siap dihubungkan. Untuk pengujian demo, silakan klik salah satu Akun Demo di bawah.';
        notice.classList.remove('hidden');
    }
    document.addEventListener('click', function (e) {
        const w = document.getElementById('lang-wrapper');
        const d = document.getElementById('lang-dropdown');
        if (w && d && !w.contains(e.target)) {
            d.classList.add('hidden');
        }
    });
</script>
@include('partials.i18n')
</body>
</html>

