@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('content')
<style>
  .contact-hero {
    text-align: center;
    padding: 100px 0 50px;
    background: linear-gradient(180deg, #eef4ff 0%, #ffffff 100%);
  }

  .contact-hero h1 {
    color: #1e3a8a;
    font-weight: 700;
    font-size: 2.5rem;
    margin-bottom: 15px;
  }

  .contact-hero p {
    color: #555;
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
  }

  .contact-section {
    padding: 80px 0;
  }

  .contact-card {
    background: #f9fafc;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
  }

  .form-control {
    border-radius: 10px;
    border: 1px solid #d1d5db;
    padding: 12px;
  }

  .btn-send {
    background-color: #2563eb;
    color: #fff;
    border-radius: 30px;
    padding: 0.8rem 2rem;
    font-weight: 600;
    border: none;
    transition: 0.3s;
  }

  .btn-send:hover {
    background-color: #1e40af;
  }
</style>

<section class="contact-hero">
  <div class="container">
    <h1>Hubungi Kami</h1>
    <p>Kami siap membantu Anda. Silakan isi formulir atau hubungi kontak kami di bawah ini.</p>
  </div>
</section>

<section class="contact-section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7">
        <div class="contact-card">
          <form>
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark">Nama Lengkap</label>
              <input type="text" class="form-control" placeholder="Masukkan nama Anda">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark">Email</label>
              <input type="email" class="form-control" placeholder="Masukkan email Anda">
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark">Pesan</label>
              <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda..."></textarea>
            </div>
            <button type="submit" class="btn-send">Kirim Pesan</button>
          </form>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <p><strong>Email:</strong> support@smartlaptop.id</p>
      <p><strong>Instagram:</strong> @smartlaptop.id</p>
      <p><strong>Alamat:</strong> Jakarta, Indonesia</p>
    </div>
  </div>
</section>
@endsection
