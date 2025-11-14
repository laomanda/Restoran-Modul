@extends('app')
@section('content')
<div class="card">
  <div class="row" style="justify-content:space-between; align-items:center;">
    <h1>Buat Pesanan</h1>
    <a href="{{ route('feature.pesanan') }}" class="btn">← Kembali</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-error mt-2">
      @foreach ($errors->all() as $e)
        <div>{{ $e }}</div>
      @endforeach
    </div>
  @endif

  <form action="{{ route('pesanan.store') }}" method="POST" class="form mt-2" autocomplete="off" novalidate>
    @csrf

    <div class="row" style="gap:1rem;">
      <div class="col">
        <div class="field">
          <label for="id_pelanggan">Pelanggan</label>
          <select id="id_pelanggan" name="id_pelanggan" required>
            <option value="">-- pilih --</option>
            @foreach($pelanggans as $p)
              <option value="{{ $p->id }}" @selected(old('id_pelanggan')==$p->id)>{{ $p->nama }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="col">
        <div class="field">
          <label for="id_meja">Meja</label>
          <select id="id_meja" name="id_meja" required>
            <option value="">-- pilih --</option>
            @foreach($mejas as $m)
              <option value="{{ $m->id }}" @selected(old('id_meja')==$m->id)>
                {{ $m->nama_meja }} ({{ $m->status }})
              </option>
            @endforeach
          </select>
        </div>
      </div>
    </div>

    <hr class="mt-2 mb-2">

    <h3 class="mb-2">Item Menu</h3>
    <div id="items" class="mb-2" style="display:grid; gap:.5rem;">
      {{-- ROW TEMPLATE --}}
      <div class="row item-row" data-row="1" style="gap:.5rem; align-items:center;">
        <select name="id_menu[]" required style="min-width:260px;">
          <option value="">-- menu --</option>
          @foreach($menus as $mn)
            <option value="{{ $mn->id }}"
              data-harga="{{ (int)$mn->harga }}">
              {{ $mn->nama_menu }} - {{ number_format($mn->harga,0,',','.') }}
            </option>
          @endforeach
        </select>
        <input type="number" name="jumlah[]" value="1" min="1" required style="width:90px;">
        <span class="badge" data-subtotal>Rp 0</span>
        <button type="button" class="btn btn-ghost btn-sm" onclick="removeRow(this)">Hapus</button>
      </div>
    </div>

    <div class="row" style="gap:.5rem;">
      <button type="button" class="btn" onclick="addRow()">+ Tambah Item</button>
      <div style="margin-left:auto; font-weight:700;">
        Total Perkiraan: <span id="grand" class="badge">Rp 0</span>
      </div>
    </div>

    <div class="row mt-2" style="gap:.5rem;">
      <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
      <a href="{{ route('feature.pesanan') }}" class="btn">Batal</a>
    </div>
  </form>
</div>

<script>
(function(){
  const wrap = document.getElementById('items');
  const currency = n => 'Rp ' + (n||0).toLocaleString('id-ID');

  function recalcRow(row){
    const select = row.querySelector('select[name="id_menu[]"]');
    const qty = parseInt(row.querySelector('input[name="jumlah[]"]').value || '0', 10);
    const harga = parseInt(select?.selectedOptions[0]?.dataset?.harga || '0', 10);
    const subtotalEl = row.querySelector('[data-subtotal]');
    const sub = Math.max(0, harga * Math.max(1, qty));
    if(subtotalEl) subtotalEl.textContent = currency(sub);
    return sub;
  }

  function recalcAll(){
    let total = 0;
    wrap.querySelectorAll('.item-row').forEach(r => total += recalcRow(r));
    document.getElementById('grand').textContent = currency(total);
  }

  window.addRow = function(){
    const first = wrap.querySelector('.item-row');
    const clone = first.cloneNode(true);
    // reset nilai
    clone.querySelector('select[name="id_menu[]"]').selectedIndex = 0;
    clone.querySelector('input[name="jumlah[]"]').value = 1;
    clone.querySelector('[data-subtotal]').textContent = 'Rp 0';
    wrap.appendChild(clone);
  }

  window.removeRow = function(btn){
    const rows = wrap.querySelectorAll('.item-row');
    if(rows.length <= 1){ return; } // minimal 1 baris
    btn.closest('.item-row').remove();
    recalcAll();
  }

  // listeners
  wrap.addEventListener('change', e => {
    if(e.target.matches('select[name="id_menu[]"], input[name="jumlah[]"]')){
      recalcAll();
    }
  });

  // trim input sebelum submit
  const form = document.currentScript.previousElementSibling.querySelector('form');
  form.addEventListener('submit', function(){
    // nothing special; server akan hitung total asli
  });

  // init
  recalcAll();
})();
</script>
@endsection
