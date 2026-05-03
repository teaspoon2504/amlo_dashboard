@extends('layouts.app')

@section('topbar-title', 'Monitoring AMLO Officer')

@section('content')
<div class="page-header">
  <h2>Monitoring AMLO Officer</h2>
  <p>Status dan progress harian seluruh AMLO Officer di bawah wilayah binaaan</p>
</div>

<div class="officer-grid">
  @foreach($officers as $o)
    <div class="officer-card">
      <div class="officer-header">
        <div class="officer-avatar" style="background:{{ $o->color }}22;border:1px solid {{ $o->color }};color:{{ $o->color }}">{{ $o->initial }}</div>
        <div class="officer-info"><h3>{{ $o->name }}</h3><p>{{ $o->uko }}</p></div>
      </div>
      <div class="officer-stats">
        <div class="officer-stat"><div class="officer-stat-val" style="color:var(--green)">—</div><div class="officer-stat-label">Selesai</div></div>
        <div class="officer-stat"><div class="officer-stat-val" style="color:var(--amber)">—</div><div class="officer-stat-label">Progress</div></div>
        <div class="officer-stat"><div class="officer-stat-val" style="color:var(--red)">—</div><div class="officer-stat-label">Overdue</div></div>
        <div class="officer-stat"><div class="officer-stat-val" style="color:var(--gold)">—%</div><div class="officer-stat-label">Skor</div></div>
      </div>
      <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center">
        <span class="perf-badge perf-good">Good</span>
        <a href="{{ route('dashboard.penugasan') }}" class="card-action">Beri Feedback →</a>
      </div>
    </div>
  @endforeach
</div>
@endsection
