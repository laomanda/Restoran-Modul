@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Edit Hidangan</h1>
    <a href="{{ route('feature.hidangan') }}" class="btn">Kembali</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-error mt-2">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  <form action="{{ route('hidangan.update', $menu) }}" method="POST" class="form mt-2" autocomplete="off" novalidate>
    @csrf @method('PUT')

    <div class="field">
      <label for="nama_menu">Nama Menu</label>
      <input id="nama_menu" type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}"
             required placeholder="Nama menu" autofocus>
    </div>

    <div class="field">
      <label for="harga">Harga</label>
      <input id="harga" type="number" name="harga" value="{{ old('harga', $menu->harga) }}" min="0" required>
      <div class="mb-1" style="color:#6b7280; font-size:.85rem;">Masukkan angka tanpa titik/koma.</div>
    </div>

    <div class="field">
      <label for="kategori">Kategori (opsional)</label>
      <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $menu->kategori) }}">
    </div>

    <div class="row" style="gap:.5rem;">
      <button type="submit" class="btn btn-primary">Update</button>
      <a href="{{ route('feature.hidangan') }}" class="btn">Batal</a>
    </div>
  </form>
</div>

<script>
  // UX kecil: trim & normalisasi harga
  (function(){
    const form = document.currentScript.previousElementSibling.querySelector('form');
    form.addEventListener('submit', function(){
      const nm = form.querySelector('input[name="nama_menu"]');
      const hg = form.querySelector('input[name="harga"]');
      if(nm) nm.value = nm.value.trim();
      if(hg && hg.value) hg.value = Math.max(0, parseInt(hg.value,10) || 0);
    });
  })();
</script>
@endsection
