@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Pelanggan</h1>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
  @endif

  <form method="GET" action="{{ route('feature.pelanggan') }}" class="row mt-2" style="gap:.5rem; align-items:center;">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / no HP..." style="padding: 8px; border-radius: 20px; border: none;">
    <button class="btn">Cari</button>
    @if(request('q'))
      <a class="btn btn-ghost" href="{{ route('feature.pelanggan') }}">Reset</a>
    @endif
  </form>

  <div class="mt-2">
    <table class="table">
      <thead>
        <tr>
          <th style="width:56px">#</th>
          <th>Nama</th>
          <th style="width:160px">No HP</th>
          <th>Alamat</th>
          <th style="width:200px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pelanggans as $i => $p)
          <tr>
            <td>
              @php
                $rowNum = ($pelanggans instanceof \Illuminate\Pagination\LengthAwarePaginator)
                  ? $pelanggans->firstItem() + $i
                  : $i+1;
              @endphp
              {{ $rowNum }}
            </td>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->nomor_hp ?: '—' }}</td>
            <td>{{ $p->alamat ?: '—' }}</td>
            <td>
              <a href="{{ route('pelanggan.edit', $p) }}" class="btn btn-sm">Edit</a>
              <form action="{{ route('pelanggan.delete', $p) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus pelanggan?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">
              <div class="alert">Belum ada data. Klik <b>+ Tambah Pelanggan</b> untuk membuat.</div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- tampilkan pagination kalau controller pakai paginate() --}}
    @if($pelanggans instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="mt-2">{{ $pelanggans->links() }}</div>
    @endif
  </div>
</div>
@endsection
