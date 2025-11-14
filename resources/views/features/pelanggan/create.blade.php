@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Tambah Pelanggan</h1>
    <a href="{{ route('feature.pelanggan') }}" class="btn">← Kembali</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-error mt-2">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  <form action="{{ route('pelanggan.store') }}" method="POST" class="form mt-2" autocomplete="off" novalidate>
    @csrf

    <div class="field">
      <label for="nama">Nama</label>
      <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required placeholder="Nama pelanggan" autofocus>
    </div>

    <div class="field">
      <label for="nomor_hp">Nomor HP (opsional)</label>
      <input id="nomor_hp" type="text" name="nomor_hp" value="{{ old('nomor_hp') }}" placeholder="08xxxxxxxxxx">
    </div>

    <div class="field">
      <label for="alamat">Alamat (opsional)</label>
      <textarea id="alamat" name="alamat" placeholder="Alamat pelanggan...">{{ old('alamat') }}</textarea>
    </div>

    <div class="row" style="gap:.5rem;">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('feature.pelanggan') }}" class="btn">Batal</a>
    </div>
  </form>
</div>

<script>
  // UX: trim spasi berlebih
  (function(){
    const form = document.currentScript.previousElementSibling.querySelector('form');
    form.addEventListener('submit', function(){
      ['nama','nomor_hp'].forEach(n => {
        const el = form.querySelector(`[name="${n}"]`);
        if(el) el.value = el.value.trim();
      });
    });
  })();
</script>
@endsection
