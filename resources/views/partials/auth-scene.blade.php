<style>
    @keyframes truck-ltr {
        0%   { transform: translateX(-340px); }
        100% { transform: translateX(1780px); }
    }
    @keyframes truck-rtl {
        0%   { transform: translateX(1780px); }
        100% { transform: translateX(-340px); }
    }
    @keyframes vessel-ltr {
        0%   { transform: translateX(-360px) translateY(0px); }
        25%  { transform: translateX(180px) translateY(-3px); }
        50%  { transform: translateX(720px) translateY(2px); }
        75%  { transform: translateX(1260px) translateY(-3px); }
        100% { transform: translateX(1800px) translateY(0px); }
    }
    @keyframes vessel-rtl {
        0%   { transform: translateX(1800px) translateY(0px); }
        25%  { transform: translateX(1260px) translateY(2px); }
        50%  { transform: translateX(720px) translateY(-2px); }
        75%  { transform: translateX(180px) translateY(2px); }
        100% { transform: translateX(-360px) translateY(0px); }
    }
    @keyframes wave-slow {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-180px); }
    }
    @keyframes wave-mid {
        0%   { transform: translateX(-180px); }
        100% { transform: translateX(0); }
    }
    @keyframes lamp-blink {
        0%, 100% { opacity: 0.95; }
        50%      { opacity: 0.45; }
    }
    .scene-truck-ltr-1   { animation: truck-ltr 18s linear infinite; animation-delay: -3s; }
    .scene-truck-ltr-2   { animation: truck-ltr 23s linear infinite; animation-delay: -14s; }
    .scene-truck-rtl-1   { animation: truck-rtl 16s linear infinite; animation-delay: -6s; }
    .scene-truck-rtl-2   { animation: truck-rtl 21s linear infinite; animation-delay: -15s; }
    .scene-vessel-ltr-1  { animation: vessel-ltr 36s linear infinite; animation-delay: -8s; }
    .scene-vessel-ltr-2  { animation: vessel-ltr 28s linear infinite; animation-delay: -21s; }
    .scene-vessel-rtl-1  { animation: vessel-rtl 30s linear infinite; animation-delay: -5s; }
    .scene-vessel-rtl-2  { animation: vessel-rtl 24s linear infinite; animation-delay: -16s; }
    .scene-wave-1        { animation: wave-slow 14s linear infinite; }
    .scene-wave-2        { animation: wave-mid 10s linear infinite; }
    .scene-wave-3        { animation: wave-slow 8s linear infinite; }
    .scene-lamp          { animation: lamp-blink 2.8s ease-in-out infinite; }
</style>

