<?php

namespace App\Http\Controllers;

use App\Models\peralatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeralatanController extends Controller
{
    private function admin(): void
    {
        abort_unless(auth()->user()->peran === 'admin', 403);
    }

    public function index()
    {
        $this->admin();
        return view('peralatan.index', ['peralatan' => peralatan::orderBy('nama_alat')->paginate(10)]);
    }

    public function create()
    {
        $this->admin();
        return view('peralatan.form', ['alat' => new peralatan()]);
    }

    public function store(Request $request)
    {
        $this->admin();
        peralatan::create($request->validate([
            'kode_alat' => 'required|string|max:255|unique:peralatans,kode_alat',
            'nama_alat' => 'required|string|max:255', 'kategori' => 'required|string|max:255',
            'stok' => 'required|integer|min:0', 'kondisi' => 'required|in:baik,rusak_ringan',
        ]));
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(peralatan $peralatan)
    {
        $this->admin();
        return view('peralatan.form', ['alat' => $peralatan]);
    }

    public function update(Request $request, peralatan $peralatan)
    {
        $this->admin();
        $data = $request->validate([
            'kode_alat' => 'required|string|max:255|unique:peralatans,kode_alat,'.$peralatan->id,
            'nama_alat' => 'required|string|max:255', 'kategori' => 'required|string|max:255',
            'stok' => 'required|integer|min:0', 'kondisi' => 'required|in:baik,rusak_ringan',
        ]);
        DB::transaction(function () use ($peralatan, $data) {
            $alat = peralatan::whereKey($peralatan->id)->lockForUpdate()->firstOrFail();
            $dipinjam = $alat->transaksi()->where('status', 'dipinjam')->sum('jumlah');
            if ($data['stok'] < $dipinjam) {
                throw \Illuminate\Validation\ValidationException::withMessages(['stok' => 'Stok tidak boleh lebih kecil dari jumlah alat yang sedang dipinjam ('.$dipinjam.').']);
            }
            $alat->update($data);
        });
        return redirect()->route('peralatan.index')->with('success', 'Data peralatan berhasil diperbarui.');
    }

    public function destroy(peralatan $peralatan)
    {
        $this->admin();
        if ($peralatan->transaksi()->exists()) {
            return back()->withErrors(['peralatan' => 'Peralatan memiliki riwayat transaksi dan tidak dapat dihapus.']);
        }
        $peralatan->delete();
        return redirect()->route('peralatan.index')->with('success', 'Peralatan berhasil dihapus.');
    }
}
