<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    public function index(Request $request)
    {
        $tamus = Tamu::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%$s%")
                ->orWhere('asal', 'like', "%$s%")
                ->orWhere('tujuan', 'like', "%$s%")))
            ->when($request->status === 'in', fn ($q) => $q->whereNull('keluar'))
            ->when($request->status === 'out', fn ($q) => $q->whereNotNull('keluar'))
            ->latest('masuk')->paginate(10)->withQueryString();

        $stat = [
            'di_tempat' => Tamu::whereNull('keluar')->count(),
            'hari_ini'  => Tamu::whereDate('masuk', today())->count(),
            'pulang'    => Tamu::whereNotNull('keluar')->count(),
            'total'     => Tamu::count(),
        ];

        return view('tamu.index', compact('tamus', 'stat'));
    }

    public function create() { return view('tamu.create'); }

    public function store(Request $request)
    {
        Tamu::create($this->data($request));
        return redirect()->route('tamu.index')->with('ok', 'Tamu berhasil check-in');
    }

    public function edit(Tamu $tamu) { return view('tamu.edit', compact('tamu')); }

    public function update(Request $request, Tamu $tamu)
    {
        $tamu->update($this->data($request));
        return redirect()->route('tamu.index')->with('ok', 'Data tamu disimpan');
    }

    public function destroy(Tamu $tamu)
    {
        $tamu->delete();
        return back()->with('ok', 'Data tamu dihapus');
    }

    public function checkout(Tamu $tamu)
    {
        $tamu->update(['keluar' => now()]);
        return back()->with('ok', $tamu->nama.' sudah check-out');
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'nama'   => 'required|string|max:100',
            'asal'   => 'nullable|string|max:100',
            'hp'     => 'nullable|string|max:30',
            'tujuan' => 'nullable|string|max:150',
            'temu'   => 'nullable|string|max:100',
        ]);
    }
}