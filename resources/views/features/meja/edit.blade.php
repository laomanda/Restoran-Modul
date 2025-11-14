@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Edit Meja</h1>
    <a href="{{ route('feature.meja') }}" class="btn">← Kembali</a>
  </div>

  {{-- Alert error --}}
  @if ($errors->any())
    <div class="alert alert-error mt-2">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  <form action="{{ route('meja.update', $meja) }}" method="POST" class="form mt-2" autocomplete="off" novalidate>
    @csrf @method('PUT')

    <div class="field">
      <label for="nama_meja">Nama Meja</label>
      <input
        id="nama_meja"
        type="text"
        name="nama_meja"
        value="{{ old('nama_meja', $meja->nama_meja) }}"
        required
        placeholder="Contoh: M-01 / VIP-A"
        autofocus
      >
    </div>

    <div class="field">
      <label for="status">Status</label>
      @php $val = old('status', $meja->status); @endphp
      <select id="status" name="status" required>
        <option value="kosong"    {{ $val==='kosong' ? 'selected' : '' }}>kosong</option>
        <option value="digunakan" {{ $val==='digunakan' ? 'selected' : '' }}>digunakan</option>
      </select>
      <div class="mb-1" style="color:#6b7280; font-size:.85rem;">
        @if($val==='digunakan')
          Tips: ubah ke <b>kosong</b> jika meja sudah selesai dipakai.
        @else
          Tips: set <b>digunakan</b> ketika meja ditempati pelanggan.
        @endif
      </div>
    </div>

    <div class="row" style="gap:.5rem;">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="{{ route('feature.meja') }}" class="btn">Batal</a>
    </div>
  </form>
</div>

{{-- UX kecil: trim spasi berlebih saat submit --}}
<script>
  (function(){
    const form = document.currentScript.previousElementSibling.querySelector('form');
    form.addEventListener('submit', function(){
      const nm = form.querySelector('input[name="nama_meja"]');
      if(nm){ nm.value = nm.value.trim(); }
    });
  })();
</script>
@endsection
