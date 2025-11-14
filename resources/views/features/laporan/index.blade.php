@extends('app')
@section('content')
    @php
        abort_unless(in_array(Auth::user()->role, ['admin', 'owner', 'waiter']), 403);
    @endphp
    <div class="card">
        <div class="row" style="justify-content:space-between; align-items:center;">
            <h1>Laporan Transaksi</h1>
            @if (($rows instanceof \Illuminate\Support\Collection ? $rows->count() : count($rows)) > 0)
                <a class="btn" href="{{ route('feature.laporan.print', request()->only('start', 'end')) }}" target="_blank"
                    rel="noopener">
                    🖨️ Cetak
                </a>
            @endif
        </div>

        {{-- Filter tanggal --}}
        <form method="GET" action="{{ route('feature.laporan') }}" class="row mt-2" style="gap:.5rem; align-items:end;">
            <div class="field">
                <label for="start">Dari</label>
                <input id="start" type="date" name="start" value="{{ $start }}">
            </div>
            <div class="field">
                <label for="end">Sampai</label>
                <input id="end" type="date" name="end" value="{{ $end }}">
            </div>
            <div class="field">
                <button class="btn">Filter</button>
            </div>
            @if ($start || $end)
                <div class="field"><a class="btn btn-ghost" href="{{ route('feature.laporan') }}">Reset</a></div>
            @endif
        </form>

        {{-- >>>>>>> AREA YANG DICETAK <<<<<<< --}}
        <div id="print-area" class="mt-2">
            <div style="margin-bottom:.75rem;">
                <div style="font-weight:700; font-size:1.1rem;">Laporan Transaksi</div>
                <div style="color:#6b7280; font-size:.9rem;">
                    Periode:
                    <b>{{ $start ?: '—' }}</b> s/d <b>{{ $end ?: '—' }}</b>
                </div>
                <div style="margin-top:.25rem;"><b>Grand Total:</b> Rp {{ number_format($grand_total, 0, ',', '.') }}</div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th style="width:56px">#</th>
                        <th style="width:160px">Tanggal</th>
                        <th>Pelanggan</th>
                        <th style="width:120px">Meja</th>
                        <th style="width:140px">Total Pesanan</th>
                        <th style="width:140px">Total Bayar</th>
                        <th style="width:120px">Kembalian</th>
                        <th style="width:160px">Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $t)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $t->pesanan->pelanggan->nama ?? '—' }}</td>
                            <td>{{ $t->pesanan->meja->nama_meja ?? '—' }}</td>
                            <td>{{ number_format($t->pesanan->total ?? 0, 0, ',', '.') }}</td>
                            <td>{{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                            <td>{{ number_format($t->kembalian, 0, ',', '.') }}</td>
                            <td>{{ $t->kasir->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // validasi rentang tanggal kecil
        (function() {
            const start = document.getElementById('start');
            const end = document.getElementById('end');
            if (start && end) {
                start.addEventListener('change', () => {
                    end.min = start.value || '';
                });
                end.addEventListener('change', () => {
                    start.max = end.value || '';
                });
                if (start.value) end.min = start.value;
                if (end.value) start.max = end.value;
            }
        })();

        // CETAK: buka window baru berisi #print-area saja
        function printReport() {
            const node = document.getElementById('print-area');
            if (!node) return;

            const title = 'Laporan Transaksi';
            const w = window.open('', '_blank', 'noopener,noreferrer');
            const styles = `
      <style>
        *{ box-sizing:border-box; }
        body{ font-family: Arial, sans-serif; color:#111827; margin:20px; }
        h1{ margin:0 0 12px; font-size:18px; }
        .muted{ color:#6b7280; font-size:12px; margin-bottom:8px; }
        table{ width:100%; border-collapse:collapse; }
        th, td{ padding:8px 10px; border:1px solid #e5e7eb; font-size:12px; }
        thead th{ background:#f8fafc; text-align:left; }
        @page { margin: 16mm; }
        @media print {
          .no-print { display:none; }
        }
      </style>
    `;
            w.document.write(
                `<!DOCTYPE html><html><head><meta charset="utf-8"><title>${title}</title>${styles}</head><body>`);
            // header kecil untuk print
            w.document.write(`<h1>${title}</h1>`);
            w.document.write(node.innerHTML);
            w.document.write('</body></html>');
            w.document.close();
            w.focus();
            w.print();
            w.close();
        }
    </script>
@endsection
