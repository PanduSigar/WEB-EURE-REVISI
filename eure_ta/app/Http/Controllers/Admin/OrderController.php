<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Platform;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with(['pelanggan', 'platform', 'pembayaran', 'detailPesanan.produk'])
            ->orderByDesc('created_at')
            ->get();

        $platforms = Platform::orderBy('id_platform')->get();

        $statusCounts = [
            'all' => $orders->count(),
            'menunggu_pembayaran' => $orders->where('status_pesanan', 'menunggu_pembayaran')->count(),
            'diproses' => $orders->where('status_pesanan', 'diproses')->count(),
            'dikirim' => $orders->where('status_pesanan', 'dikirim')->count(),
            'selesai' => $orders->where('status_pesanan', 'selesai')->count(),
            'dibatalkan' => $orders->where('status_pesanan', 'dibatalkan')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'platforms', 'statusCounts'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Pesanan::findOrFail($id);
        $order->status_pesanan = $request->status_pesanan;
        $order->save();

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function updateResi(Request $request, $id)
    {
        $order = Pesanan::findOrFail($id);
        $order->no_resi = $request->no_resi;
        $order->status_pesanan = 'dikirim';
        $order->save();

        return back()->with('success', 'Nomor resi disimpan.');
    }

    public function exportTransactions()
    {
        $orders = Pesanan::with(['pelanggan', 'platform', 'pembayaran'])
            ->orderByDesc('created_at')
            ->get();

        $filename = 'transaksi-eure.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'id_pesanan',
                'tanggal',
                'pelanggan',
                'platform',
                'total_harga',
                'status_pesanan',
                'metode_pembayaran',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->id_pesanan,
                    $order->tanggal,
                    $order->pelanggan->nama_lengkap ?? $order->pelanggan->nama ?? '-',
                    $order->platform->nama_platform ?? '-',
                    $order->total_harga,
                    $order->status_pesanan,
                    $order->pembayaran->metode ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
