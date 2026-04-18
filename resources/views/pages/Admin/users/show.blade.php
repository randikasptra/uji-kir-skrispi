@extends('layouts.admin')

@section('page-title', 'Detail User')
@section('page-subtitle', 'Informasi lengkap dan kelola role')

@section('content')
<div class="max-w-2xl space-y-5">

    @if(session('success'))
    <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <a href="{{ route('admin.users.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700">
        <i class="fas fa-arrow-left text-xs"></i> Kembali
    </a>

    {{-- Info user --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-user text-2xl text-emerald-600"></i>
            </div>
            <div>
                <h2 class="font-bold text-slate-800 text-xl">{{ $user->name }}</h2>
                <p class="text-slate-500 text-sm">{{ $user->email }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Role</p>
                @php
                    $roleColor = match($user->role) {
                        'admin'    => 'bg-red-100 text-red-700',
                        'operator' => 'bg-blue-100 text-blue-700',
                        default    => 'bg-emerald-100 text-emerald-700',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $roleColor }}">
                    {{ ucfirst($user->role) }}
                </span>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Total Kendaraan</p>
                <p class="font-semibold text-slate-700">{{ $user->kendaraans->count() }} unit</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Bergabung</p>
                <p class="font-semibold text-slate-700">{{ $user->created_at->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Login via</p>
                <p class="font-semibold text-slate-700">
                    {{ $user->google_id ? 'Google' : 'Email' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Ubah role --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="font-bold text-slate-800 mb-4">Ubah Role</h3>
        <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="flex gap-3">
            @csrf
            @method('PATCH')
            <select name="role"
                    class="flex-1 px-4 py-2 border border-slate-200 rounded-xl text-sm focus:border-emerald-400">
                <option value="user"     {{ $user->role === 'user'     ? 'selected' : '' }}>User (Pemilik Kendaraan)</option>
                <option value="operator" {{ $user->role === 'operator' ? 'selected' : '' }}>Operator</option>
                <option value="admin"    {{ $user->role === 'admin'    ? 'selected' : '' }}>Admin</option>
            </select>
            <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2 rounded-xl transition text-sm">
                Simpan
            </button>
        </form>
    </div>

    {{-- Daftar kendaraan --}}
    @if($user->kendaraans->isNotEmpty())
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-3 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Kendaraan Terdaftar</h3>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($user->kendaraans as $k)
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-emerald-100 flex items-center justify-center">
                        <i class="fas fa-car text-emerald-600 text-sm"></i>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 font-mono text-sm">{{ $k->no_plat }}</p>
                        <p class="text-xs text-slate-500">{{ $k->merk }} {{ $k->jenis }} · {{ $k->tahun }}</p>
                    </div>
                </div>
                <span class="text-xs font-semibold px-2 py-1 rounded-full
                    {{ $k->vehicle_type === 'baru' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ $k->vehicle_type === 'baru' ? 'Uji Baru' : 'Perpanjangan' }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection