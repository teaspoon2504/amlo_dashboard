<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — AMLO Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/amlo.css') }}">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg,#0b1929 0%,#0e2040 50%,#0b2a35 100%);">
  <div class="login-box">
    <div class="login-logo">
      <div class="badge">🏛 Bank BRI — Kantor Wilayah</div>
      <h1>AMLO Activity<br>Dashboard</h1>
      <p>Sistem Monitoring Aktivitas & Kinerja Harian AMLO</p>
    </div>

    @if($errors->any())
      <div class="alert-success" style="margin-bottom:16px;background:rgba(224,82,82,0.15);border-color:rgba(224,82,82,0.3);color:var(--red)">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="email@amlo.com">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required placeholder="••••••••">
      </div>
      <button type="submit" class="login-btn">Masuk Dashboard →</button>
    </form>

    <div class="login-divider">— atau —</div>
    <div style="text-align:center">
      <a href="{{ route('register') }}" class="btn-secondary" style="text-decoration:none;display:inline-block;text-align:center">Daftar Akun Baru</a>
    </div>
  </div>
</body>
</html>
