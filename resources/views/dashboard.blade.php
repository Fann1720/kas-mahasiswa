@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-6">
        <p class="text-gray-400">Periode aktif: Januari – Desember {{ request()->query('tahun', date('Y')) }}</p>
    </div>

    <!-- Navigation -->
    <div class="bg-gray-800 p-4 rounded-xl mb-6 flex flex-wrap gap-2">
        <a href="{{ route('dashboard') }}" class="bg-gray-700 px-4 py-2 rounded-lg text-green-400 border border-green-400">📊 Dashboard</a>
        <a href='/mahasiswa' class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">👥 Data Anggota</a>
        <a href='/pembayaran_kas' class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📸 Status Kas</a>
        <a href="#" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">⏱ Riwayat</a>
    </div>

    @php
        $monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $selectedMonth = intval(request()->query('bulan', date('n')));
        $selectedYear = intval(request()->query('tahun', date('Y')));
        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = date('n');
        }
        $totalMahasiswa = \App\Models\Mahasiswa::count();
        $sudahBayar = \App\Models\PembayaranKas::where('bulan', $selectedMonth)
            ->where('tahun', $selectedYear)
            ->where('status', 'lunas')
            ->distinct('mahasiswa_id')
            ->count('mahasiswa_id');
        $belumBayar = $totalMahasiswa - $sudahBayar;
        $totalKas = \App\Models\PembayaranKas::where('tahun', $selectedYear)
            ->sum('nominal');
        $persentase = $totalMahasiswa > 0 ? round(($sudahBayar / $totalMahasiswa) * 100) : 0;
    @endphp

    <div class="bg-gray-800 p-6 rounded-xl mb-6">
        <h2 class="text-xl font-bold mb-4">Lihat progres per bulan</h2>
        <form action="{{ route('dashboard') }}" method="GET" class="grid gap-4 md:grid-cols-3 items-end">
            <div class="space-y-2">
                <label class="block text-gray-300">Bulan</label>
                <input id="monthRange" name="bulan" type="range" min="1" max="12" value="{{ $selectedMonth }}" class="w-full accent-green-400">
                <div class="flex justify-between text-sm text-gray-300">
                    <span id="monthLabel">{{ $monthNames[$selectedMonth - 1] }}</span>
                    <span>{{ $selectedMonth }}</span>
                </div>
            </div>
            <div class="space-y-2">
                <label class="block text-gray-300">Tahun</label>
                <select name="tahun" class="w-full p-3 rounded-lg bg-gray-700 border border-gray-600 text-white">
                    @for($year = date('Y') - 2; $year <= date('Y') + 1; $year++)
                        <option value="{{ $year }}" {{ $year === $selectedYear ? 'selected' : '' }}>{{ $year }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex items-center">
                <button type="submit" class="bg-green-500 hover:bg-green-600 px-6 py-3 rounded-lg font-bold w-full">Tampilkan</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-gray-800 p-6 rounded-xl">
            <p class="text-gray-400 mb-2">Total Anggota</p>
            <p class="text-4xl font-bold">{{ $totalMahasiswa }}</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-xl">
            <p class="text-gray-400 mb-2">Sudah Bayar ({{ $monthNames[$selectedMonth - 1] }} {{ $selectedYear }})</p>
            <p class="text-4xl font-bold text-green-400">{{ $sudahBayar }}</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-xl">
            <p class="text-gray-400 mb-2">Belum Bayar</p>
            <p class="text-4xl font-bold text-red-400">{{ $belumBayar }}</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-xl">
            <p class="text-gray-400 mb-2">Total Kas Terkumpul ({{ $selectedYear }})</p>
            <p class="text-4xl font-bold">Rp {{ number_format($totalKas, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-gray-800 p-6 rounded-xl mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Progres Pembayaran — {{ $monthNames[$selectedMonth - 1] }} {{ $selectedYear }}</h2>
            <span class="text-xl font-bold">{{ $persentase }}%</span>
        </div>
        <div class="bg-gray-700 rounded-full h-3 overflow-hidden">
            <div class="bg-green-400 h-full rounded-full" style="width: {{ $persentase }}%"></div>
        </div>
        <p class="text-gray-400 mt-2">{{ $sudahBayar }} dari {{ $totalMahasiswa }} mahasiswa sudah bayar bulan ini</p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const monthRange = document.getElementById('monthRange');
            const monthLabel = document.getElementById('monthLabel');
            const monthNames = {{ json_encode($monthNames) }};

            monthRange.addEventListener('input', function () {
                monthLabel.textContent = monthNames[this.value - 1];
            });
            monthRange.addEventListener('change', function () {
                this.form.submit();
            });
        });
    </script>

    <!-- Belum Bayar Section -->
    @php
        $sudahBayarIds = \App\Models\PembayaranKas::where('bulan', $selectedMonth)
            ->where('tahun', $selectedYear)
            ->where('status', 'lunas')
            ->distinct('mahasiswa_id')
            ->pluck('mahasiswa_id')
            ->toArray();
        $belumBayarList = \App\Models\Mahasiswa::whereNotIn('id', $sudahBayarIds)->get();
    @endphp
    <div class="bg-gray-800 p-6 rounded-xl">
        <h2 class="text-xl font-bold mb-4 flex items-center gap-2">
            <span class="text-red-400">⚠️</span> Belum bayar {{ $monthNames[$selectedMonth - 1] }} {{ $selectedYear }}
        </h2>
        <div>
            @foreach($belumBayarList as $mhs)
                <span class="bg-red-900 text-red-300 px-4 py-2 rounded-full mr-2 mb-2 inline-block">{{ $mhs->nama }}</span>
            @endforeach
        </div>
    </div>
@endsection