@extends('layouts.app')

@section('title', __('common.navigation.exceptions'))

@section('content')
@php
    $isId = app()->getLocale() === 'id';
@endphp
<div class="space-y-6">
    <!-- Top Header -->
    <div class="nex-card p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#4A2C35]">
                {{ $isId ? 'Pusat Manajemen Pengecualian & Insiden Kargo' : 'Cargo Exception & Incident Management Center' }}
            </h1>
            <p class="text-xs sm:text-sm text-[#8C737B] mt-1">
                {{ $isId ? 'Pantau penahanan bea cukai, gangguan cuaca, kongesti pelabuhan, dan status penyelesaian insiden.' : 'Monitor customs holds, weather disruptions, port congestion, and incident resolution lifecycles.' }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('exceptions.index') }}" class="px-3.5 py-1.5 rounded-full border transition {{ !request('status') ? 'bg-[#BE2B5B] text-white border-[#BE2B5B]' : 'bg-white text-[#6E545D] border-[#ECE4E8] hover:border-pink-300' }}">
                {{ __('common.labels.all') }}
            </a>
            @foreach($statuses as $st)
                <a href="{{ route('exceptions.index', ['status' => $st->value]) }}" class="px-3.5 py-1.5 rounded-full border transition {{ request('status') === $st->value ? 'bg-[#BE2B5B] text-white border-[#BE2B5B]' : 'bg-white text-[#6E545D] border-[#ECE4E8] hover:border-pink-300' }}">
                    {{ $st->label() }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="nex-card p-5">
        <form method="GET" action="{{ route('exceptions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="{{ $isId ? 'Cari nomor pengiriman atau deskripsi...' : 'Search shipment # or description...' }}"
                class="rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3.5 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none"
            >
            <select name="type" class="rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                <option value="">{{ $isId ? 'Semua Jenis Masalah' : 'All Exception Types' }}</option>
                @foreach($types as $type)
                    <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            <select name="severity" class="rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                <option value="">{{ $isId ? 'Semua Tingkat Keparahan' : 'All Severities' }}</option>
                @foreach($severities as $sev)
                    <option value="{{ $sev->value }}" @selected(request('severity') === $sev->value)>{{ $sev->label() }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                <option value="">{{ $isId ? 'Semua Status' : 'All Statuses' }}</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-[#BE2B5B] hover:bg-[#9E224B] text-white text-xs font-semibold transition cursor-pointer">
                    {{ __('common.actions.filter') }}
                </button>
                <a href="{{ route('exceptions.index') }}" class="py-2 px-3 rounded-xl bg-[#FAF7F9] hover:bg-[#ECE4E8] border border-[#ECE4E8] text-xs font-semibold text-[#6E545D] transition">
                    {{ __('common.labels.clear_all') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Exceptions Table -->
    <div class="nex-card p-6 space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#ECE4E8] text-[11px] font-bold uppercase tracking-wider text-[#8C737B]">
                        <th class="py-3 px-3">{{ $isId ? 'Nomor Pengiriman' : 'Shipment #' }}</th>
                        <th class="py-3 px-3">{{ $isId ? 'Jenis & Deskripsi' : 'Type & Description' }}</th>
                        <th class="py-3 px-3">{{ $isId ? 'Keparahan' : 'Severity' }}</th>
                        <th class="py-3 px-3">{{ __('common.labels.status') }}</th>
                        <th class="py-3 px-3">{{ $isId ? 'Waktu Deteksi' : 'Detected At' }}</th>
                        <th class="py-3 px-3 text-right">{{ __('common.labels.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F3ECEF] text-xs">
                    @forelse($exceptions as $ex)
                        <tr class="hover:bg-[#FAF7F9]/80 transition">
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @if($ex->shipment)
                                    <a href="{{ route('shipments.show', $ex->shipment) }}" class="font-mono font-bold text-[#BE2B5B] hover:underline">
                                        {{ $ex->shipment->shipment_number }}
                                    </a>
                                    <div class="text-[11px] text-[#8C737B]">{{ $ex->shipment->carrier?->name }}</div>
                                @else
                                    <span class="text-[#8C737B]">—</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 max-w-md">
                                <div class="font-bold text-[#4A2C35]">{{ $ex->type->label() }}</div>
                                <div class="text-[11px] text-[#6E545D] mt-0.5 line-clamp-2">{{ $ex->description }}</div>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ex->severity->badgeClasses() }}">
                                    {{ $ex->severity->label() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $ex->status->badgeClasses() }}">
                                    {{ $ex->status->label() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap font-mono text-[11px] text-[#6E545D]">
                                {{ $ex->detected_at?->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                @if($ex->shipment)
                                    <a href="{{ route('shipments.show', $ex->shipment) }}" class="px-3 py-1.5 rounded-xl bg-[#FDF2F6] hover:bg-[#BE2B5B] text-[#9E224B] hover:text-white border border-[#F8C9DC] text-xs font-semibold transition">
                                        {{ __('common.actions.view') }} &rarr;
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-[#8C737B]">
                                {{ $isId ? 'Tidak ada data pengecualian yang cocok.' : 'No matching exceptions found.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $exceptions->links() }}
        </div>
    </div>
</div>
@endsection
