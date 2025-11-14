@extends('app')
@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Detail Pesanan #{{ $pesanan->id }}</h1>
    <a href="{{ route('feature.pesanan') }}" class="btn">Kembali</a>
  </div>

  <div class="mt-2">
    <div class="row" style="gap:1rem;">
      <div class="col">
        <div class="field"><label>Tanggal</label>
          <div>{{ $pesanan->created_at->format('Y-m-d H:i') }}</div>
        </div>
      </div>
      <div class="col">
        <div class="field"><label>Pelanggan</label>
          <div>{{ $pesanan->pelanggan->nama ?? '-' }}</div>
        </div>
      </div>
      <div class="col">
        <div class="field"><label>Meja</label>
          <div>{{ $pesanan->meja->nama_meja ?? '-' }}</div>
        </div>
      </div>
      <div class="col">
        <div class="field"><label>Status</label>
          @if($pesanan->status === 'sudah_bayar')
            <span class="badge badge-ok">sudah_bayar</span>
          @else
            <span class="badge badge-warn">belum_bayar</span>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="mt-2">
    <table class="table">
      <thead><tr><th style="width:56px">#</th><th>Menu</th><th style="width:90px">Qty</th><th style="width:160px">Subtotal</th></tr></thead>
      <tbody>
        @foreach($pesanan->detailPesanans as $i => $d)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $d->menu->nama_menu ?? '-' }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>{{ number_format($d->subtotal,0,',','.') }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr><th colspan="3">TOTAL</th><th>{{ number_format($pesanan->total,0,',','.') }}</th></tr>
      </tfoot>
    </table>
  </div>

  @if(auth()->user()->role === 'kasir' && $pesanan->status === 'belum_bayar')
    <div class="mt-2">
      <a href="{{ route('transaksi.create',$pesanan) }}" class="btn btn-primary">Proses Pembayaran</a>
    </div>
  @endif
</div>
@endsection
