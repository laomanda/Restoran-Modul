<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk</title>
  <style>
    :root{
      --brand:#2563eb; --border:#e5e7eb; --muted:#6b7280; --ok:#16a34a; --danger:#dc2626;
      --bg:#f3f4f6; --card:#ffffff;
    }
    *{ box-sizing:border-box; }
    html,body{ height:100%; margin:0; font-family:Arial, Helvetica, sans-serif; color:#111827; background:var(--bg); }
    .wrap{ min-height:100%; display:grid; place-items:center; padding:1rem; }
    .card{
      width:100%; max-width:420px; background:var(--card); border:1px solid var(--border);
      border-radius:12px; padding:1.25rem 1.25rem 1rem; box-shadow:0 6px 24px rgb(0 0 0 / 6%);
    }
    h1{ margin:.25rem 0 1rem; font-size:1.4rem; }
    .muted{ color:var(--muted); font-size:.9rem; }
    .form{ display:grid; gap:.9rem; }
    .field{ display:grid; gap:.35rem; }
    label{ font-size:.9rem; font-weight:600; color:#111827; }
    input[type="email"], input[type="password"], input[type="text"]{
      padding:.65rem .75rem; border:1px solid var(--border); border-radius:10px; background:#fff; outline:none;
      transition:border-color .2s ease, box-shadow .2s ease;
    }
    input:focus{ border-color:var(--brand); box-shadow:0 0 0 3px rgb(37 99 235 / 18%); }
    .row{ display:flex; gap:.5rem; align-items:center; }
    .btn{
      display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
      padding:.6rem .9rem; border:1px solid var(--brand); background:var(--brand); color:#fff;
      border-radius:10px; cursor:pointer; font-weight:700; width:100%;
      transition:filter .2s ease, transform .05s ease;
    }
    .btn:hover{ filter:brightness(.96); }
    .btn:active{ transform:translateY(1px); }
    .toggle{
      position:absolute; right:.6rem; top:50%; transform:translateY(-50%);
      border:none; background:transparent; color:#374151; cursor:pointer; padding:.2rem .3rem;
    }
    .input-wrap{ position:relative; }
    .alert{ padding:.6rem .75rem; border-radius:10px; border:1px solid #fecaca; background:#fef2f2; color:#991b1b; margin-bottom:.75rem; font-size:.9rem; }
    .small{ font-size:.85rem; }
    .footer{ margin-top:.9rem; text-align:center; color:#6b7280; font-size:.85rem; }
    .errors{ margin-top:.2rem; color:#991b1b; font-size:.85rem; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Masuk</h1>
      <div class="muted">Silakan login untuk melanjutkan.</div>

      {{-- Flash error umum (misal kredensial salah) --}}
      @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
      @endif

      {{-- List error validasi --}}
      @if ($errors->any())
        <div class="alert">
          @foreach ($errors->all() as $e)
            <div>{{ $e }}</div>
          @endforeach
        </div>
      @endif

      <form action="{{ route('login.submit') }}" method="POST" class="form" autocomplete="off" novalidate>
        @csrf

        <div class="field">
          <label for="email">Email</label>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="nama@contoh.com"
            required
            autofocus
          >
          @error('email') <div class="errors">{{ $message }}</div> @enderror
        </div>

        <div class="field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <input
              id="password"
              type="password"
              name="password"
              placeholder="••••••••"
              required
            >
            <button class="toggle small" type="button" aria-label="Tampilkan password" onclick="togglePw()">
              Tampilkan
            </button>
          </div>
          @error('password') <div class="errors">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn">Login</button>
      </form>

      <div class="footer">© {{ date('Y') }} — Aplikasi Kasir</div>
    </div>
  </div>

  <script>
    function togglePw(){
      const pw = document.getElementById('password');
      const btn = event.currentTarget;
      const isText = pw.type === 'text';
      pw.type = isText ? 'password' : 'text';
      btn.textContent = isText ? 'Tampilkan' : 'Sembunyikan';
    }
  </script>
</body>
</html>
