<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes vessel-sail {
            0%   { transform: translateX(-28px) translateY(0px); }
            25%  { transform: translateX(40px) translateY(-2px); }
            50%  { transform: translateX(110px) translateY(1px); }
            75%  { transform: translateX(180px) translateY(-2px); }
            100% { transform: translateX(260px) translateY(0px); }
        }
        @keyframes wave-shift {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-40px); }
        }
        @keyframes truck-drive {
            0%   { transform: translateX(-20px); }
            100% { transform: translateX(255px); }
        }
        @keyframes dash-flow {
            to { stroke-dashoffset: -24; }
        }
        @keyframes pin-pulse {
            0%, 100% { transform: scale(1); opacity: 0.9; }
            50%      { transform: scale(1.45); opacity: 0.35; }
        }
        .anim-vessel { animation: vessel-sail 12s linear infinite; }
        .anim-wave   { animation: wave-shift 3.5s linear infinite; }
        .anim-truck  { animation: truck-drive 9s linear infinite; }
        .anim-dash   { stroke-dasharray: 6 6; animation: dash-flow 1.4s linear infinite; }
        .anim-pin    { transform-box: fill-box; transform-origin: center; animation: pin-pulse 2.2s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen bg-[#0B1E3D] flex items-center justify-center p-4 py-8 relative overflow-x-hidden">

{{-- Subtle Global Map Grid & Curved Route Background --}}
<div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
    <div class="absolute inset-0 opacity-20"
         style="background-image: linear-gradient(to right, #1E3A8A 1px, transparent 1px), linear-gradient(to bottom, #1E3A8A 1px, transparent 1px); background-size: 56px 56px;">
    </div>
    <svg class="w-full h-full opacity-35" viewBox="0 0 1440 900" fill="none" preserveAspectRatio="xMidYMid slice">
        <path d="M-80 680 Q 380 420 760 560 T 1520 340" stroke="#1E3A8A" stroke-width="1.5" stroke-dasharray="6 8"/>
        <path d="M-60 260 Q 420 120 820 290 T 1500 180" stroke="#2563EB" stroke-width="1.2" stroke-dasharray="5 7"/>
        <path d="M120 860 Q 600 620 1080 740 T 1480 600" stroke="#1E3A8A" stroke-width="1.2"/>
        <circle cx="320" cy="495" r="4" fill="#38BDF8" opacity="0.6"/>
        <circle cx="760" cy="560" r="5" fill="#2563EB" opacity="0.7"/>
        <circle cx="1120" cy="435" r="4" fill="#38BDF8" opacity="0.6"/>
        <circle cx="460" cy="195" r="4" fill="#38BDF8" opacity="0.5"/>
    </svg>
</div>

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

<div class="w-full max-w-md space-y-5 relative z-10">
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
                <path d="M2 19.5c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0" stroke="#38BDF8" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white tracking-tight">CargoTrace</h1>
        <p class="text-sm text-slate-300 mt-1">Global Shipment Visibility &amp; Tracking Platform</p>
    </div>

    {{-- Animated Maritime & Land Logistics Strip --}}
    <div class="bg-[#0F274D]/85 backdrop-blur border border-[#1E3A8A] rounded-2xl px-4 py-3 shadow-lg overflow-hidden">
        <div class="flex items-center justify-between text-[10px] font-semibold uppercase tracking-wider text-[#38BDF8] mb-1.5">
            <span>Sea &amp; Land Freight Corridor</span>
            <span class="text-slate-300">Origin &rarr; Destination</span>
        </div>

        <svg class="w-full h-16" viewBox="0 0 320 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            {{-- Maritime Lane (Top): Cargo Vessel + Animated Waves --}}
            <g class="anim-vessel">
                {{-- Container Stack --}}
                <rect x="10" y="7" width="8" height="5" rx="1" fill="#38BDF8"/>
                <rect x="19" y="7" width="8" height="5" rx="1" fill="#FFFFFF"/>
                <rect x="14" y="2" width="8" height="5" rx="1" fill="#2563EB" stroke="#38BDF8" stroke-width="0.6"/>
                {{-- Bridge --}}
                <rect x="29" y="4" width="5" height="8" rx="1" fill="#FFFFFF"/>
                {{-- Hull --}}
                <path d="M5 12 H38 L34 18 H9 Z" fill="#FFFFFF"/>
                <path d="M7 15 H36 L34 18 H9 Z" fill="#38BDF8"/>
            </g>
            {{-- Ocean Wave Lines --}}
            <g class="anim-wave" opacity="0.75">
                <path d="M-20 22 Q -10 19 0 22 T 20 22 T 40 22 T 60 22 T 80 22 T 100 22 T 120 22 T 140 22 T 160 22 T 180 22 T 200 22 T 220 22 T 240 22 T 260 22 T 280 22 T 300 22 T 320 22 T 340 22 T 360 22"
                      stroke="#38BDF8" stroke-width="1.3" stroke-linecap="round"/>
            </g>

            {{-- Land Lane (Bottom): Origin Pin -> Dashed Route -> Destination Pin + Logistics Truck --}}
            <line x1="22" y1="53" x2="298" y2="53" stroke="#2563EB" stroke-width="1.6" class="anim-dash"/>

            {{-- Origin Pin --}}
            <circle cx="22" cy="53" r="6" fill="#38BDF8" class="anim-pin"/>
            <circle cx="22" cy="53" r="3" fill="#FFFFFF"/>

            {{-- Destination Pin --}}
            <circle cx="298" cy="53" r="6" fill="#38BDF8" class="anim-pin"/>
            <circle cx="298" cy="53" r="3" fill="#FFFFFF"/>

            {{-- Logistics Container Truck --}}
            <g class="anim-truck">
                {{-- Container Trailer --}}
                <rect x="4" y="37" width="22" height="11" rx="1.5" fill="#FFFFFF"/>
                <rect x="6" y="39" width="18" height="2" rx="0.5" fill="#38BDF8"/>
                {{-- Cab --}}
                <path d="M27 40 H33 L36 44 V48 H27 Z" fill="#38BDF8"/>
                <rect x="29" y="41.5" width="4" height="2.5" rx="0.5" fill="#0B1E3D"/>
                {{-- Wheels --}}
                <circle cx="10" cy="49" r="2.4" fill="#0B1E3D" stroke="#38BDF8" stroke-width="1.2"/>
                <circle cx="21" cy="49" r="2.4" fill="#0B1E3D" stroke="#38BDF8" stroke-width="1.2"/>
                <circle cx="32" cy="49" r="2.4" fill="#0B1E3D" stroke="#38BDF8" stroke-width="1.2"/>
            </g>
        </svg>
    </div>

    {{-- Login Card --}}
    <div class="bg-white rounded-2xl shadow-2xl p-6 sm:p-8">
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
</div>

<script>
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
