<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $role = auth()->user()->role;
        $today = Carbon::today();

        switch ($role) {
            case 'admin':
                $data = [
                    'total_meja'      => Meja::count(),
                    'meja_kosong'     => Meja::where('status','kosong')->count(),
                    'total_menu'      => Menu::count(),
                    'total_pelanggan' => Pelanggan::count(),
                    'pesanan_hari_ini'=> Pesanan::whereDate('created_at',$today)->count(),
                    'trx_hari_ini'    => Transaksi::whereDate('created_at',$today)->count(),
                ];
                return view('dashboard.admin', $data);

            case 'waiter':
                $data = [
                    'meja_kosong'     => Meja::where('status','kosong')->count(),
                    'total_menu'      => Menu::count(),
                    'total_pelanggan' => Pelanggan::count(),
                    'pesanan_belum'   => Pesanan::where('status','belum_bayar')->count(),
                ];
                return view('dashboard.waiter', $data);

            case 'kasir':
                $data = [
                    'pesanan_belum' => Pesanan::where('status','belum_bayar')->count(),
                    'trx_hari_ini'  => Transaksi::whereDate('created_at',$today)->count(),
                    'omset_hari_ini'=> (int) Transaksi::whereDate('created_at',$today)->sum('total_bayar'),
                ];
                return view('dashboard.kasir', $data);

            case 'owner':
                $startMonth = $today->copy()->startOfMonth();
                $data = [
                    'omset_hari_ini'  => (int) Transaksi::whereDate('created_at',$today)->sum('total_bayar'),
                    'omset_bulan_ini' => (int) Transaksi::whereBetween('created_at', [$startMonth, $today->copy()->endOfDay()])->sum('total_bayar'),
                    'jumlah_transaksi'=> Transaksi::whereBetween('created_at', [$startMonth, $today->copy()->endOfDay()])->count(),
                ];
                return view('dashboard.owner', $data);

            default:
                // fallback sederhana
                return view('dashboard.blank');
        }
    }
}
