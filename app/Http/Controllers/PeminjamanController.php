<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Barang;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('user', function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                })->orWhereHas('barang', function($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%");
                });
            })->paginate(10);

        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        $users = User::all();
        $barangs = Barang::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('users', 'barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_barang' => 'required|exists:barang,id_barang',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $barang = Barang::findOrFail($request->id_barang);
        if ($barang->stok < 1) {
            return back()->with('error', 'Stok barang habis!');
        }

        Peminjaman::create([
            'id_user' => $request->id_user,
            'id_barang' => $request->id_barang,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam',
        ]);

        $barang->decrement('stok');

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $users = User::all();
        $barangs = Barang::all();
        return view('peminjaman.edit', compact('peminjaman', 'users', 'barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_barang' => 'required|exists:barang,id_barang',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required|in:Dipinjam,Dikembalikan',
        ]);

        if ($peminjaman->status == 'Dipinjam' && $request->status == 'Dikembalikan') {
            $barang = Barang::findOrFail($peminjaman->id_barang);
            $barang->increment('stok');
        } elseif ($peminjaman->status == 'Dikembalikan' && $request->status == 'Dipinjam') {
            $barang = Barang::findOrFail($peminjaman->id_barang);
            if ($barang->stok < 1) {
                return back()->with('error', 'Stok barang habis!');
            }
            $barang->decrement('stok');
        }

        $peminjaman->update($request->all());

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status == 'Dipinjam') {
            $barang = Barang::findOrFail($peminjaman->id_barang);
            $barang->increment('stok');
        }
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus.');
    }
}
