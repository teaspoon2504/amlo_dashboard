@extends('layouts.app')

@section('topbar-title', 'To-Do List Harian')

@section('content')
<div class="page-header">
  <h2>To-Do List Harian AMLO</h2>
  <p>{{ $tasks->count() }} jenis laporan & tugas sesuai ketentuan — klik item untuk input progress</p>
</div>

<div class="todo-filters" x-data="{ filter: 'all' }">
  <a href="{{ route('dashboard.todo', ['filter' => 'all']) }}" class="filter-btn {{ !request('filter') || request('filter') === 'all' ? 'active' : '' }}">Semua ({{ $tasks->count() }})</a>
  <a href="{{ route('dashboard.todo', ['filter' => 'harian']) }}" class="filter-btn {{ request('filter') === 'harian' ? 'active' : '' }}">Harian</a>
  <a href="{{ route('dashboard.todo', ['filter' => 'bulanan']) }}" class="filter-btn {{ request('filter') === 'bulanan' ? 'active' : '' }}">Bulanan</a>
  <a href="{{ route('dashboard.todo', ['filter' => 'adhoc']) }}" class="filter-btn {{ request('filter') === 'adhoc' ? 'active' : '' }}">Adhoc</a>
  <a href="{{ route('dashboard.todo', ['filter' => 'semesteran']) }}" class="filter-btn {{ request('filter') === 'semesteran' ? 'active' : '' }}">6 Bulanan</a>
  <a href="{{ route('dashboard.todo', ['filter' => 'triwulan']) }}" class="filter-btn {{ request('filter') === 'triwulan' ? 'active' : '' }}">Triwulan</a>
  <a href="{{ route('dashboard.todo', ['filter' => 'done']) }}" class="filter-btn {{ request('filter') === 'done' ? 'active' : '' }}">✅ Selesai</a>
  <a href="{{ route('dashboard.todo', ['filter' => 'pending']) }}" class="filter-btn {{ request('filter') === 'pending' ? 'active' : '' }}">⏳ Pending</a>
</div>

<div x-data="{ open: false, task: null }">
  @foreach($filteredTasks as $t)
    <div class="todo-item {{ $t->status === 'done' ? 'done' : '' }}"
         @click="open = true; task = {{ Js::encode($t) }}"
         style="cursor:pointer">
      <div class="todo-row">
        <div class="todo-check">{{ $t->status === 'done' ? '✓' : '' }}</div>
        <div class="todo-body">
          <div class="todo-title">{{ $t->name }} <span style="font-size:10px;color:var(--muted)">[{{ $t->kategori }}]</span></div>
          <div class="todo-meta">
            <span class="todo-tag tag-{{ $t->tag }}">{{ $t->periode }}</span>
            <span class="due-badge {{ $t->status === 'pending' ? 'overdue' : '' }}">🕒 {{ $t->due_label }}</span>
            @if($t->kanpus_feedback)
              <span style="font-size:10px;color:var(--gold)">💬 {{ $t->kanpus_feedback }}</span>
            @endif
          </div>
        </div>
        <div class="todo-progress">
          <div>
            <div class="mini-progress"><div class="mini-progress-bar {{ $t->progress >= 100 ? 'bar-exceed' : ($t->progress >= 80 ? 'bar-good' : 'bar-below') }}" style="width:{{ $t->progress }}%"></div></div>
          </div>
          <div class="progress-pct" style="color:{{ $t->progress >= 100 ? 'var(--green)' : ($t->progress >= 80 ? '#3498db' : ($t->progress >= 50 ? 'var(--amber)' : 'var(--red)')) }}">{{ $t->progress }}%</div>
        </div>
      </div>
    </div>
  @endforeach

  {{-- MODAL --}}
  <template x-if="open">
    <div class="modal-backdrop" @click.self="open = false">
      <div class="modal" x-show="open" x-effect="document.body.style.overflow = open ? 'hidden' : ''">
        <div class="modal-header">
          <div class="modal-title" x-text="task ? '✏️ Input Progress — ' + task.name : ''"></div>
          <button class="modal-close" @click="open = false">✕</button>
        </div>

        <template x-if="task">
          <form :action="'/dashboard/tasks/' + task.id" method="POST">
            @csrf
            @method('PATCH')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
              <div><div class="input-label">Kategori</div><div style="font-size:13px" x-text="'[' + task.kategori + '] ' + task.periode"></div></div>
              <div><div class="input-label">Due Date</div><div style="font-size:13px" x-text="task.due_label"></div></div>
            </div>
            <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:8px;padding:12px;margin-bottom:16px;font-size:12px;line-height:1.6">
              <div class="input-label">Keterangan Tugas</div>
              <span x-text="task.keterangan"></span>
            </div>
            @if($user->role !== 'ho')
            <div class="input-group">
              <label class="input-label">Progress Realisasi (%)</label>
              <div class="progress-input-wrap">
                <input type="range" name="progress" min="0" max="100" :value="task.progress" @input="$el.parentElement.querySelector('.prog-num').textContent = $el.value + '%'">
                <div class="prog-num" x-text="task.progress + '%'"></div>
              </div>
            </div>
            <div class="input-group">
              <label class="input-label">Status</label>
              <select name="status" class="select-field">
                <option value="active" :selected="task.status === 'active'">active</option>
                <option value="done" :selected="task.status === 'done'">done</option>
                <option value="pending" :selected="task.status === 'pending'">pending</option>
              </select>
            </div>
            <div class="input-group">
              <label class="input-label">Evidence / Keterangan Update</label>
              <textarea name="keterangan" class="textarea-field" x-text="task.keterangan"></textarea>
            </div>
            @if($user->role === 'lead')
            <div class="input-group">
              <label class="input-label">Feedback Team Lead</label>
              <textarea name="feedback" class="textarea-field" x-text="task.feedback || ''"></textarea>
            </div>
            @endif
            @else
            <div style="background:rgba(200,168,75,0.08);border:1px solid var(--border);border-radius:8px;padding:14px;font-size:13px">
              <div class="input-label">Progress Saat Ini</div>
              <div style="font-size:32px;font-weight:700;color:var(--gold);font-family:'DM Mono'" x-text="task.progress + '%'"></div>
            </div>
            @endif

            <template x-if="task.kanpus_feedback">
              <div class="feedback-box" style="margin-top:16px">
                <div class="feedback-header"><div class="fb-avatar">KP</div><div class="fb-meta"><strong>Feedback Kantor Pusat</strong></div></div>
                <div class="fb-text" x-text="task.kanpus_feedback"></div>
              </div>
            </template>

            <div class="modal-actions">
              @if($user->role !== 'ho')
                <button type="submit" class="btn-primary">💾 Simpan Progress</button>
              @endif
              <button type="button" class="btn-secondary" @click="open = false">Tutup</button>
            </div>
          </form>
        </template>
      </div>
    </div>
  </template>
</div>
@endsection
