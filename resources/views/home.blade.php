@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<style>
  body {
    background-color: #f9fafc;
    color: #333;
    font-family: 'Poppins', sans-serif;
  }

  /* === HERO SECTION === */
  .hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    padding: 80px 0;
  }

  .hero-text {
    flex: 1;
    min-width: 300px;
  }

  .hero h1 {
    font-size: 3rem;
    font-weight: 700;
    color: #1e3a8a; /* biru elegan */
    margin-bottom: 1rem;
  }

  .hero p {
    font-size: 1.1rem;
    color: #555;
    max-width: 600px;
    margin-bottom: 2rem;
  }

  .btn-rekomendasi {
    padding: 0.8rem 2rem;
    border-radius: 30px;
    font-weight: 600;
    border: none;
    background-color: #2563eb; /* biru terang */
    color: #fff;
    transition: all 0.3s ease;
  }

  .btn-rekomendasi:hover {
    background-color: #1e40af;
  }

  .hero img {
    flex: 1;
    max-width: 450px;
    width: 100%;
    border-radius: 15px;
  }

  /* === FEATURES SECTION === */
  .features {
    background-color: #fff;
    padding: 80px 0;
    text-align: center;
  }

  .features h2 {
    font-weight: 600;
    color: #1e3a8a;
    margin-bottom: 40px;
  }

  .feature-card {
    background: #f3f4f6;
    border-radius: 15px;
    padding: 30px;
    transition: all 0.3s ease;
  }

  .feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  }

  .feature-card h5 {
    color: #1e3a8a;
    margin-top: 15px;
    font-weight: 600;
  }

  .feature-card p {
    color: #555;
    font-size: 0.95rem;
  }

  /* === ABOUT SECTION === */
  .about-section {
    padding: 80px 0;
    background: #f9fafc;
    text-align: center;
  }

  .about-section h2 {
    color: #1e3a8a;
    margin-bottom: 20px;
    font-weight: 600;
  }

  .about-section p {
    color: #555;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.7;
  }

  /* === CONTACT SECTION === */
  .contact-section {
    padding: 80px 0;
    background: #fff;
    text-align: center;
  }

  .contact-section h2 {
    color: #1e3a8a;
    margin-bottom: 20px;
    font-weight: 600;
  }

  .contact-section p {
    color: #555;
  }

  /* === FOOTER === */
  footer {
    background-color: #f1f5f9;
    text-align: center;
    padding: 25px;
    font-size: 0.9rem;
    color: #555;
    margin-top: 80px;
  }
</style>

<!-- ✅ HERO SECTION -->
<section class="hero container">
  <div class="hero-text">
    <h1>Smart Laptop Recommender</h1>
    <p>
      Temukan laptop terbaik yang sesuai dengan kebutuhan dan anggaran Anda.
      Sistem kami membantu Anda memilih dengan cerdas, cepat, dan tepat.
    </p>
    <a href="{{ route('rekomendasi.index') }}" class="btn-rekomendasi">Mulai Rekomendasi</a>
  </div>
  <img src="https://cdn-icons-png.flaticon.com/512/2920/2920277.png" alt="Laptop Illustration">
</section>

<!-- ✅ FEATURES SECTION -->
<section class="features">
  <div class="container">
    <h2>Fitur Unggulan</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-3">
        <div class="feature-card">
          <img src="https://cdn-icons-png.flaticon.com/512/747/747376.png" width="60" alt="AI Icon">
          <h5>Rekomendasi Cerdas</h5>
          <p>Dapatkan saran laptop berdasarkan kebutuhan dan budget Anda.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card">
          <img src="https://cdn-icons-png.flaticon.com/512/1161/1161388.png" width="60" alt="Compare Icon">
          <h5>Perbandingan Mudah</h5>
          <p>Bandingkan spesifikasi antar laptop dengan tampilan yang jelas.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="feature-card">
          <img src="https://cdn-icons-png.flaticon.com/512/565/565547.png" width="60" alt="Budget Icon">
          <h5>Sesuaikan Budget</h5>
          <p>Filter rekomendasi sesuai anggaran Anda dengan cepat.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ ABOUT SECTION -->
<section class="about-section">
  <div class="container">
    <h2>Tentang Sistem Ini</h2>
    <p>
      Smart Laptop Recommender membantu pengguna memilih laptop sesuai kebutuhan dan budget.
      Dengan pendekatan berbasis data dan analisis kriteria, sistem ini memberikan rekomendasi laptop
      terbaik tanpa perlu bingung memilih di antara banyak pilihan di pasaran.
    </p>
  </div>
</section>

<!-- ✅ CONTACT SECTION -->
<section class="contact-section">
  <div class="container">
    <h2>Hubungi Kami</h2>
    <p>📧 Email: support@smartlaptop.id</p>
    <p>📱 Instagram: @smartlaptop.id</p>
  </div>
</section>

<!-- ✅ FOOTER -->
{{-- <footer>
  <p>© {{ date('Y') }} Smart Laptop Recommender. All rights reserved.</p>
</footer> --}}
@endsection
