<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar — AMLO Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/amlo.css') }}">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg,#0b1929 0%,#0e2040 50%,#0b2a35 100%);">
  <div class="login-box">
    <div class="login-logo">
      <div class="badge">🏛 Bank BRI — Kantor Wilayah</div>
      <h1>Daftar Akun<br>AMLO</h1>
      <p>Buat akun baru untuk mengakses dashboard</p>
    </div>

    @if($errors->any())
      <div class="alert-success" style="margin-bottom:16px;background:rgba(224,82,82,0.15);border-color:rgba(224,82,82,0.3);color:var(--red)">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap">
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="email@amlo.com">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
      </div>
      <div class="form-group">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
      </div>
      <div class="form-group">
        <label class="form-label">Role / Jabatan</label>
        <select name="role" class="form-control" required>
          <option value="">-- Pilih Role --</option>
          <option value="officer" {{ old('role') === 'officer' ? 'selected' : '' }}>AMLO Officer</option>
          <option value="lead" {{ old('role') === 'lead' ? 'selected' : '' }}>AMLO Lead / Team Leader</option>
          <option value="ho" {{ old('role') === 'ho' ? 'selected' : '' }}>Head Office Assurance</option>
        </select>
      </div>
      <button type="submit" class="login-btn">Daftar & Masuk →</button>
    </form>

    <div class="login-divider">— atau —</div>
    <div style="text-align:center">
      <a href="{{ route('login') }}" class="btn-secondary" style="text-decoration:none;display:inline-block;text-align:center">Sudah punya akun? Masuk</a>
    </div>
  </div>
</body>
</html>
