@extends('layouts.app')

@section('title', __('common.navigation.users'))

@section('content')
@php
    $isId = app()->getLocale() === 'id';
@endphp
<div class="space-y-6">
    <!-- Top Studio Header -->
    <div class="nex-card p-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#4A2C35]">
                    {{ $isId ? 'Manajemen Pengguna & Akses Peran' : 'User & Role Access Management' }}
                </h1>
                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-[#FDF2F6] text-[#9E224B] border border-[#F8C9DC]">
                    {{ __('common.badges.admin_guarded') }}
                </span>
            </div>
            <p class="text-xs sm:text-sm text-[#8C737B] mt-1">
                {{ $isId ? 'Kelola akun Administrator, Operator Logistik, dan Pelanggan Penerima beserta hak akses RBAC.' : 'Manage Administrator, Logistics Operator, and Consignee Customer accounts with server-enforced RBAC.' }}
            </p>
        </div>

        <!-- Role Summary Pills -->
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-1.5 rounded-full border transition {{ !request('role') ? 'bg-[#BE2B5B] text-white border-[#BE2B5B]' : 'bg-white text-[#6E545D] border-[#ECE4E8] hover:border-pink-300' }}">
                {{ __('common.labels.all') }} ({{ $roleCounts['total'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="px-3.5 py-1.5 rounded-full border transition {{ request('role') === 'admin' ? 'bg-[#BE2B5B] text-white border-[#BE2B5B]' : 'bg-white text-[#6E545D] border-[#ECE4E8] hover:border-pink-300' }}">
                {{ __('common.roles.admin') }} ({{ $roleCounts['admin'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'operator']) }}" class="px-3.5 py-1.5 rounded-full border transition {{ request('role') === 'operator' ? 'bg-[#BE2B5B] text-white border-[#BE2B5B]' : 'bg-white text-[#6E545D] border-[#ECE4E8] hover:border-pink-300' }}">
                {{ __('common.roles.operator') }} ({{ $roleCounts['operator'] }})
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="px-3.5 py-1.5 rounded-full border transition {{ request('role') === 'customer' ? 'bg-[#BE2B5B] text-white border-[#BE2B5B]' : 'bg-white text-[#6E545D] border-[#ECE4E8] hover:border-pink-300' }}">
                {{ __('common.roles.customer') }} ({{ $roleCounts['customer'] }})
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- Left 8 Cols: Users Directory Table -->
        <div class="xl:col-span-8 nex-card p-6 space-y-4">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row gap-3">
                @if(request('role'))
                    <input type="hidden" name="role" value="{{ request('role') }}">
                @endif
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="{{ $isId ? 'Cari nama atau email pengguna...' : 'Search user name or email...' }}"
                    class="flex-1 rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3.5 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none"
                >
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#BE2B5B] hover:bg-[#9E224B] text-white text-xs font-semibold transition cursor-pointer">
                    {{ __('common.actions.search') }}
                </button>
                @if(request('search') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2 rounded-xl bg-[#FAF7F9] hover:bg-[#ECE4E8] border border-[#ECE4E8] text-xs font-semibold text-[#6E545D] text-center transition">
                        {{ __('common.labels.clear_all') }}
                    </a>
                @endif
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#ECE4E8] text-[11px] font-bold uppercase tracking-wider text-[#8C737B]">
                            <th class="py-3 px-3">{{ $isId ? 'Pengguna' : 'User' }}</th>
                            <th class="py-3 px-3">{{ __('common.labels.role') }}</th>
                            <th class="py-3 px-3">{{ $isId ? 'Muatan Terkait' : 'Linked Shipments' }}</th>
                            <th class="py-3 px-3 text-right">{{ __('common.labels.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F3ECEF] text-xs">
                        @forelse($users as $u)
                            <tr class="hover:bg-[#FAF7F9]/80 transition">
                                <td class="py-3 px-3">
                                    <div class="font-bold text-[#4A2C35]">{{ $u->name }}</div>
                                    <div class="text-[11px] text-[#8C737B] font-mono">{{ $u->email }}</div>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="inline-flex items-center justify-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $u->role === 'admin' ? 'bg-pink-100 text-[#9E224B] border border-pink-200' : ($u->role === 'operator' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200') }}">
                                        {{ __('common.roles.' . $u->role) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap font-mono text-[#6E545D]">
                                    @if($u->role === 'customer')
                                        {{ $u->shipments_count }} {{ $isId ? 'muatan' : 'consignments' }}
                                    @else
                                        {{ $u->created_shipments_count }} {{ $isId ? 'dikelola' : 'managed' }}
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.users.role.update', $u) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="rounded-lg border border-[#ECE4E8] bg-white px-2 py-1 text-[11px] font-semibold text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                                            <option value="admin" @selected($u->role === 'admin')>{{ __('common.roles.admin') }}</option>
                                            <option value="operator" @selected($u->role === 'operator')>{{ __('common.roles.operator') }}</option>
                                            <option value="customer" @selected($u->role === 'customer')>{{ __('common.roles.customer') }}</option>
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#FDF2F6] hover:bg-[#BE2B5B] text-[#9E224B] hover:text-white border border-[#F8C9DC] text-[11px] font-semibold transition cursor-pointer">
                                            {{ __('common.actions.save') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-xs text-[#8C737B]">
                                    {{ $isId ? 'Tidak ada pengguna yang ditemukan.' : 'No users found.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>
                {{ $users->links() }}
            </div>
        </div>

        <!-- Right 4 Cols: Create New User Form -->
        <div class="xl:col-span-4 nex-card p-6 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-[#4A2C35]">
                    {{ $isId ? 'Tambah Pengguna Baru' : 'Create New User Account' }}
                </h2>
                <p class="text-xs text-[#8C737B] mt-0.5">
                    {{ $isId ? 'Daftarkan akun internal atau pelanggan baru.' : 'Provision a new internal operator or customer account.' }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-[#4A2C35] mb-1">{{ $isId ? 'Nama Lengkap' : 'Full Name' }} *</label>
                    <input type="text" name="name" required class="w-full rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3.5 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#4A2C35] mb-1">Email *</label>
                    <input type="email" name="email" required class="w-full rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3.5 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#4A2C35] mb-1">{{ __('common.labels.role') }} *</label>
                    <select name="role" required class="w-full rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3.5 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                        <option value="customer">{{ __('common.roles.customer') }}</option>
                        <option value="operator">{{ __('common.roles.operator') }}</option>
                        <option value="admin">{{ __('common.roles.admin') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#4A2C35] mb-1">Password *</label>
                    <input type="password" name="password" required minlength="8" class="w-full rounded-xl border border-[#ECE4E8] bg-[#FAF7F9] px-3.5 py-2 text-xs text-[#4A2C35] focus:border-[#BE2B5B] focus:outline-none">
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#BE2B5B] hover:bg-[#9E224B] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    {{ $isId ? 'Simpan Pengguna Baru' : 'Create User Account' }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
