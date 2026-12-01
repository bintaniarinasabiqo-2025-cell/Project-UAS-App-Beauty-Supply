@extends('layouts.app')

@section('content')
@php
    $isSuperadmin = strtolower(session('nama_role', '')) === 'superadmin';
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Dashboard Master Data</h4>
    <span class="badge bg-info text-dark">Login sebagai: {{ session('nama_username') }} ({{ session('nama_role') }})</span>
</div>

{{-- 1. VIEW KATALOG HARGA JUAL --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
        <span>1. Katalog Harga Jual</span>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">+ Tambah Barang</button>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th><th>Kategori</th><th>Nama Barang</th><th>Stok</th><th>Margin (%)</th><th>Total Harga Jual</th><th>Status</th><th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($katalogHarga as $item)
                <tr>
                    <td>{{ $item->id_barang }}</td>
                    <td><span class="badge bg-secondary">{{ $item->kategori_barang == 'S' ? 'Skincare' : ($item->kategori_barang == 'T' ? 'Tools' : $item->kategori_barang) }}</span></td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->stok_barang }}</td>
                    <td>{{ $item->persentase_margin }}%</td>
                    <td class="fw-bold text-success">Rp {{ number_format($item->total_harga_jual, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $item->status_barang == 1 ? 'bg-success' : 'bg-danger' }}">{{ $item->status_barang == 1 ? 'Aktif' : 'Non-Aktif' }}</span></td>
                    <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditStatus{{ $item->id_barang }}">Edit</button>
                        <form action="{{ route('katalog.hapus') }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan barang ini?')">
                            @csrf
                            <input type="hidden" name="id_barang" value="{{ $item->id_barang }}">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- 2. VIEW BARANG & SATUAN --}}
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>2. Master Barang & Satuan</span>
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('master.index') }}" method="GET" class="d-flex align-items-center gap-1">
                <input type="hidden" name="status_vendor" value="{{ $statusVendor }}">
                <input type="hidden" name="status_satuan" value="{{ $statusSatuan }}">
                <input type="hidden" name="status_margin" value="{{ $statusMargin }}">
                <select name="status_barang" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="all" {{ $statusBarang == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="1" {{ $statusBarang == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $statusBarang == '0' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </form>
            <button type="button" class="btn btn-sm btn-light fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">+ Tambah Barang</button>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th><th>Kategori</th><th>Nama Barang</th><th>Satuan</th><th>Stok</th><th>Harga Modal</th><th>Status</th><th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangSatuan as $b)
                <tr>
                    <td>{{ $b->id_barang }}</td>
                    <td><span class="badge bg-secondary">{{ $b->kategori_barang == 'S' ? 'Skincare' : ($b->kategori_barang == 'T' ? 'Tools' : $b->kategori_barang) }}</span></td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->nama_satuan }}</td>
                    <td>{{ $b->stok_barang }}</td>
                    <td>Rp {{ number_format($b->harga_modal, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $b->status_barang == 1 ? 'bg-success' : 'bg-danger' }}">{{ $b->status_barang == 1 ? 'Aktif' : 'Non-Aktif' }}</span></td>
                    <td class="text-end text-nowrap">
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditBarang{{ $b->id_barang }}">Edit</button>
                        <form action="{{ route('katalog.hapus') }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan barang ini?')">
                            @csrf
                            <input type="hidden" name="id_barang" value="{{ $b->id_barang }}">
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="row">
    {{-- 3A. VIEW USER & ROLE --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                <span>3A. Master User & Role</span>
                @if($isSuperadmin)<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahUser">+ Tambah User</button>@endif
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Username</th><th>Role</th>@if($isSuperadmin)<th class="text-end" style="width: 130px;">Aksi</th>@endif</tr>
                    </thead>
                    <tbody>
                        @foreach($userRoles as $u)
                        <tr>
                            <td>{{ $u->id_user }}</td>
                            <td>{{ $u->nama_username }}</td>
                            <td><span class="badge bg-primary">{{ $u->nama_role }}</span></td>
                            @if($isSuperadmin)
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $u->id_user }}">Edit</button>
                                <form action="{{ route('user.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    <input type="hidden" name="id_user" value="{{ $u->id_user }}">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 3B. MASTER ROLE --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                <span>3B. Master Role</span>
                @if($isSuperadmin)<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahRole">+ Tambah Role</button>@endif
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Nama Role</th>@if($isSuperadmin)<th class="text-end" style="width: 130px;">Aksi</th>@endif</tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $r)
                        <tr>
                            <td>{{ $r->idrole }}</td>
                            <td>{{ $r->nama_role }}</td>
                            @if($isSuperadmin)
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditRole{{ $r->idrole }}">Edit</button>
                                <form action="{{ route('role.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus role ini?')">
                                    @csrf
                                    <input type="hidden" name="id_role" value="{{ $r->idrole }}">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 4. VIEW MARGIN PENJUALAN --}}
    <div class="col-md-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>4. Master Margin Penjualan</span>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('master.index') }}" method="GET" class="d-flex align-items-center gap-1">
                        <input type="hidden" name="status_barang" value="{{ $statusBarang }}">
                        <input type="hidden" name="status_vendor" value="{{ $statusVendor }}">
                        <input type="hidden" name="status_satuan" value="{{ $statusSatuan }}">
                        <select name="status_margin" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ $statusMargin == 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="1" {{ $statusMargin == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $statusMargin == '0' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </form>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahMargin">+ Tambah</button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Margin (%)</th><th>Status</th><th>Pembuat</th><th class="text-end" style="width: 130px;">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($marginUser as $m)
                        <tr>
                            <td>{{ $m->id_margin }}</td>
                            <td>{{ $m->persentase_margin }}%</td>
                            <td><span class="badge {{ $m->status_margin == 1 ? 'bg-success' : 'bg-secondary' }}">{{ $m->status_margin == 1 ? 'Aktif' : 'Non-Aktif' }}</span></td>
                            <td>{{ $m->nama_pembuat }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditMargin{{ $m->id_margin }}">Edit</button>
                                <form action="{{ route('margin.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus margin ini?')">
                                    @csrf
                                    <input type="hidden" name="id_margin" value="{{ $m->id_margin }}">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 5. VIEW MASTER VENDOR --}}
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold d-flex flex-wrap justify-content-between align-items-center gap-1">
                <span>5. Master Vendor</span>
                <div class="d-flex align-items-center gap-1">
                    <form action="{{ route('master.index') }}" method="GET">
                        <input type="hidden" name="status_barang" value="{{ $statusBarang }}">
                        <input type="hidden" name="status_satuan" value="{{ $statusSatuan }}">
                        <input type="hidden" name="status_margin" value="{{ $statusMargin }}">
                        <select name="status_vendor" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ $statusVendor == 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="1" {{ $statusVendor == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $statusVendor == '0' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </form>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahVendor">+ Tambah</button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>ID</th><th>Nama Vendor</th><th>Status</th><th class="text-end" style="width: 120px;">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($vendorAktif as $v)
                        <tr>
                            <td>{{ $v->id_vendor }}</td>
                            <td>{{ $v->nama_vendor }} ({{ $v->badan_hukum == 'P' ? 'PT' : 'CV' }})</td>
                            <td><span class="badge {{ $v->status_vendor == '1' ? 'bg-success' : 'bg-danger' }}">{{ $v->status_vendor == '1' ? 'Aktif' : 'Non-Aktif' }}</span></td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditVendor{{ $v->id_vendor }}">Edit</button>
                                <form action="{{ route('vendor.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan vendor ini?')">
                                    @csrf
                                    <input type="hidden" name="id_vendor" value="{{ $v->id_vendor }}">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 6. VIEW DAFTAR VENDOR & RIWAYAT BARANG --}}
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                <span>6. Daftar Vendor & Barang</span>
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahVendor">+ Tambah</button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Vendor</th><th>Riwayat Barang</th><th class="text-end" style="width: 120px;">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($daftarVendor as $dv)
                        <tr>
                            <td>{{ $dv->nama_vendor }}</td>
                            <td>{{ $dv->daftar_barang ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditVendor{{ $dv->id_vendor }}">Edit</button>
                                <form action="{{ route('vendor.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan vendor ini?')">
                                    @csrf
                                    <input type="hidden" name="id_vendor" value="{{ $dv->id_vendor }}">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 7. VIEW SATUAN & BARANG --}}
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-bold d-flex flex-wrap justify-content-between align-items-center gap-1">
                <span>7. Master Satuan</span>
                <div class="d-flex align-items-center gap-1">
                    <form action="{{ route('master.index') }}" method="GET">
                        <input type="hidden" name="status_barang" value="{{ $statusBarang }}">
                        <input type="hidden" name="status_vendor" value="{{ $statusVendor }}">
                        <input type="hidden" name="status_margin" value="{{ $statusMargin }}">
                        <select name="status_satuan" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="all" {{ $statusSatuan == 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="1" {{ $statusSatuan == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ $statusSatuan == '0' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </form>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSatuan">+ Tambah</button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Satuan</th><th>Status</th><th>Daftar Barang</th><th class="text-end" style="width: 120px;">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($satuanBarang as $sb)
                        <tr>
                            <td>{{ $sb->jenis_satuan }}</td>
                            <td><span class="badge {{ $sb->status_satuan == 1 ? 'bg-success' : 'bg-danger' }}">{{ $sb->status_satuan == 1 ? 'Aktif' : 'Non-Aktif' }}</span></td>
                            <td>{{ $sb->daftar_barang ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditSatuan{{ $sb->id_satuan }}">Edit</button>
                                <form action="{{ route('satuan.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('Nonaktifkan satuan ini?')">
                                    @csrf
                                    <input type="hidden" name="id_satuan" value="{{ $sb->id_satuan }}">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL BARANG --}}
<div class="modal fade" id="modalTambahBarang" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('barang.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Barang Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Jenis Barang</label><select name="jenis" class="form-select" required><option value="S">Skincare (S)</option><option value="T">Tools (T)</option></select></div>
                <div class="mb-2"><label class="form-label">Nama Barang</label><input type="text" name="nama" class="form-control" required></div>
                <div class="mb-2">
                    <label class="form-label">Satuan</label>
                    <select name="idsatuan" class="form-select" required>
                        @foreach($allSatuanAktif as $sat)
                            <option value="{{ $sat->id_satuan }}">{{ $sat->jenis_satuan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2"><label class="form-label">Harga Modal</label><input type="number" name="harga" class="form-control" min="100" required></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

@foreach($katalogHarga as $item)
<div class="modal fade" id="modalEditStatus{{ $item->id_barang }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('katalog.status') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_barang" value="{{ $item->id_barang }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Status: {{ $item->nama_barang }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><label class="form-label">Status Barang</label><select name="status_baru" class="form-select"><option value="1" {{ $item->status_barang == 1 ? 'selected' : '' }}>Aktif</option><option value="0" {{ $item->status_barang == 0 ? 'selected' : '' }}>Non-Aktif</option></select></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
        </form>
    </div>
</div>
@endforeach

@foreach($barangSatuan as $b)
<div class="modal fade" id="modalEditBarang{{ $b->id_barang }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('barang.update') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_barang" value="{{ $b->id_barang }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Barang: {{ $b->nama_barang }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Jenis Barang</label><select name="jenis" class="form-select" required><option value="S" {{ $b->kode_jenis == 'S' ? 'selected' : '' }}>Skincare (S)</option><option value="T" {{ $b->kode_jenis == 'T' ? 'selected' : '' }}>Tools (T)</option></select></div>
                <div class="mb-2"><label class="form-label">Nama Barang</label><input type="text" name="nama" value="{{ $b->nama_barang }}" class="form-control" required></div>
                <div class="mb-2">
                    <label class="form-label">Satuan</label>
                    <select name="idsatuan" class="form-select" required>
                        @foreach($allSatuanAktif as $sat)
                            <option value="{{ $sat->id_satuan }}" {{ $b->id_satuan == $sat->id_satuan ? 'selected' : '' }}>{{ $sat->jenis_satuan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2"><label class="form-label">Harga Modal (Rp)</label><input type="number" name="harga" value="{{ $b->harga_modal }}" class="form-control" min="100" required></div>
                <div class="mb-2"><label class="form-label">Status</label><select name="status" class="form-select"><option value="1" {{ $b->status_barang == 1 ? 'selected' : '' }}>Aktif</option><option value="0" {{ $b->status_barang == 0 ? 'selected' : '' }}>Non-Aktif</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
        </form>
    </div>
</div>
@endforeach

@if($isSuperadmin)
{{-- MODAL USER & ROLE --}}
<div class="modal fade" id="modalTambahUser" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('user.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Role</label><select name="idrole" class="form-select" required>@foreach($roles as $r)<option value="{{ $r->idrole }}">{{ $r->nama_role }}</option>@endforeach</select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

@foreach($userRoles as $u)
<div class="modal fade" id="modalEditUser{{ $u->id_user }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('user.update') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_user" value="{{ $u->id_user }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Username</label><input type="text" name="username" value="{{ $u->nama_username }}" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Password Baru (Opsional)</label><input type="password" name="password" class="form-control"></div>
                <div class="mb-2"><label class="form-label">Role</label><select name="idrole" class="form-select" required>@foreach($roles as $r)<option value="{{ $r->idrole }}" {{ $u->id_role == $r->idrole ? 'selected' : '' }}>{{ $r->nama_role }}</option>@endforeach</select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
        </form>
    </div>
</div>
@endforeach

<div class="modal fade" id="modalTambahRole" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('role.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Role</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><label class="form-label">Nama Role</label><input type="text" name="nama_role" class="form-control" required></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

@foreach($roles as $r)
<div class="modal fade" id="modalEditRole{{ $r->idrole }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('role.update') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_role" value="{{ $r->idrole }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Role</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><label class="form-label">Nama Role</label><input type="text" name="nama_role" value="{{ $r->nama_role }}" class="form-control" required></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
        </form>
    </div>
</div>
@endforeach
@endif

{{-- MODAL MARGIN --}}
<div class="modal fade" id="modalTambahMargin" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('margin.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Margin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><label class="form-label">Persentase Margin (%)</label><input type="number" step="0.01" name="persen" class="form-control" required></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

@foreach($marginUser as $m)
<div class="modal fade" id="modalEditMargin{{ $m->id_margin }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('margin.update') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_margin" value="{{ $m->id_margin }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Margin</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Margin (%)</label><input type="number" step="0.01" name="persen" value="{{ $m->persentase_margin }}" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Status</label><select name="status" class="form-select"><option value="1" {{ $m->status_margin == 1 ? 'selected' : '' }}>Aktif</option><option value="0" {{ $m->status_margin == 0 ? 'selected' : '' }}>Non-Aktif</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
        </form>
    </div>
</div>
@endforeach

{{-- MODAL VENDOR --}}
<div class="modal fade" id="modalTambahVendor" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('vendor.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Vendor Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Nama Vendor</label><input type="text" name="nama_vendor" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Badan Hukum</label><select name="badan_hukum" class="form-select" required><option value="P">PT (P)</option><option value="C">CV (C)</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

@foreach($vendorAktif as $v)
<div class="modal fade" id="modalEditVendor{{ $v->id_vendor }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('vendor.update') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_vendor" value="{{ $v->id_vendor }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Vendor</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Nama Vendor</label><input type="text" name="nama_vendor" value="{{ $v->nama_vendor }}" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Badan Hukum</label><select name="badan_hukum" class="form-select" required><option value="P" {{ $v->badan_hukum == 'P' ? 'selected' : '' }}>PT (P)</option><option value="C" {{ $v->badan_hukum == 'C' ? 'selected' : '' }}>CV (C)</option></select></div>
                <div class="mb-2"><label class="form-label">Status</label><select name="status" class="form-select"><option value="1" {{ $v->status_vendor == '1' ? 'selected' : '' }}>Aktif</option><option value="0" {{ $v->status_vendor == '0' ? 'selected' : '' }}>Non-Aktif</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
        </form>
    </div>
</div>
@endforeach

{{-- MODAL SATUAN --}}
<div class="modal fade" id="modalTambahSatuan" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('satuan.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title fw-bold">Tambah Satuan Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"><label class="form-label">Nama Satuan</label><input type="text" name="nama_satuan" class="form-control" required></div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

@foreach($satuanBarang as $sb)
<div class="modal fade" id="modalEditSatuan{{ $sb->id_satuan }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('satuan.update') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_satuan" value="{{ $sb->id_satuan }}">
            <div class="modal-header"><h5 class="modal-title fw-bold">Edit Satuan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Nama Satuan</label><input type="text" name="nama_satuan" value="{{ $sb->jenis_satuan }}" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Status</label><select name="status" class="form-select"><option value="1" {{ $sb->status_satuan == 1 ? 'selected' : '' }}>Aktif</option><option value="0" {{ $sb->status_satuan == 0 ? 'selected' : '' }}>Non-Aktif</option></select></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan</button></div>
        </form>
    </div>
</div>
@endforeach

@endsection