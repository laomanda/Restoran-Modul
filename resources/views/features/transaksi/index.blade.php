@extends('app')
@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Transaksi (Kasir)</h1>

    <form method="GET" action="{{ route('feature.transaksi') }}" class="row" style="gap:.5rem; align-items:end;">
      <div class="field">
        <label for="start">Dari</label>
        <input id="start" type="date" name="start" value="{{ $start }}">
      </div>
      <div class="field">
        <label for="end">Sampai</label>
        <input id="end" type="date" name="end" value="{{ $end }}">
      </div>
      <div class="field">
        <button class="btn">Filter</button>
      </div>
      <div class="field">
        <a class="btn btn-ghost" href="{{ route('feature.transaksi') }}">Reset</a>
      </div>
      <div class="field">
        <a class="btn"
           href="{{ route('transaksi.print.all', request()->only('start','end')) }}"
           target="_blank" rel="noopener">
          🖨️ Cetak Transaksi
        </a>
      </div>
    </form>
  </div>

  @if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
  @endif
</div>

{{-- ===================== 1) MENUNGGU PEMBAYARAN ===================== --}}
<div class="card">
  <h2 class="mb-2">Menunggu Pembayaran</h2>
  <div class="mt-2">
    <table class="table">
      <thead>
        <tr>
          <th style="width:56px">#</th>
          <th style="width:160px">Tanggal</th>
          <th>Pelanggan</th>
          <th style="width:120px">Meja</th>
          <th style="width:160px">Total</th>
          <th style="width:140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pesanans as $i => $p)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $p->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $p->pelanggan->nama ?? '-' }}</td>
            <td>{{ $p->meja->nama_meja ?? '-' }}</td>
            <td>{{ number_format($p->total,0,',','.') }}</td>
            <td>
              <a class="btn btn-primary btn-sm" href="{{ route('transaksi.create',$p) }}">Bayar</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6"><div class="alert">Tidak ada pesanan menunggu pembayaran.</div></td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- ===================== 2) TRANSAKSI SUKSES ===================== --}}
<div class="card">
  <h2 class="mb-2">
    Transaksi Sukses
    <span class="badge" style="margin-left:.5rem;">
      Periode: <b>{{ $start ?: now()->toDateString() }}</b> s/d <b>{{ $end ?: now()->toDateString() }}</b>
    </span>
  </h2>
  <div class="mt-2">
    <table class="table">
      <thead>
        <tr>
          <th style="width:56px">#</th>
          <th style="width:160px">Tanggal</th>
          <th>Pelanggan</th>
          <th style="width:120px">Meja</th>
          <th style="width:140px">Total Bayar</th>
          <th style="width:120px">Kembalian</th>
          <th style="width:160px">Kasir</th>
          <th style="width:160px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transaksis as $i => $t)
          <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $t->pesanan->pelanggan->nama ?? '—' }}</td>
            <td>{{ $t->pesanan->meja->nama_meja ?? '—' }}</td>
            <td>{{ number_format($t->total_bayar,0,',','.') }}</td>
            <td>{{ number_format($t->kembalian,0,',','.') }}</td>
            <td>{{ $t->kasir->name ?? '—' }}</td>
            <td>
              <a class="btn btn-sm" href="{{ route('transaksi.print', $t) }}" target="_blank" rel="noopener">
                Struk
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8"><div class="alert">Belum ada transaksi pada periode ini.</div></td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- kecil: kunci rentang di sisi klien --}}
<script>
  (function(){
    const s=document.getElementById('start'), e=document.getElementById('end');
    if(s&&e){ s.addEventListener('change',()=>e.min=s.value||''); e.addEventListener('change',()=>s.max=e.value||''); if(s.value) e.min=s.value; if(e.value) s.max=e.value; }
  })();
</script>
@endsection
