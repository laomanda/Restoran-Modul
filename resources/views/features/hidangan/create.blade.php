@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Tambah Hidangan</h1>
    <a href="{{ route('feature.hidangan') }}" class="btn"> Kembali</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-error mt-2">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  <form action="{{ route('hidangan.store') }}" method="POST" class="form mt-2" autocomplete="off" novalidate>
    @csrf

    <div class="field">
      <label for="nama_menu">Nama Menu</label>
      <input id="nama_menu" type="text" name="nama_menu" value="{{ old('nama_menu') }}"
             required placeholder="Contoh: Nasi Goreng Spesial" autofocus>
    </div>

    <div class="field">
      <label for="harga">Harga</label>
      <input id="harga" type="number" name="harga" value="{{ old('harga') }}" min="0" required placeholder="Contoh: 25000">
    </div>

    <div class="field">
      <label for="kategori">Kategori (opsional)</label>
      <input id="kategori" type="text" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Makanan / Minuman">
    </div>

    <div class="row" style="gap:.5rem;">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('feature.hidangan') }}" class="btn">Batal</a>
    </div>
  </form>
</div>

<script>
  // UX kecil: trim spasi & normalisasi harga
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
