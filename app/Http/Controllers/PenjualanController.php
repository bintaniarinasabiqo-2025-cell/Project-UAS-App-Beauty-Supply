<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class PenjualanController extends Controller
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

        $kategori    = $request->query('kategori', 'all');
        $barangs     = DB::select('CALL sp_filter_barang(?, ?)', ['1', $kategori]);
        $margins     = DB::select('CALL sp_filter_margin(?)', ['1']);
        $riwayat     = DB::select('CALL sp_tampil_riwayat_penjualan()');
        $selectedId  = $request->query('detail', 0);
        $detailItems = DB::select('CALL sp_tampil_detail_penjualan(?)', [$selectedId]);

        return view('transaksi.penjualan', compact('barangs', 'margins', 'riwayat', 'detailItems', 'selectedId', 'kategori'));
    }

    public function store(Request $request)
    {
        try {
            $header = DB::select('CALL sp_buat_header_penjualan(?)', [
                session('id_user'),
            ]);
            $idPenjualan = $header[0]->idpenjualan;

            foreach ($request->id_barang as $index => $idBarang) {
                DB::statement('CALL sp_tambah_detail_penjualan(?, ?, ?)', [
                    $idPenjualan,
                    $idBarang,
                    $request->jumlah[$index],
                ]);
            }

            return redirect()->route('penjualan.index')->with('success', 'Penjualan #' . $idPenjualan . ' berhasil disimpan, stok berkurang & mutasi Keluar (K) tercatat di Kartu Stok!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyimpan penjualan: ' . $this->cleanDbError($e));
        }
    }
}
