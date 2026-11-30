<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#07142B] flex items-center justify-center p-4 py-8 relative overflow-x-hidden">

@include('partials.auth-scene')

{{-- Top-Right Language Switcher --}}
<div class="fixed top-4 right-4 z-50" id="lang-wrapper">
    <button type="button" onclick="document.getElementById('lang-dropdown').classList.toggle('hidden')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#1E3A8A] bg-[#0B1E3D]/90 backdrop-blur hover:bg-[#1E3A8A]/70 text-xs font-semibold text-white shadow-md transition">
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

<div class="w-full max-w-md space-y-6 relative z-10">
    {{-- Brand Header (Symmetric 64x64 Ship Logo) --}}
    <div class="text-center">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center mx-auto text-white shadow-lg shadow-blue-600/30 border border-[#38BDF8]/30 mb-3">
            <svg class="w-10 h-10" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                {{-- Funnel --}}
                <rect x="28" y="10" width="8" height="6" rx="1.5" fill="currentColor"/>
                {{-- Bridge / Cabin --}}
                <rect x="18" y="16" width="28" height="10" rx="2" fill="currentColor" fill-opacity="0.92"/>
                {{-- Symmetric Porthole Windows --}}
                <rect x="22" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                <rect x="30" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                <rect x="38" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                {{-- Symmetric Ship Hull --}}
                <path d="M10 27 L32 22 L54 27 L48 40 Q32 37 16 40 Z" fill="currentColor"/>
                {{-- 2 Symmetric Ocean Wave Lines --}}
                <path d="M12 46 Q22 43 32 46 T52 46" stroke="#38BDF8" stroke-width="2.6" stroke-linecap="round"/>
                <path d="M16 53 Q24 50.5 32 53 T48 53" stroke="#38BDF8" stroke-width="2.4" stroke-linecap="round" stroke-opacity="0.8"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white tracking-tight">CargoTrace</h1>
        <p class="text-sm text-slate-300 mt-1">Global Shipment Visibility &amp; Tracking Platform</p>
    </div>

    {{-- Login Card --}}
    <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl p-6 sm:p-8 border border-white/20">
        <div class="text-center mb-5">
            <h2 class="text-lg font-bold text-slate-800" data-i18n="auth.login_heading">Sign In to Your Account</h2>
            <p class="text-xs text-slate-500 mt-1" data-i18n="auth.login_sub">Enter your registered email and password.</p>
        </div>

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
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1" data-i18n="auth.password">Password</label>
                <div class="relative">
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 pr-10 rounded-lg border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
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
                <span class="bg-white/95 px-3 text-slate-400 font-medium" data-i18n="auth.or_continue">or continue with</span>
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
</div>

<script>
    function togglePasswordVisibility(inputId, btnElement) {
        const input = document.getElementById(inputId);
        if (!input || !btnElement) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        const eyeOpen = btnElement.querySelector('.eye-open');
        const eyeClosed = btnElement.querySelector('.eye-closed');
        if (eyeOpen && eyeClosed) {
            eyeOpen.classList.toggle('hidden', isPassword);
            eyeClosed.classList.toggle('hidden', !isPassword);
        }
    }

    function showOAuthNotice(provider) {
        const notice = document.getElementById('oauth-notice');
        const text = document.getElementById('oauth-notice-text');
        text.innerHTML = 'Autentikasi <strong>' + provider + ' OAuth</strong> siap dihubungkan. Silakan masuk menggunakan email dan password Anda.';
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
