@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<div class="bg-white rounded-2xl shadow-[0_0_20px_rgba(0,0,0,0.03)] border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
        <form action="{{ route('peminjaman.index') }}" method="GET" class="w-full md:w-1/3 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama user atau barang..." 
                class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all outline-none">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
        </form>
        <a href="{{ route('peminjaman.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition-colors shadow-md shadow-blue-200 flex items-center gap-2 whitespace-nowrap">
            <i class="fas fa-plus"></i> Tambah Peminjaman
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/50 text-gray-500 font-medium border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Peminjam</th>
                    <th class="px-6 py-4">Barang</th>
                    <th class="px-6 py-4">Tanggal Pinjam</th>
                    <th class="px-6 py-4">Tanggal Kembali</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($peminjamans as $index => $peminjaman)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">{{ $peminjamans->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $peminjaman->user->nama ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-800">{{ $peminjaman->barang->nama_barang ?? '-' }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</td>
                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        @if($peminjaman->status == 'Dipinjam')
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-medium w-max inline-block">Dipinjam</span>
                        @else
                            <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-medium w-max inline-block">Dikembalikan</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center space-x-2 whitespace-nowrap">
                        <a href="{{ route('peminjaman.edit', $peminjaman->id_peminjaman) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white transition-colors" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('peminjaman.destroy', $peminjaman->id_peminjaman) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition-colors" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">Tidak ada data peminjaman.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $peminjamans->links() }}
    </div>
</div>
@endsection
