@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Welcome Banner Ganda (Royal Navy + Sapphire/Sky Blue) --}}
    @php
        $authUser = auth()->user();
        $welcomeInitials = collect(explode(' ', $authUser->name))->map(fn ($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
        $orgLabel = session('company_name') ?: 'CargoTrace Global';
    @endphp
    <div class="space-y-3">
        {{-- Baris 1: Status Bar --}}
        <div class="bg-[#0B1E3D] border border-[#1E3A8A] rounded-xl px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-8 h-8 rounded-full bg-[#2563EB] text-white text-xs font-bold flex items-center justify-center shrink-0 ring-2 ring-[#38BDF8]/30">
                    {{ $welcomeInitials }}
                </div>
                <p class="text-sm font-medium text-white truncate">
                    <span data-i18n="welcome.back_prefix">Welcome back,</span> <span class="font-bold">{{ $authUser->name }}!</span>
                </p>
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-[#38BDF8]/15 text-[#38BDF8] border border-[#38BDF8]/30">
                    {{ strtoupper($authUser->role) }}
                </span>
            </div>
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#38BDF8] flex items-center gap-1.5 shrink-0">
                <span data-i18n="welcome.session_active">&bull; SECURE SESSION ACTIVE</span>
            </div>
        </div>

        {{-- Baris 2: Hero Welcome Card --}}
        <div class="bg-gradient-to-r from-[#0B1E3D] via-[#0F274D] to-[#132F5C] border border-[#1E3A8A] rounded-2xl p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 shadow-md">
            <div class="flex items-start gap-4 min-w-0">
                <div class="hidden sm:flex w-12 h-12 rounded-xl bg-gradient-to-br from-[#2563EB] to-[#1D4ED8] border border-[#38BDF8]/30 items-center justify-center text-white shrink-0 shadow-sm">
                    <svg class="w-7 h-7" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-widest text-[#38BDF8]" data-i18n="welcome.portal_label">
                        SHIPMENT VISIBILITY &amp; TRACKING PORTAL
                    </p>
                    <h2 class="text-xl sm:text-2xl font-bold text-white mt-1 tracking-tight">
                        <span data-i18n="welcome.hero_prefix">Welcome,</span> {{ $authUser->name }}
                        <span class="text-[#38BDF8] font-semibold">&bull; {{ $orgLabel }}</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1.5 max-w-2xl" data-i18n="welcome.hero_desc">
                        Monitor global cargo movements, carrier delay rates, live route coordinates, and operational exceptions in real time.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if($authUser->hasRole(['admin', 'operator']))
                    <a href="{{ route('shipments.create') }}" data-i18n="welcome.btn_new_shipment"
                       class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] hover:from-[#1D4ED8] hover:to-[#1E40AF] text-white shadow-sm shadow-[#2563EB]/30 transition">
                        + New Shipment
                    </a>
                @else
                    <a href="{{ route('tracking.index') }}" data-i18n="welcome.btn_track_shipments"
                       class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-lg bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] hover:from-[#1D4ED8] hover:to-[#1E40AF] text-white shadow-sm shadow-[#2563EB]/30 transition">
                        Track Shipments
                    </a>
                @endif

                <a href="{{ route('shipments.index') }}" data-i18n="welcome.btn_my_shipments"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-lg bg-[#1E3A8A]/50 hover:bg-[#1E3A8A]/80 border border-[#38BDF8]/30 text-white transition">
                    My Shipments
                </a>

                <a href="{{ route('tracking.index') }}" data-i18n="welcome.btn_live_map"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-lg bg-[#38BDF8]/15 hover:bg-[#38BDF8]/25 border border-[#38BDF8]/40 text-[#38BDF8] transition">
                    Live Map
                </a>
            </div>
        </div>
    </div>

    {{-- Row 1: 5 Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        {{-- Total Shipments --}}
        <div class="h-full bg-white rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#2563EB] shadow-sm hover:border-[#06B6D4]/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md p-4 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#2563EB]/15 to-[#06B6D4]/20 text-[#2563EB] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500" data-i18n="card.total_shipments">Total Shipments</p>
                <p class="text-2xl font-bold text-slate-800">{{ number_format($totalShipments) }}</p>
            </div>
        </div>

        {{-- In Transit --}}
        <div class="h-full bg-white rounded-xl border border-slate-200/80 border-t-[3px] border-t-[#06B6D4] shadow-sm hover:border-[#06B6D4]/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md p-4 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-cyan-100 text-[#06B6D4] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500" data-i18n="card.in_transit">In Transit</p>
                <p class="text-2xl font-bold text-slate-800">{{ number_format($inTransitCount) }}</p>
            </div>
        </div>

        {{-- Delivered --}}
        <div class="h-full bg-white rounded-xl border border-slate-200/80 border-t-[3px] border-t-emerald-500 shadow-sm hover:border-[#06B6D4]/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md p-4 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500" data-i18n="card.delivered">Delivered</p>
                <p class="text-2xl font-bold text-slate-800">{{ number_format($deliveredCount) }}</p>
            </div>
        </div>

        {{-- Delayed --}}
        <div class="h-full bg-white rounded-xl border border-slate-200/80 border-t-[3px] border-t-amber-500 shadow-sm hover:border-[#06B6D4]/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md p-4 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500" data-i18n="card.delayed">Delayed</p>
                <p class="text-2xl font-bold text-slate-800">{{ number_format($delayedCount) }}</p>
            </div>
        </div>

        {{-- Open Exceptions --}}
        <div class="h-full bg-white rounded-xl border border-slate-200/80 border-t-[3px] border-t-rose-500 shadow-sm hover:border-[#06B6D4]/60 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md p-4 flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-medium text-slate-500" data-i18n="card.open_exceptions">Open Exceptions</p>
                <p class="text-2xl font-bold text-slate-800">{{ number_format($openExceptionsCount) }}</p>
            </div>
        </div>
    </div>

    {{-- Row 2: 3 Columns (Bar Chart, Doughnut Chart, Mini Map) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        {{-- Bar Chart: Shipments by Status --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 flex flex-col">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="font-bold text-slate-800 text-base" data-i18n="card.shipments_by_status">Shipments by Status</h2>
                    <p class="text-xs text-slate-500" data-i18n="card.shipments_by_status_sub">Overview of shipments by status</p>
                </div>
                <div class="bg-blue-50 border border-blue-100 rounded-lg px-2.5 py-1 text-right">
                    <p class="text-sm font-bold text-blue-700 leading-none">{{ number_format($totalShipments) }}</p>
                    <p class="text-[10px] text-blue-600" data-i18n="lbl.total">Total</p>
                </div>
            </div>
            <div class="relative flex-1 min-h-[210px]">
                <canvas id="statusBarChart"></canvas>
            </div>
        </div>

        {{-- Doughnut Chart: Delay Rate by Carrier --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 flex flex-col">
            <div class="mb-4">
                <h2 class="font-bold text-slate-800 text-base" data-i18n="card.delay_rate_by_carrier">Delay Rate by Carrier</h2>
                <p class="text-xs text-slate-500" data-i18n="card.delay_rate_by_carrier_sub">Distribution of delay rates across carriers</p>
            </div>
            <div class="flex flex-col items-center gap-4 flex-1">
                <div class="relative w-40 h-40 mx-auto shrink-0">
                    <canvas id="carrierDoughnutChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-xl font-bold text-slate-800">{{ $averageDelayRate }}%</span>
                        <span class="text-[10px] text-slate-500 text-center leading-tight" data-i18n="lbl.avg_delay">Average Delay Rate</span>
                    </div>
                </div>
                <div class="w-full space-y-2 text-xs pt-2 border-t border-slate-100">
                    @php $dotColors = ['bg-blue-600', 'bg-amber-500', 'bg-slate-500', 'bg-emerald-500', 'bg-indigo-500']; @endphp
                    @forelse($carrierStats as $idx => $cs)
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-700 leading-snug">
                                <span class="w-2.5 h-2.5 rounded-sm {{ $dotColors[$idx % count($dotColors)] }} shrink-0"></span>
                                <span>{{ $cs['name'] }}</span>
                            </span>
                            <span class="font-semibold text-slate-800 shrink-0">{{ $cs['rate'] }}%</span>
                        </div>
                    @empty
                        <p class="text-slate-400">No carrier data.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Mini Map: Shipment Map --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 flex flex-col">
            <div class="mb-3 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-800 text-base" data-i18n="card.shipment_map">Shipment Map</h2>
                    <p class="text-xs text-slate-500" data-i18n="card.shipment_map_sub">Real-time shipment routes and locations</p>
                </div>
                <button type="button" onclick="openFullMapModal()" data-i18n="btn.full_view"
                        class="text-xs font-semibold text-[#2563EB] hover:text-[#1D4ED8] hover:underline focus:outline-none focus:ring-2 focus:ring-[#38BDF8] rounded px-1.5 py-0.5 transition">
                    Full View
                </button>
            </div>
            <div id="dashboardMap" class="w-full h-52 rounded-lg border border-slate-200 overflow-hidden"></div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-600">
                <span>&#x1F535; Pelabuhan Asal / Maritime Lane</span>
                <span>&#x1F7E2; Tujuan / Delivered</span>
                <span>&#x1F7E0; Jalur Transit / Darat</span>
                <span>&#x1F534; Delay / Exception Flagged</span>
            </div>
        </div>
    </div>

    {{-- Row 3: Recent Shipments Table --}}
    <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-bold text-slate-800 text-base" data-i18n="card.recent_shipments">Recent Shipments</h2>
                <p class="text-xs text-slate-500" data-i18n="card.recent_shipments_sub">Live overview of all shipments</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ url()->current() }}" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                           class="px-3 py-1.5 text-xs rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <select name="status" class="px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                        <option value="">All Status</option>
                        @foreach(['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED', 'DELAYED'] as $st)
                            <option value="{{ $st }}" @selected(request('status') === $st)>{{ str_replace('_', ' ', $st) }}</option>
                        @endforeach
                    </select>

                    <select name="carrier_id" class="px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                        <option value="">All Carriers</option>
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}" @selected((string) request('carrier_id') === (string) $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>

                    <select name="origin_id" class="px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                        <option value="">All Origins</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected((string) request('origin_id') === (string) $loc->id)>{{ $loc->location_code }} - {{ $loc->name }}</option>
                        @endforeach
                    </select>

                    <button type="submit" data-i18n="btn.filter" class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-800 text-white hover:bg-slate-700 transition">
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'status', 'carrier_id', 'origin_id', 'destination_id']))
                        <a href="{{ url()->current() }}" data-i18n="btn.reset" class="px-2.5 py-1.5 text-xs text-slate-500 hover:text-slate-800">Reset</a>
                    @endif
                </form>

                <a href="{{ route('shipments.export.csv', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span data-i18n="btn.export_csv">Export CSV</span>
                </a>

                @if(auth()->user()->hasRole(['admin', 'operator']))
                    <a href="{{ route('shipments.create') }}" data-i18n="welcome.btn_new_shipment"
                       class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded-lg bg-gradient-to-r from-[#2563EB] to-[#1D4ED8] hover:from-[#1D4ED8] hover:to-[#1E40AF] text-white shadow-sm transition">
                        + New Shipment
                    </a>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="px-5 py-3">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'shipment_number', 'sort_dir' => $sortBy === 'shipment_number' && $sortDir === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-slate-800" data-i18n="tbl.shipment_no">
                                Shipment No.
                            </a>
                        </th>
                        <th class="px-5 py-3" data-i18n="tbl.customer">Customer</th>
                        <th class="px-5 py-3" data-i18n="tbl.carrier">Carrier</th>
                        <th class="px-5 py-3" data-i18n="tbl.origin">Origin</th>
                        <th class="px-5 py-3" data-i18n="tbl.destination">Destination</th>
                        <th class="px-5 py-3">
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'expected_arrival', 'sort_dir' => $sortBy === 'expected_arrival' && $sortDir === 'asc' ? 'desc' : 'asc']) }}" class="hover:text-slate-800" data-i18n="tbl.eta">
                                ETA
                            </a>
                        </th>
                        <th class="px-5 py-3" data-i18n="tbl.status">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentShipments as $s)
                        @php
                            $statusBadges = [
                                'CREATED' => 'bg-slate-100 text-slate-700',
                                'BOOKED' => 'bg-indigo-100 text-indigo-700',
                                'PICKED_UP' => 'bg-cyan-100 text-cyan-700',
                                'IN_TRANSIT' => 'bg-blue-600 text-white',
                                'DELIVERED' => 'bg-emerald-600 text-white',
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 font-semibold">
                                <a href="{{ route('shipments.show', $s) }}" class="text-blue-600 hover:underline">
                                    {{ $s->shipment_number }}
                                </a>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $s->customer?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $s->carrier?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $s->originLocation?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $s->destinationLocation?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                                {{ ($s->estimated_arrival ?? $s->expected_arrival)?->format('Y-m-d') ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2.5 py-1 rounded text-[11px] font-bold uppercase {{ $statusBadges[$s->current_status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ str_replace('_', ' ', $s->current_status) }}
                                    </span>
                                    @if($s->is_delayed)
                                        <span class="px-2 py-1 rounded text-[10px] font-bold uppercase bg-rose-600 text-white">
                                            DELAYED
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400 text-sm">
                                Belum ada data shipment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recentShipments->hasPages())
            <div class="px-5 py-3 border-t border-slate-100">
                {{ $recentShipments->links() }}
            </div>
        @endif
    </div>

    {{-- Full View Shipment Map Modal (Royal Navy / Sapphire Blue) --}}
    <div id="fullMapModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#07142B]/80 backdrop-blur-sm"
         role="dialog" aria-modal="true" aria-labelledby="fullMapModalTitle"
         onclick="if (event.target === this) closeFullMapModal()">
        <div class="w-full max-w-6xl bg-[#0B1E3D] border border-[#1E3A8A] rounded-2xl shadow-2xl overflow-hidden text-white">
            <div class="px-5 py-4 border-b border-[#1E3A8A] flex items-center justify-between gap-4">
                <div>
                    <h3 id="fullMapModalTitle" class="text-base font-bold text-white">Full View Peta Pengiriman</h3>
                    <p class="text-xs text-[#38BDF8]">Visualisasi rute maritim, titik transit, dan status keterlambatan global</p>
                </div>
                <button type="button" onclick="closeFullMapModal()" aria-label="Tutup peta"
                        class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-[#1E3A8A]/60 focus:outline-none focus:ring-2 focus:ring-[#38BDF8] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-4 bg-white">
                <div id="fullDashboardMap" class="w-full h-[65vh] min-h-[380px] rounded-xl border border-slate-200 overflow-hidden"></div>
            </div>

            <div class="px-5 py-3 bg-[#0F274D] border-t border-[#1E3A8A] flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-200">
                    <span>&#x1F535; Pelabuhan Asal / Maritime Lane</span>
                    <span>&#x1F7E2; Tujuan / Delivered</span>
                    <span>&#x1F7E0; Jalur Transit / Darat</span>
                    <span>&#x1F534; Delay / Exception Flagged</span>
                </div>
                <button type="button" onclick="closeFullMapModal()"
                        class="px-4 py-1.5 text-xs font-semibold rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white transition focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@include('partials.map-helpers')
<script>
    // 1. Bar Chart: Shipments by Status
    const statusCtx = document.getElementById('statusBarChart').getContext('2d');
    window.statusBarChart = new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: @json($statusChartData['labels']),
            datasets: [{
                label: 'Shipments',
                data: @json($statusChartData['values']),
                backgroundColor: ['#2563eb', '#10b981', '#ea580c', '#dc2626'],
                borderRadius: 6,
                barThickness: 32,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Doughnut Chart: Delay Rate by Carrier
    const carrierStats = @json($carrierStats);
    const doughnutCtx = document.getElementById('carrierDoughnutChart').getContext('2d');
    const hasCarrierRates = carrierStats.some(c => c.rate > 0);
    new Chart(doughnutCtx, {
        type: 'doughnut',
        data: {
            labels: carrierStats.map(c => c.name),
            datasets: [{
                data: hasCarrierRates ? carrierStats.map(c => c.rate) : carrierStats.map(() => 1),
                backgroundColor: ['#2563eb', '#f97316', '#64748b', '#10b981', '#6366f1'],
                borderWidth: 2,
                borderColor: '#ffffff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.label}: ${carrierStats[ctx.dataIndex].rate}%`
                    }
                }
            }
        }
    });

    // 3. Mini Map & Full View Modal Map (Leaflet.js)
    const mapShipments = @json($mapShipments);

    function renderShipmentsOnMap(targetMap, shipments) {
        const mapBounds = [];
        shipments.forEach(s => {
            const points = [];
            const isDelayed = Boolean(s.is_delayed);
            const isDelivered = s.status === 'DELIVERED';
            const isLand = s.carrier_category === 'land';

            if (s.origin && s.origin.lat && s.origin.lng) {
                const originPt = [s.origin.lat, s.origin.lng];
                points.push(originPt);
                mapBounds.push(originPt);
                L.marker(originPt, { icon: createCargoDivIcon('origin') })
                    .addTo(targetMap)
                    .bindPopup(`<strong>Origin: ${s.origin.name ?? s.shipment_number}</strong><br>${s.shipment_number}`);
            }
            if (s.current && s.current.lat && s.current.lng) {
                const curPt = [s.current.lat, s.current.lng];
                points.push(curPt);
                mapBounds.push(curPt);
                const curVariant = isDelayed ? 'delayed' : (isDelivered ? 'destination' : (isLand ? 'transit' : 'maritime'));
                L.marker(curPt, { icon: createCargoDivIcon(curVariant) })
                    .addTo(targetMap)
                    .bindPopup(
                        `<strong>${s.shipment_number}</strong><br>Carrier: ${s.carrier}<br>Status: ${s.status}<br><a href="${s.url}" style="color:#2563eb;">Detail &rarr;</a>`
                    );
            }
            if (s.destination && s.destination.lat && s.destination.lng) {
                const destPt = [s.destination.lat, s.destination.lng];
                points.push(destPt);
                mapBounds.push(destPt);
                L.marker(destPt, { icon: createCargoDivIcon('destination') })
                    .addTo(targetMap)
                    .bindPopup(`<strong>Destination: ${s.destination.name ?? s.shipment_number}</strong><br>${s.shipment_number}`);
            }
            if (points.length >= 2) {
                const lineOpts = isDelayed
                    ? { color: '#DC2626', weight: 3, dashArray: '8, 6', opacity: 0.9 }
                    : (isDelivered
                        ? { color: '#16A34A', weight: 3, opacity: 0.9 }
                        : (isLand
                            ? { color: '#F97316', weight: 3, opacity: 0.9 }
                            : { color: '#2563EB', weight: 3, opacity: 0.85 }));
                L.polyline(points, lineOpts).addTo(targetMap);
            }
        });
        return mapBounds;
    }

    const map = L.map('dashboardMap').setView([10, 80], 2);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const bounds = renderShipmentsOnMap(map, mapShipments);
    if (bounds.length > 0) {
        map.fitBounds(bounds, { padding: [25, 25], maxZoom: 5 });
    }

    let fullMap = null;
    let fullMapBounds = [];

    function openFullMapModal() {
        const modal = document.getElementById('fullMapModal');
        if (!modal) return;
        modal.classList.remove('hidden');

        if (!fullMap) {
            fullMap = L.map('fullDashboardMap').setView([10, 80], 2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(fullMap);
            fullMapBounds = renderShipmentsOnMap(fullMap, mapShipments);
        }

        setTimeout(() => {
            fullMap.invalidateSize();
            if (fullMapBounds.length > 0) {
                fullMap.fitBounds(fullMapBounds, { padding: [35, 35], maxZoom: 6 });
            }
        }, 150);
    }

    function closeFullMapModal() {
        const modal = document.getElementById('fullMapModal');
        if (modal) modal.classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeFullMapModal();
        }
    });
</script>
@endpush