{{-- Full-Screen Maritime Twilight Background Scene (Login & Register Only) --}}
<div class="fixed inset-0 w-full h-full pointer-events-none overflow-hidden z-0 bg-gradient-to-b from-[#07142B] via-[#0B1E3D] to-[#0F2952]" aria-hidden="true">
    {{-- Subtle Coordinate Grid --}}
    <div class="absolute inset-0 opacity-15"
         style="background-image: linear-gradient(to right, #1E3A8A 1px, transparent 1px), linear-gradient(to bottom, #1E3A8A 1px, transparent 1px); background-size: 64px 64px;">
    </div>

    {{-- Distant Horizon Glow --}}
    <div class="absolute bottom-24 inset-x-0 h-56 bg-gradient-to-t from-[#1D4ED8]/20 via-[#38BDF8]/5 to-transparent"></div>

    {{-- Harbor Suspension Bridge + Two-Way Trucks + Two-Way Cargo Vessels + Multi-Layer Ocean Waves --}}
    <svg class="absolute bottom-0 left-0 w-full h-[60vh] min-h-[360px]" viewBox="0 0 1440 420" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        {{-- Bridge Suspension Cables (Glowing Sky Blue) --}}
        <g stroke="#38BDF8" stroke-opacity="0.35" stroke-width="1.6">
            <path d="M-40 245 Q 160 220 340 72" />
            <path d="M340 72 Q 720 245 1100 72" stroke-width="2.2" />
            <path d="M1100 72 Q 1280 220 1480 245" />
            <line x1="120" y1="212" x2="120" y2="255"/>
            <line x1="200" y1="172" x2="200" y2="255"/>
            <line x1="270" y1="125" x2="270" y2="255"/>
            <line x1="420" y1="122" x2="420" y2="255"/>
            <line x1="500" y1="158" x2="500" y2="255"/>
            <line x1="580" y1="184" x2="580" y2="255"/>
            <line x1="660" y1="199" x2="660" y2="255"/>
            <line x1="740" y1="202" x2="740" y2="255"/>
            <line x1="820" y1="195" x2="820" y2="255"/>
            <line x1="900" y1="175" x2="900" y2="255"/>
            <line x1="980" y1="145" x2="980" y2="255"/>
            <line x1="1040" y1="112" x2="1040" y2="255"/>
            <line x1="1170" y1="125" x2="1170" y2="255"/>
            <line x1="1240" y1="172" x2="1240" y2="255"/>
            <line x1="1320" y1="212" x2="1320" y2="255"/>
        </g>

        {{-- Bridge Towers --}}
        <g fill="#0A1933" stroke="#1E3A8A" stroke-width="1.5">
            <rect x="326" y="64" width="12" height="260" rx="2"/>
            <rect x="346" y="64" width="12" height="260" rx="2"/>
            <rect x="326" y="96" width="32" height="8" fill="#1E3A8A"/>
            <rect x="326" y="165" width="32" height="8" fill="#1E3A8A"/>
            <circle cx="342" cy="60" r="3.5" fill="#38BDF8" class="scene-lamp"/>

            <rect x="1084" y="64" width="12" height="260" rx="2"/>
            <rect x="1104" y="64" width="12" height="260" rx="2"/>
            <rect x="1084" y="96" width="32" height="8" fill="#1E3A8A"/>
            <rect x="1084" y="165" width="32" height="8" fill="#1E3A8A"/>
            <circle cx="1100" cy="60" r="3.5" fill="#38BDF8" class="scene-lamp"/>
        </g>

        {{-- Bridge Deck & Streetlights --}}
        <rect x="0" y="253" width="1440" height="16" fill="#0D2247" stroke="#1E3A8A" stroke-width="1"/>
        <line x1="0" y1="261" x2="1440" y2="261" stroke="#38BDF8" stroke-opacity="0.4" stroke-width="1" stroke-dasharray="14 10"/>
        <g>
            @foreach([100, 240, 440, 620, 800, 980, 1200, 1340] as $lx)
                <line x1="{{ $lx }}" y1="253" x2="{{ $lx }}" y2="239" stroke="#38BDF8" stroke-opacity="0.45" stroke-width="1.5"/>
                <circle cx="{{ $lx }}" cy="238" r="2.6" fill="#38BDF8" class="scene-lamp"/>
            @endforeach
        </g>

        {{-- Bridge Lane 1 (Left-to-Right): 2 Large Container Trucks --}}
        <g class="scene-truck-ltr-1">
            <polygon points="106,241 152,233 152,251 106,249" fill="#FDE047" fill-opacity="0.24"/>
            <rect x="2" y="218" width="76" height="28" rx="2.5" fill="#F8FAFC"/>
            <rect x="2" y="218" width="76" height="9" rx="2" fill="#2563EB"/>
            <line x1="20" y1="229" x2="20" y2="243" stroke="#CBD5E1" stroke-width="1.4"/>
            <line x1="38" y1="229" x2="38" y2="243" stroke="#CBD5E1" stroke-width="1.4"/>
            <line x1="56" y1="229" x2="56" y2="243" stroke="#CBD5E1" stroke-width="1.4"/>
            <rect x="4" y="246" width="96" height="3.5" rx="1" fill="#1E3A8A"/>
            <path d="M80 225 H97 L106 236 V248 H80 Z" fill="#2563EB"/>
            <path d="M84 228 H95 L101 235 H84 Z" fill="#38BDF8"/>
            <circle cx="105.5" cy="243" r="2.4" fill="#FDE047"/>
            <circle cx="16" cy="250" r="4.2" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="32" cy="250" r="4.2" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="66" cy="250" r="4.2" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="92" cy="250" r="4.2" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
        </g>

        <g class="scene-truck-ltr-2">
            <polygon points="98,241 140,234 140,251 98,249" fill="#FDE047" fill-opacity="0.22"/>
            <rect x="2" y="220" width="68" height="26" rx="2.5" fill="#38BDF8"/>
            <rect x="2" y="220" width="68" height="8" rx="2" fill="#0284C7"/>
            <rect x="4" y="246" width="88" height="3.5" rx="1" fill="#1E3A8A"/>
            <path d="M72 226 H89 L98 237 V248 H72 Z" fill="#1D4ED8"/>
            <path d="M76 229 H87 L93 236 H76 Z" fill="#E0F2FE"/>
            <circle cx="97.5" cy="243" r="2.2" fill="#FDE047"/>
            <circle cx="15" cy="250" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="30" cy="250" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="60" cy="250" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="85" cy="250" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
        </g>

        {{-- Bridge Lane 2 (Right-to-Left): 2 Container Trucks --}}
        <g class="scene-truck-rtl-1">
            <g transform="scale(-1, 1) translate(-106, 4)">
                <polygon points="102,243 144,236 144,252 102,250" fill="#FDE047" fill-opacity="0.22"/>
                <rect x="4" y="222" width="70" height="25" rx="2.5" fill="#E2E8F0"/>
                <rect x="4" y="222" width="70" height="8" rx="2" fill="#1D4ED8"/>
                <rect x="6" y="247" width="90" height="3.2" rx="1" fill="#0B1E3D"/>
                <path d="M76 228 H92 L101 238 V249 H76 Z" fill="#2563EB"/>
                <path d="M80 231 H90 L96 237 H80 Z" fill="#38BDF8"/>
                <circle cx="100.5" cy="244" r="2.2" fill="#FDE047"/>
                <circle cx="17" cy="251" r="3.9" fill="#07142B" stroke="#38BDF8" stroke-width="1.4"/>
                <circle cx="32" cy="251" r="3.9" fill="#07142B" stroke="#38BDF8" stroke-width="1.4"/>
                <circle cx="62" cy="251" r="3.9" fill="#07142B" stroke="#38BDF8" stroke-width="1.4"/>
                <circle cx="88" cy="251" r="3.9" fill="#07142B" stroke="#38BDF8" stroke-width="1.4"/>
            </g>
        </g>

        <g class="scene-truck-rtl-2">
            <g transform="scale(-1, 1) translate(-96, 4)">
                <polygon points="92,243 130,236 130,252 92,250" fill="#FDE047" fill-opacity="0.2"/>
                <rect x="4" y="224" width="60" height="23" rx="2.5" fill="#F59E0B"/>
                <rect x="4" y="224" width="60" height="7" rx="2" fill="#D97706"/>
                <rect x="6" y="247" width="80" height="3.2" rx="1" fill="#0B1E3D"/>
                <path d="M66 229 H82 L91 239 V249 H66 Z" fill="#1E3A8A"/>
                <path d="M70 232 H80 L86 238 H70 Z" fill="#38BDF8"/>
                <circle cx="90.5" cy="244" r="2.1" fill="#FDE047"/>
                <circle cx="16" cy="251" r="3.8" fill="#07142B" stroke="#38BDF8" stroke-width="1.4"/>
                <circle cx="52" cy="251" r="3.8" fill="#07142B" stroke="#38BDF8" stroke-width="1.4"/>
                <circle cx="78" cy="251" r="3.8" fill="#07142B" stroke="#38BDF8" stroke-width="1.4"/>
            </g>
        </g>

        {{-- Ocean Back Layer: Feeder Vessels (Right-to-Left & Left-to-Right) --}}
        <g class="scene-vessel-rtl-1" opacity="0.88">
            <rect x="122" y="272" width="20" height="28" rx="1.5" fill="#E2E8F0"/>
            <rect x="126" y="260" width="8" height="12" rx="1" fill="#2563EB"/>
            <rect x="126" y="260" width="8" height="3" fill="#38BDF8"/>
            <rect x="126" y="276" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            <rect x="133" y="276" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            <rect x="36" y="286" width="20" height="14" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="57" y="286" width="20" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="78" y="286" width="20" height="14" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="99" y="286" width="20" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="50" y="272" width="20" height="14" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="71" y="272" width="20" height="14" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="92" y="272" width="20" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            <path d="M12 300 H156 L146 322 H24 Z" fill="#0B1E3D" stroke="#38BDF8" stroke-opacity="0.55" stroke-width="1"/>
            <path d="M18 313 H150 L146 322 H24 Z" fill="#0284C7"/>
        </g>

        <g class="scene-vessel-ltr-2" opacity="0.86">
            <rect x="18" y="276" width="18" height="24" rx="1.5" fill="#F8FAFC"/>
            <rect x="22" y="266" width="7" height="10" rx="1" fill="#2563EB"/>
            <rect x="22" y="266" width="7" height="3" fill="#38BDF8"/>
            <rect x="21" y="280" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            <rect x="27" y="280" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            <rect x="42" y="286" width="22" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="65" y="286" width="22" height="14" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="88" y="286" width="22" height="14" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="111" y="286" width="22" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            <path d="M6 300 H152 L140 322 H16 Z" fill="#0B1E3D" stroke="#38BDF8" stroke-opacity="0.55" stroke-width="1"/>
            <path d="M12 313 H144 L140 322 H16 Z" fill="#1D4ED8"/>
        </g>

        {{-- Wave Layer 1 (Back) --}}
        <g class="scene-wave-1" opacity="0.45">
            <path d="M-180 326 Q -90 312 0 326 T 180 326 T 360 326 T 540 326 T 720 326 T 900 326 T 1080 326 T 1260 326 T 1440 326 T 1620 326 T 1800 326 V420 H-180 Z" fill="#1D4ED8"/>
        </g>

        {{-- Main Large Ocean Cargo Vessel #1 (~280px wide, Left-to-Right) --}}
        <g class="scene-vessel-ltr-1">
            <rect x="30" y="272" width="32" height="44" rx="2" fill="#F8FAFC"/>
            <rect x="25" y="266" width="42" height="7" rx="1" fill="#E2E8F0"/>
            <rect x="38" y="252" width="12" height="14" rx="1" fill="#2563EB"/>
            <rect x="38" y="252" width="12" height="4" fill="#38BDF8"/>
            <rect x="35" y="277" width="5" height="3.5" rx="0.5" fill="#FDE047"/>
            <rect x="43" y="277" width="5" height="3.5" rx="0.5" fill="#FDE047"/>
            <rect x="51" y="277" width="5" height="3.5" rx="0.5" fill="#FDE047"/>
            <rect x="35" y="286" width="21" height="3" rx="0.5" fill="#38BDF8" fill-opacity="0.75"/>
            <rect x="68" y="296" width="32" height="20" rx="1.2" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="102" y="296" width="32" height="20" rx="1.2" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="136" y="296" width="32" height="20" rx="1.2" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="170" y="296" width="32" height="20" rx="1.2" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="204" y="296" width="32" height="20" rx="1.2" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="76" y="276" width="32" height="20" rx="1.2" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="110" y="276" width="32" height="20" rx="1.2" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="144" y="276" width="32" height="20" rx="1.2" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="178" y="276" width="32" height="20" rx="1.2" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.9"/>
            <path d="M8 316 H284 L266 352 H24 Z" fill="#0B1E3D" stroke="#38BDF8" stroke-opacity="0.65" stroke-width="1.4"/>
            <path d="M18 336 H274 L266 352 H24 Z" fill="#1D4ED8"/>
            <line x1="22" y1="323" x2="278" y2="323" stroke="#38BDF8" stroke-opacity="0.55" stroke-width="1.3"/>
        </g>

        {{-- Coastal Cargo Vessel #4 (Right-to-Left, Mid-Foreground Layer) --}}
        <g class="scene-vessel-rtl-2" opacity="0.9">
            <rect x="108" y="294" width="22" height="30" rx="1.5" fill="#F8FAFC"/>
            <rect x="112" y="284" width="9" height="10" rx="1" fill="#1D4ED8"/>
            <rect x="112" y="284" width="9" height="3" fill="#38BDF8"/>
            <rect x="112" y="299" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            <rect x="119" y="299" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            <rect x="34" y="308" width="22" height="16" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="57" y="308" width="22" height="16" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="80" y="308" width="22" height="16" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.8"/>
            <path d="M10 324 H144 L134 346 H22 Z" fill="#0B1E3D" stroke="#38BDF8" stroke-opacity="0.6" stroke-width="1.1"/>
            <path d="M16 336 H138 L134 346 H22 Z" fill="#0284C7"/>
        </g>

        {{-- Wave Layer 2 & 3 (Foreground) --}}
        <g class="scene-wave-2" opacity="0.42">
            <path d="M-180 355 Q -90 340 0 355 T 180 355 T 360 355 T 540 355 T 720 355 T 900 355 T 1080 355 T 1260 355 T 1440 355 T 1620 355 T 1800 355 V420 H-180 Z" fill="#0284C7"/>
        </g>
        <g class="scene-wave-3" opacity="0.32">
            <path d="M-180 378 Q -90 364 0 378 T 180 378 T 360 378 T 540 378 T 720 378 T 900 378 T 1080 378 T 1260 378 T 1440 378 T 1620 378 T 1800 378 V420 H-180 Z" fill="#38BDF8"/>
        </g>
    </svg>
</div>
