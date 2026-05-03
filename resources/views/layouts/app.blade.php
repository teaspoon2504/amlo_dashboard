<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AMLO Dashboard — Monitoring Aktivitas Harian</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/amlo.css') }}">
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>

<canvas id="particles"></canvas>

<!-- ===== APP SHELL ===== -->
<div id="app" class="active">
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-brand">AMLO Dashboard<span>{{ $user->role === 'ho' ? 'Kantor Pusat — AML Group' : ($user->role === 'lead' ? 'Kantor Wilayah' : 'Kanwil Jawa Tengah') }}</span></div>
      <div class="user-chip">
        <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
        <div class="user-chip-info">
          <div class="user-chip-name">{{ $user->name }}</div>
          <div class="user-chip-role">
            @if($user->role === 'officer')AMLO Officer
            @elseif($user->role === 'lead')AMLO Lead / Team Leader
            @else Head Office Assurance
            @endif
          </div>
        </div>
      </div>
    </div>

    <div class="sidebar-nav">
      <div class="nav-section-label">Menu Utama</div>

      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') ? 'active' : '' }}">
        <span class="nav-icon">🏠</span>Beranda
      </a>
      <a href="{{ route('dashboard.todo') }}" class="nav-item {{ request()->routeIs('dashboard.todo') ? 'active' : '' }}">
        <span class="nav-icon">✅</span>To-Do Harian
        <span class="nav-badge">3</span>
      </a>
      <a href="{{ route('dashboard.laporan') }}" class="nav-item {{ request()->routeIs('dashboard.laporan') ? 'active' : '' }}">
        <span class="nav-icon">📋</span>Tracking Laporan
      </a>

      @if(in_array($user->role, ['lead', 'ho']))
        <a href="{{ route('dashboard.officers') }}" class="nav-item {{ request()->routeIs('dashboard.officers') ? 'active' : '' }}">
          <span class="nav-icon">👥</span>Monitoring Officer
          <span class="nav-badge">1</span>
        </a>
        <a href="{{ route('dashboard.penugasan') }}" class="nav-item {{ request()->routeIs('dashboard.penugasan') ? 'active' : '' }}">
          <span class="nav-icon">📤</span>Penugasan
        </a>
      @endif

      @if($user->role === 'ho')
        <a href="{{ route('dashboard.wilayah') }}" class="nav-item {{ request()->routeIs('dashboard.wilayah') ? 'active' : '' }}">
          <span class="nav-icon">🗺</span>Monitoring Wilayah
        </a>
        <a href="{{ route('dashboard.assessment') }}" class="nav-item {{ request()->routeIs('dashboard.assessment') ? 'active' : '' }}">
          <span class="nav-icon">📝</span>Assessment & Feedback
        </a>
      @endif

      <a href="{{ route('dashboard.performa') }}" class="nav-item {{ request()->routeIs('dashboard.performa') ? 'active' : '' }}">
        <span class="nav-icon">📈</span>
        {{ $user->role === 'ho' ? 'Performa Agregat' : ($user->role === 'lead' ? 'Performa Tim' : 'Performa Saya') }}
      </a>
      <a href="{{ route('dashboard.jobdesc') }}" class="nav-item {{ request()->routeIs('dashboard.jobdesc') ? 'active' : '' }}">
        <span class="nav-icon">📌</span>Job Description
      </a>
    </div>

    <div class="sidebar-footer">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">⬅ Keluar</button>
      </form>
    </div>
  </div>

  <!-- MAIN -->
  <div class="main-area">
    <div class="topbar">
      <div class="topbar-title">@yield('topbar-title', 'Beranda — Overview Harian')</div>
      <div class="topbar-date">{{ \Carbon\Carbon::now()->locale('id_ID')->translatedFormat('l, j F Y') }}</div>
    </div>
    <div class="content">
      @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
      @endif
      @yield('content')
    </div>
  </div>
</div>

<script>
(function(){
  var c = document.getElementById('particles');
  if(!c) return;
  var ctx = c.getContext('2d');
  c.width = window.innerWidth; c.height = window.innerHeight;
  var pts = Array.from({length:40},function(){
    return {x:Math.random()*c.width, y:Math.random()*c.height, vx:(Math.random()-0.5)*0.3, vy:(Math.random()-0.5)*0.3, r:Math.random()*1.5+0.5, a:Math.random()*0.4+0.05};
  });
  function draw(){
    ctx.clearRect(0,0,c.width,c.height);
    pts.forEach(function(p){
      ctx.beginPath();
      ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
      ctx.fillStyle='rgba(200,168,75,'+p.a+')';
      ctx.fill();
      p.x+=p.vx; p.y+=p.vy;
      if(p.x<0||p.x>c.width) p.vx*=-1;
      if(p.y<0||p.y>c.height) p.vy*=-1;
    });
    requestAnimationFrame(draw);
  }
  draw();
  window.onresize=function(){ c.width=window.innerWidth; c.height=window.innerHeight; };
})();
</script>
</body>
</html>
