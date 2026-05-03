@extends('layouts.app')

@section('topbar-title', 'Tracking Laporan & Progress')

@section('content')
<div class="page-header">
  <h2>Tracking Laporan & Progress</h2>
  <p>Status seluruh jenis laporan AMLO beserta progress realizesi</p>
</div>

<div class="card" style="margin-bottom:20px">
  <div class="card-header"><div class="card-title">📋 Rekap Status Laporan</div></div>
  <table class="perf-table">
    <thead>
      <tr>
        <th>No</th><th>Jenis Laporan</th><th>Kat.</th><th>Periode</th>
        <th>Target</th><th>Progress</th><th>Due Date</th><th>Performance</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($tasks as $i => $t)
        @php
          $perf = $t->progress >= 100 ? 'Exceed' : ($t->progress >= 80 ? 'Good' : ($t->progress > 0 ? 'Below' : 'Pending'));
          $perfClass = $perf === 'Exceed' ? 'perf-exceed' : ($perf === 'Good' ? 'perf-good' : ($perf === 'Pending' ? 'perf-pending' : 'perf-below'));
        @endphp
        <tr>
          <td style="color:var(--muted)">{{ $i + 1 }}</td>
          <td><b style="font-size:12px">{{ $t->name }}</b><br><span style="font-size:10px;color:var(--muted)">{{ Str::limit($t->keterangan, 50) }}...</span></td>
          <td><span class="chip-wilayah">{{ $t->kategori }}</span></td>
          <td><span class="todo-tag tag-{{ $t->tag }}">{{ $t->periode }}</span></td>
          <td style="font-family:'DM Mono',monospace;font-size:11px">{{ Str::limit($t->target, 30) }}</td>
          <td style="font-family:'DM Mono',monospace;font-size:12px;font-weight:700;color:{{ $t->progress >= 80 ? 'var(--green)' : ($t->progress >= 50 ? 'var(--amber)' : 'var(--red)') }}">{{ $t->progress }}%</td>
          <td style="font-size:11px;color:var(--muted)">{{ $t->due_label }}</td>
          <td><span class="perf-badge {{ $perfClass }}">{{ $perf }}</span></td>
          <td><a href="{{ route('dashboard.todo') }}" class="card-action">Input →</a></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

@if(in_array($user->role, ['lead', 'ho']))
<div class="card">
  <div class="card-header"><div class="card-title">📊 Rekap Feedback Kanpus</div></div>
  <table class="perf-table">
    <thead><tr><th>Laporan</th><th>AMLO</th><th>Feedback Kanpus</th><th>Status</th></tr></thead>
    <tbody>
      <tr><td>RFI Remittance</td><td>Ahmad Nugroho</td><td><span style="color:var(--green)">✅ Lengkap</span></td><td><span class="perf-badge perf-exceed">Approved</span></td></tr>
      <tr><td>Pendampingan AML</td><td>Ahmad Nugroho</td><td><span style="color:var(--green)">✅ Sudah dilaksanakan dengan baik</span></td><td><span class="perf-badge perf-exceed">Approved</span></td></tr>
      <tr><td>E-Learning Target</td><td>Ahmad Nugroho</td><td><span style="color:var(--amber)">⚠️ Harap ditingkatkan, masih 30%</span></td><td><span class="perf-badge perf-below">Needs Improvement</span></td></tr>
      <tr><td>Report Progress AML CFT CPF</td><td>Semua Officer</td><td><span style="color:var(--red)">❌ Belum disubmit — OVERDUE</span></td><td><span class="perf-badge perf-below">Overdue</span></td></tr>
    </tbody>
  </table>
</div>
@endif
@endsection
