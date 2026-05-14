@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
    <!-- Navigation (sama seperti dashboard) -->
    <div class="bg-gray-800 p-4 rounded-xl mb-6 flex flex-wrap gap-2">
        <a href="{{ route('dashboard') }}" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📊 Dashboard</a>
        <a href='/mahasiswa' class="bg-gray-700 px-4 py-2 rounded-lg text-green-400 border border-green-400">👥 Data Anggota</a>
        <a href='/pembayaran_kas' class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">📸 Status Kas</a>
        <a href="#" class="bg-gray-700 px-4 py-2 rounded-lg hover:bg-gray-600">⏱ Riwayat</a>
    </div>

    <h1 class="text-3xl font-bold mb-6">Daftar Mahasiswa</h1>

    @if(session('success'))
        <div class="bg-green-900 text-green-300 p-4 rounded-xl mb-6 border border-green-700">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(auth()->guard('admin')->check())
        <a href="{{ route('mahasiswa.create') }}" class="bg-green-500 hover:bg-green-600 px-6 py-3 rounded-lg font-bold inline-block mb-6">➕ Tambah Mahasiswa</a>
    @endif

    <!-- Filter Semester -->
    <div class="bg-gray-800 p-6 rounded-xl mb-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-300 flex items-center gap-2">
            <span>🎓</span> Filter Semester
        </h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('mahasiswa.index') }}" class="{{ !$semester ? 'bg-green-500 text-white border-green-500' : 'bg-gray-700 text-gray-300 border-gray-600 hover:bg-gray-600' }} px-4 py-2 rounded-lg font-medium border transition-all">
                Semua
            </a>
            @for($i = 1; $i <= 7; $i++)
                <a href="{{ route('mahasiswa.index', ['semester' => $i]) }}" class="{{ $semester == $i ? 'bg-green-500 text-white border-green-500' : 'bg-gray-700 text-gray-300 border-gray-600 hover:bg-gray-600' }} px-4 py-2 rounded-lg font-medium border transition-all">
                    Semester {{ $i }}
                </a>
            @endfor
        </div>

        @if($semester == 4)
            <div class="mt-4">
                <p class="text-sm text-gray-400 mb-3">Semester 4 dibagi menjadi beberapa kelas. Silakan pilih kelas untuk menampilkan data yang sesuai.</p>
                <div class="flex flex-wrap gap-3">
                    @foreach($kelasOptions as $kelas)
                        <a href="{{ route('mahasiswa.index', ['semester' => 4, 'kelas' => $kelas->id]) }}" class="{{ $kelasId == $kelas->id ? 'bg-green-500 text-white border-green-500' : 'bg-gray-700 text-gray-300 border-gray-600 hover:bg-gray-600' }} px-4 py-2 rounded-lg font-medium border transition-all">
                            {{ $kelas->nama_kelas }}
                        </a>
                    @endforeach
                </div>
                @php
                    $selectedKelas = $kelasOptions->firstWhere('id', $kelasId);
                @endphp
                @if($selectedKelas)
                    <p class="text-sm text-green-300 mt-3">Menampilkan kelas: {{ $selectedKelas->nama_kelas }}</p>
                @endif
            </div>
        @endif
    </div>

    <div class="bg-gray-800 p-6 rounded-xl overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-gray-700">
                    <th class="text-left py-3 px-4 text-gray-300">NIM</th>
                    <th class="text-left py-3 px-4 text-gray-300">Nama</th>
                    <th class="text-left py-3 px-4 text-gray-300">Semester</th>
                    <th class="text-left py-3 px-4 text-gray-300">Kelas</th>
                    <th class="text-left py-3 px-4 text-gray-300">No. HP</th>
                    <th class="text-left py-3 px-4 text-gray-300">Aktif</th>
                    <th class="text-left py-3 px-4 text-gray-300">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswas as $mahasiswa)
                <tr class="border-b border-gray-700 hover:bg-gray-700">
                    <td class="py-3 px-4">{{ $mahasiswa->nim }}</td>
                    <td class="py-3 px-4">{{ $mahasiswa->nama }}</td>
                    <td class="py-3 px-4">{{ $mahasiswa->semester ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $mahasiswa->kelas->nama_kelas ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $mahasiswa->no_hp }}</td>
                    <td class="py-3 px-4">
                        <span class="{{ $mahasiswa->aktif ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300' }} px-3 py-1 rounded-full text-sm">
                            {{ $mahasiswa->aktif ? 'Aktif' : 'Tidak Aktif' }}
                        </span>
                    </td>
                    <td class="py-3 px-4">
                        <a href="{{ route('mahasiswa.show', $mahasiswa->id) }}" class="bg-blue-700 hover:bg-blue-600 px-3 py-1 rounded-lg text-sm inline-block mr-2">Lihat</a>
                        @if(auth()->guard('admin')->check())
                            <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="bg-yellow-700 hover:bg-yellow-600 px-3 py-1 rounded-lg text-sm inline-block mr-2">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mahasiswa->id) }}" method="POST" style="display:inline;">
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