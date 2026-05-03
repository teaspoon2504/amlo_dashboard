@extends('layouts.app')

@section('topbar-title', 'Beranda — Overview Harian')

@section('content')
<div class="page-header">
  <h2>Selamat Pagi — {{ \Carbon\Carbon::now()->locale('id_ID')->translatedFormat('l, j F Y') }}</h2>
  <p>
    @if($user->role === 'ho')
      Ringkasan kinerja seluruh Kantor Wilayah se-Indonesia
    @elseif($user->role === 'lead')
      Ringkasan kinerja tim AMLO Officer wilayah Anda
    @else
      Ringkasan aktivitas harian Anda hari ini
    @endif
  </p>
</div>

{{-- KPI GRID --}}
@if($user->role === 'ho')
  <div class="kpi-grid">
    <div class="kpi-card gold"><span class="kpi-icon">🌐</span><div class="kpi-label">Total Wilayah Aktif</div><div class="kpi-value gold">19</div><div class="kpi-sub">📍 Seluruh Indonesia</div></div>
    <div class="kpi-card teal"><span class="kpi-icon">👤</span><div class="kpi-label">Total AMLO Officer</div><div class="kpi-value teal">{{ $officers->count() }}</div><div class="kpi-sub">📊 Kanwil se-Indonesia</div></div>
    <div class="kpi-card green"><span class="kpi-icon">✅</span><div class="kpi-label">Wilayah Exceed</div><div class="kpi-value green">12</div><div class="kpi-sub">↑ 63% dari total wilayah</div></div>
    <div class="kpi-card red"><span class="kpi-icon">⚠️</span><div class="kpi-label">Wilayah Butuh Perhatian</div><div class="kpi-value red">3</div><div class="kpi-sub">🔴 Perlu intervensi segera</div></div>
  </div>
@elseif($user->role === 'lead')
  <div class="kpi-grid">
    <div class="kpi-card gold"><span class="kpi-icon">👥</span><div class="kpi-label">AMLO Officer Tim</div><div class="kpi-value gold">{{ $officers->count() }}</div><div class="kpi-sub">📍 Kanwil aktif</div></div>
    <div class="kpi-card green"><span class="kpi-icon">⭐</span><div class="kpi-label">Exceed Today</div><div class="kpi-value green">3</div><div class="kpi-sub">✅ Officer berprestasi</div></div>
    <div class="kpi-card teal"><span class="kpi-icon">👍</span><div class="kpi-label">Good Performance</div><div class="kpi-value teal">2</div><div class="kpi-sub">📊 Sesuai target</div></div>
    <div class="kpi-card red"><span class="kpi-icon">❗</span><div class="kpi-label">Below — Perlu Coaching</div><div class="kpi-value red">1</div><div class="kpi-sub">⚡ Tindak lanjut diperlukan</div></div>
  </div>
@else
  <div class="kpi-grid">
    <div class="kpi-card gold"><span class="kpi-icon">📋</span><div class="kpi-label">Total Tugas Hari Ini</div><div class="kpi-value gold">{{ $tasks->count() }}</div><div class="kpi-sub">📅 Periode berjalan</div></div>
    <div class="kpi-card green"><span class="kpi-icon">✅</span><div class="kpi-label">Selesai</div><div class="kpi-value green">{{ $done }}</div><div class="kpi-sub">🎯 {{ $tasks->count() > 0 ? round($done / $tasks->count() * 100) : 0 }}% dari total</div></div>
    <div class="kpi-card teal"><span class="kpi-icon">⚡</span><div class="kpi-label">Sedang Berjalan</div><div class="kpi-value teal">{{ $active }}</div><div class="kpi-sub">🔄 In progress</div></div>
    <div class="kpi-card red"><span class="kpi-icon">⏳</span><div class="kpi-label">Pending / Belum Mulai</div><div class="kpi-value red">{{ $pending }}</div><div class="kpi-sub">⚠️ Perlu perhatian</div></div>
  </div>
@endif

