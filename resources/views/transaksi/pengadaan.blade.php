@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Transaksi Pengadaan</h4>
    <a href="{{ route('penerimaan.index') }}" class="btn btn-outline-success btn-sm">Lanjut ke Halaman Penerimaan &rarr;</a>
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

{{-- FORM INPUT PENGADAAN BARU --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold">Buat Pengadaan Baru</div>
    <div class="card-body">
        <form action="{{ route('pengadaan.store') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Staf Pembuat</label>
                    <input type="text" class="form-control bg-light" value="{{ session('nama_username') }} ({{ session('nama_role') }})" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Pilih Vendor</label>
                    <select name="id_vendor" id="selectVendor" class="form-select" required>
                        <option value="">-- Pilih Vendor --</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->id_vendor }}">{{ $v->nama_vendor }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Cari Produk</label>
                    <input type="text" id="searchBarangPO" class="form-control" placeholder="Ketik nama produk..." onkeyup="filterSearchBarang()">
                </div>
            </div>

            <div class="table-responsive mb-2">
                <table class="table table-bordered align-middle" id="tabelItemPO">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 45%">Pilih Barang (Semua Produk Aktif)</th>
                            <th style="width: 25%">Harga Beli</th>
                            <th style="width: 20%">Jumlah Pesan (Min. 5)</th>
                            <th style="width: 10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bodyItemPO">
                        <tr class="row-item">
                            <td>
                                <select name="id_barang[]" class="form-select select-barang" required onchange="updateHargaBeli(this)">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barangs as $b)
                                        <option value="{{ $b->id_barang }}" data-harga="{{ $b->harga_modal }}">
                                            {{ $b->nama_barang }} ({{ $b->nama_satuan }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control bg-light input-harga" readonly placeholder="Rp 0">
                            </td>
                            <td>
                                <input type="number" name="jumlah[]" class="form-control" min="5" value="5" required placeholder="Min. 5">
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger" onclick="hapusBaris(this)">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary btn-sm" onclick="tambahBaris()">+ Tambah Barang</button>
                <button type="submit" class="btn btn-primary">Simpan Pengadaan</button>
            </div>
        </form>
    </div>
</div>

{{-- PANEL DETAIL PENGADAAN (MUNCUL SAAT TOMBOL DETAIL DIKLIK) --}}
@if($selectedId)
<div class="card border-info shadow-sm mb-4">
    <div class="card-header bg-info text-dark fw-bold d-flex justify-content-between align-items-center">
        <span>Detail Pengadaan PO #{{ $selectedId }}</span>
        <a href="{{ route('pengadaan.index') }}" class="btn btn-sm btn-dark">Tutup Detail</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Harga Beli</th>
                    <th>Jumlah Pesan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($detailItems as $d)
                <tr>
                    <td>{{ $d->nama_barang }}</td>
                    <td>{{ $d->nama_satuan }}</td>
                    <td>Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</td>
                    <td>{{ $d->jumlah_pesan }}</td>
                    <td class="fw-bold">Rp {{ number_format($d->subtotal_item, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">Tidak ada detail item.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- TABEL RIWAYAT PENGADAAN --}}
<div class="card shadow-sm">
    <div class="card-header bg-dark text-white fw-bold">Riwayat Pengadaan</div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID PO</th>
                    <th>Tanggal</th>
                    <th>Staf</th>
                    <th>Vendor</th>
                    <th>Subtotal</th>
                    <th>PPN</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr>
                    <td>#{{ $r->id_pengadaan }}</td>
                    <td>{{ $r->tanggal_pengadaan }}</td>
                    <td>{{ $r->staf_pembuat }}</td>
                    <td>{{ $r->nama_vendor }}</td>
                    <td>Rp {{ number_format($r->subtotal_pengadaan, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($r->nilai_ppn, 0, ',', '.') }}</td>
                    <td class="fw-bold">Rp {{ number_format($r->total_pengadaan, 0, ',', '.') }}</td>
                    <td>
                        @if($r->status_pengadaan == 'P')
                            <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                        @elseif($r->status_pengadaan == 'A')
                            <span class="badge bg-primary">Disetujui (Siap Diterima)</span>
                        @elseif($r->status_pengadaan == 'S')
                            <span class="badge bg-success">Selesai</span>
                        @else
                            <span class="badge bg-secondary">{{ $r->label_status ?? $r->status_pengadaan }}</span>
                        @endif
                    </td>
                    <td class="text-center text-nowrap">
                        <a href="{{ route('pengadaan.index', ['detail' => $r->id_pengadaan]) }}" class="btn btn-sm btn-info">Detail</a>

                        @if($r->status_pengadaan == 'P')
                            <form action="{{ route('pengadaan.setujui') }}" method="POST" class="d-inline" onsubmit="return confirm('Setujui Pengadaan PO #{{ $r->id_pengadaan }} agar bisa diproses di Penerimaan?')">
                                @csrf
                                <input type="hidden" name="id_pengadaan" value="{{ $r->id_pengadaan }}">
                                <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                            </form>

                            <form action="{{ route('pengadaan.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan & hapus PO #{{ $r->id_pengadaan }}?')">
                                @csrf
                                <input type="hidden" name="id_pengadaan" value="{{ $r->id_pengadaan }}">
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted">Belum ada data pengadaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<template id="templateBarang">
    <option value="">-- Pilih Barang --</option>
    @foreach($barangs as $b)
        <option value="{{ $b->id_barang }}" data-harga="{{ $b->harga_modal }}">
            {{ $b->nama_barang }} ({{ $b->nama_satuan }})
        </option>
    @endforeach
</template>
@endsection

@push('scripts')
<script>
    function getFilteredOptionsHtml(keyword = '') {
        const allOptions = document.getElementById('templateBarang').content.querySelectorAll('option');
        let html = '<option value="">-- Pilih Barang --</option>';
        const kw = keyword.toLowerCase().trim();

        allOptions.forEach(opt => {
            if (!opt.value) return;
            const text = opt.textContent.toLowerCase();
            if (!kw || text.includes(kw)) {
                html += opt.outerHTML;
            }
        });
        return html;
    }

    function filterSearchBarang() {
        const keyword = document.getElementById('searchBarangPO').value;
        const selects = document.querySelectorAll('.select-barang');

        selects.forEach(sel => {
            const currentVal = sel.value;
            sel.innerHTML = getFilteredOptionsHtml(keyword);
            if (currentVal) {
                sel.value = currentVal;
            }
        });
    }

    function updateHargaBeli(selectEl) {
        const selectedOpt = selectEl.options[selectEl.selectedIndex];
        const harga = selectedOpt ? selectedOpt.getAttribute('data-harga') : '';
        const row = selectEl.closest('tr');
        row.querySelector('.input-harga').value = harga ? 'Rp ' + Number(harga).toLocaleString('id-ID') : '';
    }

    function tambahBaris() {
        const keyword = document.getElementById('searchBarangPO').value;
        const tbody = document.getElementById('bodyItemPO');
        const newRow = tbody.querySelector('.row-item').cloneNode(true);
        newRow.querySelector('.select-barang').innerHTML = getFilteredOptionsHtml(keyword);
        newRow.querySelector('.input-harga').value = '';
        newRow.querySelector('input[name="jumlah[]"]').value = '5';
        tbody.appendChild(newRow);
    }

    function hapusBaris(btn) {
        const rows = document.querySelectorAll('#bodyItemPO .row-item');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 barang!');
            return;
        }
        btn.closest('tr').remove();
    }
</script>
@endpush
