<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class PengadaanController extends Controller
{
    private function cleanDbError(Exception $e): string
    {
        $msg = $e->getMessage();
        if (preg_match('/1644\s+(.*?)\s+\(Connection:/', $msg, $matches)) {
            return $matches[1];
        }
        return $msg;
    }

    public function index(Request $request)
    {
        if (!session()->has('id_user')) {
            return redirect()->route('login');
        }

        if (str_contains(strtolower(session('nama_role')), 'kasir')) {
            return redirect()->route('penjualan.index')->with('error', 'Akses ditolak! Akun Kasir hanya berwenang pada transaksi Penjualan.');
        }

        $vendors     = DB::select('CALL sp_dropdown_vendor_aktif()');
        $barangs     = DB::select('CALL sp_dropdown_barang_aktif()');
        $riwayat     = DB::select('CALL sp_tampil_riwayat_pengadaan()');
        $selectedId  = $request->query('detail', 0);
        $detailItems = DB::select('CALL sp_tampil_detail_pengadaan(?)', [$selectedId]);

        return view('transaksi.pengadaan', compact('vendors', 'barangs', 'riwayat', 'detailItems', 'selectedId'));
    }

    public function store(Request $request)
    {
        if (str_contains(strtolower(session('nama_role')), 'kasir')) {
            return redirect()->route('penjualan.index')->with('error', 'Akses ditolak!');
        }

        try {
            $header = DB::select('CALL sp_buat_header_pengadaan(?, ?)', [
                session('id_user'),
                $request->id_vendor,
            ]);
            $idPengadaan = $header[0]->idpengadaan;

            foreach ($request->id_barang as $index => $idBarang) {
                DB::statement('CALL sp_tambah_detail_pengadaan(?, ?, ?)', [
                    $idPengadaan,
                    $idBarang,
                    $request->jumlah[$index],
                ]);
            }

            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan PO #' . $idPengadaan . ' berhasil dibuat dengan status Menunggu Persetujuan!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal membuat pengadaan: ' . $this->cleanDbError($e));
        }
    }

    public function setujui(Request $request)
    {
        if (str_contains(strtolower(session('nama_role')), 'kasir')) {
            return redirect()->route('penjualan.index')->with('error', 'Akses ditolak!');
        }

        try {
            DB::statement('CALL sp_setujui_pengadaan(?)', [$request->id_pengadaan]);
            return back()->with('success', 'Pengadaan PO #' . $request->id_pengadaan . ' berhasil Disetujui dan siap diproses di Penerimaan!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyetujui pengadaan: ' . $this->cleanDbError($e));
        }
    }

    public function destroy(Request $request)
    {
        if (str_contains(strtolower(session('nama_role')), 'kasir')) {
            return redirect()->route('penjualan.index')->with('error', 'Akses ditolak!');
        }

        try {
            DB::statement('CALL sp_hapus_pengadaan(?)', [$request->id_pengadaan]);
            return back()->with('success', 'Pengadaan berhasil dibatalkan & dihapus!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus pengadaan: ' . $this->cleanDbError($e));
        }
    }
}
