@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Meja</h1>
    @if(auth()->user()->role === 'admin')
      <a href="{{ route('meja.create') }}" class="btn btn-primary">+ Tambah Meja</a>
    @endif
  </div>

  {{-- alert sukses --}}
  @if(session('success'))
    <div class="alert alert-success mt-2">{{ session('success') }}</div>
  @endif

  {{-- filter bar --}}
  <form method="GET" class="row mt-2" style="gap:.5rem; align-items:center;">
    <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama meja..."  style="padding: 8px; border-radius: 20px; border:none;"/>
    <select name="status" style="padding: 6px; margin: 2px; border: 1px solid #6b7280; border-radius: 20px;">
      <option value="">Semua status</option>
      <option value="kosong" {{ ($status ?? '')==='kosong' ? 'selected' : '' }}>kosong</option>
      <option value="digunakan" {{ ($status ?? '')==='digunakan' ? 'selected' : '' }}>digunakan</option>
    </select>
    <button class="btn">Filter</button>
    @if($q || $status)
      <a class="btn btn-ghost" href="{{ route('feature.meja') }}">Reset</a>
    @endif
  </form>

  <div class="mt-2">
    <table class="table">
      <thead>
        <tr>
          <th style="width:56px">#</th>
          <th>Nama Meja</th>
          <th style="width:140px">Status</th>
          <th style="width:220px">Aksi</th>
          @if(isset($pelanggans)) {{-- hanya waiter --}}
            <th style="min-width:320px">Assign Pelanggan</th>
          @endif
        </tr>
      </thead>
      <tbody>
        @forelse($mejas as $i => $m)
          <tr>
            <td>{{ ($mejas instanceof \Illuminate\Pagination\LengthAwarePaginator) ? $mejas->firstItem() + $i : $i+1 }}</td>
            <td>{{ $m->nama_meja }}</td>
            <td>
              @if($m->status === 'digunakan')
                <span class="badge badge-warn">digunakan</span>
              @else
                <span class="badge badge-ok">kosong</span>
              @endif
            </td>
            <td>
              @if(auth()->user()->role === 'admin')
                <a class="btn btn-sm" href="{{ route('meja.edit', $m) }}">Edit</a>

                {{-- lock hapus saat meja sedang digunakan --}}
                <form action="{{ route('meja.delete', $m) }}" method="POST" style="display:inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-danger btn-sm"
                          {{ $m->status === 'digunakan' ? 'disabled title=Tidak bisa hapus saat digunakan' : '' }}
                          onclick="return confirm('Hapus meja?')">Hapus</button>
                </form>
              @else
                <span class="badge">—</span>
              @endif
            </td>

            @if(isset($pelanggans)) {{-- waiter only --}}
              <td>
                @if($m->status === 'kosong')
                  <form action="{{ route('meja.assign', $m) }}" method="POST" style="display:inline-flex; gap:.4rem; align-items:center;">
                    @csrf @method('PATCH')
                    <label class="mb-1" style="font-size:.85rem;color:#6b7280;">Pelanggan</label>
                    <select name="id_pelanggan" required>
                      <option value="">-- pilih --</option>
                      @foreach($pelanggans as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                      @endforeach
                    </select>
                    <button class="btn btn-sm">Taruh</button>
                  </form>
                @else
                  <form action="{{ route('meja.unassign', $m) }}" method="POST" style="display:inline">
                    @csrf @method('PATCH')
                    <button class="btn btn-ghost btn-sm">Kosongkan</button>
                  </form>
                @endif
              </td>
            @endif
          </tr>
        @empty
          <tr>
            <td colspan="{{ isset($pelanggans) ? 5 : 4 }}">
              <div class="alert">Belum ada data. @if(auth()->user()->role==='admin') Klik <b>+ Tambah Meja</b> untuk membuat.@endif</div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>

    {{-- pagination jika pakai paginate() --}}
    @if($mejas instanceof \Illuminate\Pagination\LengthAwarePaginator)
      <div class="mt-2">{{ $mejas->links() }}</div>
    @endif
  </div>
</div>

<style>

</style>
@endsection
