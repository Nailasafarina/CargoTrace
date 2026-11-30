@extends('layouts.app')

@section('title', __('common.navigation.users'))

@section('content')
@php
    $isId = app()->getLocale() === 'id';
    $activeRole = request('role');
@endphp
<div class="space-y-5">
    <!-- 1. Top Studio Header Card -->
    <div class="bg-white rounded-2xl border border-[#EFE6EA] p-6 shadow-sm">
        <div class="flex flex-wrap items-center gap-2.5">
            <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#1A1718]">
                {{ $isId ? 'Manajemen Pengguna & Akses Peran' : 'User & Role Access Management' }}
            </h1>
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#FCECF1] text-[#BE2B5B] text-xs font-bold font-mono whitespace-nowrap">
                {{ $roleCounts['total'] }} {{ __('common.navigation.users') }}
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#FCECF1] text-[#BE2B5B] border border-[#EFE6EA] whitespace-nowrap">
                <span class="w-1.5 h-1.5 rounded-full bg-[#BE2B5B]"></span>
                {{ __('common.badges.admin_guarded') }}
            </span>
        </div>
        <p class="text-xs sm:text-sm text-[#6B6467] mt-1.5 leading-relaxed">
            {{ $isId ? 'Kelola akun Administrator, Operator Logistik, dan Pelanggan Penerima beserta hak akses RBAC.' : 'Manage Administrator, Logistics Operator, and Consignee Customer accounts with server-enforced RBAC.' }}
        </p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        <!-- Left 8 Cols: Users Directory Card -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-[#EFE6EA] shadow-sm overflow-hidden">
            <!-- Top Role Filter Tabs Bar -->
            <div class="px-5 py-3.5 border-b border-[#EFE6EA] flex flex-wrap items-center gap-2 bg-white">
                <a href="{{ route('admin.users.index') }}" class="whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ !$activeRole ? 'bg-[#BE2B5B] text-white shadow-2xs' : 'bg-[#FAF7F8] text-[#6B6467] hover:bg-[#FCECF1] hover:text-[#BE2B5B] border border-[#EFE6EA]' }}">
                    {{ __('common.labels.all') }} ({{ $roleCounts['total'] }})
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $activeRole === 'admin' ? 'bg-[#BE2B5B] text-white shadow-2xs' : 'bg-[#FAF7F8] text-[#6B6467] hover:bg-[#FCECF1] hover:text-[#BE2B5B] border border-[#EFE6EA]' }}">
                    {{ __('common.roles.admin') }} ({{ $roleCounts['admin'] }})
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'operator']) }}" class="whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $activeRole === 'operator' ? 'bg-[#BE2B5B] text-white shadow-2xs' : 'bg-[#FAF7F8] text-[#6B6467] hover:bg-[#FCECF1] hover:text-[#BE2B5B] border border-[#EFE6EA]' }}">
                    {{ __('common.roles.operator') }} ({{ $roleCounts['operator'] }})
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $activeRole === 'customer' ? 'bg-[#BE2B5B] text-white shadow-2xs' : 'bg-[#FAF7F8] text-[#6B6467] hover:bg-[#FCECF1] hover:text-[#BE2B5B] border border-[#EFE6EA]' }}">
                    {{ __('common.roles.customer') }} ({{ $roleCounts['customer'] }})
                </a>
            </div>

            <!-- Search Bar -->
            <form method="GET" action="{{ route('admin.users.index') }}" class="p-5 border-b border-[#EFE6EA] flex flex-col sm:flex-row gap-3">
                @if($activeRole)
                    <input type="hidden" name="role" value="{{ $activeRole }}">
                @endif
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ $isId ? 'Cari nama atau email pengguna...' : 'Search user name or email...' }}"
                    class="flex-1 h-10 rounded-xl border border-[#E5DCE0] bg-white px-3.5 text-xs text-[#1A1718] focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition"
                >
                <div class="flex items-center gap-2">
                    <button type="submit" class="h-10 px-5 rounded-xl bg-[#BE2B5B] hover:bg-[#9E224B] text-white text-xs font-semibold transition cursor-pointer whitespace-nowrap">
                        {{ __('common.actions.search') }}
                    </button>
                    @if(request('search') || $activeRole)
                        <a href="{{ route('admin.users.index') }}" class="h-10 px-4 rounded-xl bg-white hover:bg-[#FAF7F8] border border-[#E5DCE0] text-xs font-semibold text-[#1A1718] inline-flex items-center justify-center whitespace-nowrap transition">
                            {{ __('common.labels.clear_all') }}
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-[#1A1718]">
                    <thead class="bg-[#FAF7F8] text-[#6B6467] uppercase tracking-wider text-xs font-semibold border-b border-[#EFE6EA]">
                        <tr>
                            <th class="py-3.5 px-5 whitespace-nowrap">{{ $isId ? 'Pengguna' : 'User' }}</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">{{ __('common.labels.role') }}</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">{{ $isId ? 'Muatan Terkait' : 'Linked Shipments' }}</th>
                            <th class="py-3.5 px-5 text-right whitespace-nowrap">{{ __('common.labels.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFE6EA]">
                        @forelse($users as $u)
                            <tr class="hover:bg-[#FAF7F8]/60 transition">
                                <td class="py-3.5 px-5 align-middle">
                                    <div class="font-bold text-[#1A1718]">{{ $u->name }}</div>
                                    <div class="text-[11px] text-[#6B6467] font-mono mt-0.5">{{ $u->email }}</div>
                                </td>
                                <td class="py-3.5 px-4 align-middle whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $u->role === 'admin' ? 'bg-pink-100 text-[#9E224B] border border-pink-200' : ($u->role === 'operator' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200') }}">
                                        {{ __('common.roles.' . $u->role) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 align-middle whitespace-nowrap font-mono text-[#6B6467]">
                                    @if($u->role === 'customer')
                                        {{ $u->shipments_count }} {{ $isId ? 'muatan' : 'consignments' }}
                                    @else
                                        {{ $u->created_shipments_count }} {{ $isId ? 'dikelola' : 'managed' }}
                                    @endif
                                </td>
                                <td class="py-3.5 px-5 align-middle text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.users.role.update', $u) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="h-8 rounded-lg border border-[#E5DCE0] bg-white px-2.5 text-[11px] font-semibold text-[#1A1718] focus:border-[#BE2B5B] focus:outline-none">
                                            <option value="admin" @selected($u->role === 'admin')>{{ __('common.roles.admin') }}</option>
                                            <option value="operator" @selected($u->role === 'operator')>{{ __('common.roles.operator') }}</option>
                                            <option value="customer" @selected($u->role === 'customer')>{{ __('common.roles.customer') }}</option>
                                        </select>
                                        <button type="submit" class="h-8 px-3 rounded-lg bg-[#FCECF1] hover:bg-[#BE2B5B] text-[#BE2B5B] hover:text-white text-[11px] font-semibold transition cursor-pointer">
                                            {{ __('common.actions.save') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 px-5 text-center text-xs text-[#6B6467]">
                                    {{ $isId ? 'Tidak ada pengguna yang ditemukan.' : 'No users found.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-5 py-4 border-t border-[#EFE6EA] bg-[#FAF7F8]/40">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- Right 4 Cols: Create New User Form -->
        <div class="xl:col-span-4 bg-white rounded-2xl border border-[#EFE6EA] p-6 shadow-sm space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#1A1718]">
                    {{ $isId ? 'Tambah Pengguna Baru' : 'Create New User Account' }}
                </h2>
                <p class="text-xs text-[#6B6467] mt-0.5">
                    {{ $isId ? 'Daftarkan akun internal atau pelanggan baru.' : 'Provision a new internal operator or customer account.' }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#1A1718] mb-1.5">{{ $isId ? 'Nama Lengkap' : 'Full Name' }} *</label>
                    <input type="text" name="name" required class="w-full h-10 rounded-xl border border-[#E5DCE0] bg-white px-3.5 text-xs text-[#1A1718] focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#1A1718] mb-1.5">Email *</label>
                    <input type="email" name="email" required class="w-full h-10 rounded-xl border border-[#E5DCE0] bg-white px-3.5 text-xs text-[#1A1718] focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#1A1718] mb-1.5">{{ __('common.labels.role') }} *</label>
                    <select name="role" required class="w-full h-10 rounded-xl border border-[#E5DCE0] bg-white px-3 text-xs text-[#1A1718] focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition">
                        <option value="customer">{{ __('common.roles.customer') }}</option>
                        <option value="operator">{{ __('common.roles.operator') }}</option>
                        <option value="admin">{{ __('common.roles.admin') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#1A1718] mb-1.5">Password *</label>
                    <input type="password" name="password" required minlength="8" class="w-full h-10 rounded-xl border border-[#E5DCE0] bg-white px-3.5 text-xs text-[#1A1718] focus:border-[#BE2B5B] focus:ring-2 focus:ring-[#BE2B5B]/20 focus:outline-none transition">
                </div>
                <button type="submit" class="w-full h-10 px-4 rounded-xl bg-[#BE2B5B] hover:bg-[#9E224B] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    {{ $isId ? 'Simpan Pengguna Baru' : 'Create User Account' }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
