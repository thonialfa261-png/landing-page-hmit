@extends('layouts.app')

@section('content')
<section id="home">
    <div class="container-fluid px-lg-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-3 fw-bold mb-4" style="color: #1a1a2e;">
                    Himpunan <br> <span style="color: #ff6b35;">Mahasiswa</span>Informatika<br> 
                </h1>
                <p class="text-muted mb-5 fs-5">
                    "Kami selalu mengikuti tren dan teknologi terbaru agar komunitas informatika Anda tetap selangkah lebih maju."
                </p>
                <div class="d-flex align-items-center gap-3">
                    <a href="#departemen" class="btn btn-orange btn-lg px-4 shadow-sm">Mulai Menjelajahi</a>
                    <a href="#departemen" class="text-decoration-none text-dark fw-bold ms-3 d-flex align-items-center">
                        <span class="me-2 text-danger">●</span> Explore more
                    </a>
                </div>
            </div>

            <div class="col-lg-6 text-center text-lg-end mt-5 mt-lg-0">
    <img src="{{ asset('images/hero-hmit.svg') }}" class="img-fluid" style="width: 100%; max-width: 550px;" alt="Hero HMIT">
</div>
        </div>
    </div>
</section>
@include('partials.departemen')
@include('partials.event')
@include('partials.stats')
@include('partials.socials')
@endsection