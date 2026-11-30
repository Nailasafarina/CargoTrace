@extends('layouts.app')

@section('title', __('dashboard.admin.title'))

@section('content')
<div class="space-y-8">
    <!-- Visual Freight & Route Command Center -->
    <x-nex-workspace :metrics="$metrics" role="admin" />

    <!-- Unified Overview Card: Header + 5 Core Fleet Metrics + 3 Strategic KPIs -->
    <div id="operational-analytics" class="nex-card p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b border-[#EFE6EA]">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#4A2C35]">{{ __('dashboard.admin.title') }}</h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#BE2B5B] text-white whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                        {{ __('dashboard.admin.role_badge') }}
                    </span>
                </div>
                <p class="text-xs text-[#826871] mt-1">
                    {{ __('dashboard.admin.subtitle') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.audit-logs.index') }}" class="px-3.5 py-2 rounded-xl border border-[#EFE6EA] bg-[#FAF7F8] text-xs font-semibold text-[#4A2C35] hover:bg-[#FCECF1] hover:text-[#BE2B5B] transition inline-flex items-center gap-1.5 whitespace-nowrap">
                    <svg class="w-4 h-4 text-[#826871] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ __('dashboard.admin.audit_trails') }}</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="px-3.5 py-2 rounded-xl border border-[#EFE6EA] bg-[#FAF7F8] text-xs font-semibold text-[#4A2C35] hover:bg-[#FCECF1] hover:text-[#BE2B5B] transition inline-flex items-center gap-1.5 whitespace-nowrap">
                    <svg class="w-4 h-4 text-[#BE2B5B] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ __('dashboard.admin.delay_threshold_config') }}</span>
                </a>
                <a href="{{ route('shipments.create') }}" class="px-3.5 py-2 rounded-xl bg-[#BE2B5B] hover:bg-[#A0224B] text-white text-xs font-semibold shadow-sm transition inline-flex items-center gap-1.5 whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>{{ __('dashboard.admin.new_shipment') }}</span>
                </a>
            </div>
        </div>

        <!-- 5 Core Metric Summary Tiles (Interactive Filter Shortcuts) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
            <a href="{{ route('shipments.index') }}" class="nex-inset p-4 block hover:border-pink-400 hover:bg-white hover:shadow-md transition cursor-pointer group">
                <div class="flex items-center justify-between text-xs text-[#826871] mb-1.5">
                    <span class="font-medium group-hover:text-[#BE2B5B] transition">{{ __('dashboard.admin.total_fleet') }}</span>
                    <span class="p-1.5 rounded-lg bg-white border border-[#EFE6EA] text-[#4A2C35] group-hover:border-pink-300 group-hover:text-[#BE2B5B] transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-[#4A2C35] group-hover:text-[#BE2B5B] transition tabular-nums">{{ $metrics['total_shipments'] }}</div>
                <div class="text-[11px] text-[#826871] mt-0.5">{{ __('dashboard.admin.registered_units') }} &rarr;</div>
            </a>

            <a href="{{ route('shipments.index', ['status' => 'IN_TRANSIT']) }}" class="nex-inset p-4 block hover:border-pink-400 hover:bg-white hover:shadow-md transition cursor-pointer group">
                <div class="flex items-center justify-between text-xs text-[#826871] mb-1.5">
                    <span class="font-medium group-hover:text-[#BE2B5B] transition">{{ __('dashboard.admin.in_transit') }}</span>
                    <span class="p-1.5 rounded-lg bg-[#FCECF1] text-[#BE2B5B]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-[#BE2B5B] tabular-nums">{{ $metrics['in_transit'] }}</div>
                <div class="text-[11px] text-[#826871] mt-0.5">{{ __('dashboard.admin.active_corridors') }} &rarr;</div>
            </a>

            <a href="{{ route('shipments.index', ['status' => 'DELIVERED']) }}" class="nex-inset p-4 block hover:border-emerald-400 hover:bg-white hover:shadow-md transition cursor-pointer group">
                <div class="flex items-center justify-between text-xs text-[#826871] mb-1.5">
                    <span class="font-medium group-hover:text-emerald-700 transition">{{ __('dashboard.admin.delivered') }}</span>
                    <span class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-emerald-700 tabular-nums">{{ $metrics['delivered'] }}</div>
                <div class="text-[11px] text-[#826871] mt-0.5">{{ __('dashboard.admin.terminal_completed') }} &rarr;</div>
            </a>

            <a href="{{ route('shipments.index', ['delay_status' => 'DELAYED']) }}" class="nex-inset p-4 block hover:border-amber-400 hover:bg-white hover:shadow-md transition cursor-pointer group">
                <div class="flex items-center justify-between text-xs text-[#826871] mb-1.5">
                    <span class="font-medium group-hover:text-amber-700 transition">{{ __('dashboard.admin.delayed') }}</span>
                    <span class="p-1.5 rounded-lg bg-amber-50 text-amber-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-amber-700 tabular-nums">{{ $metrics['delayed'] }}</div>
                <div class="text-[11px] text-[#826871] mt-0.5">{{ __('dashboard.admin.exceeding_threshold') }} &rarr;</div>
            </a>

            <a href="{{ route('exceptions.index', ['status' => 'OPEN']) }}" class="nex-inset p-4 col-span-2 sm:col-span-1 block hover:border-red-400 hover:bg-white hover:shadow-md transition cursor-pointer group">
                <div class="flex items-center justify-between text-xs text-[#826871] mb-1.5">
                    <span class="font-medium group-hover:text-red-700 transition">{{ __('dashboard.admin.open_exceptions') }}</span>
                    <span class="p-1.5 rounded-lg bg-red-50 text-red-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </span>
                </div>
                <div class="text-2xl font-extrabold text-red-700 tabular-nums">{{ $metrics['open_exceptions'] }}</div>
                <div class="text-[11px] text-[#826871] mt-0.5">{{ __('dashboard.admin.action_required') }} &rarr;</div>
            </a>
        </div>

        <!-- Key Performance Indicators (KPIs) Strip -->
        <div class="pt-4 border-t border-[#EFE6EA]">
            <div class="text-xs font-bold uppercase tracking-wider text-[#826871] mb-3 flex items-center justify-between">
                <span>
                    {{ __('dashboard.admin.kpi_heading') }} {{ __('dashboard.admin.kpi_corridor_benchmark') }}
                </span>
                <span class="text-[11px] text-[#826871] lowercase font-mono">{{ __('dashboard.admin.corridor_benchmark_sub') }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                <div class="nex-inset p-4">
                    <div class="text-[11px] font-semibold text-[#826871] uppercase tracking-wider">{{ __('dashboard.admin.on_time_rate') }}</div>
                    <div class="text-2xl font-extrabold text-emerald-700 mt-1 tabular-nums">
                        {{ $metrics['kpis']['on_time_delivery_rate'] }}%
                    </div>
                    <div class="text-xs text-[#826871] mt-1">{{ __('dashboard.admin.target_benchmark') }}</div>
                    <div class="w-full bg-[#EFE6EA] h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ min(100, $metrics['kpis']['on_time_delivery_rate']) }}%"></div>
                    </div>
                </div>

                <div class="nex-inset p-4">
                    <div class="text-[11px] font-semibold text-[#826871] uppercase tracking-wider">{{ __('dashboard.admin.avg_delay') }}</div>
                    <div class="text-2xl font-extrabold text-amber-700 mt-1 tabular-nums">
                        {{ $metrics['kpis']['avg_delay_duration_hours'] }} <span class="text-sm font-normal text-[#826871]">{{ __('settings.hours_suffix') }}</span>
                    </div>
                    <div class="text-xs text-[#826871] mt-1">{{ __('dashboard.admin.across_delayed') }}</div>
                    <div class="w-full bg-[#EFE6EA] h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ min(100, ($metrics['kpis']['avg_delay_duration_hours'] / 48) * 100) }}%"></div>
                    </div>
                </div>

                <div class="nex-inset p-4">
                    <div class="text-[11px] font-semibold text-[#826871] uppercase tracking-wider">{{ __('dashboard.admin.exception_res_time') }}</div>
                    <div class="text-2xl font-extrabold text-[#BE2B5B] mt-1 tabular-nums">
                        {{ $metrics['kpis']['avg_exception_resolution_hours'] }} <span class="text-sm font-normal text-[#826871]">{{ __('settings.hours_suffix') }}</span>
                    </div>
                    <div class="text-xs text-[#826871] mt-1">{{ __('dashboard.admin.avg_res_time_desc') }}</div>
                    <div class="w-full bg-[#EFE6EA] h-1.5 rounded-full mt-3 overflow-hidden">
                        <div class="bg-[#BE2B5B] h-1.5 rounded-full" style="width: {{ min(100, ($metrics['kpis']['avg_exception_resolution_hours'] / 72) * 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section (Chart.js) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="nex-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#4A2C35] uppercase tracking-wider">{{ __('dashboard.admin.lifecycle_chart_title') }}</h2>
                    <p class="text-xs text-[#8C737B] mt-0.5">{{ __('dashboard.admin.lifecycle_chart_desc') }}</p>
                </div>
                <span class="text-[10px] font-mono text-[#7D626B] bg-[#FAF7F9] border border-[#ECE4E8] px-3 py-1 rounded-full">
                    {{ __('common.labels.total') }}: {{ $metrics['total_shipments'] }}
                </span>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="nex-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#4A2C35] uppercase tracking-wider">{{ __('dashboard.admin.carrier_chart_title') }}</h2>
                    <p class="text-xs text-[#8C737B] mt-0.5">{{ __('dashboard.admin.carrier_chart_desc') }}</p>
                </div>
                <span class="text-[10px] font-mono text-[#7D626B] bg-[#FAF7F9] border border-[#ECE4E8] px-3 py-1 rounded-full">
                    {{ __('dashboard.admin.active_carriers') }}
                </span>
            </div>
            <div class="relative h-64">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>

        <div class="nex-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#4A2C35] uppercase tracking-wider">{{ __('dashboard.admin.delay_chart_title') }}</h2>
                    <p class="text-xs text-[#8C737B] mt-0.5">{{ __('dashboard.admin.delay_chart_desc') }}</p>
                </div>
                <span class="text-[10px] font-mono text-amber-800 bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                    {{ __('dashboard.admin.rate_label', ['rate' => $metrics['kpis']['delay_rate']]) }}
                </span>
            </div>
            <div class="relative h-64">
                <canvas id="delayChart"></canvas>
            </div>
        </div>

        <div class="nex-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#4A2C35] uppercase tracking-wider">{{ __('dashboard.admin.disruption_chart_title') }}</h2>
                    <p class="text-xs text-[#8C737B] mt-0.5">{{ __('dashboard.admin.disruption_chart_desc') }}</p>
                </div>
                <span class="text-[10px] font-mono text-red-700 bg-red-50 px-3 py-1 rounded-full border border-red-200">
                    {{ __('dashboard.admin.rate_label', ['rate' => $metrics['kpis']['exception_rate']]) }}
                </span>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="exceptionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Active Exceptions & Recent Shipments Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="nex-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#4A2C35] uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        {{ __('dashboard.admin.active_exceptions_title') }}
                    </h2>
                    <p class="text-xs text-[#8C737B] mt-0.5">{{ __('dashboard.admin.open_investigating') }}</p>
                </div>
                <span class="text-xs font-mono font-semibold text-red-700 bg-red-50 px-3 py-1 rounded-full border border-red-200">
                    {{ __('dashboard.admin.open_count', ['count' => $metrics['open_exceptions']]) }}
                </span>
            </div>
            <div class="space-y-3">
                @forelse($metrics['recent_exceptions'] as $ex)
                    <div class="nex-inset p-4 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @php
                                    $sevVal = $ex->severity instanceof \App\Enums\ExceptionSeverity ? $ex->severity->value : (string) $ex->severity;
                                    $sevLabel = $ex->severity instanceof \App\Enums\ExceptionSeverity ? $ex->severity->label() : (\App\Enums\ExceptionSeverity::tryFrom($sevVal)?->label() ?? $sevVal);
                                    $typeLabel = $ex->type instanceof \App\Enums\ExceptionType ? $ex->type->label() : (\App\Enums\ExceptionType::tryFrom((string) $ex->type)?->label() ?? $ex->type);
                                    $statusLabel = $ex->status instanceof \App\Enums\ExceptionStatus ? $ex->status->label() : (\App\Enums\ExceptionStatus::tryFrom((string) $ex->status)?->label() ?? $ex->status);
                                @endphp
                                <span class="inline-flex items-center justify-center whitespace-nowrap px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $sevVal === 'CRITICAL' ? 'bg-[#BE2B5B] text-[#F8C9DC] border border-[#9E224B]' : ($sevVal === 'HIGH' ? 'bg-red-50 text-red-700 border border-red-200' : ($sevVal === 'MEDIUM' ? 'bg-[#FDF2F6] text-[#9E224B] border border-[#F8C9DC]' : 'bg-amber-50 text-amber-800 border border-amber-200')) }}">
                                    {{ $sevLabel }}
                                </span>
                                <span class="text-xs font-mono text-[#6E545D] font-semibold">{{ $typeLabel }}</span>
                                <span class="inline-flex items-center justify-center whitespace-nowrap text-[10px] px-1.5 py-0.5 rounded bg-white border border-[#ECE4E8] text-[#6E545D] font-mono font-medium">{{ $statusLabel }}</span>
                            </div>
                            <p class="text-xs text-[#7D626B] line-clamp-2 sm:line-clamp-1">{{ $ex->description }}</p>
                            <div class="text-[11px] text-[#8C737B] font-mono">
                                {{ __('shipments.fields.shipment_number') }}: <a href="{{ route('shipments.show', $ex->shipment) }}" class="text-[#C93565] hover:underline font-semibold">{{ $ex->shipment->shipment_number }}</a>
                                &bull; {{ __('common.labels.timestamp') }}: {{ $ex->detected_at->diffForHumans() }}
                            </div>
                        </div>
                        <a href="{{ route('shipments.show', $ex->shipment) }}" class="px-3 py-1.5 rounded-full bg-white border border-[#ECE4E8] hover:bg-[#FDF2F6] text-[11px] text-[#4A2C35] shrink-0 font-semibold transition self-start sm:self-auto">
                            {{ __('dashboard.admin.resolve_action') }} &rarr;
                        </a>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-[#8C737B]">
                        {{ __('dashboard.admin.no_active_exceptions') }}
                    </div>
                @endforelse
            </div>
        </div>

        <div class="nex-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-[#4A2C35] uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-[#E04879]"></span>
                        {{ __('dashboard.admin.recent_activity_title') }}
                    </h2>
                    <p class="text-xs text-[#8C737B] mt-0.5">{{ __('dashboard.admin.recent_activity_desc') }}</p>
                </div>
                <a href="{{ route('shipments.index') }}" class="text-xs text-[#C93565] hover:underline font-semibold">
                    {{ __('dashboard.admin.view_all') }} &rarr;
                </a>
            </div>
            <div class="space-y-3">
                @forelse($metrics['recent_shipments'] as $sh)
                    <div class="nex-inset p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('shipments.show', $sh) }}" class="text-xs font-mono font-bold text-[#4A2C35] hover:text-[#C93565] hover:underline">
                                    {{ $sh->shipment_number }}
                                </a>
                                <span class="inline-flex items-center justify-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider {{ $sh->current_status->badgeClass() }}">
                                    {{ $sh->current_status->label() }}
                                </span>
                            </div>
                            <div class="text-xs text-[#8C737B] flex flex-wrap items-center gap-1.5">
                                <span class="text-[#4A2C35] font-medium">{{ $sh->originLocation->city }}</span>
                                <span class="text-zinc-400">&rarr;</span>
                                <span class="text-[#4A2C35] font-medium">{{ $sh->destinationLocation->city }}</span>
                                <span class="text-zinc-300">&bull;</span>
                                <span class="text-[#8C737B] font-mono">{{ $sh->carrier->name }}</span>
                            </div>
                        </div>
                        <div class="flex sm:block items-center justify-between sm:text-right shrink-0">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider border {{ $sh->delay_status->badgeClass() }}">
                                {{ $sh->delay_status->label() }}
                            </span>
                            <span class="text-[10px] text-[#8C737B] font-mono block sm:mt-1">
                                {{ $sh->updated_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-[#8C737B]">
                        {{ __('dashboard.admin.no_shipments') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const Chart = window.Chart;
    if (!Chart) return;
    Chart.defaults.color = '#71717a';
    Chart.defaults.font.family = 'Plus Jakarta Sans, Instrument Sans, system-ui, sans-serif';

    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: @json($metrics['status_chart']['labels']),
            datasets: [{
                data: @json($metrics['status_chart']['data']),
                backgroundColor: ['#C8B9C1', '#9E224B', '#F29EC0', '#E04879', '#10B981'],
                borderColor: '#ffffff',
                borderWidth: 2,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12, color: '#52525b' } }
            }
        }
    });

    const carrierCtx = document.getElementById('carrierChart').getContext('2d');
    new Chart(carrierCtx, {
        type: 'bar',
        data: {
            labels: @json($metrics['carrier_chart']['labels']),
            datasets: [{
                label: @json(__('js.charts.shipments_count')),
                data: @json($metrics['carrier_chart']['data']),
                backgroundColor: '#E04879',
                borderRadius: 8,
                barThickness: 24
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#71717a',
                        callback: function (value) {
                            const lbl = String(this.getLabelForValue(value) ?? '');
                            return lbl.length > 14 ? lbl.slice(0, 13) + '…' : lbl;
                        }
                    }
                },
                y: { grid: { color: '#f5f0f3' }, ticks: { precision: 0, color: '#71717a' }, beginAtZero: true }
            }
        }
    });

    const delayCtx = document.getElementById('delayChart').getContext('2d');
    new Chart(delayCtx, {
        type: 'bar',
        data: {
            labels: @json($metrics['delay_chart']['labels']),
            datasets: [{
                label: @json(__('js.charts.shipments_count')),
                data: @json($metrics['delay_chart']['data']),
                backgroundColor: ['#10B981', '#F59E0B', '#E04879', '#DC2626'],
                borderRadius: 8,
                barThickness: 28
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#71717a',
                        callback: function (value) {
                            const lbl = String(this.getLabelForValue(value) ?? '');
                            return lbl.length > 14 ? lbl.slice(0, 13) + '…' : lbl;
                        }
                    }
                },
                y: { grid: { color: '#f5f0f3' }, ticks: { precision: 0, color: '#71717a' }, beginAtZero: true }
            }
        }
    });

    const exceptionCtx = document.getElementById('exceptionChart').getContext('2d');
    const exceptionLabels = @json($metrics['exception_chart']['labels']);
    const exceptionData = @json($metrics['exception_chart']['data']);

    new Chart(exceptionCtx, {
        type: 'doughnut',
        data: {
            labels: exceptionLabels.length > 0 ? exceptionLabels : [@json(__('js.charts.no_exceptions'))],
            datasets: [{
                data: exceptionData.length > 0 ? exceptionData : [1],
                backgroundColor: exceptionData.length > 0 ? [
                    '#E04879', '#9E224B', '#DC2626', '#F29EC0', '#71717A', '#D4C8CE'
                ] : ['#ece4e8'],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12, color: '#52525b' } }
            }
        }
    });
});
</script>
@endpush
