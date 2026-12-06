<style>
    @keyframes truck-bridge-lead {
        0%   { transform: translateX(-160px); }
        100% { transform: translateX(1600px); }
    }
    @keyframes truck-bridge-tail {
        0%   { transform: translateX(-340px); }
        100% { transform: translateX(1420px); }
    }
    @keyframes vessel-cruise-main {
        0%   { transform: translateX(-320px) translateY(0px); }
        25%  { transform: translateX(160px) translateY(-3px); }
        50%  { transform: translateX(640px) translateY(2px); }
        75%  { transform: translateX(1120px) translateY(-3px); }
        100% { transform: translateX(1600px) translateY(0px); }
    }
    @keyframes vessel-cruise-feeder {
        0%   { transform: translateX(1580px) translateY(0px); }
        25%  { transform: translateX(1100px) translateY(2px); }
        50%  { transform: translateX(620px) translateY(-2px); }
        75%  { transform: translateX(140px) translateY(2px); }
        100% { transform: translateX(-280px) translateY(0px); }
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
    .scene-truck-lead    { animation: truck-bridge-lead 19s linear infinite; }
    .scene-truck-tail    { animation: truck-bridge-tail 19s linear infinite; }
    .scene-vessel-main   { animation: vessel-cruise-main 36s linear infinite; }
    .scene-vessel-feeder { animation: vessel-cruise-feeder 28s linear infinite; }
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

    {{-- Harbor Suspension Bridge + 2 Large Trucks + 2 Cargo Vessels + Multi-Layer Ocean Waves --}}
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
        <rect x="0" y="255" width="1440" height="12" fill="#0D2247" stroke="#1E3A8A" stroke-width="1"/>
        <line x1="0" y1="261" x2="1440" y2="261" stroke="#38BDF8" stroke-opacity="0.35" stroke-width="1" stroke-dasharray="14 10"/>
        <g>
            @foreach([100, 240, 440, 620, 800, 980, 1200, 1340] as $lx)
                <line x1="{{ $lx }}" y1="255" x2="{{ $lx }}" y2="241" stroke="#38BDF8" stroke-opacity="0.45" stroke-width="1.5"/>
                <circle cx="{{ $lx }}" cy="240" r="2.6" fill="#38BDF8" class="scene-lamp"/>
            @endforeach
        </g>

        {{-- Large Container Truck #1 (Lead, ~106px) --}}
        <g class="scene-truck-lead">
            <polygon points="106,243 152,235 152,253 106,251" fill="#FDE047" fill-opacity="0.24"/>
            <rect x="2" y="220" width="76" height="28" rx="2.5" fill="#F8FAFC"/>
            <rect x="2" y="220" width="76" height="9" rx="2" fill="#2563EB"/>
            <line x1="20" y1="231" x2="20" y2="245" stroke="#CBD5E1" stroke-width="1.4"/>
            <line x1="38" y1="231" x2="38" y2="245" stroke="#CBD5E1" stroke-width="1.4"/>
            <line x1="56" y1="231" x2="56" y2="245" stroke="#CBD5E1" stroke-width="1.4"/>
            <rect x="4" y="248" width="96" height="3.5" rx="1" fill="#1E3A8A"/>
            <path d="M80 227 H97 L106 238 V250 H80 Z" fill="#2563EB"/>
            <path d="M84 230 H95 L101 237 H84 Z" fill="#38BDF8"/>
            <circle cx="105.5" cy="245" r="2.4" fill="#FDE047"/>
            <circle cx="16" cy="252" r="4.3" fill="#07142B" stroke="#38BDF8" stroke-width="1.6"/>
            <circle cx="32" cy="252" r="4.3" fill="#07142B" stroke="#38BDF8" stroke-width="1.6"/>
            <circle cx="66" cy="252" r="4.3" fill="#07142B" stroke="#38BDF8" stroke-width="1.6"/>
            <circle cx="92" cy="252" r="4.3" fill="#07142B" stroke="#38BDF8" stroke-width="1.6"/>
        </g>

        {{-- Large Container Truck #2 (Trailing, ~98px) --}}
        <g class="scene-truck-tail">
            <polygon points="98,243 140,236 140,253 98,251" fill="#FDE047" fill-opacity="0.22"/>
            <rect x="2" y="222" width="68" height="26" rx="2.5" fill="#38BDF8"/>
            <rect x="2" y="222" width="68" height="8" rx="2" fill="#0284C7"/>
            <line x1="18" y1="232" x2="18" y2="245" stroke="#E0F2FE" stroke-opacity="0.6" stroke-width="1.3"/>
            <line x1="35" y1="232" x2="35" y2="245" stroke="#E0F2FE" stroke-opacity="0.6" stroke-width="1.3"/>
            <line x1="52" y1="232" x2="52" y2="245" stroke="#E0F2FE" stroke-opacity="0.6" stroke-width="1.3"/>
            <rect x="4" y="248" width="88" height="3.5" rx="1" fill="#1E3A8A"/>
            <path d="M72 228 H89 L98 239 V250 H72 Z" fill="#1D4ED8"/>
            <path d="M76 231 H87 L93 238 H76 Z" fill="#E0F2FE"/>
            <circle cx="97.5" cy="245" r="2.2" fill="#FDE047"/>
            <circle cx="15" cy="252" r="4.1" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="30" cy="252" r="4.1" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="60" cy="252" r="4.1" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="85" cy="252" r="4.1" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
        </g>

        {{-- Feeder Cargo Vessel #2 (Opposite Direction Right-to-Left, ~170px, Parallax Layer) --}}
        <g class="scene-vessel-feeder" opacity="0.88">
            <rect x="122" y="272" width="20" height="28" rx="1.5" fill="#E2E8F0"/>
            <rect x="126" y="260" width="8" height="12" rx="1" fill="#2563EB"/>
            <rect x="126" y="260" width="8" height="3" fill="#38BDF8"/>
            <rect x="126" y="276" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            <rect x="133" y="276" width="4" height="2.5" rx="0.5" fill="#FDE047"/>
            {{-- Containers --}}
            <rect x="36" y="286" width="20" height="14" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="57" y="286" width="20" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="78" y="286" width="20" height="14" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="99" y="286" width="20" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="50" y="272" width="20" height="14" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="71" y="272" width="20" height="14" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.7"/>
            <rect x="92" y="272" width="20" height="14" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.7"/>
            {{-- Hull --}}
            <path d="M12 300 H156 L146 322 H24 Z" fill="#0B1E3D" stroke="#38BDF8" stroke-opacity="0.55" stroke-width="1"/>
            <path d="M18 313 H150 L146 322 H24 Z" fill="#0284C7"/>
        </g>

        {{-- Wave Layer 1 (Back) --}}
        <g class="scene-wave-1" opacity="0.45">
            <path d="M-180 326 Q -90 312 0 326 T 180 326 T 360 326 T 540 326 T 720 326 T 900 326 T 1080 326 T 1260 326 T 1440 326 T 1620 326 T 1800 326 V420 H-180 Z" fill="#1D4ED8"/>
        </g>

        {{-- Main Large Ocean Cargo Vessel #1 (~280px wide, Left-to-Right) --}}
        <g class="scene-vessel-main">
            {{-- Bridge / Superstructure --}}
            <rect x="30" y="272" width="32" height="44" rx="2" fill="#F8FAFC"/>
            <rect x="25" y="266" width="42" height="7" rx="1" fill="#E2E8F0"/>
            {{-- Funnel --}}
            <rect x="38" y="252" width="12" height="14" rx="1" fill="#2563EB"/>
            <rect x="38" y="252" width="12" height="4" fill="#38BDF8"/>
            {{-- Illuminated Bridge Windows --}}
            <rect x="35" y="277" width="5" height="3.5" rx="0.5" fill="#FDE047"/>
            <rect x="43" y="277" width="5" height="3.5" rx="0.5" fill="#FDE047"/>
            <rect x="51" y="277" width="5" height="3.5" rx="0.5" fill="#FDE047"/>
            <rect x="35" y="286" width="21" height="3" rx="0.5" fill="#38BDF8" fill-opacity="0.75"/>

            {{-- Stacked Maritime Containers (Bottom Row) --}}
            <rect x="68" y="296" width="32" height="20" rx="1.2" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="102" y="296" width="32" height="20" rx="1.2" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="136" y="296" width="32" height="20" rx="1.2" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="170" y="296" width="32" height="20" rx="1.2" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="204" y="296" width="32" height="20" rx="1.2" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.9"/>
            {{-- Stacked Maritime Containers (Top Row) --}}
            <rect x="76" y="276" width="32" height="20" rx="1.2" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="110" y="276" width="32" height="20" rx="1.2" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="144" y="276" width="32" height="20" rx="1.2" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.9"/>
            <rect x="178" y="276" width="32" height="20" rx="1.2" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.9"/>

            {{-- Vessel Hull (Royal Navy #0B1E3D + Blue Trim) --}}
            <path d="M8 316 H284 L266 352 H24 Z" fill="#0B1E3D" stroke="#38BDF8" stroke-opacity="0.65" stroke-width="1.4"/>
            <path d="M18 336 H274 L266 352 H24 Z" fill="#1D4ED8"/>
            <line x1="22" y1="323" x2="278" y2="323" stroke="#38BDF8" stroke-opacity="0.55" stroke-width="1.3"/>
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
