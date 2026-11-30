@extends('layouts.app')

@section('title', __('common.navigation.exceptions'))

@section('content')
@php
    $isId = app()->getLocale() === 'id';
    $activeStatus = request('status');
@endphp
<div class="space-y-5">
    <!-- 1. Page Header Card (Clean Full-Width Header with Total Counter Badge) -->
    <div class="bg-white rounded-2xl border border-[#EFE6EA] p-6 shadow-sm">
        <div class="flex flex-wrap items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1A1718]">
                {{ $isId ? 'Pusat Manajemen Pengecualian & Insiden Kargo' : 'Cargo Exception & Incident Management Center' }}
            </h1>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FCECF1] text-[#BE2B5B] text-xs font-bold font-mono whitespace-nowrap">
                {{ $exceptions->total() }} {{ __('common.navigation.exceptions') }}
            </span>
        </div>
        <p class="text-xs sm:text-sm text-[#6B6467] mt-1.5 leading-relaxed">
            {{ $isId ? 'Pantau penahanan bea cukai, gangguan cuaca, kongesti pelabuhan, dan status penyelesaian insiden.' : 'Monitor customs holds, weather disruptions, port congestion, and incident resolution lifecycles.' }}
        </p>
    </div>

    <!-- 2. Filter Card (Top Status Quick Tabs + Bottom Search, Selectors & Action Buttons) -->
    <div class="bg-white rounded-2xl border border-[#EFE6EA] shadow-sm overflow-hidden">
        <!-- Top Quick Status Tabs (1 Clean Single-Line Row) -->
        <div class="px-5 py-3.5 border-b border-[#EFE6EA] flex flex-wrap items-center gap-2 bg-white">
            <a href="{{ route('exceptions.index') }}" class="whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ !$activeStatus ? 'bg-[#BE2B5B] text-white shadow-2xs' : 'bg-[#FAF7F8] text-[#6B6467] hover:bg-[#FCECF1] hover:text-[#BE2B5B] border border-[#EFE6EA]' }}">
                {{ __('common.labels.all') }}
            </a>
            @foreach($statuses as $st)
                <a href="{{ route('exceptions.index', ['status' => $st->value]) }}" class="whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $activeStatus === $st->value ? 'bg-[#BE2B5B] text-white shadow-2xs' : 'bg-[#FAF7F8] text-[#6B6467] hover:bg-[#FCECF1] hover:text-[#BE2B5B] border border-[#EFE6EA]' }}">
                    {{ $st->label() }}
                </a>
            @endforeach
        </div>

        <!-- Bottom Filter Form Row -->
        <form method="GET" action="{{ route('exceptions.index') }}" class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-2 lg:col-span-4">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ $isId ? 'Cari nomor pengiriman atau deskripsi...' : 'Search shipment # or description...' }}"
                    class="w-full h-10 rounded-xl bg-white border border-[#E5DCE0] px-3.5 text-xs text-[#1A1718] placeholder-[#6B6467]/60 focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition"
                >
            </div>

            <div class="lg:col-span-3">
                <select name="type" class="w-full h-10 rounded-xl bg-white border border-[#E5DCE0] px-3 text-xs text-[#1A1718] focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition">
                    <option value="">{{ $isId ? 'Semua Jenis Masalah' : 'All Exception Types' }}</option>
                    @foreach($types as $type)
                        <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="severity" class="w-full h-10 rounded-xl bg-white border border-[#E5DCE0] px-3 text-xs text-[#1A1718] focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition">
                    <option value="">{{ $isId ? 'Semua Keparahan' : 'All Severities' }}</option>
                    @foreach($severities as $sev)
                        <option value="{{ $sev->value }}" @selected(request('severity') === $sev->value)>{{ $sev->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3 flex items-center justify-end gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <button type="submit" class="flex-1 lg:flex-initial h-10 px-5 rounded-xl bg-[#BE2B5B] hover:bg-[#A0224B] text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5 whitespace-nowrap shadow-xs transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <span>{{ __('common.actions.filter') }}</span>
                </button>
                <a href="{{ route('exceptions.index') }}" class="h-10 px-4 rounded-xl bg-white hover:bg-[#FAF7F8] border border-[#E5DCE0] text-[#1A1718] text-xs font-semibold inline-flex items-center justify-center whitespace-nowrap transition">
                    {{ __('common.labels.clear_all') }}
                </a>
            </div>
        </form>
    </div>

    <!-- 3. Exceptions Data Table Card -->
    <div class="bg-white rounded-2xl border border-[#EFE6EA] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-[#1A1718]">
                <thead class="bg-[#FAF7F8] text-[#6B6467] uppercase tracking-wider text-xs font-semibold border-b border-[#EFE6EA]">
                    <tr>
                        <th class="py-3.5 px-5 whitespace-nowrap">{{ $isId ? 'Nomor Pengiriman' : 'Shipment #' }}</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">{{ $isId ? 'Jenis & Deskripsi' : 'Type & Description' }}</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">{{ $isId ? 'Keparahan' : 'Severity' }}</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">{{ __('common.labels.status') }}</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">{{ $isId ? 'Waktu Deteksi' : 'Detected At' }}</th>
                        <th class="py-3.5 px-5 text-right whitespace-nowrap">{{ __('common.labels.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE6EA]">
                    @forelse($exceptions as $ex)
                        <tr class="hover:bg-[#FAF7F8]/60 transition">
                            <td class="py-3.5 px-5 align-middle whitespace-nowrap">
                                @if($ex->shipment)
                                    <a href="{{ route('shipments.show', $ex->shipment) }}" class="font-mono font-bold text-[#BE2B5B] hover:underline block">
                                        {{ $ex->shipment->shipment_number }}
                                    </a>
                                    <div class="text-[11px] text-[#6B6467] mt-0.5">{{ $ex->shipment->carrier?->name }}</div>
                                @else
                                    <span class="text-[#6B6467]">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 align-middle max-w-md">
                                <div class="font-bold text-[#1A1718]">{{ $ex->type->label() }}</div>
                                <div class="text-[11px] text-[#6B6467] mt-0.5 line-clamp-2 leading-relaxed">{{ $ex->description }}</div>
                            </td>
                            <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ex->severity->badgeClasses() }}">
                                    {{ $ex->severity->label() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ex->status->badgeClasses() }}">
                                    {{ $ex->status->label() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 align-middle whitespace-nowrap font-mono text-[11px] text-[#6B6467]">
                                {{ $ex->detected_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-5 align-middle text-right whitespace-nowrap">
                                @if($ex->shipment)
                                    <a href="{{ route('shipments.show', $ex->shipment) }}" class="inline-flex items-center justify-center whitespace-nowrap px-3.5 py-1.5 rounded-xl bg-[#FCECF1] hover:bg-[#BE2B5B] text-[#BE2B5B] hover:text-white text-xs font-semibold transition">
                                        {{ __('common.actions.view') }} &rarr;
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-5 text-center text-xs text-[#6B6467]">
                                {{ $isId ? 'Tidak ada data pengecualian yang cocok.' : 'No matching exceptions found.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($exceptions->hasPages())
            <div class="px-5 py-4 border-t border-[#EFE6EA] bg-[#FAF7F8]/40">
                {{ $exceptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
