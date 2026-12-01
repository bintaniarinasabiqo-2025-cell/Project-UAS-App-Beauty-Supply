<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class MasterController extends Controller
{
    public function index()
    {
        $request = request();

        $statusBarang = $request->query('status_barang', 'all');
        $statusVendor = $request->query('status_vendor', 'all');
        $statusSatuan = $request->query('status_satuan', 'all');
        $statusMargin = $request->query('status_margin', 'all');

        // 1. User & Role
        $userRoles = DB::select("SELECT * FROM v_user_role");
        $roles     = DB::select("SELECT * FROM role");

        // 2. Barang & Satuan (Filter status di SQL)
        $barangSatuan = DB::select("CALL sp_filter_barang(?, ?)", [$statusBarang, 'all']);

        // 3. Katalog Harga Jual (Filter status di SQL)
        $katalogHarga = DB::select("CALL sp_filter_katalog(?)", [$statusBarang]);

        // 4. Vendor (Filter status di SQL)
        $vendorAktif  = DB::select("CALL sp_filter_vendor(?)", [$statusVendor]);
        $daftarVendor = DB::select("SELECT * FROM v_daftar_vendor");

        // 5. Satuan (Filter status di SQL)
        $satuanBarang = DB::select("CALL sp_filter_satuan(?)", [$statusSatuan]);

        // 6. Margin Penjualan (Filter status di SQL)
        $marginUser = DB::select("CALL sp_filter_margin(?)", [$statusMargin]);

        // Semua satuan aktif untuk dropdown tambah/edit barang (Filter di SQL)
        $allSatuanAktif = DB::select("CALL sp_filter_satuan(?)", ['1']);

        return view('master.index', compact(
            'userRoles',
            'barangSatuan',
            'vendorAktif',
            'marginUser',
            'katalogHarga',
            'daftarVendor',
            'satuanBarang',
            'roles',
            'allSatuanAktif',
            'statusBarang',
            'statusVendor',
            'statusSatuan',
            'statusMargin'
        ));
    }

    // ==========================================================
    // HALAMAN KARTU STOK (MUTASI M, K, A)
    // ==========================================================
    public function kartuStok(Request $request)
    {
        if (!session()->has('id_user')) {
            return redirect()->route('login');
        }

        $filterBarang = (int) $request->query('id_barang', 0);
        $filterJenis  = $request->query('jenis_transaksi', 'all');

        $kartuStok    = DB::select("CALL sp_tampil_kartu_stok(?, ?)", [$filterBarang, $filterJenis]);
        $daftarBarang = DB::select("CALL sp_dropdown_barang_aktif()");

        return view('kartustok.index', compact('kartuStok', 'daftarBarang', 'filterBarang', 'filterJenis'));
    }

    private function isSuperadmin(): bool
    {
        return strtolower(session('nama_role', '')) === 'superadmin';
    }

    private function cleanDbError(Exception $e): string
    {
        $msg = $e->getMessage();
        if (preg_match('/1644\s+(.*?)\s+\(Connection:/', $msg, $matches)) {
            return $matches[1];
        }
        return $msg;
    }

    // ==========================================================
    // A. MASTER BARANG (Create, Update Lengkap, Update Harga, Status, Delete)
    // ==========================================================
    public function storeBarang(Request $request)
    {
        try {
            DB::statement("CALL sp_tambah_barang(?, ?, ?, ?)", [
                $request->jenis,
                $request->nama,
                $request->idsatuan,
                $request->harga
            ]);
            return redirect()->route('master.index')->with('success', 'Barang baru berhasil ditambahkan!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menambah barang: ' . $this->cleanDbError($e));
        }
    }

    public function updateBarang(Request $request)
    {
        try {
            DB::statement("CALL sp_update_barang(?, ?, ?, ?, ?, ?)", [
                $request->id_barang,
                $request->jenis,
                $request->nama,
                $request->idsatuan,
                $request->harga,
                $request->status ?? 1
            ]);
            return redirect()->route('master.index')->with('success', 'Data barang berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal update barang: ' . $this->cleanDbError($e));
        }
    }

    public function updateHarga(Request $request)
    {
        try {
            DB::statement("CALL sp_update_harga_barang(?, ?)", [
                $request->id_barang,
                $request->harga_baru
            ]);
            return redirect()->route('master.index')->with('success', 'Harga modal barang berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal update harga: ' . $this->cleanDbError($e));
        }
    }

    public function ubahStatus(Request $request)
    {
        try {
            DB::statement("CALL sp_ubah_status_barang(?, ?)", [
                $request->id_barang,
                $request->status_baru
            ]);
            return redirect()->route('master.index')->with('success', 'Status barang berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal ubah status barang: ' . $this->cleanDbError($e));
        }
    }

    public function nonaktifkanBarang(Request $request)
    {
        try {
            DB::statement("CALL sp_hapus_barang(?)", [$request->id_barang]);
            return redirect()->route('master.index')->with('success', 'Barang berhasil dinonaktifkan (Soft Delete)!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menghapus barang: ' . $this->cleanDbError($e));
        }
    }

    // ==========================================================
    // B. MASTER VENDOR (Create, Update + Status, Soft Delete)
    // ==========================================================
    public function storeVendor(Request $request)
    {
        try {
            DB::statement("CALL sp_tambah_vendor(?, ?)", [
                $request->nama_vendor,
                $request->badan_hukum
            ]);
            return redirect()->route('master.index')->with('success', 'Vendor baru berhasil ditambahkan!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menambah vendor: ' . $this->cleanDbError($e));
        }
    }

    public function updateVendor(Request $request)
    {
        try {
            DB::statement("CALL sp_update_vendor(?, ?, ?, ?)", [
                $request->id_vendor,
                $request->nama_vendor,
                $request->badan_hukum,
                $request->status ?? '1'
            ]);
            return redirect()->route('master.index')->with('success', 'Data vendor berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal update vendor: ' . $this->cleanDbError($e));
        }
    }

    public function destroyVendor(Request $request)
    {
        try {
            DB::statement("CALL sp_hapus_vendor(?)", [$request->id_vendor]);
            return redirect()->route('master.index')->with('success', 'Vendor berhasil dinonaktifkan (Soft Delete)!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menghapus vendor: ' . $this->cleanDbError($e));
        }
    }

    // ==========================================================
    // C. MASTER SATUAN (Create, Update + Status, Soft Delete)
    // ==========================================================
    public function storeSatuan(Request $request)
    {
        try {
            DB::statement("CALL sp_tambah_satuan(?)", [
                $request->nama_satuan
            ]);
            return redirect()->route('master.index')->with('success', 'Satuan baru berhasil ditambahkan!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menambah satuan: ' . $this->cleanDbError($e));
        }
    }

    public function updateSatuan(Request $request)
    {
        try {
            DB::statement("CALL sp_update_satuan(?, ?, ?)", [
                $request->id_satuan,
                $request->nama_satuan,
                $request->status ?? 1
            ]);
            return redirect()->route('master.index')->with('success', 'Data satuan berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal update satuan: ' . $this->cleanDbError($e));
        }
    }

    public function destroySatuan(Request $request)
    {
        try {
            DB::statement("CALL sp_hapus_satuan(?)", [$request->id_satuan]);
            return redirect()->route('master.index')->with('success', 'Satuan berhasil dinonaktifkan (Soft Delete)!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menghapus satuan: ' . $this->cleanDbError($e));
        }
    }

    // ==========================================================
    // D. MASTER MARGIN PENJUALAN (Create, Update, Delete)
    // ==========================================================
    public function storeMargin(Request $request)
    {
        try {
            DB::statement("CALL sp_tambah_margin(?, ?)", [
                $request->persen,
                session('id_user')
            ]);
            return redirect()->route('master.index')->with('success', 'Margin baru berhasil ditambahkan & diaktifkan!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menambah margin: ' . $this->cleanDbError($e));
        }
    }

    public function updateMargin(Request $request)
    {
        try {
            DB::statement("CALL sp_update_margin(?, ?, ?)", [
                $request->id_margin,
                $request->persen,
                $request->status
            ]);
            return redirect()->route('master.index')->with('success', 'Margin penjualan berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal update margin: ' . $this->cleanDbError($e));
        }
    }

    public function destroyMargin(Request $request)
    {
        try {
            DB::statement("CALL sp_hapus_margin(?)", [$request->id_margin]);
            return redirect()->route('master.index')->with('success', 'Margin berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menghapus margin: ' . $this->cleanDbError($e));
        }
    }

    // ==========================================================
    // E. MASTER USER (Create, Update, Delete - KHUSUS SUPERADMIN)
    // ==========================================================
    public function storeUser(Request $request)
    {
        if (!$this->isSuperadmin()) {
            return redirect()->route('master.index')->with('error', 'Akses ditolak! Hanya Superadmin yang dapat menambah User.');
        }

        try {
            DB::statement("CALL sp_tambah_user(?, ?, ?)", [
                $request->username,
                $request->password,
                $request->idrole
            ]);
            return redirect()->route('master.index')->with('success', 'User baru berhasil ditambahkan!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menambah user: ' . $this->cleanDbError($e));
        }
    }

    public function updateUser(Request $request)
    {
        if (!$this->isSuperadmin()) {
            return redirect()->route('master.index')->with('error', 'Akses ditolak! Hanya Superadmin yang dapat mengubah User.');
        }

        try {
            DB::statement("CALL sp_update_user(?, ?, ?, ?)", [
                $request->id_user,
                $request->username,
                $request->password ?? '',
                $request->idrole
            ]);
            return redirect()->route('master.index')->with('success', 'Data user berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal update user: ' . $this->cleanDbError($e));
        }
    }

    public function destroyUser(Request $request)
    {
        if (!$this->isSuperadmin()) {
            return redirect()->route('master.index')->with('error', 'Akses ditolak! Hanya Superadmin yang dapat menghapus User.');
        }

        try {
            DB::statement("CALL sp_hapus_user(?)", [$request->id_user]);
            return redirect()->route('master.index')->with('success', 'User berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menghapus user: ' . $this->cleanDbError($e));
        }
    }

    // ==========================================================
    // F. MASTER ROLE (Create, Update, Delete - KHUSUS SUPERADMIN)
    // ==========================================================
    public function storeRole(Request $request)
    {
        if (!$this->isSuperadmin()) {
            return redirect()->route('master.index')->with('error', 'Akses ditolak! Hanya Superadmin yang dapat menambah Role.');
        }

        try {
            DB::statement("CALL sp_tambah_role(?)", [$request->nama_role]);
            return redirect()->route('master.index')->with('success', 'Role baru berhasil ditambahkan!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menambah role: ' . $this->cleanDbError($e));
        }
    }

    public function updateRole(Request $request)
    {
        if (!$this->isSuperadmin()) {
            return redirect()->route('master.index')->with('error', 'Akses ditolak! Hanya Superadmin yang dapat mengubah Role.');
        }

        try {
            DB::statement("CALL sp_update_role(?, ?)", [$request->id_role, $request->nama_role]);
            return redirect()->route('master.index')->with('success', 'Role berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal update role: ' . $this->cleanDbError($e));
        }
    }

    public function destroyRole(Request $request)
    {
        if (!$this->isSuperadmin()) {
            return redirect()->route('master.index')->with('error', 'Akses ditolak! Hanya Superadmin yang dapat menghapus Role.');
        }

        try {
            DB::statement("CALL sp_hapus_role(?)", [$request->id_role]);
            return redirect()->route('master.index')->with('success', 'Role berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->route('master.index')->with('error', 'Gagal menghapus role: ' . $this->cleanDbError($e));
        }
    }
}