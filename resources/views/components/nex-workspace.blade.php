@props([
    'metrics' => [],
    'role' => 'admin',
])

@php
    $workspaceShipments = $metrics['workspace_shipments'] ?? [];
    $firstShipment = $workspaceShipments[0] ?? [
        'id' => 0,
        'bay' => 'A6',
        'number' => 'CT-CORRIDOR-01',
        'short_code' => 'SHP - 0001',
        'status_value' => 'IN_TRANSIT',
        'status_label' => __('shipments.status.in_transit'),
        'status_short' => __('dashboard.workspace.status_short.transit'),
        'bay_status' => __('dashboard.workspace.status_short.bay_transit'),
        'is_delayed' => false,
        'delay_label' => 'On Time',
        'delay_hours' => 0,
        'weight_kg' => 500,
        'weight_formatted' => '500kg',
        'volume_formatted' => '18.0 m³',
        'cargo_type' => 'General Container Cargo',
        'items_count' => 1,
        'carrier_name' => 'Assigned Carrier',
        'carrier_code' => 'CAR-201',
        'operator_name' => 'Operations Lead',
        'customer_name' => 'Consignee',
        'dock_label' => 'Bay A6',
        'started_time' => 'Scheduled',
        'current_event_time' => '—',
        'eta_formatted' => 'Scheduled',
        'origin_city' => 'Jakarta',
        'origin_country' => 'ID',
        'origin_name' => 'Port of Tanjung Priok',
        'origin_lat' => -6.1045,
        'origin_lng' => 106.8827,
        'dest_city' => 'Rotterdam',
        'dest_country' => 'NL',
        'dest_name' => 'Port of Rotterdam',
        'dest_lat' => 51.9500,
        'dest_lng' => 4.1333,
        'current_city' => 'Singapore',
        'current_country' => 'SG',
        'current_hub' => 'PSA Singapore Terminal',
        'current_lat' => 1.2644,
        'current_lng' => 103.8222,
        'waypoints' => [],
        'show_url' => route('shipments.index'),
        'edit_url' => route('shipments.index'),
        'can_edit' => false,
    ];

    $canCreateShipment = auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator());
    $createUrl = $canCreateShipment ? route('shipments.create') : route('shipments.index');
    $thresholdHours = $metrics['delay_threshold_hours'] ?? 24;

    // Assign real DB shipments into the bay slots (A1, A2, A3 on top row; A4, A5, A6 on bottom row)
    $bayA6 = $workspaceShipments[0] ?? $firstShipment;
    $bayA1 = $workspaceShipments[1] ?? $firstShipment;
    $bayA3 = $workspaceShipments[2] ?? $firstShipment;
    $bayA5 = $workspaceShipments[3] ?? $firstShipment;
    $bayA4 = $workspaceShipments[4] ?? $bayA3;

    // Real DB telemetry series for the Operational Telemetry bar chart (11 vertical bars)
    $statusData = $metrics['status_chart']['data'] ?? [1, 2, 1, 4, 3, 0];
    $totalCount = max(1, (int) ($metrics['total_shipments'] ?? 1));
    $onTimePct = (int) round((float) ($metrics['kpis']['on_time_delivery_rate'] ?? 80));
    $delayedPct = (int) round((float) ($metrics['kpis']['delay_rate'] ?? 20));
    $openExcCount = (int) ($metrics['open_exceptions'] ?? 0);

    $unitsSuffix = __('dashboard.workspace.telemetry.units_suffix');
    $openSuffix = __('dashboard.workspace.telemetry.open_suffix');
    $maxSuffix = __('dashboard.workspace.telemetry.max_suffix');
    $activeSuffix = __('dashboard.workspace.telemetry.active_suffix');
    $doneSuffix = __('dashboard.workspace.telemetry.done_suffix');

    $telemetryBars = [
        ['label' => __('dashboard.workspace.telemetry.on_time_rate'), 'value' => max(18, $onTimePct), 'raw' => $onTimePct . '%'],
        ['label' => __('shipments.status.created'), 'value' => max(18, min(95, (int) round((($statusData[0] ?? 1) / $totalCount) * 140) + 28)), 'raw' => ($statusData[0] ?? 0) . ' ' . $unitsSuffix],
        ['label' => __('shipments.status.booked'), 'value' => max(18, min(95, (int) round((($statusData[1] ?? 1) / $totalCount) * 140) + 34)), 'raw' => ($statusData[1] ?? 0) . ' ' . $unitsSuffix],
        ['label' => __('shipments.status.picked_up'), 'value' => max(18, min(95, (int) round((($statusData[2] ?? 1) / $totalCount) * 140) + 24)), 'raw' => ($statusData[2] ?? 0) . ' ' . $unitsSuffix],
        ['label' => __('shipments.status.in_transit'), 'value' => max(24, min(98, (int) round((($statusData[3] ?? 2) / $totalCount) * 145) + 42)), 'raw' => ($statusData[3] ?? 0) . ' ' . $unitsSuffix],
        ['label' => __('shipments.status.delivered'), 'value' => max(22, min(96, (int) round((($statusData[4] ?? 2) / $totalCount) * 145) + 36)), 'raw' => ($statusData[4] ?? 0) . ' ' . $unitsSuffix],
        ['label' => __('dashboard.workspace.telemetry.delay_rate'), 'value' => max(16, min(92, $delayedPct + 20)), 'raw' => $delayedPct . '%'],
        ['label' => __('dashboard.workspace.telemetry.open_alerts'), 'value' => max(16, min(92, $openExcCount * 11 + 22)), 'raw' => $openExcCount . ' ' . $openSuffix],
        ['label' => __('dashboard.workspace.telemetry.sla_buffer'), 'value' => max(22, min(90, 100 - min(75, $delayedPct))), 'raw' => $thresholdHours . $maxSuffix],
        ['label' => __('dashboard.workspace.telemetry.active_fleet'), 'value' => max(24, min(90, ((int) ($metrics['in_transit'] ?? 1)) * 12 + 26)), 'raw' => ($metrics['in_transit'] ?? 0) . ' ' . $activeSuffix],
        ['label' => __('dashboard.workspace.telemetry.fulfilled'), 'value' => max(20, min(94, ((int) ($metrics['delivered'] ?? 1)) * 12 + 30)), 'raw' => ($metrics['delivered'] ?? 0) . ' ' . $doneSuffix],
    ];
@endphp

