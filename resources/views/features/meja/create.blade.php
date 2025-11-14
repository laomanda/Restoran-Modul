@extends('app')

@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Tambah Meja</h1>
    <a href="{{ route('feature.meja') }}" class="btn">Kembali</a>
  </div>

  {{-- Alert error --}}
  @if ($errors->any())
    <div class="alert alert-error mt-2">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  <form action="{{ route('meja.store') }}" method="POST" class="form mt-2" autocomplete="off" novalidate>
    @csrf

    <div class="field">
      <label for="nama_meja">Nama Meja</label>
      <input
        id="nama_meja"
        type="text"
        name="nama_meja"
        value="{{ old('nama_meja') }}"
        required
        placeholder="Contoh: M-01 / VIP-A"
        autofocus
      >
    </div>

    <div class="field">
      <label for="status">Status</label>
      @php $val = old('status','kosong'); @endphp
      <select id="status" name="status" required>
        <option value="kosong"   {{ $val==='kosong' ? 'selected' : '' }}>kosong</option>
        <option value="digunakan"{{ $val==='digunakan' ? 'selected' : '' }}>digunakan</option>
      </select>
    </div>

    <div class="row" style="gap:.5rem;">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('feature.meja') }}" class="btn">Batal</a>
    </div>
  </form>
</div>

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
