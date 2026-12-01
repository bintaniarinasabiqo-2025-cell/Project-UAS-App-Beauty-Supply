@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Transaksi Penjualan</h4>
    <a href="{{ route('kartustok.index') }}" class="btn btn-outline-dark btn-sm">Cek Mutasi Kartu Stok &rarr;</a>
</div>

{{-- FORM INPUT PENJUALAN --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Input Penjualan Kasir</span>
        <form method="GET" action="{{ route('penjualan.index') }}" class="d-flex align-items-center gap-2">
            <label class="small mb-0 text-white">Filter Kategori:</label>
            <select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="all" {{ ($kategori ?? 'all') == 'all' ? 'selected' : '' }}>Semua Kategori</option>
                <option value="S" {{ ($kategori ?? '') == 'S' ? 'selected' : '' }}>Skincare (S)</option>
                <option value="T" {{ ($kategori ?? '') == 'T' ? 'selected' : '' }}>Tools (T)</option>
            </select>
        </form>
    </div>
    <div class="card-body">
        <form action="{{ route('penjualan.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Kasir</label>
                    <input type="text" class="form-control bg-light" value="{{ session('nama_username') }} ({{ session('nama_role') }})" readonly>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold">Margin Penjualan Aktif</label>
                    @php $marginAktif = $margins[0] ?? null; @endphp
                    <input type="text" class="form-control bg-light fw-bold" readonly value="{{ $marginAktif ? 'Margin ' . $marginAktif->persentase_margin . '% (' . $marginAktif->nama_pembuat . ')' : 'Belum ada margin aktif' }}">
                </div>
            </div>

            <div class="table-responsive mb-2">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 45%">Pilih Produk</th>
                            <th style="width: 25%">Harga Jual</th>
                            <th style="width: 20%">Jumlah Beli</th>
                            <th style="width: 10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bodyItemPenjualan">
                        <tr class="row-jual">
                            <td>
                                <select name="id_barang[]" class="form-select select-produk" required onchange="tampilHargaJual(this)">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach($barangs as $b)
                                        <option value="{{ $b->id_barang }}" data-harga-jual="{{ $b->harga_jual_aktif }}">
                                            [{{ $b->kategori_barang }}] {{ $b->nama_barang }} (Stok: {{ $b->stok_barang }} {{ $b->nama_satuan }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control bg-light harga-jual-view" readonly placeholder="Rp 0">
                            </td>
                            <td>
                                <input type="number" name="jumlah[]" class="form-control" min="1" required placeholder="Qty">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger" onclick="hapusBarisJual(this)">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" onclick="tambahBarisJual()">+ Tambah Produk</button>
                <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
            </div>
        </form>
    </div>
</div>

{{-- PANEL DETAIL PENJUALAN --}}
@if($selectedId)
<div class="card border-info shadow-sm mb-4">
    <div class="card-header bg-info text-dark fw-bold d-flex justify-content-between align-items-center">
        <span>Detail Penjualan #{{ $selectedId }}</span>
        <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-dark">Tutup Detail</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah Beli</th>
                    <th>Subtotal Item</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detailItems as $d)
                <tr>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->jumlah_beli }}</td>
                    <td class="fw-bold">Rp {{ number_format($d->subtotal_item, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted">Tidak ada detail item penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- TABEL RIWAYAT PENJUALAN --}}
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white fw-bold">Riwayat Penjualan</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID Penjualan</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Margin</th>
                    <th>Subtotal</th>
                    <th>PPN</th>
                    <th>Total Nilai</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr>
                    <td>#{{ $r->id_penjualan }}</td>
                    <td>{{ $r->tanggal_penjualan }}</td>
                    <td>{{ $r->nama_kasir }}</td>
                    <td>{{ $r->persentase_margin }}%</td>
                    <td>Rp {{ number_format($r->subtotal_penjualan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($r->nilai_ppn, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($r->total_penjualan, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('penjualan.index', ['detail' => $r->id_penjualan]) }}" class="btn btn-sm btn-info">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">Belum ada data penjualan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function tampilHargaJual(selectEl) {
        const selectedOpt = selectEl.options[selectEl.selectedIndex];
        const hargaJual = selectedOpt.getAttribute('data-harga-jual');
        const row = selectEl.closest('tr');
        row.querySelector('.harga-jual-view').value = hargaJual ? 'Rp ' + Number(hargaJual).toLocaleString('id-ID') : '';
    }

    function tambahBarisJual() {
        const tbody = document.getElementById('bodyItemPenjualan');
        const firstRow = tbody.querySelector('.row-jual');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelector('.select-produk').value = '';
        newRow.querySelector('.harga-jual-view').value = '';
        newRow.querySelector('input[name="jumlah[]"]').value = '';
        tbody.appendChild(newRow);
    }

    function hapusBarisJual(btn) {
        const rows = document.querySelectorAll('#bodyItemPenjualan .row-jual');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 produk!');
            return;
        }
        btn.closest('tr').remove();
    }
</script>
@endpush
