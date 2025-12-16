@extends('layouts.app')

@section('title', 'Rekomendasi Laptop')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card p-5 shadow-lg bg-light text-dark border-0">
      <h3 class="text-center fw-bold mb-4 text-primary">💻 Rekomendasi Laptop</h3>
      <p class="text-center text-secondary mb-4">
        Temukan laptop terbaik sesuai dengan <strong>budget</strong> dan <strong>kebutuhan penggunaan</strong> Anda.
      </p>

      {{-- Form Input --}}
      <form method="POST" action="{{ route('rekomendasi.hasil') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label fw-semibold text-primary">Budget (Rp)</label>
          <input type="number" name="budget" class="form-control border-primary-subtle" placeholder="Masukkan budget Anda, contoh: 8000000" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold text-primary">Kebutuhan Penggunaan</label>
          <select name="kategori" class="form-select border-primary-subtle" required>
            <option value="" selected disabled>-- Pilih Kategori --</option>
            <option value="programming">Programming</option>
            <option value="gaming">Gaming</option>
            <option value="office">Office</option>
            <option value="multimedia">Multimedia</option>
            <option value="umum">Umum / Harian</option>
          </select>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-primary fw-bold py-2">
            🔍 Lihat Rekomendasi
          </button>
        </div>
      </form>

      <hr class="my-5">

      {{-- Hasil Rekomendasi (Sementara Placeholder) --}}
      <div class="mt-4">
        <h5 class="fw-bold text-primary text-center mb-3">🎯 Hasil Rekomendasi</h5>
        <p class="text-center text-secondary">
          Hasil rekomendasi akan muncul di sini setelah Anda mengisi form dan menekan tombol <b>Lihat Rekomendasi</b>.
        </p>
      </div>
    </div>
  </div>
</div>
@endsection
