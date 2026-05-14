@extends('layouts.app')

@section('title', 'Daftar Pembayaran Kas')

@section('content')
    <!-- Navigation (sama seperti dashboard) -->
    <div class="bg-gray-800 p-4 rounded-xl mb-6 flex flex-wrap gap-2">
        <a href="{{ route('dashboard') }}" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📊 Dashboard</a>
        <a href='/mahasiswa' class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">👥 Data Anggota</a>
        <a href='/pembayaran_kas' class="bg-gray-700 px-4 py-2 rounded-lg text-green-400 border border-green-400">📸 Status Kas</a>
        <a href="#" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">⏱ Riwayat</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Daftar Pembayaran Kas</h1>

    @if(session('success'))
        <div class="bg-green-900 text-green-300 p-4 rounded-xl mb-6 border border-green-700">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(auth()->guard('admin')->check())
        <a href="{{ route('pembayaran_kas.create') }}" class="bg-green-500 hover:bg-green-600 px-6 py-3 rounded-lg font-bold inline-block mb-6">➕ Tambah Pembayaran Kas</a>
    @endif

    <!-- Filter Bulan & Tahun -->
    @php
        $bulan = $bulan ?? request()->query('bulan');
        $tahun = $tahun ?? request()->query('tahun', date('Y'));
        $semester = $semester ?? request()->query('semester');
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endphp
    <div class="bg-gray-800 p-6 rounded-xl mb-6 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div class="space-y-2 w-full md:w-1/3">
                <label class="block text-gray-300 font-medium">Tahun</label>
                <form id="tahunForm" action="{{ route('pembayaran_kas.index') }}" method="GET">
                    @if($bulan)
                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                    @endif
                    @if($semester)
                        <input type="hidden" name="semester" value="{{ $semester }}">
                    @endif
                    <select name="tahun" onchange="document.getElementById('tahunForm').submit()" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        @for($year = date('Y') - 2; $year <= date('Y') + 1; $year++)
                            <option value="{{ $year }}" {{ $year == $tahun ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </form>
            </div>
            <div class="space-y-2 w-full md:w-2/3">
                <label class="block text-gray-300 font-medium">Semester</label>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('pembayaran_kas.index', array_filter(['tahun' => $tahun, 'bulan' => $bulan, 'semester' => null])) }}" class="{{ !$semester ? 'bg-green-500 text-white border-green-500' : 'bg-gray-700 text-gray-300 border-gray-600 hover:bg-gray-600' }} px-4 py-2 rounded-lg font-medium border transition-all">Semua</a>
                    @for($s = 1; $s <= 7; $s++)
                        <a href="{{ route('pembayaran_kas.index', array_filter(['tahun' => $tahun, 'bulan' => $bulan, 'semester' => $s])) }}" class="{{ $semester == $s ? 'bg-green-500 text-white border-green-500' : 'bg-gray-700 text-gray-300 border-gray-600 hover:bg-gray-600' }} px-4 py-2 rounded-lg font-medium border transition-all">{{ $s }}</a>
                    @endfor
                </div>
            </div>
        </div>

        <div class="space-y-3">
            <label class="block text-gray-300 font-medium">Bulan</label>
            <div class="flex flex-wrap gap-3 items-center">
                <a href="{{ route('pembayaran_kas.index', array_filter(['tahun' => $tahun, 'semester' => $semester])) }}" class="{{ !$bulan ? 'bg-green-500 text-white border-green-500' : 'bg-gray-700 text-gray-300 border-gray-600 hover:bg-gray-600' }} px-4 py-2 rounded-lg font-medium border transition-all">Semua Bulan</a>
                <div class="flex flex-wrap gap-3">
                    @for($i = 1; $i <= 12; $i++)
                        <a href="{{ route('pembayaran_kas.index', array_filter(['bulan' => $i, 'tahun' => $tahun, 'semester' => $semester])) }}" class="{{ $bulan == $i ? 'bg-green-500 text-white border-green-500' : 'bg-gray-700 text-gray-300 border-gray-600 hover:bg-gray-600' }} px-4 py-2 rounded-lg font-medium border transition-all">{{ $monthNames[$i - 1] }}</a>
                    @endfor
                </div>
            </div>
        </div>

        @if($semester)
            <p class="text-sm text-green-300">Menampilkan pembayaran untuk Semester {{ $semester }}.</p>
        @endif
    </div>

    <div class="bg-gray-800 p-6 rounded-xl overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-700">
                    <th class="text-left py-3 px-4 text-gray-300">Mahasiswa</th>
                    <th class="text-left py-3 px-4 text-gray-300">Bulan</th>
                    <th class="text-left py-3 px-4 text-gray-300">Tahun</th>
                    <th class="text-left py-3 px-4 text-gray-300">Nominal</th>
                    <th class="text-left py-3 px-4 text-gray-300">Tanggal Bayar</th>
                    <th class="text-left py-3 px-4 text-gray-300">Status</th>
                    <th class="text-left py-3 px-4 text-gray-300">Dicatat Oleh</th>
                    <th class="text-left py-3 px-4 text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembayaranKas as $pembayaran)
                <tr class="border-b border-gray-700 hover:bg-gray-700">
                    <td class="py-3 px-4">{{ $pembayaran->mahasiswa ? $pembayaran->mahasiswa->nama : 'N/A' }}</td>
                    <td class="py-3 px-4">{{ $monthNames[$pembayaran->bulan - 1] }}</td>
                    <td class="py-3 px-4">{{ $pembayaran->tahun }}</td>
                    <td class="py-3 px-4">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">{{ ($pembayaran->tanggal_bayar && method_exists($pembayaran->tanggal_bayar, 'format')) ? $pembayaran->tanggal_bayar->format('d-m-Y') : '-' }}</td>
                    <td class="py-3 px-4">
                        <span class="{{ $pembayaran->status == 'lunas' ? 'bg-green-900 text-green-300' : 'bg-yellow-900 text-yellow-300' }} px-3 py-1 rounded-full text-sm">
                            {{ ucfirst($pembayaran->status) }}
                        </span>
                    </td>
                    <td class="py-3 px-4">{{ $pembayaran->dicatat_oleh }}</td>
                    <td class="py-3 px-4">
                        <a href="{{ route('pembayaran_kas.show', $pembayaran) }}" class="bg-blue-700 hover:bg-blue-600 px-3 py-1 rounded-lg text-sm inline-block mr-2">Lihat</a>
                        @if(auth()->guard('admin')->check())
                            <a href="{{ route('pembayaran_kas.edit', $pembayaran) }}" class="bg-yellow-700 hover:bg-yellow-600 px-3 py-1 rounded-lg text-sm inline-block mr-2">Edit</a>
                            <form action="{{ route('pembayaran_kas.destroy', $pembayaran) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-700 hover:bg-red-600 px-3 py-1 rounded-lg text-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection