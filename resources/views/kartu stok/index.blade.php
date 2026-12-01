@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kartu Stok Barang (Mutasi Masuk, Keluar & Adjustment)</h4>
    <a href="{{ route('master.index') }}" class="btn btn-outline-dark btn-sm">&larr; Kembali ke Master Data</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold">Filter Riwayat Mutasi Stok</div>
    <div class="card-body">
        <form method="GET" action="{{ route('kartustok.index') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-bold">Filter Nama Barang</label>
                <select name="id_barang" class="form-select">
                    <option value="0" {{ ($filterBarang ?? 0) == 0 ? 'selected' : '' }}>-- Semua Barang --</option>
                    @foreach($daftarBarang as $b)
                        <option value="{{ $b->id_barang }}" {{ ($filterBarang ?? 0) == $b->id_barang ? 'selected' : '' }}>
                            {{ $b->nama_barang }} (Stok Saat Ini: {{ $b->stok_barang }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Filter Jenis Mutasi</label>
                <select name="jenis_transaksi" class="form-select">
                    <option value="all" {{ ($filterJenis ?? 'all') == 'all' ? 'selected' : '' }}>Semua Jenis (M, K, A)</option>
                    <option value="M" {{ ($filterJenis ?? '') == 'M' ? 'selected' : '' }}>M - Barang Masuk (Penerimaan)</option>
                    <option value="K" {{ ($filterJenis ?? '') == 'K' ? 'selected' : '' }}>K - Barang Keluar (Penjualan)</option>
                    <option value="A" {{ ($filterJenis ?? '') == 'A' ? 'selected' : '' }}>A - Adjustment / Saldo Awal</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                <a href="{{ route('kartustok.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white fw-bold">Riwayat Mutasi Kartu Stok</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID Mutasi</th>
                    <th>Tanggal & Waktu</th>
                    <th>Nama Barang</th>
                    <th>Kode</th>
                    <th>Keterangan Mutasi</th>
                    <th>ID Referensi</th>
                    <th class="text-end text-success">Jumlah Masuk</th>
                    <th class="text-end text-danger">Jumlah Keluar</th>
                    <th class="text-end fw-bold">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kartuStok as $ks)
                <tr>
                    <td>#{{ $ks->id_kartu_stok }}</td>
                    <td>{{ $ks->tanggal_mutasi }}</td>
                    <td class="fw-bold">{{ $ks->nama_barang }}</td>
                    <td>
                        @if($ks->kode_transaksi == 'M')
                            <span class="badge bg-success">M</span>
                        @elseif($ks->kode_transaksi == 'K')
                            <span class="badge bg-danger">K</span>
                        @else
                            <span class="badge bg-info text-dark">A</span>
                        @endif
                    </td>
                    <td>{{ $ks->keterangan_mutasi }}</td>
                    <td>
                        @if($ks->kode_transaksi == 'M')
                            Penerimaan #{{ $ks->id_referensi_transaksi }}
                        @elseif($ks->kode_transaksi == 'K')
                            Penjualan #{{ $ks->id_referensi_transaksi }}
                        @else
                            Saldo Awal
                        @endif
                    </td>
                    <td class="text-end text-success fw-bold">{{ $ks->jumlah_masuk > 0 ? '+' . $ks->jumlah_masuk : '0' }}</td>
                    <td class="text-end text-danger fw-bold">{{ $ks->jumlah_keluar > 0 ? '-' . $ks->jumlah_keluar : '0' }}</td>
                    <td class="text-end fw-bold bg-light">{{ $ks->stok_akhir }}</td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted">Belum ada catatan mutasi kartu stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
