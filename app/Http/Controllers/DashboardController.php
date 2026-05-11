<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Barang;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUser = User::count();
        $totalBarang = Barang::count();
        $totalPeminjaman = Peminjaman::count();
        $barangDipinjam = Peminjaman::where('status', 'Dipinjam')->count();

        return view('dashboard.index', compact('totalUser', 'totalBarang', 'totalPeminjaman', 'barangDipinjam'));
    }
}
