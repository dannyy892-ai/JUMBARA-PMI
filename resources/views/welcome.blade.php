@extends('layouts.app')

@section('title', 'JUMBARA PMI Semarang')

@section('content')

<style>
.hero {
    height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ asset('images/jumbara.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    display: flex;
    align-items: center;
    text-align: center;
}

.hero h1 {
    font-size: 55px;
    font-weight: 800;
    color: white;
    text-shadow: 2px 2px 20px rgba(0,0,0,0.8);
}

.hero p {
    color: rgba(255,255,255,0.9);
    font-size: 18px;
}

/* BOX */
.section-box {
    background: rgba(255,255,255,0.95);
    padding: 50px;
    border-radius: 20px;
    margin-bottom: 50px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
}

/* TITLE */
.section-title {
    font-weight: 800;
    color: #dc3545;
}

/* CARD */
.card-modern {
    border: none;
    border-radius: 20px;
    transition: 0.4s;
    background: #ffffff;
}

.card-modern:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 50px rgba(0,0,0,0.2);
}

/* BUTTON */
.btn-modern {
    border-radius: 50px;
    padding: 12px 30px;
    transition: 0.3s;
}

.btn-modern:hover {
    transform: scale(1.05);
}

/* IMAGE */
.img-modern {
    border-radius: 20px;
    transition: 0.3s;
}

.img-modern:hover {
    transform: scale(1.03);
}
</style>

<!-- HERO -->
<section class="hero text-white">
    <div class="container" data-aos="fade-up">
        <h1 class="mb-3">JUMBARA 2026</h1>
        <p class="lead mb-4">
            Jumpa Bakti Gembira Palang Merah Remaja <br>
            PMI Kota Semarang
        </p>

        <a href="#daftar" class="btn btn-light btn-modern fw-bold">
            Daftar Sekarang
        </a>
    </div>
</section>

<!-- ABOUT -->
<section class="py-5">
    <div class="container section-box" data-aos="fade-up">
        <div class="row align-items-center">

            <div class="col-md-6" data-aos="zoom-in">
                <img src="{{ asset('images/logo4.jpeg') }}" 
                     class="img-fluid img-modern shadow">
            </div>

            <div class="col-md-6">
                <h2 class="section-title mb-3">Tentang JUMBARA</h2>
                <p>
                    JUMBARA merupakan kegiatan resmi PMI untuk meningkatkan keterampilan,
                    solidaritas, dan jiwa kemanusiaan anggota PMR.
                </p>
                <p>
                    Melalui pelatihan, lomba, dan kegiatan sosial, peserta akan mendapatkan
                    pengalaman berharga.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- INFO -->
<section class="py-5">
    <div class="container section-box text-center" data-aos="fade-up">
        <h2 class="section-title mb-5">Informasi Kegiatan</h2>

        <div class="row g-4">

            <div class="col-md-3" data-aos="zoom-in">
                <div class="card card-modern p-4">
                    <h3 class="text-danger">10</h3>
                    <p>Anggota per Tim</p>
                </div>
            </div>

            <div class="col-md-3" data-aos="zoom-in">
                <div class="card card-modern p-4">
                    <h3 class="text-danger">5</h3>
                    <p>Kategori Lomba</p>
                </div>
            </div>

            <div class="col-md-3" data-aos="zoom-in">
                <div class="card card-modern p-4">
                    <h3 class="text-danger">4</h3>
                    <p>Kategori PMR</p>
                </div>
            </div>

            <div class="col-md-3" data-aos="zoom-in">
                <div class="card card-modern p-4">
                    <h3 class="text-danger">Online</h3>
                    <p>Pendaftaran</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- SISTEM -->
<section class="py-5">
    <div class="container section-box text-center" data-aos="fade-up">
        <h2 class="section-title mb-4">Sistem Pendaftaran Online</h2>
        <p>
            Website ini digunakan untuk pendaftaran resmi JUMBARA PMI Semarang.
            Peserta dapat mengelola data tim secara online dengan mudah dan cepat.
        </p>
    </div>
</section>

<!-- JADWAL -->
<section class="py-5">
    <div class="container section-box text-center" data-aos="fade-up">
        <h2 class="section-title mb-5">Jadwal Kegiatan</h2>

        <div class="row g-4">

            <div class="col-md-4" data-aos="fade-up">
                <div class="card card-modern p-4">
                    <h5 class="text-danger">Hari 1</h5>
                    <p>Pembukaan & Parade</p>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up">
                <div class="card card-modern p-4">
                    <h5 class="text-danger">Hari 2</h5>
                    <p>Lomba & Kegiatan</p>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up">
                <div class="card card-modern p-4">
                    <h5 class="text-danger">Hari 3</h5>
                    <p>Penutupan & Penghargaan</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section id="daftar" class="py-5 bg-danger text-white text-center" data-aos="zoom-in">
    <div class="container">
        <h2 class="fw-bold mb-3">Ayo Bergabung di JUMBARA 2026!</h2>

        @guest
            <a href="{{ route('register.ketua') }}" class="btn btn-light btn-modern me-2">
                Daftar
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-modern">
                Login
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="btn btn-light btn-modern">
                Dashboard
            </a>
        @endguest
    </div>
</section>

@endsection