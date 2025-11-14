<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Transaksi;
use App\Models\Pesanan;
use App\Models\Pelanggan;
use App\Models\Menu;
use App\Models\Meja;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    /* ========== MEJA ========== */
    public function meja_index(Request $request)
    {
        $q = $request->query('q');
        $status = $request->query('status'); // kosong|digunakan

        $mejas = Meja::when($q, fn($x) => $x->where('nama_meja', 'like', "%{$q}%"))
            ->when(in_array($status, ['kosong', 'digunakan']), fn($x) => $x->where('status', $status))
            ->orderBy('nama_meja')
            ->paginate(10)
            ->withQueryString();

        // pelanggans hanya buat waiter (untuk assign)
        $pelanggans = null;
        if (auth()->user()->role === 'waiter') {
            $pelanggans = \App\Models\Pelanggan::orderBy('nama')->get(['id', 'nama']);
        }

        return view('features.meja.index', compact('mejas', 'pelanggans', 'q', 'status'));
    }

    public function meja_create_view()
    {
        return view('features.meja.create');
    }

    public function meja_store(Request $request)
    {
        $data = $request->validate([
            'nama_meja' => 'required|string|max:100|unique:mejas,nama_meja',
            'status'    => 'required|in:kosong,digunakan',
        ]);

        Meja::create($data);
        return redirect()->route('feature.meja')->with('success', 'Meja berhasil dibuat');
    }

    public function meja_edit_view(Meja $meja)
    {
        return view('features.meja.edit', compact('meja'));
    }

    public function meja_update(Request $request, Meja $meja)
    {
        $data = $request->validate([
            'nama_meja' => 'required|string|max:100|unique:mejas,nama_meja,' . $meja->id,
            'status'    => 'required|in:kosong,digunakan',
        ]);

        $meja->update($data);
        return redirect()->route('feature.meja')->with('success', 'Meja berhasil diupdate');
    }

    public function meja_delete(Meja $meja)
    {
        $meja->delete();
        return redirect()->route('feature.meja')->with('success', 'Meja dihapus');
    }

    // Assign/Unassign Pelanggan ke Meja (waiter)
    public function meja_assign_pelanggan(Request $request, Meja $meja)
    {
        $data = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggans,id',
        ]);

        // bikin pesanan kosong (opsional) atau cukup set status meja saja
        // Minimal sesuai permintaan: tandai meja digunakan
        $meja->update(['status' => 'digunakan']);

        // Optional: kalau butuh catat relasi, bikin pesanan draft
        Pesanan::firstOrCreate(
            ['id_pelanggan' => $data['id_pelanggan'], 'id_meja' => $meja->id, 'status' => 'belum_bayar'],
            ['total' => 0]
        );

        return back()->with('success', 'Pelanggan ditempatkan di meja');
    }

    public function meja_unassign_pelanggan(Meja $meja)
    {
        $meja->update(['status' => 'kosong']);
        return back()->with('success', 'Meja dikosongkan');
    }

    /* ========== HIDANGAN / MENU ========== */
    public function hidangan_index(Request $request)
    {
        $nama = $request->query('nama', '');
        $hidangans = Menu::when($nama, fn($q) => $q->where('nama_menu', 'like', "%{$nama}%"))
            ->orderBy('nama_menu')
            ->get();

        return view('features.hidangan.index', compact('hidangans', 'nama'));
    }

    public function hidangan_create_view()
    {
        return view('features.hidangan.create');
    }

    public function hidangan_store(Request $request)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:150',
            'harga'     => 'required|integer|min:0',
            'kategori'  => 'nullable|string|max:100',
        ]);

        Menu::create($data);
        return redirect()->route('feature.hidangan')->with('success', 'Menu dibuat');
    }

    public function hidangan_edit_view(Menu $menu)
    {
        return view('features.hidangan.edit', compact('menu'));
    }

    public function hidangan_update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'nama_menu' => 'required|string|max:150',
            'harga'     => 'required|integer|min:0',
            'kategori'  => 'nullable|string|max:100',
        ]);

        $menu->update($data);
        return redirect()->route('feature.hidangan')->with('success', 'Menu diupdate');
    }

    public function hidangan_delete(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('feature.hidangan')->with('success', 'Menu dihapus');
    }

    /* ========== PELANGGAN ========== */
    public function pelanggan_index()
    {
        $q = request('q');
        $pelanggans = Pelanggan::when(
            $q,
            fn($x) =>
            $x->where('nama', 'like', "%$q%")->orWhere('nomor_hp', 'like', "%$q%")
        )->orderBy('nama')->paginate(10)->withQueryString();

        return view('features.pelanggan.index', compact('pelanggans'));
    }

    public function pelanggan_create_view()
    {
        return view('features.pelanggan.create');
    }

    public function pelanggan_store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:150',
            'nomor_hp'  => 'nullable|string|max:30',
            'alamat'    => 'nullable|string',
        ]);

        Pelanggan::create($data);
        return redirect()->route('feature.pelanggan')->with('success', 'Pelanggan dibuat');
    }

    public function pelanggan_edit_view(Pelanggan $pelanggan)
    {
        return view('features.pelanggan.edit', compact('pelanggan'));
    }

    public function pelanggan_update(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate([
            'nama'      => 'required|string|max:150',
            'nomor_hp'  => 'nullable|string|max:30',
            'alamat'    => 'nullable|string',
        ]);

        $pelanggan->update($data);
        return redirect()->route('feature.pelanggan')->with('success', 'Pelanggan diupdate');
    }

    public function pelanggan_delete(Pelanggan $pelanggan)
    {
        $pelanggan->delete();
        return redirect()->route('feature.pelanggan')->with('success', 'Pelanggan dihapus');
    }

    /* ========== PESANAN (ORDER) ========== */
    public function pesanan_index()
    {
        $pesanans = Pesanan::with(['pelanggan', 'meja'])
            ->latest()->get();
        return view('features.pesanan.index', compact('pesanans'));
    }

    public function pesanan_create_view()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        $mejas = Meja::orderBy('nama_meja')->get();
        $menus = Menu::orderBy('nama_menu')->get();
        return view('features.pesanan.create', compact('pelanggans', 'mejas', 'menus'));
    }

    public function pesanan_store(Request $r)
    {
        $dataHeader = $r->validate([
            'id_pelanggan'   => 'required|exists:pelanggans,id',
            'id_meja'        => 'required|exists:mejas,id',
            // detail arrays
            'id_menu'        => 'required|array|min:1',
            'id_menu.*'      => 'required|exists:menus,id',
            'jumlah'         => 'required|array|min:1',
            'jumlah.*'       => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($dataHeader, $r) {
            // buat pesanan header (draft)
            $pesanan = Pesanan::create([
                'id_pelanggan' => $dataHeader['id_pelanggan'],
                'id_meja'      => $dataHeader['id_meja'],
                'status'       => 'belum_bayar',
                'total'        => 0,
            ]);

            $total = 0;
            $idMenus = $dataHeader['id_menu'];
            $jumlahs = $dataHeader['jumlah'];

            foreach ($idMenus as $idx => $idMenu) {
                $menu = Menu::findOrFail($idMenu);
                $qty  = (int) $jumlahs[$idx];
                $sub  = $menu->harga * $qty;

                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id,
                    'id_menu'    => $menu->id,
                    'jumlah'     => $qty,
                    'subtotal'   => $sub,
                ]);

                $total += $sub;
            }

            // update total + tandai meja digunakan
            $pesanan->update(['total' => $total]);
            Meja::where('id', $dataHeader['id_meja'])->update(['status' => 'digunakan']);
        });

        return redirect()->route('feature.pesanan')->with('success', 'Pesanan dibuat');
    }

    public function pesanan_show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'meja', 'detailPesanans.menu']);
        return view('features.pesanan.show', compact('pesanan'));
    }

    public function pesanan_delete(Pesanan $pesanan)
    {
        // kalau pesanan dihapus, pastiin meja dikosongkan kalau belum bayar
        if ($pesanan->status === 'belum_bayar') {
            $pesanan->meja?->update(['status' => 'kosong']);
        }
        $pesanan->detailPesanans()->delete();
        $pesanan->delete();
        return back()->with('success', 'Pesanan dihapus');
    }

    /* ========== TRANSAKSI (KASIR) ========== */
    public function transaksi_index(Request $r)
    {
        $start = $r->query('start');
        $end   = $r->query('end');


        $pesanans = Pesanan::with(['pelanggan', 'meja'])
            ->where('status', 'belum_bayar')
            ->orderByDesc('created_at')
            ->get();

        $trx = Transaksi::with(['pesanan.pelanggan', 'pesanan.meja', 'kasir'])
            ->orderByDesc('created_at');

        if ($start) $trx->whereDate('created_at', '>=', $start);
        if ($end)   $trx->whereDate('created_at', '<=', $end);
        if (!$start && !$end) {
            $trx->whereDate('created_at', now()->toDateString());
        }

        $transaksis = $trx->get();

        return view('features.transaksi.index', compact('pesanans', 'transaksis', 'start', 'end'));
    }

    public function transaksi_create_view(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'meja', 'detailPesanans.menu']);
        return view('features.transaksi.create', compact('pesanan'));
    }

    public function transaksi_store(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'total_bayar' => ['required', 'integer', 'min:' . $pesanan->total],
        ]);

        $transaksi = DB::transaction(function () use ($request, $pesanan) {
            // simpan transaksi
            $trx = Transaksi::create([
                'id_pesanan'  => $pesanan->id,
                'id_kasir'    => auth()->id(),
                'total_bayar' => (int) $request->total_bayar,
                'kembalian'   => (int) $request->total_bayar - (int) $pesanan->total,
            ]);

            // update pesanan & meja
            $pesanan->update(['status' => 'sudah_bayar']);
            if ($pesanan->id_meja) {
                Meja::where('id', $pesanan->id_meja)->update(['status' => 'kosong']);
            }

            return $trx;
        });

        // langsung arahkan ke halaman struk (akan auto-print)
        return redirect()->route('transaksi.print', $transaksi);
    }

    /* ========== LAPORAN (ADMIN & OWNER) ========== */
    public function laporan_index(Request $r)
    {
        $start = $r->query('start'); // format: YYYY-MM-DD
        $end   = $r->query('end');   // format: YYYY-MM-DD

        $q = Transaksi::with(['pesanan.pelanggan', 'pesanan.meja', 'kasir'])->orderBy('created_at', 'desc');

        if ($start) $q->whereDate('created_at', '>=', $start);
        if ($end)   $q->whereDate('created_at', '<=', $end);

        $rows = $q->get();

        // ringkas total penjualan
        $grand_total = $rows->sum(fn($t) => $t->pesanan?->total ?? 0);

        return view('features.laporan.index', compact('rows', 'start', 'end', 'grand_total'));
    }

    public function laporan_print(Request $r)
    {
        $start = $r->query('start');
        $end   = $r->query('end');

        $q = Transaksi::with(['pesanan.pelanggan', 'pesanan.meja', 'kasir'])
            ->orderBy('created_at', 'desc');
        if ($start) $q->whereDate('created_at', '>=', $start);
        if ($end)   $q->whereDate('created_at', '<=', $end);

        $rows = $q->get();
        $grand_total = $rows->sum(fn($t) => $t->pesanan?->total ?? 0);

        return view('features.laporan.print', compact('rows', 'start', 'end', 'grand_total'));
    }

    public function transaksi_print(Transaksi $transaksi)
    {
        $transaksi->load(['pesanan.detailPesanans.menu', 'pesanan.pelanggan', 'pesanan.meja', 'kasir']);
        return view('features.transaksi.print', [
            'trx' => $transaksi,
            'pesanan' => $transaksi->pesanan,
        ]);
    }

    // ==== PRINT: semua transaksi (default: hari ini; bisa pakai ?start=YYYY-MM-DD&end=YYYY-MM-DD) ====
    public function transaksi_print_all(Request $r)
    {
        $start = $r->query('start');
        $end   = $r->query('end');

        // default: hari ini
        if (!$start && !$end) {
            $start = now()->toDateString();
            $end   = now()->toDateString();
        }

        $q = Transaksi::with(['pesanan.pelanggan', 'pesanan.meja', 'kasir'])->orderBy('created_at', 'desc');
        if ($start) $q->whereDate('created_at', '>=', $start);
        if ($end)   $q->whereDate('created_at', '<=', $end);

        $rows = $q->get();

        return view('features.transaksi.print_all', [
            'rows'  => $rows,
            'start' => $start,
            'end'   => $end,
            'grand_total' => (int) $rows->sum('total_bayar'),
        ]);
    }
}
