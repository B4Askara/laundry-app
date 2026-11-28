<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Layanan;
use App\Models\Pengaturan;

class LayananController extends Controller
{
    private function laundryId(): int
    {
        $laundryId = Auth::user()->laundry_id;

        abort_if(!$laundryId, 403, 'Akun belum terhubung ke laundry.');

        return (int) $laundryId;
    }

    public function index()
    {
        $laundryId = $this->laundryId();

        $layanans = Layanan::where('laundry_id', $laundryId)
            ->orderBy('nama_layanan')
            ->get();

        $user = Auth::user();

        $pengaturan = Pengaturan::firstOrCreate(
            ['laundry_id' => $laundryId],
            [
                'nama_laundry' => $user->laundry?->nama_laundry
                    ?? 'Laundry Saya',
                'ongkir' => 5000,
            ]
        );

        return view('layanan.index', compact(
            'layanans',
            'pengaturan'
        ));
    }

    public function updateOngkir(Request $request)
    {
        $request->validate([
            'ongkir' => ['required', 'numeric', 'min:0', 'max:99999999'],
        ]);

        $pengaturan = Pengaturan::where(
            'laundry_id',
            $this->laundryId()
        )->firstOrFail();

        $pengaturan->update([
            'ongkir' => $request->ongkir,
        ]);

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Biaya pengantaran berhasil diperbarui.');
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'kategori' => 'required|in:kiloan,satuan,express',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required|in:KG,item',
        ]);

        Layanan::create([
            'laundry_id' => $this->laundryId(),
            'nama_layanan' => $request->nama_layanan,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
        ]);

        return redirect()->route('layanan.index')
            ->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $layanan = Layanan::where('laundry_id', $this->laundryId())
            ->where('id_layanan', $id)
            ->firstOrFail();

        return view('layanan.show', compact('layanan'));
    }

    public function edit(string $id)
    {
        $layanan = Layanan::where('laundry_id', $this->laundryId())
            ->where('id_layanan', $id)
            ->firstOrFail();

        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'kategori' => 'required|in:kiloan,satuan,express',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required|in:KG,item',
        ]);

        $layanan = Layanan::where('laundry_id', $this->laundryId())
            ->where('id_layanan', $id)
            ->firstOrFail();

        $layanan->update([
            'nama_layanan' => $request->nama_layanan,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
        ]);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $layanan = Layanan::where('laundry_id', $this->laundryId())
            ->where('id_layanan', $id)
            ->firstOrFail();

        $layanan->delete();

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