<!-- Interactive Cargo & Route Workspace -->
<section class="space-y-5 mb-8" aria-label="Interactive Cargo & Route Workspace">
    <!-- Top Section: Left Controls (5 Cols on XL) + Studio Cutaway Tractor & Cargo Bays (7 Cols on XL) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">

        <!-- Left Column (5 Cols on XL): Active Carrier Card & Shipment Plannings -->
        <div class="xl:col-span-5 flex flex-col justify-between gap-3.5">
            <!-- Active Carrier / Vehicle Card (Spacious so Carrier Name & Shipment Code Never Truncate to 'CM...') -->
            <a
                id="ws-top-carrier-card"
                href="{{ $firstShipment['show_url'] }}"
                title="{{ __('dashboard.workspace.inspect_shipment_tooltip') }}"
                class="group bg-white rounded-2xl border border-[#EFE6EA] hover:border-pink-400 hover:shadow-md px-4 py-3.5 shadow-sm flex items-center justify-between gap-3 transition cursor-pointer"
            >
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span id="ws-carrier-title" class="text-sm font-extrabold text-[#1A1718] group-hover:text-[#BE2B5B] transition leading-snug">{{ $firstShipment['carrier_name'] }}</span>
                        <span id="ws-top-status-pill" class="px-2.5 py-0.5 rounded-full bg-[#FCECF1] text-[#BE2B5B] text-[10px] font-bold whitespace-nowrap shrink-0">
                            {{ $firstShipment['status_label'] }}
                        </span>
                    </div>
                    <div id="ws-carrier-sub" class="text-xs text-[#6B6467] font-mono mt-1">
                        {{ $firstShipment['carrier_code'] }} &bull; {{ $firstShipment['number'] }}
                    </div>
                </div>
                <div class="w-20 h-11 shrink-0 flex items-center justify-end select-none">
                    <img
                        src="{{ asset('images/fleet-truck-mini.png') }}"
                        alt="Active fleet transport unit"
                        class="w-full h-full object-contain transition-transform group-hover:scale-105"
                    />
                </div>
            </a>

            <!-- Shipment Plannings Card -->
            <div class="bg-white rounded-2xl border border-[#EFE6EA] p-5 shadow-sm space-y-3.5">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-[#FCECF1] text-[#BE2B5B] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h2 class="text-sm font-extrabold text-[#1A1718]">{{ __('dashboard.workspace.plannings') }}</h2>
                </div>

                <!-- Action Buttons (RBAC-Aware, Rounded-XL, Proper Gap & Padding so '+' Never Hits Edge) -->
                <div class="flex flex-wrap items-center gap-2.5">
                    @if($canCreateShipment)
                        <a href="{{ route('shipments.create') }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#BE2B5B] hover:bg-[#A0224B] text-white text-xs font-semibold shadow-2xs transition whitespace-nowrap">
                            <span>{{ __('dashboard.workspace.new_shipment') }}</span>
                            <span class="text-sm leading-none font-bold">+</span>
                        </a>
                        <a id="ws-directory-link" href="{{ route('shipments.index') }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#FAF7F8] hover:bg-[#FCECF1] border border-[#EFE6EA] text-[#1A1718] hover:text-[#BE2B5B] text-xs font-semibold transition whitespace-nowrap">
                            <span>{{ __('dashboard.workspace.all_shipments') }}</span>
                            <svg class="w-3.5 h-3.5 text-[#6B6467] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('shipments.index') }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#BE2B5B] hover:bg-[#A0224B] text-white text-xs font-semibold shadow-2xs transition whitespace-nowrap">
                            <span>{{ __('dashboard.workspace.my_shipments') }}</span>
                        </a>
                        <a id="ws-inspect-cargo-link" href="{{ $firstShipment['show_url'] }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#FAF7F8] hover:bg-[#FCECF1] border border-[#EFE6EA] text-[#1A1718] hover:text-[#BE2B5B] text-xs font-semibold transition whitespace-nowrap">
                            <span>{{ __('dashboard.workspace.inspect_cargo') }}</span>
                        </a>
                    @endif
                </div>

                <!-- Plannings Table Header (Proportional 2 / 6 / 4 Columns) -->
                <div class="grid grid-cols-12 gap-2 text-[11px] font-semibold text-[#6B6467] pt-1 px-2.5 border-t border-[#EFE6EA]">
                    <div class="col-span-2">{{ __('dashboard.workspace.items') }}</div>
                    <div class="col-span-6">{{ __('dashboard.workspace.route') }}</div>
                    <div class="col-span-4 text-right">{{ __('dashboard.workspace.status') }}</div>
                </div>

                <!-- Interactive Plannings Rows -->
                <div class="relative space-y-1">
                    @forelse(collect($workspaceShipments)->take(5) as $idx => $ws)
                        <button
                            type="button"
                            onclick="window.selectCargoWorkspaceShipment({{ $idx }})"
                            ondblclick="window.openCargoWorkspaceShipment({{ $idx }})"
                            data-ws-row="{{ $idx }}"
                            data-ws-shipment-id="{{ $ws['id'] }}"
                            data-ws-status="{{ $ws['status_value'] }}"
                            data-ws-delayed="{{ $ws['is_delayed'] ? '1' : '0' }}"
                            title="{{ $ws['number'] }} ({{ $ws['origin_city'] }} → {{ $ws['dest_city'] }})"
                            class="w-full grid grid-cols-12 gap-2 items-center py-2 px-2.5 rounded-xl text-xs border border-transparent hover:border-pink-200 transition cursor-pointer text-left {{ $idx === 0 ? 'bg-[#FCECF1] text-[#1A1718] font-semibold' : 'hover:bg-[#FAF7F8] text-[#6B6467]' }}"
                        >
                            <div class="col-span-2 flex items-center gap-1.5 text-[#1A1718]">
                                <svg class="w-3.5 h-3.5 text-[#BE2B5B] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <span class="tabular-nums font-semibold">{{ $ws['items_count'] }}</span>
                            </div>
                            <div class="col-span-6 truncate text-[#1A1718] font-medium" title="{{ $ws['origin_city'] }} to {{ $ws['dest_city'] }}">
                                {{ $ws['origin_city'] }} &rarr; {{ $ws['dest_city'] }}
                            </div>
                            <div class="col-span-4 flex items-center justify-end gap-1.5 text-[11px] font-semibold text-[#1A1718] whitespace-nowrap">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $ws['is_delayed'] ? 'bg-[#BE2B5B]' : 'bg-[#10B981]' }}"></span>
                                <span class="whitespace-nowrap">{{ $ws['status_short'] }}</span>
                            </div>
                        </button>
                    @empty
                        <div class="py-5 text-center text-xs text-[#6B6467]">
                            {{ __('dashboard.workspace.no_planned_shipments') }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Center/Right Column (7 Cols on XL): Studio Semi-Truck Cab + Metallic Cutaway Cargo Bays -->
        <div class="xl:col-span-7 min-w-0 flex flex-col justify-center h-full">
            <!-- Mobile Compact Cargo Bays Grid (< lg) -->
            <div class="grid grid-cols-2 gap-3 lg:hidden">
                @foreach([['bay' => 'A1', 'idx' => 1, 'sh' => $bayA1], ['bay' => 'A3', 'idx' => 2, 'sh' => $bayA3], ['bay' => 'A5', 'idx' => 3, 'sh' => $bayA5], ['bay' => 'A6', 'idx' => 0, 'sh' => $bayA6]] as $slot)
                    @php
                        $mobileSlotIdx = isset($workspaceShipments[$slot['idx']]) ? $slot['idx'] : 0;
                    @endphp
                    <button
                        type="button"
                        onclick="window.selectCargoWorkspaceShipment({{ $mobileSlotIdx }}, true)"
                        ondblclick="window.openCargoWorkspaceShipment({{ $mobileSlotIdx }})"
                        data-ws-bay="{{ $mobileSlotIdx }}"
                        data-bay-slot="{{ $slot['bay'] }}"
                        data-bay-mobile="1"
                        title="{{ $slot['sh']['number'] }} ({{ $slot['sh']['origin_city'] }} → {{ $slot['sh']['dest_city'] }})"
                        class="cargo-bay-hatch rounded-xl p-3 text-left flex flex-col justify-between h-28 border-[1.5px] {{ $slot['idx'] === 0 ? 'border-[#BE2B5B]' : 'border-[#EFE6EA]' }} hover:border-pink-400 hover:shadow-md transition shadow-2xs cursor-pointer overflow-hidden min-w-0"
                    >
                        <div class="flex items-center justify-between gap-1.5 min-w-0 w-full">
                            <span data-bay-label class="text-xs {{ $slot['idx'] === 0 ? 'font-extrabold text-[#BE2B5B]' : 'font-bold text-[#1A1718]' }} shrink-0">{{ $slot['bay'] }}</span>
                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#6B6467] min-w-0">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $slot['sh']['is_delayed'] ? 'bg-[#BE2B5B]' : 'bg-[#10B981]' }}"></span>
                                <span class="text-[11px] truncate">{{ $slot['sh']['bay_status'] ?? $slot['sh']['status_short'] }}</span>
                            </span>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs text-[#6B6467] tabular-nums">{{ $slot['sh']['weight_formatted'] }}</div>
                            <div class="text-xs font-bold text-[#1A1718] whitespace-nowrap">{{ $slot['sh']['short_code'] }}</div>
                        </div>
                    </button>
                @endforeach
            </div>

            <!-- Desktop Photorealistic Studio Truck + Cutaway 2-Row Cargo Container (lg+) -->
            <div class="hidden lg:flex flex-col justify-center w-full h-full py-1">
                <div class="relative w-full">
                    <div class="relative flex items-end w-full">
                        <!-- Studio 3D White Semi-Truck Tractor Unit (Cab Width ~138px, Total Image 320px so Fifth Wheel & Rear Axle Tuck Under Trailer Floor) -->
                        <div class="w-[320px] shrink-0 relative z-30 select-none pointer-events-none">
                            <img
                                src="{{ asset('images/scania-cab.png') }}"
                                alt="Semi-truck tractor cab"
                                class="w-full h-auto block drop-shadow-[0_10px_14px_rgba(31,23,27,0.09)]"
                            />
                        </div>

                        <!-- Metallic Cutaway Cargo Container Box Seated Flush on Fifth Wheel & Chassis (Zero Horizontal Clipping) -->
                        <div class="flex-1 min-w-0 relative z-20 -ml-[174px] pb-[63px]">
                            <!-- Metallic Outer Container Shell (3 Columns Fully Visible: A1, A2, A3 on Top & A4, A5, A6 on Bottom) -->
                            <div class="bg-[#EFE9ED] border-[3px] border-[#9CA3AF] shadow-[inset_0_0_0_1px_rgba(255,255,255,0.85),0_12px_24px_-10px_rgba(31,23,27,0.12)] rounded-xl p-3">
                                <div class="grid grid-cols-3 gap-2.5">
                                    <!-- Top Row: Bay A1 -->
                                    <button
                                        type="button"
                                        onclick="window.selectCargoWorkspaceShipment({{ isset($workspaceShipments[1]) ? 1 : 0 }}, true)"
                                        ondblclick="window.openCargoWorkspaceShipment({{ isset($workspaceShipments[1]) ? 1 : 0 }})"
                                        data-ws-bay="{{ isset($workspaceShipments[1]) ? 1 : 0 }}"
                                        data-bay-slot="A1"
                                        title="{{ $bayA1['number'] }} ({{ $bayA1['origin_city'] }} → {{ $bayA1['dest_city'] }})"
                                        class="cargo-bay-hatch group relative h-[96px] rounded-xl p-2.5 text-left flex flex-col justify-between border-[1.5px] border-transparent hover:border-pink-400 hover:shadow-md shadow-2xs transition cursor-pointer overflow-hidden min-w-0"
                                    >
                                        <div class="flex items-center justify-between gap-1.5 min-w-0 w-full">
                                            <span data-bay-label class="text-xs font-bold text-[#1A1718] shrink-0">A1</span>
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#6B6467] min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $bayA1['is_delayed'] ? 'bg-[#BE2B5B]' : 'bg-[#10B981]' }}"></span>
                                                <span class="text-[11px] truncate">{{ $bayA1['bay_status'] ?? $bayA1['status_short'] }}</span>
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-[11px] text-[#6B6467] font-normal tabular-nums leading-tight">{{ $bayA1['weight_formatted'] }}</div>
                                            <div class="text-xs font-bold text-[#1A1718] tracking-tight mt-0.5 whitespace-nowrap">{{ $bayA1['short_code'] }}</div>
                                        </div>
                                    </button>

                                    <!-- Top Row: Bay A2 (Add Slot) -->
                                    <a
                                        href="{{ $createUrl }}"
                                        class="group relative h-[96px] rounded-xl bg-white p-2.5 flex flex-col justify-between border-[1.5px] border-dashed border-[#F8C9DC] hover:border-pink-400 hover:shadow-md shadow-2xs transition cursor-pointer overflow-hidden min-w-0"
                                        title="{{ $canCreateShipment ? __('dashboard.workspace.new_shipment') : __('dashboard.workspace.all_shipments') }}"
                                    >
                                        <div class="flex items-center justify-between gap-1.5 min-w-0 w-full">
                                            <span class="text-xs font-bold text-[#1A1718] shrink-0">A2</span>
                                        </div>
                                        <div class="flex items-center justify-center my-auto">
                                            <span class="w-8 h-8 rounded-full bg-[#BE2B5B] group-hover:bg-[#A0224B] text-white flex items-center justify-center text-base font-normal shadow-sm transition-transform group-hover:scale-105">
                                                +
                                            </span>
                                        </div>
                                        <div class="h-0.5"></div>
                                    </a>

                                    <!-- Top Row: Bay A3 (Fully Unclipped 3rd Column) -->
                                    <button
                                        type="button"
                                        onclick="window.selectCargoWorkspaceShipment({{ isset($workspaceShipments[2]) ? 2 : 0 }}, true)"
                                        ondblclick="window.openCargoWorkspaceShipment({{ isset($workspaceShipments[2]) ? 2 : 0 }})"
                                        data-ws-bay="{{ isset($workspaceShipments[2]) ? 2 : 0 }}"
                                        data-bay-slot="A3"
                                        title="{{ $bayA3['number'] }} ({{ $bayA3['origin_city'] }} → {{ $bayA3['dest_city'] }})"
                                        class="cargo-bay-hatch group relative h-[96px] rounded-xl p-2.5 text-left flex flex-col justify-between border-[1.5px] border-transparent hover:border-pink-400 hover:shadow-md shadow-2xs transition cursor-pointer overflow-hidden min-w-0"
                                    >
                                        <div class="flex items-center justify-between gap-1.5 min-w-0 w-full">
                                            <span data-bay-label class="text-xs font-bold text-[#1A1718] shrink-0">A3</span>
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#6B6467] min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $bayA3['is_delayed'] ? 'bg-[#BE2B5B]' : 'bg-[#10B981]' }}"></span>
                                                <span class="text-[11px] truncate">{{ $bayA3['bay_status'] ?? $bayA3['status_short'] }}</span>
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-[11px] text-[#6B6467] font-normal tabular-nums leading-tight">{{ $bayA3['weight_formatted'] }}</div>
                                            <div class="text-xs font-bold text-[#1A1718] tracking-tight mt-0.5 whitespace-nowrap">{{ $bayA3['short_code'] }}</div>
                                        </div>
                                    </button>

                                    <!-- Bottom Row: Bay A4 (Auxiliary Add Slot) -->
                                    <a
                                        href="{{ $createUrl }}"
                                        class="group relative h-[96px] rounded-xl bg-white p-2.5 flex flex-col justify-between border-[1.5px] border-transparent hover:border-pink-400 hover:shadow-md shadow-2xs transition cursor-pointer overflow-hidden min-w-0"
                                        title="{{ $canCreateShipment ? __('dashboard.workspace.new_shipment') : __('dashboard.workspace.all_shipments') }}"
                                    >
                                        <div class="flex items-center justify-between gap-1.5 min-w-0 w-full">
                                            <span class="text-xs font-bold text-[#1A1718] shrink-0">A4</span>
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#6B6467] min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0 bg-[#10B981]"></span>
                                                <span class="text-[11px] truncate">{{ __('dashboard.workspace.ready') }}</span>
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-center my-auto">
                                            <span class="w-7 h-7 rounded-full bg-[#FAF7F8] group-hover:bg-[#BE2B5B] text-[#6B6467] group-hover:text-white flex items-center justify-center text-sm font-normal transition">
                                                +
                                            </span>
                                        </div>
                                        <div class="h-0.5"></div>
                                    </a>

                                    <!-- Bottom Row: Bay A5 -->
                                    <button
                                        type="button"
                                        onclick="window.selectCargoWorkspaceShipment({{ isset($workspaceShipments[3]) ? 3 : 0 }}, true)"
                                        ondblclick="window.openCargoWorkspaceShipment({{ isset($workspaceShipments[3]) ? 3 : 0 }})"
                                        data-ws-bay="{{ isset($workspaceShipments[3]) ? 3 : 0 }}"
                                        data-bay-slot="A5"
                                        title="{{ $bayA5['number'] }} ({{ $bayA5['origin_city'] }} → {{ $bayA5['dest_city'] }})"
                                        class="cargo-bay-hatch group relative h-[96px] rounded-xl p-2.5 text-left flex flex-col justify-between border-[1.5px] border-transparent hover:border-pink-400 hover:shadow-md shadow-2xs transition cursor-pointer overflow-hidden min-w-0"
                                    >
                                        <div class="flex items-center justify-between gap-1.5 min-w-0 w-full">
                                            <span data-bay-label class="text-xs font-bold text-[#1A1718] shrink-0">A5</span>
                                            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-[#6B6467] min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $bayA5['is_delayed'] ? 'bg-[#BE2B5B]' : 'bg-[#10B981]' }}"></span>
                                                <span class="text-[11px] truncate">{{ $bayA5['bay_status'] ?? $bayA5['status_short'] }}</span>
                                            </span>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-[11px] text-[#6B6467] font-normal tabular-nums leading-tight">{{ $bayA5['weight_formatted'] }}</div>
                                            <div class="text-xs font-bold text-[#1A1718] tracking-tight mt-0.5 whitespace-nowrap">{{ $bayA5['short_code'] }}</div>
                                        </div>
                                    </button>

                                    <!-- Bottom Row: Bay A6 (Active Bay: Cardboard Boxes Scaled & Positioned slightly lower so Status & SHP Code Never Overlap) -->
                                    <button
                                        type="button"
                                        onclick="window.selectCargoWorkspaceShipment(0, true)"
                                        ondblclick="window.openCargoWorkspaceShipment(0)"
                                        data-ws-bay="0"
                                        data-bay-slot="A6"
                                        title="{{ $bayA6['number'] }} ({{ $bayA6['origin_city'] }} → {{ $bayA6['dest_city'] }})"
                                        class="cargo-bay-hatch group relative h-[96px] rounded-xl p-2.5 text-left flex flex-col justify-between border-[1.5px] border-[#BE2B5B] hover:border-pink-400 hover:shadow-md shadow-xs transition cursor-pointer overflow-hidden min-w-0"
                                    >
                                        <div class="flex items-center justify-between gap-1.5 min-w-0 w-full relative z-10">
                                            <span data-bay-label class="text-xs font-extrabold text-[#BE2B5B] shrink-0">A6</span>
                                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#1A1718] min-w-0">
                                                <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $bayA6['is_delayed'] ? 'bg-[#BE2B5B]' : 'bg-[#10B981]' }}"></span>
                                                <span class="text-[11px] truncate">{{ $bayA6['bay_status'] ?? $bayA6['status_short'] }}</span>
                                            </span>
                                        </div>

                                        <img
                                            src="{{ asset('images/cargo-boxes.png') }}"
                                            alt="Stacked cargo boxes"
                                            class="absolute right-2 top-8 w-[26px] h-[22px] object-contain pointer-events-none select-none drop-shadow-[0_4px_8px_rgba(120,75,35,0.16)]"
                                        />

                                        <div class="relative z-10 min-w-0">
                                            <div class="text-[11px] text-[#6B6467] font-normal tabular-nums leading-tight">{{ $bayA6['weight_formatted'] }}</div>
                                            <div class="text-xs font-bold text-[#1A1718] tracking-tight mt-0.5 whitespace-nowrap">{{ $bayA6['short_code'] }}</div>
                                        </div>
                                    </button>
                                </div>
                            </div>

                            <!-- Precision Trailer Undercarriage Rail, Telescopic Landing Gear & Dual-Bar Side Underrun Guard Seated on Shared Tire Baseline -->
                            <div class="absolute bottom-0 inset-x-0 h-[63px] pointer-events-none select-none">
                                <svg viewBox="0 0 640 92" preserveAspectRatio="none" class="w-full h-full overflow-visible">
                                    <defs>
                                        <linearGradient id="trailerBeamGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                                            <stop offset="0%" stop-color="#3F444E" />
                                            <stop offset="55%" stop-color="#272A30" />
                                            <stop offset="100%" stop-color="#141619" />
                                        </linearGradient>
                                        <radialGradient id="trailerFloorGlow" cx="50%" cy="50%" r="50%">
                                            <stop offset="0%" stop-color="#18181B" stop-opacity="0.16" />
                                            <stop offset="100%" stop-color="#18181B" stop-opacity="0" />
                                        </radialGradient>
                                    </defs>

                                    <ellipse cx="360" cy="86" rx="270" ry="6" fill="url(#trailerFloorGlow)" />
                                    <rect x="2" y="0" width="636" height="12" rx="2" fill="url(#trailerBeamGrad)" />
                                    <rect x="295" y="2" width="7" height="8" fill="#111317" />
                                    <rect x="370" y="2" width="7" height="8" fill="#111317" />
                                    <rect x="445" y="2" width="7" height="8" fill="#111317" />
                                    <rect x="520" y="2" width="7" height="8" fill="#111317" />
                                    <rect x="595" y="2" width="7" height="8" fill="#111317" />
                                    <path d="M286 12 L299 12 L297 79 L288 79 Z" fill="url(#trailerBeamGrad)" />
                                    <rect x="281" y="78" width="23" height="5" rx="2" fill="#18181B" />
                                    <line x1="298" y1="58" x2="328" y2="12" stroke="#272A30" stroke-width="4" stroke-linecap="round" />
                                    <rect x="448" y="12" width="6" height="34" fill="#272A30" />
                                    <rect x="586" y="12" width="6" height="34" fill="#272A30" />
                                    <rect x="434" y="22" width="180" height="7" rx="2" fill="url(#trailerBeamGrad)" />
                                    <rect x="434" y="37" width="180" height="7" rx="2" fill="url(#trailerBeamGrad)" />
                                </svg>
                            </div>
                        </div>

                        <!-- Unified Continuous Ground / Road Shadow Baseline Spanning from Front Tractor Tire to Rear Trailer End -->
                        <div class="pointer-events-none select-none absolute bottom-[3px] left-[22px] right-2 h-[7px] rounded-full bg-gradient-to-r from-[#1A1718]/20 via-[#1A1718]/14 to-[#1A1718]/18 blur-[2px] z-10"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: 4 Bento Cards (2x2 Grid on Laptop md:grid-cols-2, 4 Columns on Ultra-Wide 2xl:grid-cols-4) -->
    <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-4 gap-5">

        <!-- CARD 1: Shipment Informations -->
        <div id="ws-shipment-info-card" class="bg-white rounded-2xl border border-[#EFE6EA] p-5 shadow-sm flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-[#FCECF1] text-[#BE2B5B] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-extrabold text-[#1A1718] truncate">{{ __('dashboard.workspace.shipment_info') }}</h3>
                    </div>
                    <a
                        id="ws-info-header-link"
                        href="{{ $firstShipment['show_url'] }}"
                        class="text-xs font-semibold text-[#BE2B5B] hover:text-[#9E224B] hover:underline whitespace-nowrap shrink-0 transition"
                    >
                        {{ __('dashboard.workspace.view_details') }} &rarr;
                    </a>
                </div>

                <!-- Operator / Coordinator Row -->
                <div class="flex items-center justify-between gap-2 bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-3">
                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                        <div id="ws-operator-initials" class="w-8 h-8 rounded-full bg-[#BE2B5B] text-white shrink-0 flex items-center justify-center text-[11px] font-bold uppercase shadow-2xs">
                            {{ strtoupper(substr($firstShipment['operator_name'], 0, 2)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-[11px] text-[#6B6467]">{{ __('dashboard.workspace.coordinator') }}</div>
                            <div id="ws-operator-name" class="text-xs font-bold text-[#1A1718] leading-snug" title="{{ $firstShipment['operator_name'] }}">{{ $firstShipment['operator_name'] }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <a
                            id="ws-info-search-link"
                            href="{{ $firstShipment['show_url'] }}"
                            class="w-7 h-7 rounded-lg bg-white hover:bg-[#FCECF1] border border-[#EFE6EA] hover:border-pink-300 text-[#6B6467] hover:text-[#BE2B5B] flex items-center justify-center transition cursor-pointer"
                            title="{{ __('dashboard.workspace.inspect_shipment_tooltip') }}"
                            aria-label="{{ __('dashboard.workspace.inspect_shipment_tooltip') }}"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </a>
                        <a
                            id="ws-info-card-link"
                            href="{{ $firstShipment['show_url'] }}#milestone-timeline"
                            class="w-7 h-7 rounded-lg bg-white hover:bg-[#FCECF1] border border-[#EFE6EA] hover:border-pink-300 text-[#6B6467] hover:text-[#BE2B5B] flex items-center justify-center transition cursor-pointer"
                            title="{{ __('dashboard.workspace.view_timeline_tooltip') }}"
                            aria-label="{{ __('dashboard.workspace.view_timeline_tooltip') }}"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- 3-Column Specs (Carrier ID | Cargo | Departure) with Full Readability on Android & Desktop -->
                <div class="grid grid-cols-3 gap-2">
                    <div class="bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-2 sm:p-2.5 min-w-0">
                        <div class="text-[10px] sm:text-[10.5px] text-[#6B6467] truncate">{{ __('dashboard.workspace.carrier_id') }}</div>
                        <div id="ws-truck-id" class="text-[11px] sm:text-xs font-bold text-[#1A1718] mt-0.5 font-mono truncate">{{ $firstShipment['carrier_code'] }}</div>
                    </div>
                    <div class="bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-2 sm:p-2.5 min-w-0">
                        <div class="text-[10px] sm:text-[10.5px] text-[#6B6467] truncate">{{ __('dashboard.workspace.cargo_load') }}</div>
                        <div id="ws-dock-label" class="text-[11px] sm:text-xs font-bold text-[#1A1718] mt-0.5 truncate">{{ $firstShipment['weight_formatted'] }}</div>
                    </div>
                    <div class="bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-2 sm:p-2.5 min-w-0">
                        <div class="text-[10px] sm:text-[10.5px] text-[#6B6467] truncate">{{ __('dashboard.workspace.departure') }}</div>
                        <div id="ws-started-time" class="text-[11px] sm:text-xs font-bold text-[#1A1718] mt-0.5 tabular-nums truncate">{{ $firstShipment['started_time'] }}</div>
                    </div>
                </div>

                <!-- Departure -> Arrival Hatched Progress Bar -->
                <div>
                    <div class="flex items-center justify-between text-[11px] text-[#6B6467] mb-1">
                        <span>{{ __('dashboard.workspace.departure') }}</span>
                        <span>{{ __('dashboard.workspace.arrival') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span id="ws-dep-city" class="text-xs font-bold text-[#1A1718] whitespace-nowrap">{{ $firstShipment['origin_city'] }}</span>
                        <div class="flex-1 h-2.5 rounded-full route-track-hatch relative flex items-center justify-center mx-1">
                            <span class="w-5 h-5 rounded-full bg-[#BE2B5B] text-white flex items-center justify-center shadow-xs">
                                <svg class="w-2.5 h-2.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                                </svg>
                            </span>
                        </div>
                        <span id="ws-arr-city" class="text-xs font-bold text-[#1A1718] whitespace-nowrap text-right">{{ $firstShipment['dest_city'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons (RBAC-Aware) -->
            <div class="grid grid-cols-2 gap-2.5 pt-1">
                <a id="ws-view-btn" href="{{ $firstShipment['show_url'] }}" class="py-2.5 px-3 rounded-xl border border-[#EFE6EA] bg-[#FAF7F8] hover:border-[#F8C9DC] hover:bg-[#FCECF1] text-xs font-semibold text-[#1A1718] hover:text-[#BE2B5B] text-center transition whitespace-nowrap">
                    {{ __('dashboard.workspace.view_details') }}
                </a>
                <a
                    id="ws-edit-btn"
                    href="{{ $firstShipment['can_edit'] ? $firstShipment['edit_url'] : ($firstShipment['show_url'] . '#milestone-timeline') }}"
                    class="py-2.5 px-3 rounded-xl border border-[#EFE6EA] bg-[#FAF7F8] hover:border-[#F8C9DC] hover:bg-[#FCECF1] text-xs font-semibold text-[#1A1718] hover:text-[#BE2B5B] text-center transition whitespace-nowrap"
                >
                    {{ $firstShipment['can_edit'] ? __('dashboard.workspace.edit_shipment') : __('dashboard.workspace.timeline') }}
                </a>
            </div>
        </div>

        <!-- CARD 2: Tracking Details -->
        <div class="bg-white rounded-2xl border border-[#EFE6EA] p-5 shadow-sm flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-[#FCECF1] text-[#BE2B5B] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-extrabold text-[#1A1718] truncate">{{ __('dashboard.workspace.tracking_details') }}</h3>
                    </div>
                    <a
                        id="ws-tracking-header-link"
                        href="{{ $firstShipment['show_url'] }}"
                        class="text-xs font-semibold text-[#BE2B5B] hover:text-[#9E224B] hover:underline whitespace-nowrap shrink-0 transition"
                    >
                        {{ __('dashboard.workspace.view_details') }} &rarr;
                    </a>
                </div>

                <!-- Tracking ID & Status Pill (Full Unclipped Tracking Number) -->
                <div class="flex items-center justify-between gap-2 bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-3">
                    <div class="min-w-0 flex-1">
                        <div class="text-[11px] text-[#6B6467]">{{ __('dashboard.workspace.tracking_id') }}</div>
                        <a
                            id="ws-tracking-number"
                            href="{{ $firstShipment['show_url'] }}"
                            class="text-xs sm:text-[13px] font-extrabold font-mono text-[#1A1718] hover:text-[#BE2B5B] hover:underline block mt-0.5 transition break-all cursor-pointer"
                            title="{{ __('dashboard.workspace.inspect_shipment_tooltip') }} (#{{ $firstShipment['number'] }})"
                        >
                            #{{ $firstShipment['number'] }}
                        </a>
                    </div>
                    <span id="ws-tracking-status" class="px-2.5 py-1 rounded-full bg-[#FCECF1] text-[#BE2B5B] border border-[#F8C9DC] text-[10px] font-bold whitespace-nowrap shrink-0">
                        {{ $firstShipment['status_label'] }}
                    </span>
                </div>

                <!-- 3-Step Vertical Connected Timeline -->
                <div class="relative pl-1 space-y-3.5 pt-1">
                    <!-- Vertical Dashed Connector Line -->
                    <div class="absolute left-[15px] top-3 bottom-3 w-px border-l border-dashed border-[#E6DCE1]"></div>

                    <!-- Step 1: Current Location -->
                    <div class="relative flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-[#BE2B5B] text-white flex items-center justify-center shrink-0 mt-0.5 shadow-xs z-10">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] text-[#6B6467]">{{ __('dashboard.workspace.current_location') }}</div>
                            <div id="ws-track-current" class="text-xs font-bold text-[#1A1718] mt-0.5">
                                {{ $firstShipment['current_city'] }}, {{ $firstShipment['current_country'] }}
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Departure -->
                    <div class="relative flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-[#FAF7F8] border border-[#EFE6EA] text-[#6B6467] flex items-center justify-center shrink-0 mt-0.5 z-10">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] text-[#6B6467]">{{ __('dashboard.workspace.departure') }}</div>
                            <div id="ws-track-departure" class="text-xs font-bold text-[#1A1718] mt-0.5">
                                {{ $firstShipment['origin_city'] }}, {{ $firstShipment['origin_country'] }}
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Arrival -->
                    <div class="relative flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-[#FAF7F8] border border-[#EFE6EA] text-[#6B6467] flex items-center justify-center shrink-0 mt-0.5 z-10">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-[11px] text-[#6B6467]">{{ __('dashboard.workspace.arrival') }} &bull; ETA <span id="ws-track-eta">{{ $firstShipment['eta_formatted'] }}</span></div>
                            <div id="ws-track-arrival" class="text-xs font-bold text-[#1A1718] mt-0.5">
                                {{ $firstShipment['dest_city'] }}, {{ $firstShipment['dest_country'] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 3: Route Transportation (Interactive OpenStreetMap with Non-Overlapping Header & Arrow Icon) -->
        <div class="bg-white rounded-2xl border border-[#EFE6EA] p-5 shadow-sm flex flex-col justify-between space-y-3.5">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                    <div class="w-8 h-8 rounded-xl bg-[#FCECF1] text-[#BE2B5B] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h3 class="text-sm font-extrabold text-[#1A1718] leading-snug">{{ __('dashboard.workspace.route_transport') }}</h3>
                        <p id="ws-map-subtitle" class="text-[11px] text-[#6B6467] truncate mt-0.5">
                            {{ $firstShipment['origin_city'] }} &rarr; {{ $firstShipment['dest_city'] }}
                        </p>
                    </div>
                </div>
                <a id="ws-map-expand-link" href="{{ $firstShipment['show_url'] }}" class="w-8 h-8 rounded-xl bg-[#FAF7F8] hover:bg-[#FCECF1] border border-[#EFE6EA] text-[#6B6467] hover:text-[#BE2B5B] flex items-center justify-center transition shrink-0" title="Open Full Corridor Map" aria-label="Open Full Corridor Map">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H8M17 7v9" />
                    </svg>
                </a>
            </div>

            <!-- Interactive OpenStreetMap Container with Top Hub Pill, Zoom Micro-Controls & Bottom Route Bar -->
            <div class="relative rounded-2xl overflow-hidden border border-[#EFE6EA] h-[220px] bg-[#F5EDF0]">
                <div id="dashboard-osm-map" class="w-full h-full z-0"></div>

                <!-- Floating White Hub Address Pill at Top Left -->
                <div class="absolute top-2.5 left-2.5 right-24 z-[400] pointer-events-none flex justify-start">
                    <div id="ws-map-floating-hub" class="px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-xs text-[#1A1718] text-[10px] font-semibold shadow-md border border-[#EFE6EA] whitespace-nowrap truncate">
                        {{ $firstShipment['current_hub'] }}, {{ $firstShipment['current_city'] }}
                    </div>
                </div>

                <!-- Compact Floating Zoom & Reset Micro-Controls (Top Right Inside Map) -->
                <div class="absolute top-2.5 right-2.5 z-[400] flex items-center gap-0.5 bg-white/95 backdrop-blur-xs rounded-full p-0.5 shadow-md border border-[#EFE6EA]">
                    <button
                        type="button"
                        onclick="window.zoomCargoWorkspaceMap(1)"
                        class="w-5 h-5 rounded-full hover:bg-[#BE2B5B] hover:text-white text-[#6B6467] flex items-center justify-center text-[11px] font-bold transition cursor-pointer"
                        title="Zoom In"
                        aria-label="Zoom In"
                    >+</button>
                    <button
                        type="button"
                        onclick="window.zoomCargoWorkspaceMap(-1)"
                        class="w-5 h-5 rounded-full hover:bg-[#BE2B5B] hover:text-white text-[#6B6467] flex items-center justify-center text-[11px] font-bold transition cursor-pointer"
                        title="Zoom Out"
                        aria-label="Zoom Out"
                    >&minus;</button>
                    <button
                        type="button"
                        onclick="window.resetCargoWorkspaceMapBounds()"
                        class="w-5 h-5 rounded-full hover:bg-[#FCECF1] text-[#6B6467] hover:text-[#BE2B5B] flex items-center justify-center transition cursor-pointer"
                        title="Fit Corridor Bounds"
                        aria-label="Fit Corridor Bounds"
                    >
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>

                <!-- Floating Departure -> Arrival Overlay Card at Bottom (Unclipped Port/City Names) -->
                <div class="absolute bottom-5 inset-x-2.5 z-[400] bg-white/95 backdrop-blur-md rounded-xl px-3 py-1.5 shadow-md border border-[#EFE6EA] pointer-events-none">
                    <div class="flex items-center justify-between text-[10px] text-[#6B6467]">
                        <span>{{ __('dashboard.workspace.departure') }}</span>
                        <span>{{ __('dashboard.workspace.arrival') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 mt-0.5">
                        <span id="ws-map-dep-city" class="text-xs font-bold text-[#1A1718] whitespace-nowrap">{{ $firstShipment['origin_city'] }}</span>
                        <div class="flex-1 flex items-center justify-center relative mx-1">
                            <div class="w-full border-t-2 border-dashed border-[#BE2B5B]/35"></div>
                            <span class="absolute w-5 h-5 rounded-full bg-[#BE2B5B] text-white flex items-center justify-center shadow-xs">
                                <svg class="w-2.5 h-2.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z" />
                                </svg>
                            </span>
                        </div>
                        <span id="ws-map-arr-city" class="text-xs font-bold text-[#1A1718] whitespace-nowrap text-right">{{ $firstShipment['dest_city'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 4: Operational Health (3 Metrics Aligned on Same Baseline + Chart.js Vertical Pill Bars) -->
        <div class="bg-white rounded-2xl border border-[#EFE6EA] p-5 shadow-sm flex flex-col justify-between space-y-3.5">
            <div class="space-y-3.5">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0 flex-1">
                        <div class="w-8 h-8 rounded-xl bg-[#FCECF1] text-[#BE2B5B] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="8" stroke-width="1.8" />
                                <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-sm font-extrabold text-[#1A1718] leading-snug">{{ __('dashboard.workspace.operational_health') }}</h3>
                            <p class="text-[11px] text-[#6B6467] mt-0.5">{{ __('dashboard.workspace.sla_threshold', ['hours' => $thresholdHours . 'h']) }}</p>
                        </div>
                    </div>
                    <a href="#operational-analytics" class="w-8 h-8 rounded-xl bg-[#FAF7F8] hover:bg-[#FCECF1] border border-[#EFE6EA] text-[#6B6467] hover:text-[#BE2B5B] flex items-center justify-center transition shrink-0" title="View Operational Analytics" aria-label="View Operational Analytics">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H8M17 7v9" />
                        </svg>
                    </a>
                </div>

                <!-- 3 Real DB Metric Columns with Aligned Baseline -->
                <div class="grid grid-cols-3 gap-2 items-stretch">
                    <div class="bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-2 sm:p-2.5 flex flex-col justify-between h-full min-w-0">
                        <div class="text-[10px] sm:text-[10.5px] text-[#6B6467] leading-tight truncate">{{ __('dashboard.workspace.shipments') }}</div>
                        <div class="text-xs sm:text-sm font-extrabold text-[#1A1718] mt-1.5 tabular-nums whitespace-nowrap truncate">{{ __('dashboard.workspace.units_count', ['count' => $metrics['total_shipments'] ?? 0]) }}</div>
                    </div>
                    <div class="bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-2 sm:p-2.5 flex flex-col justify-between h-full min-w-0">
                        <div class="text-[10px] sm:text-[10.5px] text-[#6B6467] leading-tight truncate">{{ __('dashboard.workspace.on_time_sla') }}</div>
                        <div class="text-xs sm:text-sm font-extrabold text-emerald-700 mt-1.5 tabular-nums whitespace-nowrap truncate">{{ $metrics['kpis']['on_time_delivery_rate'] ?? 100 }}%</div>
                    </div>
                    <div class="bg-[#FAF7F8] border border-[#EFE6EA] rounded-xl p-2 sm:p-2.5 flex flex-col justify-between h-full min-w-0">
                        <div class="text-[10px] sm:text-[10.5px] text-[#6B6467] leading-tight truncate">{{ __('dashboard.workspace.active_alert') }}</div>
                        <div class="text-xs sm:text-sm font-extrabold text-[#BE2B5B] mt-1.5 tabular-nums whitespace-nowrap truncate">{{ $metrics['open_exceptions'] ?? 0 }}</div>
                    </div>
                </div>
            </div>

            <!-- Real Chart.js Canvas Rendering Vertical Rounded Pill Bars -->
            <div class="relative h-[132px] pt-1">
                <canvas id="wsTelemetryChart"></canvas>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const shipments = @json($workspaceShipments);
    const defaultShipment = @json($firstShipment);
    const telemetryBars = @json($telemetryBars);
    const wsI18n = {
        editShipment: @json(__('dashboard.workspace.edit_shipment')),
        timeline: @json(__('dashboard.workspace.timeline')),
    };
    const esc = typeof window.escapeHtml === 'function'
        ? window.escapeHtml
        : (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    let dashboardMap = null;
    let routeLayerGroup = null;
    let activeBounds = null;

    function initDashboardOsmMap() {
        const container = document.getElementById('dashboard-osm-map');
        if (!container || typeof window.L === 'undefined') {
            return;
        }

        dashboardMap = window.L.map(container, {
            ...(window.SMOOTH_MAP_OPTIONS || {}),
            zoomControl: false,
            attributionControl: true,
            dragging: true,
            touchZoom: true,
            scrollWheelZoom: false,
            doubleClickZoom: true,
            boxZoom: true,
            keyboard: true,
            tapHold: false,
            zoomSnap: 1,
            zoomDelta: 1,
            wheelPxPerZoomLevel: 120,
            wheelDebounceTime: 40,
            zoomAnimation: true,
            fadeAnimation: true,
            markerZoomAnimation: true,
            inertia: true,
            inertiaDeceleration: 2500,
            inertiaMaxSpeed: 1800,
            easeLinearity: 0.2,
            bounceAtZoomLimits: false,
            worldCopyJump: true,
            minZoom: 2,
            maxZoom: 17,
            maxBounds: [[-85, -180], [85, 180]],
            maxBoundsViscosity: 0.2,
        });

        if (dashboardMap.dragging) dashboardMap.dragging.enable();
        if (dashboardMap.touchZoom) dashboardMap.touchZoom.enable();
        if (dashboardMap.doubleClickZoom) dashboardMap.doubleClickZoom.enable();
        if (dashboardMap.boxZoom) dashboardMap.boxZoom.enable();
        if (dashboardMap.keyboard) dashboardMap.keyboard.enable();
        if (typeof window.attachCooperativeScrollZoom === 'function') {
            window.attachCooperativeScrollZoom(dashboardMap);
        }

        dashboardMap.attributionControl.setPrefix(false);

        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxNativeZoom: 17,
            maxZoom: 18,
            keepBuffer: 4,
            updateWhenZooming: false,
            updateWhenIdle: false,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(dashboardMap);

        routeLayerGroup = window.L.featureGroup().addTo(dashboardMap);

        renderShipmentOnMap(shipments.length > 0 ? shipments[0] : defaultShipment, false);

        setTimeout(() => {
            try { dashboardMap.invalidateSize(); } catch (e) {}
        }, 250);
    }

    function createNexPin(color) {
        return window.L.divIcon({
            className: 'cargotrace-pin-wrapper',
            html: `
                <div class="relative flex items-center justify-center">
                    <div style="background-color: ${color};" class="w-4 h-4 rounded-full border-2 border-white shadow-md flex items-center justify-center">
                        <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                    </div>
                </div>
            `,
            iconSize: [16, 16],
            iconAnchor: [8, 8],
            popupAnchor: [0, -10],
        });
    }

    function renderShipmentOnMap(sh, animateFly = true) {
        if (!dashboardMap || !routeLayerGroup) return;

        routeLayerGroup.clearLayers();

        const originPt = [Number(sh.origin_lat), Number(sh.origin_lng)];
        const currentPt = [Number(sh.current_lat), Number(sh.current_lng)];
        const destPt = [Number(sh.dest_lat), Number(sh.dest_lng)];

        const curveFn = typeof window.buildCurvedSegment === 'function'
            ? window.buildCurvedSegment
            : (a, b) => [a, b];

        const activeArc = curveFn(originPt, currentPt, 0.16, 24);
        const remainingArc = curveFn(currentPt, destPt, -0.16, 24);

        window.L.polyline(activeArc.length > 1 ? activeArc : [originPt, currentPt], {
            color: '#E04879',
            weight: 2.5,
            opacity: 0.95,
            lineCap: 'round',
        }).addTo(routeLayerGroup);

        window.L.polyline(remainingArc.length > 1 ? remainingArc : [currentPt, destPt], {
            color: '#9E224B',
            weight: 2,
            opacity: 0.85,
            dashArray: '4, 5',
            lineCap: 'round',
        }).addTo(routeLayerGroup);

        window.L.marker(originPt, { icon: createNexPin('#9E224B') })
            .bindTooltip(`<div class="px-2 py-1 text-[11px] font-bold text-[#1A1718]">${esc(sh.origin_city)} <span class="text-[#6B6467] font-normal">(${esc(sh.origin_name)})</span></div>`, { direction: 'top', offset: [0, -8], className: 'cargotrace-leaflet-tooltip' })
            .bindPopup(`<div class="text-xs space-y-0.5"><span class="text-[10px] font-bold uppercase text-[#EC6E9B] block">${esc(window.i18n?.leaflet?.departure || 'Departure')}</span><strong>${esc(sh.origin_city)}</strong><div class="text-zinc-300">${esc(sh.origin_name)}</div><div class="text-[10px] font-mono text-zinc-400">${esc(sh.started_time)}</div></div>`)
            .addTo(routeLayerGroup);

        window.L.marker(currentPt, { icon: createNexPin('#E04879') })
            .bindTooltip(`<div class="px-2 py-1 text-[11px] font-bold text-[#BE2B5B]">${esc(sh.current_city)} <span class="text-[#6B6467] font-normal">(${esc(sh.current_hub)})</span></div>`, { direction: 'top', offset: [0, -8], className: 'cargotrace-leaflet-tooltip' })
            .bindPopup(`<div class="text-xs space-y-0.5"><span class="text-[10px] font-bold uppercase text-[#EC6E9B] block">${esc(sh.status_label)}</span><strong>${esc(sh.current_city)}</strong><div class="text-zinc-300">${esc(sh.current_hub)}</div><div class="text-[10px] font-mono text-zinc-400">${esc(sh.current_event_time)}</div></div>`)
            .addTo(routeLayerGroup);

        window.L.marker(destPt, { icon: createNexPin('#9E224B') })
            .bindTooltip(`<div class="px-2 py-1 text-[11px] font-bold text-[#1A1718]">${esc(sh.dest_city)} <span class="text-[#6B6467] font-normal">(${esc(sh.dest_name)})</span></div>`, { direction: 'top', offset: [0, -8], className: 'cargotrace-leaflet-tooltip' })
            .bindPopup(`<div class="text-xs space-y-0.5"><span class="text-[10px] font-bold uppercase text-emerald-400 block">${esc(window.i18n?.leaflet?.arrival || 'Arrival')}</span><strong>${esc(sh.dest_city)}</strong><div class="text-zinc-300">${esc(sh.dest_name)}</div><div class="text-[10px] font-mono text-zinc-400">ETA: ${esc(sh.eta_formatted)}</div></div>`)
            .addTo(routeLayerGroup);

        activeBounds = routeLayerGroup.getBounds().pad(0.24);

        if (animateFly) {
            dashboardMap.flyToBounds(activeBounds, {
                paddingTopLeft: [24, 34],
                paddingBottomRight: [24, 68],
                maxZoom: 6,
                duration: 0.85,
                easeLinearity: 0.25,
            });
        } else {
            dashboardMap.fitBounds(activeBounds, {
                paddingTopLeft: [24, 34],
                paddingBottomRight: [24, 68],
                maxZoom: 6,
            });
        }
    }

    window.zoomCargoWorkspaceMap = function (delta) {
        if (dashboardMap) {
            dashboardMap.setZoom(dashboardMap.getZoom() + delta, { animate: true });
        }
    };

    window.resetCargoWorkspaceMapBounds = function () {
        if (dashboardMap && activeBounds) {
            dashboardMap.flyToBounds(activeBounds, {
                paddingTopLeft: [24, 34],
                paddingBottomRight: [24, 68],
                maxZoom: 6,
                duration: 0.75,
            });
        }
    };

    window.openCargoWorkspaceShipment = function (index) {
        const sh = shipments[index] || defaultShipment;
        if (sh && sh.show_url) {
            window.location.href = sh.show_url;
        }
    };

    window.selectCargoWorkspaceShipment = function (index, fromBay = false) {
        const sh = shipments[index] || defaultShipment;
        if (!sh) return;

        document.querySelectorAll('[data-ws-row]').forEach(el => {
            const isMatch = Number(el.getAttribute('data-ws-row')) === Number(index);
            el.classList.toggle('bg-[#FCECF1]', isMatch);
            el.classList.toggle('text-[#1A1718]', isMatch);
            el.classList.toggle('font-semibold', isMatch);
            el.classList.toggle('hover:bg-[#FAF7F8]', !isMatch);
            el.classList.toggle('text-[#6B6467]', !isMatch);
        });

        document.querySelectorAll('[data-ws-bay]').forEach(el => {
            const isMatch = Number(el.getAttribute('data-ws-bay')) === Number(index);
            const isMobileBay = el.getAttribute('data-bay-mobile') === '1';
            el.classList.toggle('border-[#BE2B5B]', isMatch);
            el.classList.toggle('shadow-xs', isMatch);
            if (isMobileBay) {
                el.classList.toggle('border-[#EFE6EA]', !isMatch);
            } else {
                el.classList.toggle('border-transparent', !isMatch);
            }
            const labelEl = el.querySelector('[data-bay-label]');
            if (labelEl) {
                labelEl.classList.toggle('font-extrabold', isMatch);
                labelEl.classList.toggle('text-[#BE2B5B]', isMatch);
                labelEl.classList.toggle('font-bold', !isMatch);
                labelEl.classList.toggle('text-[#1A1718]', !isMatch);
            }
        });

        const setText = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };
        const setHref = (id, val) => {
            const el = document.getElementById(id);
            if (el && val) el.setAttribute('href', val);
        };

        setText('ws-carrier-title', sh.carrier_name);
        setText('ws-top-status-pill', String(sh.status_label));
        setText('ws-carrier-sub', `${sh.carrier_code} \u2022 ${sh.number}`);
        setHref('ws-top-carrier-card', sh.show_url);
        setHref('ws-inspect-cargo-link', sh.show_url);

        setText('ws-operator-initials', String(sh.operator_name || 'OP').slice(0, 2).toUpperCase());
        setText('ws-operator-name', sh.operator_name);
        setText('ws-truck-id', sh.carrier_code);
        setText('ws-dock-label', sh.weight_formatted);
        setText('ws-started-time', sh.started_time);
        setText('ws-dep-city', sh.origin_city);
        setText('ws-arr-city', sh.dest_city);
        setHref('ws-info-header-link', sh.show_url);
        setHref('ws-info-search-link', sh.show_url);
        setHref('ws-info-card-link', `${sh.show_url}#milestone-timeline`);
        setHref('ws-view-btn', sh.show_url);

        const editBtn = document.getElementById('ws-edit-btn');
        if (editBtn) {
            editBtn.setAttribute('href', sh.can_edit ? sh.edit_url : `${sh.show_url}#milestone-timeline`);
            editBtn.textContent = sh.can_edit ? wsI18n.editShipment : wsI18n.timeline;
        }

        setText('ws-tracking-number', `#${sh.number}`);
        setHref('ws-tracking-number', sh.show_url);
        setHref('ws-tracking-header-link', sh.show_url);
        setText('ws-tracking-status', String(sh.status_label));
        setText('ws-track-current', `${sh.current_city}, ${sh.current_country}`);
        setText('ws-track-departure', `${sh.origin_city}, ${sh.origin_country}`);
        setText('ws-track-arrival', `${sh.dest_city}, ${sh.dest_country}`);
        setText('ws-track-eta', String(sh.eta_formatted || '—'));

        setText('ws-map-subtitle', `${sh.origin_city} \u2192 ${sh.dest_city}`);
        setText('ws-map-floating-hub', `${sh.current_hub}, ${sh.current_city}`);
        setText('ws-map-dep-city', sh.origin_city);
        setText('ws-map-arr-city', sh.dest_city);
        setHref('ws-map-expand-link', sh.show_url);

        renderShipmentOnMap(sh, true);

        if (fromBay && window.innerWidth < 1024) {
            const infoCard = document.getElementById('ws-shipment-info-card');
            if (infoCard) {
                infoCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    };

    function initWorkspaceTelemetryChart() {
        const canvas = document.getElementById('wsTelemetryChart');
        if (!canvas || typeof window.Chart === 'undefined') {
            return;
        }

        const barColors = [
            '#E04879', '#E04879', '#EFE6EB', '#E04879', '#EFE6EB',
            '#E04879', '#E04879', '#EFE6EB', '#E04879', '#EFE6EB', '#E04879'
        ];

        new window.Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: telemetryBars.map(item => item.label),
                datasets: [{
                    data: telemetryBars.map(item => item.value),
                    backgroundColor: barColors,
                    borderRadius: 999,
                    borderSkipped: false,
                    barPercentage: 0.62,
                    categoryPercentage: 0.85,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#9E224B',
                        titleColor: '#ffffff',
                        bodyColor: '#f4f0f2',
                        padding: 8,
                        displayColors: false,
                        callbacks: {
                            label: (ctx) => telemetryBars[ctx.dataIndex]?.raw || `${ctx.parsed.y}%`
                        }
                    }
                },
                scales: {
                    x: { display: false, grid: { display: false } },
                    y: { display: false, min: 0, max: 105, grid: { display: false } }
                }
            }
        });
    }

    initDashboardOsmMap();
    initWorkspaceTelemetryChart();

    const requestedShipmentParam = new URLSearchParams(window.location.search).get('shipment');
    if (requestedShipmentParam && Array.isArray(shipments)) {
        const matchedIndex = shipments.findIndex(item =>
            String(item.id) === String(requestedShipmentParam) ||
            String(item.number).toLowerCase() === String(requestedShipmentParam).toLowerCase()
        );
        if (matchedIndex >= 0) {
            window.selectCargoWorkspaceShipment(matchedIndex, false);
        }
    }
});
</script>
@endpush
