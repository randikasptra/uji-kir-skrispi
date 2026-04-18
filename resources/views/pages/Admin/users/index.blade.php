@extends('layouts.admin')

@section('page-title', 'Kelola User')
@section('page-subtitle', 'Daftar semua user terdaftar')

@section('content')
<div class="space-y-5">

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama atau email..."
                   class="flex-1 min-w-48 px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400">
            <select name="role" class="px-4 py-2 border border-slate-200 rounded-xl text-sm">
                <option value="semua">Semua Role</option>
                <option value="user"     {{ request('role') === 'user'     ? 'selected' : '' }}>User</option>
                <option value="operator" {{ request('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                <option value="admin"    {{ request('role') === 'admin'    ? 'selected' : '' }}>Admin</option>
            </select>
            <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-xl text-sm font-semibold transition">
                <i class="fas fa-search mr-1"></i> Cari
            </button>
            @if(request('search') || request('role'))
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2 border border-slate-200 rounded-xl text-sm text-slate-500 hover:bg-slate-50">Reset</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kendaraan</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Daftar</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                                    <i class="fas fa-user text-emerald-600 text-xs"></i>
                                </div>
                                <p class="font-semibold text-slate-800 text-sm">{{ $user->name }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            @php
                                $roleColor = match($user->role) {
                                    'admin'    => 'bg-red-100 text-red-700',
                                    'operator' => 'bg-blue-100 text-blue-700',
                                    default    => 'bg-emerald-100 text-emerald-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $roleColor }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">
                            {{ $user->kendaraans_count }} unit
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.users.show', $user->id) }}"
                               class="text-emerald-600 hover:text-emerald-700 text-xs font-semibold border border-emerald-200 px-3 py-1.5 rounded-lg hover:bg-emerald-50 transition">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-slate-400">Tidak ada user ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection