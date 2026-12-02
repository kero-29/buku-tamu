@php
    $cards = [
        ['di_tempat', 'Sedang di tempat', 'clock', 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300'],
        ['hari_ini', 'Check-in hari ini', 'plus', 'bg-teal-100 text-teal-700 dark:bg-teal-500/15 dark:text-teal-300'],
        ['pulang', 'Sudah check-out', 'check', 'bg-zinc-200 text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200'],
        ['total', 'Total tamu', 'users', 'bg-sky-100 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300'],
    ];
    $tabs = ['' => 'Semua', 'in' => 'Di tempat', 'out' => 'Sudah pulang'];
@endphp

<x-layouts::app title="Buku Tamu">
    <div class="mx-auto w-full max-w-5xl space-y-6">

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Buku Tamu</h1>
                <p class="text-sm text-zinc-500">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
            <a href="{{ route('tamu.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-teal-800">
                <flux:icon name="plus" class="size-4" /> Check-in tamu
            </a>
        </div>

        @if (session('ok'))
            <div class="flex items-center gap-2 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800 dark:border-teal-500/30 dark:bg-teal-500/10 dark:text-teal-200">
                <flux:icon name="check" class="size-4" /> {{ session('ok') }}
            </div>
        @endif

        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ($cards as [$key, $label, $icon, $tone])
                <div class="flex items-center gap-3 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-xl {{ $tone }}">
                        <flux:icon :name="$icon" class="size-5" />
                    </div>
                    <div>
                        <div class="text-2xl font-semibold leading-none">{{ $stat[$key] }}</div>
                        <div class="mt-1 text-xs text-zinc-500">{{ $label }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" class="min-w-56 flex-1">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <input name="q" value="{{ request('q') }}" placeholder="Cari nama, instansi, atau keperluan"
                    class="w-full rounded-xl border border-zinc-300 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/30 dark:border-zinc-600 dark:bg-zinc-900">
            </form>
            <div class="flex rounded-xl bg-zinc-100 p-1 text-sm dark:bg-zinc-800">
                @foreach ($tabs as $val => $label)
                    <a href="{{ request()->fullUrlWithQuery(['status' => $val ?: null, 'page' => null]) }}"
                       class="rounded-lg px-3.5 py-1.5 transition {{ (request('status') ?? '') === $val ? 'bg-white font-medium shadow-sm dark:bg-zinc-700' : 'text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="space-y-3">
            @forelse ($tamus as $t)
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3 rounded-2xl border border-zinc-200 bg-white p-4 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-teal-100 font-semibold text-teal-800 dark:bg-teal-500/15 dark:text-teal-200">
                        {{ strtoupper(mb_substr($t->nama, 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1 basis-52">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-medium">{{ $t->nama }}</span>
                            @if ($t->keluar)
                                <span class="rounded-full bg-zinc-200 px-2.5 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-700 dark:text-zinc-200">Sudah pulang</span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800 dark:bg-amber-500/15 dark:text-amber-300">
                                    <span class="size-1.5 animate-pulse rounded-full bg-amber-500"></span> Di tempat
                                </span>
                            @endif
                        </div>
                        <div class="text-sm text-zinc-500">{{ $t->asal ?: 'Tanpa instansi' }} · {{ $t->tujuan ?: 'Tanpa keperluan' }}</div>
                        <div class="text-sm text-zinc-500">Bertemu {{ $t->temu ?: '–' }} · {{ $t->hp ?: 'tanpa HP' }}</div>
                    </div>

                    <div class="text-sm">
                        <div>Masuk <span class="font-medium">{{ $t->masuk->format('H:i') }}</span>
                            <span class="text-zinc-500">{{ $t->masuk->format('d/m') }}</span></div>
                        <div class="text-zinc-500">
                            @if ($t->keluar)
                                Keluar {{ $t->keluar->format('H:i') }} · {{ $t->masuk->diffForHumans($t->keluar, true) }}
                            @else
                                Sudah {{ $t->masuk->diffForHumans(null, true) }}
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        @unless ($t->keluar)
                            <form method="POST" action="{{ route('tamu.checkout', $t) }}">
                                @csrf @method('PATCH')
                                <button class="rounded-lg bg-teal-700 px-3.5 py-2 text-sm font-medium text-white transition hover:bg-teal-800">Check-out</button>
                            </form>
                        @endunless
                        <a href="{{ route('tamu.edit', $t) }}" aria-label="Ubah {{ $t->nama }}"
                           class="rounded-lg border border-zinc-300 p-2 text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-600 dark:text-zinc-300 dark:hover:bg-zinc-800">
                            <flux:icon name="pencil" class="size-4" />
                        </a>
                        <form method="POST" action="{{ route('tamu.destroy', $t) }}"
                              onsubmit="return confirm('Hapus data {{ $t->nama }}?')">
                            @csrf @method('DELETE')
                            <button aria-label="Hapus {{ $t->nama }}"
                                    class="rounded-lg border border-red-200 p-2 text-red-600 transition hover:bg-red-50 dark:border-red-500/30 dark:hover:bg-red-500/10">
                                <flux:icon name="trash" class="size-4" />
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-zinc-300 p-10 text-center dark:border-zinc-700">
                    <div class="font-medium">Belum ada tamu yang cocok</div>
                    <p class="mt-1 text-sm text-zinc-500">Tekan “Check-in tamu” untuk mencatat kunjungan baru.</p>
                </div>
            @endforelse
        </div>

        {{ $tamus->links() }}
    </div>
</x-layouts::app>