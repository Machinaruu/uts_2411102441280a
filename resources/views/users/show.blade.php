@extends('layouts.app')

@section('content')
    <div class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">Detail User</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('users.edit', $user) }}" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700">Ubah</a>
                <a href="{{ route('users.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-50">Kembali</a>
            </div>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Nama</p>
                <p class="mt-3 text-xl font-semibold text-slate-900">{{ $user->name }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Email</p>
                <p class="mt-3 text-xl font-semibold text-slate-900">{{ $user->email }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Profesi</p>
                <p class="mt-3 text-xl font-semibold text-slate-900">{{ ucfirst($user->role) }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Dibuat</p>
                <p class="mt-3 text-xl font-semibold text-slate-900">{{ $user->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
@endsection
