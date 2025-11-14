@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Hidangan</h1>
    <a href="{{ route('hidangan.create') }}" class="btn btn-primary">+ Tambah Hidangan</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
  @endif

  {{-- filter cari --}}
  <form method="GET" action="{{ route('feature.hidangan') }}" class="row mt-2" style="gap:.5rem; align-items:center;">
    <input type="text" name="nama" placeholder="Cari nama menu..." value="{{ $nama ?? '' }}" style="padding: 8px; border-radius: 20px; border:none;">
    <button class="btn">Cari</button>
    @if(!empty($nama))
      <a class="btn btn-ghost" href="{{ route('feature.hidangan') }}">Reset</a>
    @endif
  </form>

  <div class="mt-2">
    <table class="table">
      <thead>
        <tr>
          <th style="width:56px">#</th>
          <th>Nama</th>
          <th style="width:160px">Harga</th>
          <th style="width:160px">Kategori</th>
          <th style="width:200px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($hidangans as $i => $h)
          <tr>
            <td>
              @php
                $rowNum = ($hidangans instanceof \Illuminate\Pagination\LengthAwarePaginator)
                  ? $hidangans->firstItem() + $i
                  : $i+1;
              @endphp
              {{ $rowNum }}
            </td>
            <td>{{ $h->nama_menu }}</td>
            <td>{{ number_format($h->harga,0,',','.') }}</td>
            <td>
              @if($h->kategori)
                <span class="badge">{{ $h->kategori }}</span>
              @else
                <span class="badge" style="opacity:.7">—</span>
              @endif
            </td>
            <td>
              <a class="btn btn-sm" href="{{ route('hidangan.edit', $h) }}">Edit</a>
              <form action="{{ route('hidangan.delete', $h) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus hidangan?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">
              <div class="alert">Belum ada data. Klik <b>+ Tambah Hidangan</b> untuk membuat.</div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- pagination jika controller pakai paginate() --}}
    @if($hidangans instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="mt-2">{{ $hidangans->links() }}</div>
    @endif
  </div>
</div>
@endsection
