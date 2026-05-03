@extends('layouts.app')

@section('topbar-title', 'Assessment & Feedback Kanpus')

@section('content')
<div class="page-header">
  <h2>Assessment & Feedback Kantor Pusat</h2>
  <p>Berikan penilaian dan feedback untuk laporan AMLO Kanwil</p>
</div>

<div class="two-col">
  <div class="card">
    <div class="card-header"><div class="card-title">📝 Beri Feedback Laporan</div></div>
    <form method="POST" action="{{ route('assessment.store', $tasks->first()?->id ?? 0) }}">
      @csrf
      @method('PATCH')
      <div class="input-group">
        <label class="input-label">Pilih Kantor Wilayah</label>
        <select class="select-field">
          @foreach($wilayahs as $w)
            <option>{{ $w->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="input-group">
        <label class="input-label">Pilih Laporan</label>
        <select name="kanpus_feedback" class="select-field">
          @foreach($tasks as $t)
            <option value="{{ $t->kanpus_feedback }}">{{ $t->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="input-group">
        <label class="input-label">Catatan / Feedback</label>
        <textarea name="kanpus_feedback" class="textarea-field" placeholder="Tulis feedback untuk Kanwil..."></textarea>
      </div>
      <button type="submit" class="btn-primary">Kirim Feedback</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title">💬 Riwayat Feedback Terkirim</div></div>
    <div class="feedback-box">
      <div class="feedback-header"><div class="fb-avatar">HW</div><div class="fb-meta"><strong>Dr. Hendra Wijaya</strong> → Kanwil Jawa Tengah<br>25 Apr 2025 · E-Learning Target</div></div>
      <div class="fb-text">Harap ditingkatkan progress e-learning. Saat ini masih di 30%, target akhir April adalah 50%. Koordinasikan dengan PSA terkait jadwal penyelesaian.</div>
    </div>
    <div class="feedback-box">
      <div class="feedback-header"><div class="fb-avatar">HW</div><div class="fb-meta"><strong>Dr. Hendra Wijaya</strong> → Semua Kanwil<br>20 Apr 2025 · Report Progress AML CFT CPF</div></div>
      <div class="fb-text">Seluruh Kanwil wajib submit Report Progress AML CFT CPF paling lambat Tgl 10 setiap triwulan. Sudah melewati deadline, segera lengkapi.</div>
    </div>
    <div class="feedback-box">
      <div class="feedback-header"><div class="fb-avatar">HW</div><div class="fb-meta"><strong>Dr. Hendra Wijaya</strong> → Kanwil DKI<br>18 Apr 2025 · RFI Remittance</div></div>
      <div class="fb-text">Dokumen RFI Remittance sudah lengkap dan sesuai format. Pertahankan standar ini untuk periode berikutnya.</div>
    </div>
  </div>
</div>
@endsection
