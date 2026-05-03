@extends('layouts.app')

@section('topbar-title', 'Monitoring Seluruh Kantor Wilayah')

@section('content')
<div class="page-header">
  <h2>Monitoring Seluruh Kantor Wilayah</h2>
  <p>19 Kantor Wilayah — 400+ Kantor Cabang — Kinerja AML Nasional</p>
</div>

<div class="kpi-grid">
  <div class="kpi-card gold"><span class="kpi-icon">🌐</span><div class="kpi-label">Total Kanwil</div><div class="kpi-value gold">{{ $wilayahs->count() + 11 }}</div><div class="kpi-sub">Seluruh Indonesia</div></div>
  <div class="kpi-card green"><span class="kpi-icon">✅</span><div class="kpi-label">Avg STR Alert</div><div class="kpi-value green">{{ round($wilayahs->avg('str_alert')) }}%</div><div class="kpi-sub">↑ Dari target nasional</div></div>
  <div class="kpi-card teal"><span class="kpi-icon">👤</span><div class="kpi-label">Avg PEP TL</div><div class="kpi-value teal">{{ round($wilayahs->avg('pep')) }}%</div><div class="kpi-sub">Target 100%</div></div>
  <div class="kpi-card red"><span class="kpi-icon">⚠️</span><div class="kpi-label">Bad Data Nasional</div><div class="kpi-value red">{{ round($wilayahs->avg('bad_data')) }}%</div><div class="kpi-sub">Perlu perhatian</div></div>
</div>

<div class="card">
  <div class="card-header"><div class="card-title">📊 Scorecard Kinerja per Kantor Wilayah</div></div>
  <table class="wilayah-table">
    <thead>
      <tr>
        <th>Kode</th><th>Kantor Wilayah</th><th>AMLO</th>
        <th>STR Alert %</th><th>PEP TL %</th><th>Bad Data %</th>
        <th>Exceed</th><th>Good</th><th>Below</th><th>Overall</th>
      </tr>
    </thead>
    <tbody>
      @foreach($wilayahs as $w)
        @php
          $overall = round(($w->str_alert + $w->pep + (100 - $w->bad_data * 0.5)) / 3);
          $cls = $overall >= 85 ? 'perf-exceed' : ($overall >= 70 ? 'perf-good' : 'perf-below');
          $lbl = $overall >= 85 ? 'Exceed' : ($overall >= 70 ? 'Good' : 'Below');
        @endphp
        <tr>
          <td><span class="chip-wilayah">{{ $w->code }}</span></td>
          <td><b>{{ $w->name }}</b></td>
          <td style="text-align:center">{{ $w->amlo }}</td>
          <td style="font-family:'DM Mono',monospace;font-weight:700;color:{{ $w->str_alert >= 80 ? 'var(--green)' : ($w->str_alert >= 60 ? 'var(--amber)' : 'var(--red)') }}">{{ $w->str_alert }}%</td>
          <td style="font-family:'DM Mono',monospace;font-weight:700;color:{{ $w->pep >= 85 ? 'var(--green)' : ($w->pep >= 70 ? 'var(--amber)' : 'var(--red)') }}">{{ $w->pep }}%</td>
          <td style="font-family:'DM Mono',monospace;font-weight:700;color:{{ $w->bad_data <= 30 ? 'var(--green)' : ($w->bad_data <= 50 ? 'var(--amber)' : 'var(--red)') }}">{{ $w->bad_data }}%</td>
          <td style="text-align:center;color:var(--green);font-weight:700">{{ $w->exceed }}</td>
          <td style="text-align:center;color:#3498db;font-weight:700">{{ $w->good }}</td>
          <td style="text-align:center;color:var(--red);font-weight:700">{{ $w->below }}</td>
          <td><span class="perf-badge {{ $cls }}">{{ $lbl }}</span></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
