@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<style>
  .about-hero {
    text-align: center;
    padding: 100px 0 60px;
    background: linear-gradient(180deg, #f0f4ff 0%, #ffffff 100%);
  }

  .about-hero h1 {
    color: #1e3a8a;
    font-weight: 700;
    font-size: 2.5rem;
    margin-bottom: 15px;
  }

  .about-hero p {
    color: #555;
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
  }

  .about-section {
    padding: 80px 0;
  }

  .about-section h2 {
    color: #1e3a8a;
    font-weight: 600;
    text-align: center;
    margin-bottom: 30px;
  }

  .about-section p {
    color: #555;
    font-size: 1.05rem;
    line-height: 1.8;
    max-width: 800px;
    margin: 0 auto 20px;
    text-align: center;
  }

  .team {
    text-align: center;
    margin-top: 60px;
  }

  .team h3 {
    color: #1e3a8a;
    font-weight: 600;
    margin-bottom: 25px;
  }

  .team-member {
    background: #f3f4f6;
    border-radius: 15px;
    padding: 25px;
    transition: 0.3s;
  }

  .team-member:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  }

  .team-member h5 {
    color: #1e3a8a;
    font-weight: 600;
    margin-top: 15px;
  }

  .team-member p {
    color: #555;
    font-size: 0.95rem;
  }
</style>

<section class="about-hero">
  <div class="container">
    <h1>Tentang Smart Laptop Recommender</h1>
    <p>Sistem cerdas untuk membantu Anda memilih laptop terbaik berdasarkan kebutuhan dan anggaran.</p>
  </div>
</section>

<section class="about-section">
  <div class="container">
    <h2>Visi & Misi</h2>
    <p>Visi kami adalah menjadi platform rekomendasi teknologi terpercaya yang membantu masyarakat dalam memilih perangkat terbaik secara efisien.</p>
    <p>Misi kami adalah menyediakan rekomendasi berbasis data dan analisis yang akurat agar pengguna dapat membuat keputusan yang tepat tanpa kebingungan.</p>

    <div class="team">
      <h3>Tim Pengembang</h3>
      <div class="row justify-content-center g-4">
        <div class="col-md-3">
          <div class="team-member">
            <img src="https://cdn-icons-png.flaticon.com/512/2922/2922506.png" alt="Team Member" width="80">
            <h5>Dino Abdillah Harahap</h5>
            <p>Developer</p>
          </div>
        </div>
        {{-- <div class="col-md-3">
          <div class="team-member">
            <img src="https://cdn-icons-png.flaticon.com/512/2922/2922510.png" alt="Team Member" width="80">
            <h5>Rafa H.</h5>
            <p>UI/UX Designer</p>
          </div>
        </div> --}}
        {{-- <div class="col-md-3">
          <div class="team-member">
            <img src="https://cdn-icons-png.flaticon.com/512/2922/2922561.png" alt="Team Member" width="80">
            <h5>Rani S.</h5>
            <p>Data Analyst</p>
          </div>
        </div> --}}
      </div>
    </div>
  </div>
</section>
@endsection
