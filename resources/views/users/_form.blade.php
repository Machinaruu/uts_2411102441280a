@php
    $userData = $editing ? $user : null;
@endphp

<form
    method="POST"
    action="{{ $editing ? route('users.update', $user) : route('users.store') }}"
    class="grid gap-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm"
>
    @csrf

    @if ($editing)
        @method('PUT')
    @endif

    <div class="grid gap-4">
        <label class="block">
            <span class="text-sm font-medium text-slate-700">Nama</span>
            <input
                type="text"
                name="name"
                value="{{ old('name', $userData->name ?? '') }}"
                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                required
            />
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Email</span>
            <input
                type="email"
                name="email"
                value="{{ old('email', $userData->email ?? '') }}"
                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                required
            />
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Profesi</span>
            <select
                name="role"
                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                required
            >
                <option value="">Pilih Profesi</option>
                @foreach ($roles as $role)
                    <option value="{{ $role }}" @selected(old('role', $userData->role ?? '') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Password</span>
            <input
                type="password"
                name="password"
                class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200"
                {{ $editing ? '' : 'required' }}
                placeholder="Minimal 6 karakter"
            />
        </label>
    </div>

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
            <ul class="space-y-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-6 flex justify-end">
        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
            {{ $button }}
        </button>
    </div>
</form>
