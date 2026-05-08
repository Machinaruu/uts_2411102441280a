@extends('layouts.app')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Create User</h1>
        </div>
        <a href="{{ route('users.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-50">Kembali</a>
    </div>

    @include('users._form', ['editing' => false, 'button' => 'Simpan User'])
@endsection
