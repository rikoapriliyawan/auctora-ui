<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk · Auctora Collection</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Assistant:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#121212;--muted:#6b6b6b;--line:#e6e6e6;--soft:#f5f5f3;--aksen:#1f3d36;--aksen2:#14291f;--bad:#b3261e}
*{box-sizing:border-box}
body{margin:0;min-height:100vh;font-family:'Assistant',system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--soft);color:var(--ink);display:flex;align-items:center;justify-content:center;padding:20px}
.kotak{width:100%;max-width:400px;background:#fff;border:1px solid var(--line);padding:32px}
.logo{text-align:center;font-weight:700;letter-spacing:.2em;font-size:1.4rem;margin-bottom:4px}
.sub{text-align:center;color:var(--muted);font-size:.9rem;margin-bottom:22px}
h1{font-size:1.3rem;margin:0 0 16px}
label{display:block;font-size:.85rem;color:var(--muted);margin:14px 0 4px}
input{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:4px;font:inherit;background:#fff}
input:focus{outline:2px solid var(--aksen);outline-offset:0;border-color:var(--aksen)}
.pw{position:relative}
.pw button{position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:0;color:var(--muted);font:inherit;font-size:.82rem;cursor:pointer}
.tombol{width:100%;margin-top:20px;background:var(--aksen);color:#fff;border:0;border-radius:4px;padding:13px;font:inherit;font-weight:600;cursor:pointer}
.tombol:hover{background:var(--aksen2)}
.notif{padding:10px 14px;border-radius:4px;font-size:.9rem;margin-bottom:12px}
.notif.galat{background:#fdecea;color:var(--bad)}
.notif.sukses{background:#e6f4ec;color:#1f7a4d}
.kembali{display:block;text-align:center;margin-top:18px;font-size:.88rem;color:var(--muted);text-decoration:underline}
</style>
</head>
<body>
<div class="kotak">
  <div class="logo">AUCTORA</div>
  <div class="sub">Masuk untuk staf toko</div>
  <h1>Masuk</h1>
  @if(session('galat'))
  <div class="notif galat">{{ session('galat') }}</div>
  @endif
  @if(session('sukses'))
  <div class="notif sukses">{{ session('sukses') }}</div>
  @endif
  @if($errors->any())
  <div class="notif galat">{{ $errors->first() }}</div>
  @endif
  <form method="POST" action="{{ route('login.proses') }}">
    @csrf
    <label for="username">Username</label>
    <input id="username" name="username" value="{{ old('username') }}" autofocus required autocomplete="username">
    <label for="password">Password</label>
    <div class="pw">
      <input id="password" name="password" type="password" required autocomplete="current-password">
      <button type="button" id="lihat">Lihat</button>
    </div>
    <button type="submit" class="tombol">Masuk</button>
  </form>
  <a class="kembali" href="/toko">Kembali ke toko</a>
</div>
<script>
document.getElementById('lihat').onclick = function () {
  const i = document.getElementById('password');
  i.type = i.type === 'password' ? 'text' : 'password';
  this.textContent = i.type === 'password' ? 'Lihat' : 'Sembunyi';
};
</script>
</body>
</html>