<div class="two-col">
  <div class="card">
    <div class="card-header">
      <div class="card-title">📊 Progress Laporan Hari Ini</div>
      <a href="{{ route('dashboard.laporan') }}" class="card-action">Lihat Semua →</a>
    </div>
    @foreach($tasks->take(5) as $t)
      <div class="prog-bar-wrap">
        <div class="prog-bar-label">
          <span style="font-size:12px">{{ $t->name }}</span>
          <span style="font-size:11px;font-family:'DM Mono',monospace;color:{{ $t->progress >= 100 ? 'var(--green)' : ($t->progress >= 80 ? '#3498db' : 'var(--amber)') }}"><b>{{ $t->progress }}%</b></span>
        </div>
        <div class="prog-bar-track"><div class="prog-bar-fill {{ $t->progress >= 100 ? 'bar-exceed' : ($t->progress >= 80 ? 'bar-good' : 'bar-below') }}" style="width:{{ $t->progress }}%"></div></div>
      </div>
    @endforeach
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title">🔔 Notifikasi & Alert</div></div>
    <div class="alert-item"><div class="alert-dot red"></div><div><div class="alert-text">⚠️ <b>Report Progress AML CFT CPF Quarterly</b> belum disubmit — deadline Tgl 10 April</div><div class="alert-time">🕒 Overdue — segera submit</div></div></div>
    <div class="alert-item"><div class="alert-dot amber"></div><div><div class="alert-text">📌 <b>E-Learning Target</b> baru mencapai 30% — deadline Oktober 2025</div><div class="alert-time">⏳ 5 bulan lagi</div></div></div>
    <div class="alert-item"><div class="alert-dot amber"></div><div><div class="alert-text">📊 <b>Alert STR Daily</b> tersisa 75 alert — H+3 due date</div><div class="alert-time">🔄 In progress</div></div></div>
    <div class="alert-item"><div class="alert-dot green"></div><div><div class="alert-text">✅ <b>RFI Remittance</b> selesai 100% — Feedback: Lengkap</div><div class="alert-time">Selesai kemarin</div></div></div>
    <div class="alert-item"><div class="alert-dot green"></div><div><div class="alert-text">✅ <b>Pendampingan AML</b> sudah dilaksanakan dengan baik</div><div class="alert-time">Selesai 23 April</div></div></div>
  </div>
</div>

<div class="two-col">
  <div class="card">
    <div class="card-header"><div class="card-title">📅 Kalender Aktivitas — {{ now()->format('F Y') }}</div></div>
    <div style="font-size:10px;color:var(--muted);text-align:center;margin-bottom:8px;letter-spacing:1px">SEN  SEL  RAB  KAM  JUM  SAB  MIN</div>
    <div id="calendar"></div>
    <div style="display:flex;gap:16px;margin-top:12px;font-size:10px;color:var(--muted)">
      <span><span style="display:inline-block;width:10px;height:10px;background:var(--gold);border-radius:2px;margin-right:4px"></span>Hari Ini</span>
      <span><span style="display:inline-block;width:10px;height:10px;background:rgba(46,204,113,0.3);border-radius:2px;margin-right:4px"></span>Selesai</span>
      <span><span style="display:inline-block;width:10px;height:10px;border-bottom:2px solid var(--teal-light);margin-right:4px"></span>Ada Tugas</span>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title">🏆 Scorecard Kinerja</div></div>
    <div class="score-grid">
      <div class="score-item"><div class="score-ring high">87%</div><div class="score-label">STR & Alert<br>(A, B, F)</div></div>
      <div class="score-item"><div class="score-ring mid">72%</div><div class="score-label">Kepatuhan RBA<br>(C, G, H)</div></div>
      <div class="score-item"><div class="score-ring high">90%</div><div class="score-label">Kualitas Data<br>(D, E, J, K)</div></div>
      <div class="score-item"><div class="score-ring mid">75%</div><div class="score-label">Respon Instruksi<br>(I)</div></div>
    </div>
    <div class="separator"></div>
    <div style="text-align:center;padding:8px">
      <div style="font-size:11px;color:var(--muted);margin-bottom:4px">Skor Keseluruhan</div>
      <div style="font-size:36px;font-weight:700;color:var(--gold);font-family:'DM Mono',monospace">81%</div>
      <div><span class="perf-badge perf-good">👍 Good Performance</span></div>
    </div>
  </div>
</div>
@endsection
