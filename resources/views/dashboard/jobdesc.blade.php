@extends('layouts.app')

@section('topbar-title', 'Job Description AMLO')

@section('content')
<div class="page-header">
  <h2>Job Description AMLO — Kantor Wilayah</h2>
  <p>47 Job Description dalam 11 Kategori | Berdasarkan POJK 8/2023</p>
</div>

<div class="kpi-grid">
  <div class="kpi-card gold"><span class="kpi-icon">📌</span><div class="kpi-label">Total Job Desc</div><div class="kpi-value gold">{{ $categories->sum(fn($c) => $c->tasks->count()) }}</div><div class="kpi-sub">{{ $categories->count() }} kategori</div></div>
  <div class="kpi-card teal"><span class="kpi-icon">✅</span><div class="kpi-label">Applicable</div><div class="kpi-value teal">{{ $categories->sum(fn($c) => $c->tasks->count()) }}</div><div class="kpi-sub">100% berlaku</div></div>
  <div class="kpi-card green"><span class="kpi-icon">📋</span><div class="kpi-label">Regulasi Utama</div><div class="kpi-value green" style="font-size:18px">POJK 8/2023</div><div class="kpi-sub">+ UU TPPU, FATF</div></div>
  <div class="kpi-card red"><span class="kpi-icon">🏢</span><div class="kpi-label">Struktur</div><div class="kpi-value red" style="font-size:16px">3 Tier</div><div class="kpi-sub">KP → Kanwil → Kanca</div></div>
</div>

<div x-data="{ open: {} }">
  @foreach($categories as $cat)
    <div class="card" style="margin-bottom:14px">
      <div class="card-header" @click="open[{{ $cat->id }}] = !open[{{ $cat->id }}]" style="cursor:pointer">
        <div style="display:flex;align-items:center;gap:12px">
          <span class="chip-wilayah" style="font-size:13px;padding:4px 12px">[{{ $cat->code }}]</span>
          <div class="card-title">{{ $cat->name }}</div>
          <span style="font-size:11px;color:var(--muted)">{{ $cat->tasks->count() }} job description</span>
        </div>
        <div class="card-action" x-text="open[{{ $cat->id }}] ? '▴' : '▾'"></div>
      </div>
      <div x-show="!open[{{ $cat->id }}]" style="display:none">
        @foreach($cat->tasks as $i => $task)
          <div class="alert-item">
            <div class="alert-dot" style="background:var(--teal-light)"></div>
            <div class="alert-text"><b>{{ $cat->code }}.{{ $i + 1 }}</b> — {{ $task->description }}</div>
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
</div>
@endsection
