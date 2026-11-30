<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Account — CargoTrace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#0B1E3D] flex items-center justify-center p-4 py-8 relative">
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
<div class="w-full max-w-lg space-y-6">
    {{-- Brand Header --}}
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-[#2563EB] to-[#1D4ED8] text-white shadow-lg shadow-[#2563EB]/30 border border-[#38BDF8]/30 mb-3">
            <svg class="w-9 h-9" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 3h6v3H9V3z" fill="currentColor"/>
                <path d="M6 6h12v4H6V6z" fill="currentColor" fill-opacity="0.9"/>
                <rect x="8" y="7.2" width="2" height="1.6" rx="0.4" fill="#2563EB"/>
                <rect x="11" y="7.2" width="2" height="1.6" rx="0.4" fill="#2563EB"/>
                <rect x="14" y="7.2" width="2" height="1.6" rx="0.4" fill="#2563EB"/>
                <path d="M3 10.5l9-2 9 2-2.2 5.8c-.4.9-1.3 1.4-2.3 1.2-1.2-.2-2.2-.8-3.5-.8s-2.3.6-3.5.8c-1 .2-1.9-.3-2.3-1.2L3 10.5z" fill="currentColor"/>
                <path d="M2 19.5c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0" stroke="#38BDF8" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white tracking-tight">CargoTrace</h1>
        <p class="text-xs text-[#38BDF8] font-medium tracking-wide uppercase mt-1">Global Shipment Visibility Portal</p>
    </div>

    {{-- Register Card --}}
    <div class="bg-[#0F274D]/80 backdrop-blur border border-[#1E3A8A] rounded-2xl shadow-2xl p-6 sm:p-8 text-slate-100">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-white" data-i18n="auth.register_heading">Create an Account</h2>
            <p class="text-xs text-slate-300 mt-1" data-i18n="auth.register_sub">Sign up to access shipment visibility, live map tracking &amp; operational updates</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-rose-500/15 border border-rose-400/40 text-rose-200 text-xs px-3.5 py-2.5 rounded-lg">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="name" class="block text-xs font-semibold text-slate-200 mb-1"><span data-i18n="auth.full_name">Full Name</span> <span class="text-[#38BDF8]">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                           placeholder="e.g. Budi Santoso"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="block text-xs font-semibold text-slate-200 mb-1"><span data-i18n="auth.email_address">Email Address</span> <span class="text-[#38BDF8]">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           placeholder="name@company.com"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                </div>

                <div>
                    <label for="company_name" class="block text-xs font-semibold text-slate-200 mb-1"><span data-i18n="auth.company_name">Company Name</span> <span class="text-slate-400 font-normal">(Optional)</span></label>
                    <input id="company_name" type="text" name="company_name" value="{{ old('company_name') }}"
                           placeholder="PT Nusantara Logistics"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-200 mb-1"><span data-i18n="auth.phone_contact">Phone Contact</span> <span class="text-slate-400 font-normal">(Optional)</span></label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                           placeholder="+62 812 3456 7890"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-200 mb-1"><span data-i18n="auth.password">Password</span> <span class="text-[#38BDF8]">*</span></label>
                    <input id="password" type="password" name="password" required minlength="8"
                           placeholder="Min. 8 characters"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-200 mb-1"><span data-i18n="auth.confirm_password">Confirm Password</span> <span class="text-[#38BDF8]">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                           placeholder="Repeat password"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                </div>
            </div>

            {{-- Soft Blue Info Box --}}
            <div class="rounded-xl bg-[#2563EB]/15 border border-[#38BDF8]/30 px-3.5 py-2.5 flex items-start gap-2.5 text-xs text-sky-100">
                <svg class="w-4 h-4 text-[#38BDF8] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Accounts registered via public portal activate as <strong>Customer</strong> with access to shipment tracking, live map, and notifications.</span>
            </div>

            <button type="submit" data-i18n="auth.register_btn"
                    class="w-full py-2.5 px-4 bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] hover:from-[#1D4ED8] hover:to-[#1E40AF] text-white font-semibold text-sm rounded-lg shadow-lg shadow-[#2563EB]/25 transition">
                Register Account
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-slate-300">
            <span data-i18n="auth.has_account">Already have an account?</span>
            <a href="{{ route('login') }}" data-i18n="auth.sign_in" class="font-semibold text-[#38BDF8] hover:underline">Sign In</a>
        </p>
    </div>
</div>
<script>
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

