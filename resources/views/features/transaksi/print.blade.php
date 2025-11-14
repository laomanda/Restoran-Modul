<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Struk #{{ $trx->id }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    *{ box-sizing:border-box; }
    body{ font-family: Arial, sans-serif; color:#111; background:#fff; margin:0; }
    .paper{
      width: 320px; /* lebar kasir 58/80mm kira2 */
      margin: 0 auto;
      padding: 12px 14px;
    }
    h1{ font-size:16px; margin:0 0 6px; text-align:center; }
    .meta{ font-size:12px; margin-bottom:8px; }
    table{ width:100%; border-collapse:collapse; font-size:12px; }
    th, td{ padding:4px 0; text-align:left; }
    tfoot th, tfoot td{ border-top:1px dashed #999; padding-top:6px; }
    .right{ text-align:right; }
    .center{ text-align:center; }
    @media print { @page { margin: 6mm } body{ margin:0 } }
  </style>
</head>
<body onload="window.print(); setTimeout(()=>window.close(), 10);">
  <div class="paper">
    <h1>STRUK PEMBAYARAN</h1>
    <div class="meta">
      No: <b>#{{ $trx->id }}</b><br>
      Tgl: {{ $trx->created_at->format('Y-m-d H:i') }}<br>
      Kasir: {{ $trx->kasir->name ?? '-' }}<br>
      Pelanggan: {{ $pesanan->pelanggan->nama ?? '-' }} / Meja: {{ $pesanan->meja->nama_meja ?? '-' }}
    </div>

    <table>
      <thead>
        <tr><th>Item</th><th class="right">Qty</th><th class="right">Subtotal</th></tr>
      </thead>
      <tbody>
        @foreach($pesanan->detailPesanans as $d)
          <tr>
            <td>{{ $d->menu->nama_menu ?? '-' }}</td>
            <td class="right">{{ $d->jumlah }}</td>
            <td class="right">{{ number_format($d->subtotal,0,',','.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr><th colspan="2">Total</th><th class="right">{{ number_format($pesanan->total,0,',','.') }}</th></tr>
        <tr><td colspan="2">Bayar</td><td class="right">{{ number_format($trx->total_bayar,0,',','.') }}</td></tr>
        <tr><td colspan="2">Kembali</td><td class="right">{{ number_format($trx->kembalian,0,',','.') }}</td></tr>
      </tfoot>
    </table>

    <p class="center" style="margin-top:10px;">Terima kasih 🙏</p>
  </div>
</body>
</html>
