@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Transaksi Penerimaan</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('pengadaan.index') }}" class="btn btn-outline-primary btn-sm">&larr; Kembali ke Pengadaan</a>
        <a href="{{ route('kartustok.index') }}" class="btn btn-outline-dark btn-sm">Cek Mutasi Kartu Stok &rarr;</a>
    </div>
</div>

{{-- ALERT NOTIFIKASI --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- FORM PENERIMAAN BARANG (OTOMATIS MEMUAT PO BERSTATUS DISETUJUI 'A') --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-success text-white fw-bold">Buat Penerimaan (Khusus PO Disetujui)</div>
    <div class="card-body">
        <form method="GET" action="{{ route('penerimaan.index') }}" class="row g-2 align-items-end mb-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Pilih ID Pengadaan (Status Disetujui)</label>
                <select name="id_pengadaan" class="form-select" onchange="this.form.submit()">
                    @forelse($poBelumSelesai ?? [] as $po)
                        <option value="{{ $po->id_pengadaan }}" {{ ($selectedPoId ?? '') == $po->id_pengadaan ? 'selected' : '' }}>
                            PO #{{ $po->id_pengadaan }} - {{ $po->nama_vendor }}
                        </option>
                    @empty
                        <option value="">-- Tidak Ada PO Disetujui yang Menunggu Penerimaan --</option>
                    @endforelse
                </select>
            </div>
        </form>

        @if(!empty($selectedPoId) && !empty($itemPoSisa))
        <form action="{{ route('penerimaan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_pengadaan" value="{{ $selectedPoId }}">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Barang Diterima</th>
                            <th style="width: 130px;">Jml Pesan</th>
                            <th style="width: 130px;">Jumlah Masuk</th>
                            <th style="width: 130px;">Jumlah Sisa</th>
                            <th style="width: 180px;">Input Jumlah Terima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($itemPoSisa as $item)
                        <tr data-pesan="{{ $item->jumlah_pesan }}" data-masuk-awal="{{ $item->jumlah_masuk }}">
                            <td>
                                <span class="fw-bold">{{ $item->nama_barang }}</span>
                                <input type="hidden" name="id_barang[]" value="{{ $item->id_barang }}">
                            </td>
                            <td>
                                <input type="number" class="form-control bg-light" value="{{ $item->jumlah_pesan }}" readonly>
                            </td>
                            <td>
                                <input type="number" class="form-control bg-light view-masuk" value="{{ $item->jumlah_masuk }}" readonly>
                            </td>
                            <td>
                                <input type="number" class="form-control bg-light fw-bold text-danger view-sisa" value="{{ $item->jumlah_sisa }}" readonly>
                            </td>
                            <td>
                                <input type="number" name="jumlah_terima[]" class="form-control input-terima" min="0" max="{{ $item->jumlah_sisa }}" value="{{ $item->jumlah_sisa }}" oninput="hitungPreviewTerima(this)" required>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-success">Simpan Penerimaan</button>
            </div>
        </form>
        @else
            <div class="alert alert-info mb-0">Tidak ada item PO berstatus Disetujui yang menunggu penerimaan. Setujui PO terlebih dahulu di halaman Pengadaan.</div>
        @endif
    </div>
</div>

{{-- PANEL DETAIL PENERIMAAN --}}
@if(!empty($selectedDetailId))
<div class="card border-info shadow-sm mb-4">
    <div class="card-header bg-info text-dark fw-bold d-flex justify-content-between align-items-center">
        <span>Detail Penerimaan #{{ $selectedDetailId }}</span>
        <a href="{{ route('penerimaan.index') }}" class="btn btn-sm btn-dark">Tutup Detail</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah Pesan</th>
                    <th>Jumlah Masuk</th>
                    <th>Jumlah Sisa</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal Terima</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detailItems ?? [] as $d)
                <tr>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->jumlah_pesan }}</td>
                    <td class="text-success fw-bold">{{ $d->jumlah_masuk }}</td>
                    <td class="text-danger fw-bold">{{ $d->jumlah_sisa }}</td>
                    <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                    <td class="fw-bold">Rp {{ number_format($d->subtotal_terima, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Tidak ada detail penerimaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- TABEL RIWAYAT PENERIMAAN --}}
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white fw-bold">Riwayat Penerimaan</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID Penerimaan</th>
                    <th>Tanggal Terima</th>
                    <th>ID PO</th>
                    <th>Vendor</th>
                    <th>Status PO</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat ?? [] as $r)
                <tr>
                    <td>#{{ $r->id_penerimaan }}</td>
                    <td>{{ $r->tanggal_terima }}</td>
                    <td>#{{ $r->id_pengadaan }}</td>
                    <td>{{ $r->nama_vendor }}</td>
                    <td>
                        <span class="badge {{ $r->status_penerimaan == 'S' ? 'bg-success' : 'bg-primary' }}">
                            {{ $r->status_penerimaan == 'S' ? 'Selesai' : 'Disetujui (Sebagian Diterima)' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('penerimaan.index', ['detail' => $r->id_penerimaan]) }}" class="btn btn-sm btn-info">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data penerimaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function hitungPreviewTerima(inputEl) {
        const row = inputEl.closest('tr');
        const jmlPesan = parseInt(row.getAttribute('data-pesan')) || 0;
        const masukAwal = parseInt(row.getAttribute('data-masuk-awal')) || 0;
        const terimaBaru = parseInt(inputEl.value) || 0;

        const totalMasuk = masukAwal + terimaBaru;
        const sisaAkhir = Math.max(0, jmlPesan - totalMasuk);

        row.querySelector('.view-masuk').value = totalMasuk;
        row.querySelector('.view-sisa').value = sisaAkhir;
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.input-terima').forEach(el => hitungPreviewTerima(el));
    });
</script>
@endsection
