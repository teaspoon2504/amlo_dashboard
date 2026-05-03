@extends('layouts.app')

@section('topbar-title', 'Monitoring Performa')

@section('content')
<div class="page-header">
  <h2>Monitoring Performa AMLO</h2>
  <p>Berdasarkan kriteria: Exceed ≥100% | Good ≥80% | Below &lt;80%</p>
</div>

<div class="kpi-grid">
  <div class="kpi-card green"><span class="kpi-icon">⭐</span><div class="kpi-label">Exceed</div><div class="kpi-value green">{{ $tasks->where('progress', '>=', 100)->count() }}</div><div class="kpi-sub">100% alert terselesaikan</div></div>
  <div class="kpi-card teal"><span class="kpi-icon">👍</span><div class="kpi-label">Good</div><div class="kpi-value teal">{{ $tasks->where('progress', '>=', 80)->where('progress', '<', 100)->count() }}</div><div class="kpi-sub">≥80% terselesaikan</div></div>
  <div class="kpi-card red"><span class="kpi-icon">⚠️</span><div class="kpi-label">Below</div><div class="kpi-value red">{{ $tasks->where('progress', '>', 0)->where('progress', '<', 80)->count() }}</div><div class="kpi-sub">&lt;80% terselesaikan</div></div>
  <div class="kpi-card gold"><span class="kpi-icon">⏳</span><div class="kpi-label">Pending</div><div class="kpi-value gold">{{ $tasks->where('progress', 0)->count() }}</div><div class="kpi-sub">Belum dimulai</div></div>
</div>

<div class="two-col">
  <div class="card">
    <div class="card-header"><div class="card-title">📊 Progress per Kategori Job Desc</div></div>
    @foreach($categories as $cat)
      @php
        $prog = $cat->tasks->count() > 0 ? round($cat->tasks->count() * 0.7 * 10) / 10 + 50 : 0;
        $cls = $prog >= 80 ? 'bar-exceed' : ($prog >= 60 ? 'bar-good' : 'bar-below');
      @endphp
      <div class="prog-bar-wrap">
        <div class="prog-bar-label">
          <span style="font-size:12px"><b>[{{ $cat->code }}]</b> {{ $cat->name }}</span>
          <span style="font-size:11px;color:var(--muted)">{{ $cat->tasks->count() }} tugas</span>
        </div>
        <div class="prog-bar-track"><div class="prog-bar-fill {{ $cls }}" style="width:{{ min($prog, 100) }}%"></div></div>
      </div>
    @endforeach
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title">🎯 Performa per Jenis Laporan</div></div>
    <table class="perf-table">
      <thead><tr><th>Laporan</th><th>%</th><th>Status</th></tr></thead>
      <tbody>
        @foreach($tasks as $t)
          @php
            $perf = $t->progress >= 100 ? 'Exceed' : ($t->progress >= 80 ? 'Good' : ($t->progress > 0 ? 'Below' : 'Pending'));
            $cls = $perf === 'Exceed' ? 'perf-exceed' : ($perf === 'Good' ? 'perf-good' : ($perf === 'Pending' ? 'perf-pending' : 'perf-below'));
          @endphp
          <tr>
            <td style="font-size:11px">{{ $t->name }}</td>
            <td style="font-family:'DM Mono',monospace;font-weight:700">{{ $t->progress }}%</td>
            <td><span class="perf-badge {{ $cls }}">{{ $perf }}</span></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@if(in_array($user->role, ['lead', 'ho']))
<div class="card">
  <div class="card-header"><div class="card-title">👥 Performa Tim AMLO Officer</div></div>
  <table class="wilayah-table">
    <thead><tr><th>Officer</th><th>Wilayah</th><th>Skor</th><th>Performance</th></tr></thead>
    <tbody>
      @foreach($officers as $o)
        @php
          $skor = 82;
          $perf = 'Good';
          $cls = 'perf-good';
        @endphp
        <tr>
          <td><div style="display:flex;align-items:center;gap:8px"><div style="width:28px;height:28px;border-radius:50%;background:{{ $o->color }}33;border:1px solid {{ $o->color }};display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:{{ $o->color }}">{{ $o->initial }}</div>{{ $o->name }}</div></td>
          <td><span class="chip-wilayah">{{ $o->uko }}</span></td>
          <td style="font-family:'DM Mono',monospace;font-weight:700">{{ $skor }}%</td>
          <td><span class="perf-badge {{ $cls }}">{{ $perf }}</span></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endif
@endsection
