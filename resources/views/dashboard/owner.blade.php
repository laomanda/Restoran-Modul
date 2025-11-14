@extends('app')
@section('content')
<div class="row">
  <div class="card col"><h3>Omset Hari Ini</h3><div class="mt-2" style="font-size:28px;font-weight:800">Rp {{ number_format($omset_hari_ini,0,',','.') }}</div></div>
  <div class="card col"><h3>Omset Bulan Ini</h3><div class="mt-2" style="font-size:28px;font-weight:800">Rp {{ number_format($omset_bulan_ini,0,',','.') }}</div></div>
  <div class="card col"><h3>Jumlah Transaksi (bulan)</h3><div class="mt-2" style="font-size:28px;font-weight:800">{{ $jumlah_transaksi }}</div></div>
</div>
<div class="card mt-2">
  <h3>Aksi Cepat</h3>
  <div class="row mt-2">
    <a class="btn" href="{{ route('feature.laporan') }}">Lihat Laporan</a>
  </div>
</div>
@endsection
