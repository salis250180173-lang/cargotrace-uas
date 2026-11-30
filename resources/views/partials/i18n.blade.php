<script>
    (function () {
        const LANG_KEY = 'cargotrace_lang';

        const DICT = {
            en: {
                'nav.dashboard': 'Dashboard',
                'nav.shipments': 'Shipments',
                'nav.tracking': 'Tracking',
                'nav.exceptions': 'Exceptions',
                'nav.reports': 'Reports',
                'nav.administration': 'Administration',
                'nav.carriers': 'Carriers',
                'nav.locations': 'Locations',
                'nav.users': 'Users',
                'nav.audit_logs': 'Audit Logs',
                'nav.sign_out': 'Sign Out',
                'header.search_placeholder': 'Search shipment...',
                'profile.settings': 'Settings & Organization',
                'profile.reports': 'Export & Reports',
                'welcome.back_prefix': 'Welcome back,',
                'welcome.session_active': '• SECURE SESSION ACTIVE',
                'welcome.portal_label': 'SHIPMENT VISIBILITY & TRACKING PORTAL',
                'welcome.hero_prefix': 'Welcome,',
                'welcome.hero_desc': 'Monitor global cargo movements, carrier delay rates, live route coordinates, and operational exceptions in real time.',
                'welcome.btn_new_shipment': '+ New Shipment',
                'welcome.btn_track_shipments': 'Track Shipments',
                'welcome.btn_my_shipments': 'My Shipments',
                'welcome.btn_live_map': 'Live Map',
                'card.total_shipments': 'Total Shipments',
                'card.in_transit': 'In Transit',
                'card.delivered': 'Delivered',
                'card.delayed': 'Delayed',
                'card.open_exceptions': 'Open Exceptions',
                'card.shipments_by_status': 'Shipments by Status',
                'card.delay_rate_by_carrier': 'Delay Rate by Carrier',
                'card.shipment_map': 'Shipment Map',
                'card.recent_shipments': 'Recent Shipments',
                'auth.login_heading': 'Sign In to Your Account',
                'auth.login_sub': 'Enter your registered email and password.',
                'auth.email': 'Email',
                'auth.password': 'Password',
                'auth.remember': 'Remember me',
                'auth.sign_in': 'Sign In',
                'auth.or_continue': 'or continue with',
                'auth.no_account': "Don't have an account?",
                'auth.sign_up': 'Sign up',
                'auth.register_heading': 'Create an Account',
                'auth.register_sub': 'Sign up to access shipment visibility, live map tracking & operational updates',
                'auth.full_name': 'Full Name',
                'auth.email_address': 'Email Address',
                'auth.company_name': 'Company Name',
                'auth.phone_contact': 'Phone Contact',
                'auth.confirm_password': 'Confirm Password',
                'auth.register_btn': 'Register Account',
                'auth.has_account': 'Already have an account?',
            },
            id: {
                'nav.dashboard': 'Dasbor',
                'nav.shipments': 'Pengiriman',
                'nav.tracking': 'Pelacakan',
                'nav.exceptions': 'Kendala',
                'nav.reports': 'Laporan',
                'nav.administration': 'Administrasi',
                'nav.carriers': 'Kurir & Kapal',
                'nav.locations': 'Lokasi & Pelabuhan',
                'nav.users': 'Pengguna',
                'nav.audit_logs': 'Log Audit',
                'nav.sign_out': 'Keluar',
                'header.search_placeholder': 'Cari pengiriman...',
                'profile.settings': 'Pengaturan & Organisasi',
                'profile.reports': 'Ekspor & Laporan',
                'welcome.back_prefix': 'Selamat datang kembali,',
                'welcome.session_active': '• SESI AMAN AKTIF',
                'welcome.portal_label': 'PORTAL VISIBILITAS & PELACAKAN PENGIRIMAN',
                'welcome.hero_prefix': 'Selamat datang,',
                'welcome.hero_desc': 'Pantau pergerakan kargo global, tingkat keterlambatan kurir, koordinat rute langsung, dan kendala operasional secara real-time.',
                'welcome.btn_new_shipment': '+ Pengiriman Baru',
                'welcome.btn_track_shipments': 'Lacak Pengiriman',
                'welcome.btn_my_shipments': 'Pengiriman Saya',
                'welcome.btn_live_map': 'Peta Langsung',
                'card.total_shipments': 'Total Pengiriman',
                'card.in_transit': 'Dalam Perjalanan',
                'card.delivered': 'Terkirim',
                'card.delayed': 'Terlambat',
                'card.open_exceptions': 'Kendala Terbuka',
                'card.shipments_by_status': 'Pengiriman per Status',
                'card.delay_rate_by_carrier': 'Tingkat Keterlambatan Kurir',
                'card.shipment_map': 'Peta Pengiriman',
                'card.recent_shipments': 'Pengiriman Terbaru',
                'auth.login_heading': 'Masuk ke Akun Anda',
                'auth.login_sub': 'Silakan masukkan email dan password yang terdaftar.',
                'auth.email': 'Email',
                'auth.password': 'Kata Sandi',
                'auth.remember': 'Ingat saya',
                'auth.sign_in': 'Masuk',
                'auth.or_continue': 'atau lanjutkan dengan',
                'auth.no_account': 'Belum punya akun?',
                'auth.sign_up': 'Daftar',
                'auth.register_heading': 'Buat Akun Baru',
                'auth.register_sub': 'Daftar untuk mengakses visibilitas pengiriman, peta pelacakan & pembaruan operasional',
                'auth.full_name': 'Nama Lengkap',
                'auth.email_address': 'Alamat Email',
                'auth.company_name': 'Nama Perusahaan',
                'auth.phone_contact': 'Nomor Telepon',
                'auth.confirm_password': 'Konfirmasi Kata Sandi',
                'auth.register_btn': 'Daftar Akun',
                'auth.has_account': 'Sudah punya akun?',
            },
            zh: {
                'nav.dashboard': '仪表盘',
                'nav.shipments': '货物运输',
                'nav.tracking': '实时追踪',
                'nav.exceptions': '异常管理',
                'nav.reports': '统计报表',
                'nav.administration': '系统管理',
                'nav.carriers': '承运商',
                'nav.locations': '港口与地点',
                'nav.users': '用户管理',
                'nav.audit_logs': '审计日志',
                'nav.sign_out': '退出登录',
                'header.search_placeholder': '搜索运单...',
                'profile.settings': '设置与组织',
                'profile.reports': '导出与报表',
                'welcome.back_prefix': '欢迎回来，',
                'welcome.session_active': '• 安全会话已激活',
                'welcome.portal_label': '全球货物可视化与追踪平台',
                'welcome.hero_prefix': '欢迎，',
                'welcome.hero_desc': '实时监控全球货物动态、承运商延误率、航线坐标及运营异常。',
                'welcome.btn_new_shipment': '+ 新建运单',
                'welcome.btn_track_shipments': '追踪运单',
                'welcome.btn_my_shipments': '我的运单',
                'welcome.btn_live_map': '实时地图',
                'card.total_shipments': '总运单数',
                'card.in_transit': '运输中',
                'card.delivered': '已送达',
                'card.delayed': '已延误',
                'card.open_exceptions': '未解决异常',
                'card.shipments_by_status': '按状态统计运单',
                'card.delay_rate_by_carrier': '各承运商延误率',
                'card.shipment_map': '运单地图',
                'card.recent_shipments': '最近运单',
                'auth.login_heading': '登录您的账户',
                'auth.login_sub': '请输入您注册的电子邮箱和密码。',
                'auth.email': '电子邮箱',
                'auth.password': '密码',
                'auth.remember': '记住我',
                'auth.sign_in': '登录',
                'auth.or_continue': '或通过以下方式继续',
                'auth.no_account': '还没有账户？',
                'auth.sign_up': '立即注册',
                'auth.register_heading': '创建账户',
                'auth.register_sub': '注册以获取货物可视化、实时地图追踪与运营更新',
                'auth.full_name': '姓名',
                'auth.email_address': '电子邮箱',
                'auth.company_name': '公司名称',
                'auth.phone_contact': '联系电话',
                'auth.confirm_password': '确认密码',
                'auth.register_btn': '注册账户',
                'auth.has_account': '已有账户？',
            }
        };

        const LABELS = { en: 'EN', id: 'ID', zh: 'ZH' };

        window.setLanguage = function (lang) {
            const code = DICT[lang] ? lang : 'en';
            try {
                localStorage.setItem(LANG_KEY, code);
            } catch (e) {}

            const badge = document.getElementById('current-lang-label');
            if (badge) {
                badge.textContent = '🌐 ' + (LABELS[code] || 'EN');
            }

            const dict = DICT[code];
            document.querySelectorAll('[data-i18n]').forEach(function (el) {
                const key = el.getAttribute('data-i18n');
                if (key && dict[key] !== undefined) {
                    el.textContent = dict[key];
                }
            });

            document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
                const key = el.getAttribute('data-i18n-placeholder');
                if (key && dict[key] !== undefined) {
                    el.setAttribute('placeholder', dict[key]);
                }
            });

            const langDropdown = document.getElementById('lang-dropdown');
            if (langDropdown) {
                langDropdown.classList.add('hidden');
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            let saved = 'en';
            try {
                saved = localStorage.getItem(LANG_KEY) || 'en';
            } catch (e) {}
            window.setLanguage(saved);
        });
    })();
</script>

