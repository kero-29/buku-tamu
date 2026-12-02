<x-layouts::app title="Ubah data tamu">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('tamu.index') }}" class="text-sm text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">← Kembali ke daftar</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight">Ubah data tamu</h1>
        <p class="text-sm text-zinc-500">Perbarui data {{ $tamu->nama }}. Jam masuk dan keluar tidak berubah.</p>

        <form method="POST" action="{{ route('tamu.update', $tamu) }}"
              class="mt-6 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            @method('PUT')
            @include('tamu._form', ['tamu' => $tamu])
        </form>
    </div>
</x-layouts::app>