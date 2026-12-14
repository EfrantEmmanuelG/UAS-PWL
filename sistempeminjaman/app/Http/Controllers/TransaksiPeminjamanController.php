<?php

namespace App\Http\Controllers;

use App\Models\peralatan;
use App\Models\transaksi_peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiPeminjamanController extends Controller
{
    private function admin(): bool
    {
        return auth()->user()->peran === 'admin';
    }

    public function index()
    {
        $query = transaksi_peminjaman::with(['user', 'peralatan'])->latest();
        if (!$this->admin()) $query->where('user_id', auth()->id());
        return view('transaksi.index', ['transaksi' => $query->paginate(10)]);
    }

    public function create()
    {
        return view('transaksi.form', ['peralatan' => peralatan::where('kondisi', 'baik')->where('stok', '>', 0)->orderBy('nama_alat')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['peralatan_id' => 'required|exists:peralatans,id', 'jumlah' => 'required|integer|min:1', 'tanggal_peminjaman' => 'required|date']);
        DB::transaction(function () use ($data) {
            $alat = peralatan::whereKey($data['peralatan_id'])->lockForUpdate()->firstOrFail();
            $terpakai = $alat->transaksi()->where('status', 'dipinjam')->sum('jumlah');
            if ($alat->kondisi !== 'baik' || $alat->stok - $terpakai < $data['jumlah']) {
                throw ValidationException::withMessages(['jumlah' => 'Stok tersedia tidak mencukupi.']);
            }
            transaksi_peminjaman::create($data + ['user_id' => auth()->id(), 'status' => 'dipinjam']);
        });
        return redirect()->route('transaksi.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function kembali(transaksi_peminjaman $transaksi)
    {
        abort_unless($this->admin() || $transaksi->user_id === auth()->id(), 403);
        DB::transaction(function () use ($transaksi) {
            $item = transaksi_peminjaman::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();
            if ($item->status !== 'dipinjam') throw ValidationException::withMessages(['status' => 'Transaksi ini sudah dikembalikan.']);
            $item->update(['status' => 'dikembalikan', 'tanggal_kembali' => now()->toDateString()]);
        });
        return back()->with('success', 'Pengembalian berhasil dicatat.');
    }

    public function destroy(transaksi_peminjaman $transaksi)
    {
        abort_unless($this->admin(), 403);
        DB::transaction(function () use ($transaksi) {
            $item = transaksi_peminjaman::whereKey($transaksi->id)->lockForUpdate()->firstOrFail();
            if ($item->status === 'dipinjam') throw ValidationException::withMessages(['transaksi' => 'Catat pengembalian sebelum menghapus transaksi.']);
            $item->delete();
        });
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }
}
