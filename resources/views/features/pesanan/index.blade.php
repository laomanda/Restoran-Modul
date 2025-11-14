@extends('app')
@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Pesanan</h1>
    <a href="{{ route('pesanan.create') }}" class="btn btn-primary">+ Buat Pesanan</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
  @endif

  <div class="mt-2">
    <table class="table">
      <thead>
        <tr>
          <th style="width:56px">#</th>
          <th style="width:160px">Tanggal</th>
          <th>Pelanggan</th>
          <th style="width:120px">Meja</th>
          <th style="width:140px">Status</th>
          <th style="width:140px">Total</th>
          <th style="width:200px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pesanans as $i => $p)
          <tr>
            <td>
              @php
                $rowNum = ($pesanans instanceof \Illuminate\Pagination\LengthAwarePaginator)
                  ? $pesanans->firstItem() + $i
                  : $i+1;
              @endphp
              {{ $rowNum }}
            </td>
            <td>{{ $p->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $p->pelanggan->nama ?? '-' }}</td>
            <td>{{ $p->meja->nama_meja ?? '-' }}</td>
            <td>
              @if($p->status === 'sudah_bayar')
                <span class="badge badge-ok">sudah_bayar</span>
              @else
                <span class="badge badge-warn">belum_bayar</span>
              @endif
            </td>
            <td>{{ number_format($p->total,0,',','.') }}</td>
            <td>
              <a class="btn btn-sm" href="{{ route('pesanan.show',$p) }}">Detail</a>
              <form action="{{ route('pesanan.delete',$p) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm"
                        {{ $p->status==='sudah_bayar' ? 'disabled title=Tidak bisa hapus setelah bayar' : '' }}
                        onclick="return confirm('Hapus pesanan?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7">
              <div class="alert">Belum ada pesanan. Klik <b>+ Buat Pesanan</b> untuk membuat.</div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    @if($pesanans instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="mt-2">{{ $pesanans->links() }}</div>
    @endif
  </div>
</div>
@endsection
