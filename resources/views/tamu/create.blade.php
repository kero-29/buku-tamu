<x-layouts::app title="Check-in tamu">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('tamu.index') }}" class="text-sm text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">← Kembali ke daftar</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight">Check-in tamu</h1>
        <p class="text-sm text-zinc-500">Jam masuk tercatat otomatis saat disimpan.</p>

        <form method="POST" action="{{ route('tamu.store') }}"
              class="mt-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            @include('tamu._form')
        </form>
    </div>
</x-layouts::app> 