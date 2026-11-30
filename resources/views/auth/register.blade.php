<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Account — CargoTrace</title>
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
<div class="w-full max-w-lg space-y-6 relative z-10">
    {{-- Brand Header (Symmetric 64x64 Ship Logo) --}}
    <div class="text-center">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center mx-auto text-white shadow-lg shadow-blue-600/30 border border-[#38BDF8]/30 mb-3">
            <svg class="w-10 h-10" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="28" y="10" width="8" height="6" rx="1.5" fill="currentColor"/>
                <rect x="18" y="16" width="28" height="10" rx="2" fill="currentColor" fill-opacity="0.92"/>
                <rect x="22" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                <rect x="30" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                <rect x="38" y="19" width="4" height="4" rx="1" fill="#2563EB"/>
                <path d="M10 27 L32 22 L54 27 L48 40 Q32 37 16 40 Z" fill="currentColor"/>
                <path d="M12 46 Q22 43 32 46 T52 46" stroke="#38BDF8" stroke-width="2.6" stroke-linecap="round"/>
                <path d="M16 53 Q24 50.5 32 53 T48 53" stroke="#38BDF8" stroke-width="2.4" stroke-linecap="round" stroke-opacity="0.8"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-white tracking-tight">CargoTrace</h1>
        <p class="text-xs text-[#38BDF8] font-medium tracking-wide uppercase mt-1">Global Shipment Visibility Portal</p>
    </div>

    {{-- Register Card --}}
    <div class="bg-[#0F274D]/85 backdrop-blur-md border border-[#1E3A8A] rounded-2xl shadow-2xl p-6 sm:p-8 text-slate-100">
        <div class="mb-5 text-center">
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
                    <div class="relative">
                        <input id="password" type="password" name="password" required minlength="8"
                               placeholder="Min. 8 characters"
                               class="w-full px-3.5 py-2.5 pr-10 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#38BDF8] focus:outline-none">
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

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-200 mb-1"><span data-i18n="auth.confirm_password">Confirm Password</span> <span class="text-[#38BDF8]">*</span></label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                               placeholder="Repeat password"
                               class="w-full px-3.5 py-2.5 pr-10 rounded-lg bg-[#0B1E3D] border border-[#1E3A8A] text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:border-[#38BDF8]">
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" aria-label="Toggle confirm password visibility"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#38BDF8] focus:outline-none">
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

