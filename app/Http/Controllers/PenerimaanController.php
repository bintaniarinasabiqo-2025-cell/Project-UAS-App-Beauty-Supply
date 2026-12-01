<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class PenerimaanController extends Controller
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

        $poBelumSelesai   = DB::select('CALL sp_tampil_pengadaan_belum_selesai()');
        $riwayat          = DB::select('CALL sp_tampil_riwayat_penerimaan()');
        $selectedPoId     = $request->query('id_pengadaan') ?? ($poBelumSelesai[0]->id_pengadaan ?? 0);
        $itemPoSisa       = DB::select('CALL sp_tampil_item_pengadaan_sisa(?)', [$selectedPoId]);
        $selectedDetailId = $request->query('detail', 0);
        $detailItems      = DB::select('CALL sp_tampil_detail_penerimaan(?)', [$selectedDetailId]);

        return view('transaksi.penerimaan', compact(
            'poBelumSelesai',
            'riwayat',
            'itemPoSisa',
            'selectedPoId',
            'detailItems',
            'selectedDetailId'
        ));
    }

    public function store(Request $request)
    {
        if (str_contains(strtolower(session('nama_role')), 'kasir')) {
            return redirect()->route('penjualan.index')->with('error', 'Akses ditolak!');
        }

        try {
            $header = DB::select('CALL sp_buat_header_penerimaan(?, ?)', [
                $request->id_pengadaan,
                session('id_user'),
            ]);
            $idPenerimaan = $header[0]->idpenerimaan;

            foreach ($request->id_barang as $index => $idBarang) {
                $qtyTerima = (int) $request->jumlah_terima[$index];
                if ($qtyTerima > 0) {
                    DB::statement('CALL sp_tambah_detail_penerimaan(?, ?, ?, ?)', [
                        $idPenerimaan,
                        $request->id_pengadaan,
                        $idBarang,
                        $qtyTerima,
                    ]);
                }
            }

            return redirect()->route('penerimaan.index')->with('success', 'Penerimaan #' . $idPenerimaan . ' berhasil disimpan, stok bertambah & mutasi Masuk (M) tercatat di Kartu Stok!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyimpan penerimaan: ' . $this->cleanDbError($e));
        }
    }
}
