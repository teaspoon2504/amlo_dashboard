@extends('layouts.app')

@section('topbar-title', 'Penugasan Tugas')

@section('content')
<div class="page-header">
  <h2>Penugasan Tugas</h2>
  <p>Assign tugas adhoc kepada AMLO Officer</p>
</div>

<div class="two-col">
  <div class="card">
    <div class="card-header"><div class="card-title">📤 Buat Penugasan Baru</div></div>
    <form method="POST" action="{{ route('penugasan.store') }}">
      @csrf
      <div class="input-group">
        <label class="input-label">Pilih Officer</label>
        <select name="officer_id" class="select-field" required>
          <option value="">-- Pilih Officer --</option>
          @foreach($officers as $o)
            <option value="{{ $o->id }}">{{ $o->name }} — {{ $o->uko }}</option>
          @endforeach
        </select>
      </div>
      <div class="input-group">
        <label class="input-label">Jenis Tugas</label>
        <select name="task_name" class="select-field" required>
          <option>RFI Remittance</option>
          <option>Adhoc EDD</option>
          <option>Pendampingan AML</option>
          <option>STR Proaktif</option>
          <option>PEP Target</option>
        </select>
      </div>
      <div class="input-group">
        <label class="input-label">Due Date</label>
        <input type="date" name="due_date" class="input-field" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
      </div>
      <div class="input-group">
        <label class="input-label">Deskripsi Tugas</label>
        <textarea name="description" class="textarea-field" placeholder="Isi detail penugasan..."></textarea>
      </div>
      <button type="submit" class="btn-primary">Kirim Penugasan</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title">📋 Riwayat Penugasan</div></div>
    @forelse($penugasans as $p)
      <div class="alert-item">
        <div class="alert-dot {{ $p->status === 'done' ? 'green' : ($p->status === 'active' ? 'amber' : 'red') }}"></div>
        <div>
          <div class="alert-text"><b>{{ $p->officer->name }}</b> — {{ $p->task_name }}</div>
          <div class="alert-time">Due: {{ \Carbon\Carbon::parse($p->due_date)->format('d M') }} · <span style="color:{{ $p->status === 'done' ? 'var(--green)' : ($p->status === 'active' ? 'var(--amber)' : 'var(--red)') }}">{{ ucfirst($p->status) }}</span></div>
        </div>
      </div>
    @empty
      <p style="font-size:12px;color:var(--muted)">Belum ada penugasan.</p>
    @endforelse
  </div>
</div>
@endsection
