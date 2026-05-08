@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Daftar User</h1>
        </div>
        <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700">
            Tambah User
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 font-semibold text-slate-600">Nama</th>
                    <th class="px-4 py-3 font-semibold text-slate-600">Email</th>
                    <th class="px-4 py-3 font-semibold text-slate-600">Profesi</th>
                    <th class="px-4 py-3 font-semibold text-slate-600">Dibuat Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-4 py-4 text-slate-900">
                            <a href="{{ route('users.show', $user) }}" class="font-medium text-slate-900 hover:text-slate-700">{{ $user->name }}</a>
                        </td>
                        <td class="px-4 py-4 text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-4 text-slate-600">{{ ucfirst($user->role) }}</td>
                        <td class="px-4 py-4 text-slate-600">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-4 text-slate-600">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('users.edit', $user) }}" class="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50">Ubah</a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus user ini?')" class="rounded-md bg-rose-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-rose-700">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-600">Nothing on here :>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
