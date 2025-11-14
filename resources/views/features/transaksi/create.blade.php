@extends('app')
@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Pembayaran Pesanan #{{ $pesanan->id }}</h1>
    <a href="{{ route('feature.transaksi') }}" class="btn">Kembali</a>
  </div>

  {{-- Info header --}}
  <div class="row mt-2" style="gap:1rem;">
    <div class="col">
      <div class="field"><label>Pelanggan</label><div>{{ $pesanan->pelanggan->nama ?? '-' }}</div></div>
    </div>
    <div class="col">
      <div class="field"><label>Meja</label><div>{{ $pesanan->meja->nama_meja ?? '-' }}</div></div>
    </div>
    <div class="col">
      <div class="field"><label>Total Tagihan</label><div><b>Rp {{ number_format($pesanan->total,0,',','.') }}</b></div></div>
    </div>
  </div>

  {{-- Detail item --}}
  <div class="mt-2">
    <table class="table">
      <thead>
        <tr><th style="width:56px">#</th><th>Menu</th><th style="width:90px">Qty</th><th style="width:160px">Subtotal</th></tr>
      </thead>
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

  {{-- Alert error --}}
  @if ($errors->any())
    <div class="alert alert-error mt-2">
      @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
  @endif

  {{-- Form bayar --}}
  <form action="{{ route('transaksi.store',$pesanan) }}" method="POST" class="form mt-2" autocomplete="off" novalidate>
    @csrf
    <div class="row" style="gap:1rem; align-items:flex-end;">
      <div class="field" style="min-width:240px;">
        <label for="total_bayar">Total Bayar</label>
        <input
          id="total_bayar"
          type="number"
          name="total_bayar"
          min="{{ $pesanan->total }}"
          value="{{ old('total_bayar') }}"
          required
          placeholder="{{ $pesanan->total }}"
        >
        <div class="mb-1" style="color:#6b7280; font-size:.85rem;">Masukkan jumlah uang dari pelanggan (≥ total).</div>
      </div>

      <div class="field" style="min-width:200px;">
        <label>Kembalian</label>
        <div id="kembalian" class="badge">Rp 0</div>
      </div>

      <div class="field">
        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
      </div>
    </div>
  </form>
</div>

<script>
(function(){
  const total = {{ (int)$pesanan->total }};
  const input = document.getElementById('total_bayar');
  const out   = document.getElementById('kembalian');

  const toIDR = (n) => 'Rp ' + (n||0).toLocaleString('id-ID');

  function refresh(){
    const bayar = parseInt(input.value || '0', 10);
    const back  = Math.max(0, bayar - total);
    out.textContent = toIDR(back);
  }

  input.addEventListener('input', refresh);
  refresh();
})();
</script>
@endsection
