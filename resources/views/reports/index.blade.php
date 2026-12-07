@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Shipment Analytics & Reports')

@section('content')
    <div class="flex flex-wrap items-center justify-end gap-2.5 no-print print:hidden">
        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-lg bg-[#2563EB] hover:bg-[#1D4ED8] text-white shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span data-i18n="reports.print_pdf">Print / Export PDF</span>
        </button>

        <a href="{{ route('shipments.export.csv') }}" data-i18n="reports.export_csv"
           class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 shadow-sm transition">
            Export Full Shipments CSV
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200/80 p-5">
            <p class="text-xs text-slate-500 font-medium" data-i18n="card.total_shipments">Total Shipments</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">{{ number_format($totalShipments) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/80 p-5">
            <p class="text-xs text-slate-500 font-medium" data-i18n="card.delivered">Delivered</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($deliveredCount) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/80 p-5">
            <p class="text-xs text-slate-500 font-medium" data-i18n="reports.delayed_shipments">Delayed Shipments</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">{{ number_format($delayedCount) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200/80 p-5">
            <p class="text-xs text-slate-500 font-medium" data-i18n="reports.on_time_perf">On-Time Performance</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $onTimeRate }}%</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Carrier Performance Table --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="font-bold text-slate-800 text-base" data-i18n="reports.carrier_perf">Carrier Performance</h2>
            </div>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase">
                        <th class="px-5 py-3" data-i18n="tbl.carrier">Carrier</th>
                        <th class="px-5 py-3" data-i18n="lbl.total">Total</th>
                        <th class="px-5 py-3" data-i18n="card.delivered">Delivered</th>
                        <th class="px-5 py-3" data-i18n="card.delayed">Delayed</th>
                        <th class="px-5 py-3" data-i18n="reports.delay_rate">Delay Rate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($carrierPerformance as $cp)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-slate-800">{{ $cp['name'] }} ({{ $cp['code'] }})</td>
                            <td class="px-5 py-3">{{ $cp['total'] }}</td>
                            <td class="px-5 py-3 text-emerald-600 font-semibold">{{ $cp['delivered'] }}</td>
                            <td class="px-5 py-3 text-rose-600 font-semibold">{{ $cp['delayed'] }}</td>
                            <td class="px-5 py-3">{{ $cp['delay_rate'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Status & Exception Breakdown --}}
        <div class="bg-white rounded-xl border border-slate-200/80 shadow-sm p-5 space-y-5">
            <div>
                <h2 class="font-bold text-slate-800 text-base mb-3">Shipments by Stage</h2>
                <div class="space-y-2 text-sm">
                    @foreach($statusBreakdown as $st => $cnt)
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span class="font-medium text-slate-600">{{ str_replace('_', ' ', $st) }}</span>
                            <span class="font-bold text-slate-800">{{ $cnt }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="font-bold text-slate-800 text-base mb-3">Exceptions by Type</h2>
                <div class="space-y-2 text-sm">
                    @forelse($exceptionSummary as $type => $cnt)
                        <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                            <span class="font-medium text-slate-600">{{ str_replace('_', ' ', $type) }}</span>
                            <span class="font-bold text-rose-600">{{ $cnt }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada exception tercatat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

