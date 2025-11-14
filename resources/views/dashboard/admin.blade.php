@extends('app')
@section('content')
<div class="row">
  <div class="card col"><h3>Total Meja</h3><div class="mt-2" style="font-size:28px;font-weight:800">{{ $total_meja }}</div><div class="muted">Kosong: {{ $meja_kosong }}</div></div>
  <div class="card col"><h3>Menu</h3><div class="mt-2" style="font-size:28px;font-weight:800">{{ $total_menu }}</div></div>
  <div class="card col"><h3>Pelanggan</h3><div class="mt-2" style="font-size:28px;font-weight:800">{{ $total_pelanggan }}</div></div>
  <div class="card col"><h3>Pesanan Hari Ini</h3><div class="mt-2" style="font-size:28px;font-weight:800">{{ $pesanan_hari_ini }}</div></div>
  <div class="card col"><h3>Transaksi Hari Ini</h3><div class="mt-2" style="font-size:28px;font-weight:800">{{ $trx_hari_ini }}</div></div>
</div>
<div class="card mt-2">
  <h3>Aksi Cepat</h3>
  <div class="row mt-2">
    <a class="btn" href="{{ route('feature.meja') }}">Kelola Meja</a>
    <a class="btn" href="{{ route('feature.hidangan') }}">Kelola Hidangan</a>
    <a class="btn" href="{{ route('feature.laporan') }}">Laporan</a>
  </div>
</div>
@endsection
