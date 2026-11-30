<style>
    @keyframes truck-bridge {
        0%   { transform: translateX(-140px); }
        100% { transform: translateX(1580px); }
    }
    @keyframes vessel-cruise {
        0%   { transform: translateX(-280px) translateY(0px); }
        25%  { transform: translateX(180px) translateY(-3px); }
        50%  { transform: translateX(640px) translateY(2px); }
        75%  { transform: translateX(1100px) translateY(-3px); }
        100% { transform: translateX(1580px) translateY(0px); }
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
    .scene-truck  { animation: truck-bridge 18s linear infinite; }
    .scene-vessel { animation: vessel-cruise 34s linear infinite; }
    .scene-wave-1 { animation: wave-slow 14s linear infinite; }
    .scene-wave-2 { animation: wave-mid 10s linear infinite; }
    .scene-wave-3 { animation: wave-slow 8s linear infinite; }
    .scene-lamp   { animation: lamp-blink 2.8s ease-in-out infinite; }
</style>

{{-- Full-Screen Maritime Twilight Background Scene --}}
<div class="fixed inset-0 w-full h-full pointer-events-none overflow-hidden z-0 bg-gradient-to-b from-[#07142B] via-[#0B1E3D] to-[#0F2952]" aria-hidden="true">
    {{-- Subtle Coordinate Grid & Stars --}}
    <div class="absolute inset-0 opacity-15"
         style="background-image: linear-gradient(to right, #1E3A8A 1px, transparent 1px), linear-gradient(to bottom, #1E3A8A 1px, transparent 1px); background-size: 64px 64px;">
    </div>

    {{-- Distant Horizon Glow --}}
    <div class="absolute bottom-24 inset-x-0 h-56 bg-gradient-to-t from-[#1D4ED8]/20 via-[#38BDF8]/5 to-transparent"></div>

    {{-- Harbor Suspension Bridge + Truck + Cargo Vessel + Multi-Layer Ocean Waves --}}
    <svg class="absolute bottom-0 left-0 w-full h-[58vh] min-h-[340px]" viewBox="0 0 1440 420" preserveAspectRatio="xMidYMax slice" fill="none" xmlns="http://www.w3.org/2000/svg">
        {{-- Bridge Suspension Cables (Glowing Sky Blue) --}}
        <g stroke="#38BDF8" stroke-opacity="0.35" stroke-width="1.6">
            {{-- Main Catenary Cables --}}
            <path d="M-40 245 Q 160 220 340 72" />
            <path d="M340 72 Q 720 245 1100 72" stroke-width="2.2" />
            <path d="M1100 72 Q 1280 220 1480 245" />
            {{-- Vertical Suspender Ropes (Left Span) --}}
            <line x1="120" y1="212" x2="120" y2="255"/>
            <line x1="200" y1="172" x2="200" y2="255"/>
            <line x1="270" y1="125" x2="270" y2="255"/>
            {{-- Vertical Suspender Ropes (Center Span) --}}
            <line x1="420" y1="122" x2="420" y2="255"/>
            <line x1="500" y1="158" x2="500" y2="255"/>
            <line x1="580" y1="184" x2="580" y2="255"/>
            <line x1="660" y1="199" x2="660" y2="255"/>
            <line x1="740" y1="202" x2="740" y2="255"/>
            <line x1="820" y1="195" x2="820" y2="255"/>
            <line x1="900" y1="175" x2="900" y2="255"/>
            <line x1="980" y1="145" x2="980" y2="255"/>
            <line x1="1040" y1="112" x2="1040" y2="255"/>
            {{-- Vertical Suspender Ropes (Right Span) --}}
            <line x1="1170" y1="125" x2="1170" y2="255"/>
            <line x1="1240" y1="172" x2="1240" y2="255"/>
            <line x1="1320" y1="212" x2="1320" y2="255"/>
        </g>

        {{-- Bridge Towers --}}
        <g fill="#0A1933" stroke="#1E3A8A" stroke-width="1.5">
            {{-- Left Tower --}}
            <rect x="326" y="64" width="12" height="260" rx="2"/>
            <rect x="346" y="64" width="12" height="260" rx="2"/>
            <rect x="326" y="96" width="32" height="8" fill="#1E3A8A"/>
            <rect x="326" y="165" width="32" height="8" fill="#1E3A8A"/>
            <circle cx="342" cy="60" r="3.5" fill="#38BDF8" class="scene-lamp"/>

            {{-- Right Tower --}}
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

        {{-- Animated Container Truck on Bridge Deck --}}
        <g class="scene-truck">
            {{-- Soft Yellow Headlight Beam --}}
            <polygon points="94,244 136,237 136,253 94,251" fill="#FDE047" fill-opacity="0.24"/>
            {{-- Trailer Container (Blue/White) --}}
            <rect x="4" y="224" width="66" height="24" rx="2.5" fill="#F8FAFC"/>
            <rect x="4" y="224" width="66" height="8" rx="2" fill="#2563EB"/>
            <line x1="20" y1="234" x2="20" y2="245" stroke="#CBD5E1" stroke-width="1.2"/>
            <line x1="36" y1="234" x2="36" y2="245" stroke="#CBD5E1" stroke-width="1.2"/>
            <line x1="52" y1="234" x2="52" y2="245" stroke="#CBD5E1" stroke-width="1.2"/>
            {{-- Chassis --}}
            <rect x="6" y="248" width="84" height="3.5" rx="1" fill="#1E3A8A"/>
            {{-- Truck Cab --}}
            <path d="M72 230 H86 L94 240 V250 H72 Z" fill="#2563EB"/>
            <path d="M76 233 H85 L90 239 H76 Z" fill="#38BDF8"/>
            {{-- Headlight --}}
            <circle cx="93.5" cy="246" r="2.2" fill="#FDE047"/>
            {{-- Wheels --}}
            <circle cx="17" cy="252" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="31" cy="252" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="60" cy="252" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
            <circle cx="82" cy="252" r="4" fill="#07142B" stroke="#38BDF8" stroke-width="1.5"/>
        </g>

        {{-- Animated Large Ocean Cargo Vessel --}}
        <g class="scene-vessel">
            {{-- Bridge / Superstructure --}}
            <rect x="28" y="274" width="24" height="36" rx="2" fill="#F8FAFC"/>
            <rect x="24" y="269" width="32" height="6" rx="1" fill="#E2E8F0"/>
            {{-- Funnel --}}
            <rect x="34" y="257" width="10" height="12" rx="1" fill="#2563EB"/>
            <rect x="34" y="257" width="10" height="3.5" fill="#38BDF8"/>
            {{-- Illuminated Bridge Windows --}}
            <rect x="32" y="278" width="4" height="3" rx="0.5" fill="#FDE047"/>
            <rect x="38" y="278" width="4" height="3" rx="0.5" fill="#FDE047"/>
            <rect x="44" y="278" width="4" height="3" rx="0.5" fill="#FDE047"/>
            <rect x="32" y="286" width="16" height="2.5" rx="0.5" fill="#38BDF8" fill-opacity="0.7"/>

            {{-- Stacked Maritime Containers (Bottom Row) --}}
            <rect x="58" y="294" width="24" height="16" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="83" y="294" width="24" height="16" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="108" y="294" width="24" height="16" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="133" y="294" width="24" height="16" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="158" y="294" width="24" height="16" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.8"/>
            {{-- Stacked Maritime Containers (Top Row) --}}
            <rect x="64" y="278" width="24" height="16" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="89" y="278" width="24" height="16" rx="1" fill="#2563EB" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="114" y="278" width="24" height="16" rx="1" fill="#38BDF8" stroke="#0B1E3D" stroke-width="0.8"/>
            <rect x="139" y="278" width="24" height="16" rx="1" fill="#F59E0B" stroke="#0B1E3D" stroke-width="0.8"/>

            {{-- Vessel Hull --}}
            <path d="M10 310 H212 L198 338 H22 Z" fill="#0B1E3D" stroke="#38BDF8" stroke-opacity="0.6" stroke-width="1.2"/>
            <path d="M18 326 H204 L198 338 H22 Z" fill="#1D4ED8"/>
            <line x1="22" y1="316" x2="206" y2="316" stroke="#38BDF8" stroke-opacity="0.5" stroke-width="1.2"/>
        </g>

        {{-- Multi-Layer Animated Ocean Waves --}}
        <g class="scene-wave-1" opacity="0.45">
            <path d="M-180 335 Q -90 320 0 335 T 180 335 T 360 335 T 540 335 T 720 335 T 900 335 T 1080 335 T 1260 335 T 1440 335 T 1620 335 T 1800 335 V420 H-180 Z" fill="#1D4ED8"/>
        </g>
        <g class="scene-wave-2" opacity="0.42">
            <path d="M-180 355 Q -90 340 0 355 T 180 355 T 360 355 T 540 355 T 720 355 T 900 355 T 1080 355 T 1260 355 T 1440 355 T 1620 355 T 1800 355 V420 H-180 Z" fill="#0284C7"/>
        </g>
        <g class="scene-wave-3" opacity="0.32">
            <path d="M-180 378 Q -90 364 0 378 T 180 378 T 360 378 T 540 378 T 720 378 T 900 378 T 1080 378 T 1260 378 T 1440 378 T 1620 378 T 1800 378 V420 H-180 Z" fill="#38BDF8"/>
        </g>
    </svg>
</div>

