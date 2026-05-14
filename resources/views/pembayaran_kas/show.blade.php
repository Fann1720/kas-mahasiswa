<!DOCTYPE html>
<html>
<head>
    <title>Detail Pembayaran Kas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 5px; max-width: 400px; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 3px; color: white; margin-top: 10px; display: inline-block; }
        .btn-secondary { background-color: #6c757d; }
        .badge { padding: 2px 8px; border-radius: 3px; font-size: 0.85em; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
    </style>
</head>
<body>
    <h1>Detail Pembayaran Kas</h1>
    <div class="card">
        <p><strong>ID:</strong> {{ $pembayaranKas->id }}</p>
        <p><strong>Mahasiswa:</strong> {{ $pembayaranKas->mahasiswa ? $pembayaranKas->mahasiswa->nama : 'N/A' }}</p>
        <p><strong>Bulan:</strong> {{ ($date = DateTime::createFromFormat('!m', $pembayaranKas->bulan)) ? $date->format('F') : $pembayaranKas->bulan }}</p>
        <p><strong>Tahun:</strong> {{ $pembayaranKas->tahun }}</p>
        <p><strong>Nominal:</strong> Rp {{ number_format($pembayaranKas->nominal, 0, ',', '.') }}</p>
        <p><strong>Tanggal Bayar:</strong> {{ ($pembayaranKas->tanggal_bayar && method_exists($pembayaranKas->tanggal_bayar, 'format')) ? $pembayaranKas->tanggal_bayar->format('d-m-Y') : '-' }}</p>
        <p><strong>Status:</strong>
            <span class="badge {{ $pembayaranKas->status == 'lunas' ? 'badge-success' : 'badge-warning' }}">
                {{ ucfirst($pembayaranKas->status) }}
            </span>
        </p>
        <p><strong>Dicatat Oleh:</strong> {{ $pembayaranKas->dicatat_oleh }}</p>
        <p><strong>Catatan:</strong> {{ $pembayaranKas->catatan }}</p>
        <p><strong>Dibuat Pada:</strong> {{ $pembayaranKas->created_at }}</p>
    </div>
    <div style="margin-top: 20px;">
        @if(auth()->guard('admin')->check())
            <a href="{{ route('pembayaran_kas.edit', $pembayaranKas) }}" class="btn btn-warning" style="background-color: #ffc107; color: black;">Edit</a>
            <form action="{{ route('pembayaran_kas.destroy', $pembayaranKas) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="background-color: #dc3545;" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
            </form>
        @endif
        <a href="{{ route('pembayaran_kas.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</body>
</html>