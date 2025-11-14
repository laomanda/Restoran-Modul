<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Daftar Transaksi</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    *{ box-sizing:border-box; }
    body{ font-family: Arial, sans-serif; color:#111; background:#fff; margin:20px; }
    h1{ margin:0 0 8px; font-size:18px; }
    .meta{ color:#555; font-size:12px; margin-bottom:8px; }
    table{ width:100%; border-collapse:collapse; }
    th, td{ padding:8px 10px; border:1px solid #e5e7eb; font-size:12px; }
    thead th{ background:#f8fafc; text-align:left; }
    tfoot th, tfoot td{ font-weight:700; }
    @media print { @page { margin: 14mm } }
  </style>
</head>
<body onload="window.print(); setTimeout(()=>window.close(), 10);">
  <h1>Daftar Transaksi</h1>
  <div class="meta">Periode: <b>{{ $start ?? '—' }}</b> s/d <b>{{ $end ?? '—' }}</b></div>

  <table>
    <thead>
      <tr>
        <th style="width:56px">#</th>
        <th style="width:160px">Tanggal</th>
        <th>Pelanggan</th>
        <th style="width:120px">Meja</th>
        <th style="width:140px">Total Pesanan</th>
        <th style="width:140px">Total Bayar</th>
        <th style="width:120px">Kembalian</th>
        <th style="width:160px">Kasir</th>
      </tr>
    </thead>
    <tbody>
      @forelse($rows as $i => $t)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
          <td>{{ $t->pesanan->pelanggan->nama ?? '—' }}</td>
          <td>{{ $t->pesanan->meja->nama_meja ?? '—' }}</td>
          <td>{{ number_format($t->pesanan->total ?? 0,0,',','.') }}</td>
          <td>{{ number_format($t->total_bayar,0,',','.') }}</td>
          <td>{{ number_format($t->kembalian,0,',','.') }}</td>
          <td>{{ $t->kasir->name ?? '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="8">Tidak ada transaksi.</td></tr>
      @endforelse
    </tbody>
    <tfoot>
      <tr>
        <th colspan="5">TOTAL</th>
        <th>{{ number_format($grand_total,0,',','.') }}</th>
        <th colspan="2"></th>
      </tr>
    </tfoot>
  </table>
</body>
</html>
