@csrf
@php
    $input = 'w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/30 dark:border-zinc-600 dark:bg-zinc-900';
    $fields = [
        ['nama', 'Nama lengkap', 'sm:col-span-2'],
        ['asal', 'Asal / instansi', ''],
        ['hp', 'Nomor HP', ''],
        ['tujuan', 'Keperluan', 'sm:col-span-2'],
        ['temu', 'Bertemu dengan', 'sm:col-span-2'],
    ];
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    @foreach ($fields as [$f, $label, $span])
        <div class="{{ $span }}">
            <label for="{{ $f }}" class="mb-1.5 block text-sm font-medium">{{ $label }}</label>
            <input id="{{ $f }}" name="{{ $f }}" value="{{ old($f, isset($tamu) ? $tamu->$f : '') }}" class="{{ $input }}">
            @error($f)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    @endforeach
</div>

<div class="mt-6 flex justify-end gap-2">
    <a href="{{ route('tamu.index') }}" class="rounded-xl border border-zinc-300 px-4 py-2.5 text-sm transition hover:bg-zinc-100 dark:border-zinc-600 dark:hover:bg-zinc-800">Batal</a>
    <button class="rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-teal-800">Simpan</button>
</div>