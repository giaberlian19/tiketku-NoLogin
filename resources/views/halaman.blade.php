@extends('welcome')

@section('title', 'selamat datang')
@section('content')
    <!---navigasi web--->
    <nav class="navbar navbar-expand-lg bg-success  sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand text-light mx-5" href="#">tiketKU</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse " id="navbarScroll">
                <ul class="navbar-nav mx-auto my-lg-0 navbar-nav-scroll">
                    <li class="nav-item ">
                        <a class="nav-link text-light mx-3" href="#">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light mx-3" href="#">Profil</a>
                    </li>
                    <li class="nav-item dropdown mx-3">
                        <a class="nav-link dropdown-toggle text-light" href="#" role="button"2
                            data-bs-toggle="dropdown">
                            Kategori
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('kereta.index') }}">Kereta</a></li>
                            <li><a class="dropdown-item" href="{{ route('pesawat.index') }}">Pesawat</a></li>
                            <li><a class="dropdown-item" href="{{ route('bus.index') }}">Bus</a></li>
                            <li><a class="dropdown-item" href="{{ route('ferry.index') }}">Kapal</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!---jumbotron-->
    <div class="vh-100 d-flex flex-column">
        <!-- BAGIAN GAMBAR SETENGAH TINGGI -->
        <div class="position-relative h-50">
            <img src="{{ asset('img/jumbotron.jpg') }}" class="w-100 h-100 object-fit-cover modif" alt="Jumbotron">

            <!-- TEKS DI TENGAH GAMBAR -->
            <div class="position-absolute top-50 start-50 translate-middle text-white text-center">
                <h2>selamat datang di myticket</h2>
            </div>
        </div>

        <!-- SISA HALAMAN (BISA DIISI KONTEN LAIN) -->
        <section class="flex-grow-1 background-color py-5">
            <div class="container">
                <h1 class="text-center mb-5 fw-bold">Kategori Tiket</h1>
                <div class="row g-4 justify-content-center">

                    <!---tiket pesawat--->

                    <div class="col-6 col-md-3">
                        <a class="text-decoration-none text-white" href="{{ route('pesawat.index') }}">
                            <div class="card bg-dark border-0 shadow-sm overflow-hidden h-100 position-relative">
                                <img src="{{ asset('/img/pesawat.jpg') }}" class="card-img img-fluid" alt="Pesawat"
                                    style="filter: brightness(0.6); min-height: 205px; object-fit: cover;">
                                <div class="card-img-overlay d-flex">
                                    <h3 class="card-title mb-0 fw-bold text-light">PESAWAT</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a class="text-decoration-none text-white" href="{{ route('kereta.index') }}">
                            <div class="card bg-dark border-0 shadow-sm overflow-hidden h-100 position-relative">
                                <img src="{{ asset('/img/keretea.jpg') }}" class="card-img img-fluid" alt="Pesawat"
                                    style="filter: brightness(0.6); min-height: 200px; object-fit: cover;">
                                <div class="card-img-overlay d-flex">
                                    <h3 class="card-title mb-0 fw-bold text-light">KERETA</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a class="text-decoration-none text-white" href="{{ route('bus.index') }}">
                            <div class="card bg-dark border-0 shadow-sm overflow-hidden h-100 position-relative">
                                <img src="{{ asset('/img/bus.jpg') }}" class="card-img img-fluid" alt="Pesawat"
                                    style="filter: brightness(0.6); min-height: 200px; object-fit: cover;">
                                <div class="card-img-overlay d-flex">
                                    <h3 class="card-title mb-0 fw-bold text-light">BUS</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a class="text-decoration-none text-white" href="{{ route('ferry.index') }}">
                            <div class="card bg-dark border-0 shadow-sm overflow-hidden h-100 position-relative">
                                <img src="{{ asset('/img/ferry.jpg') }}" class="card-img img-fluid" alt="Pesawat"
                                    style="filter: brightness(0.6); min-height: 200px; object-fit: cover;">
                                <div class="card-img-overlay d-flex">
                                    <h3 class="card-title mb-0 fw-bold text-light">ferry</h3>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <footer class="bg-dark text-light pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">

                <div class="col-md-4 mb-3">
                    <h5>tiketKU</h5>
                    <p>Platform pemesanan tiket kereta, bus, dan pesawat.</p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('halaman') }}" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="{{ route('kereta.index') }}" class="text-light text-decoration-none">Kereta</a></li>
                        <li><a href="{{ route('bus.index') }}" class="text-light text-decoration-none">Bus</a></li>
                        <li><a href="{{ route('pesawat.index') }}" class="text-light text-decoration-none">Pesawat</a></li>
                        <li><a href="{{ route('ferry.index') }}" class="text-light text-decoration-none">Kapal</a></li>
                    </ul>
                </div>

                <div class="col-md-4 mb-3">
                    <h5>Kontak</h5>
                    <a href="https://github.com/giaberlian9" class="text-light text-decoration-none">github: giaberlian9</a>
                    <p>Email: giaberlian9@gmail.com</p>
                    <p>Telp: 085318322938</p>
                </div>

            </div>

            <hr class="border-secondary">

            <div class="text-center">
                <small>© 2026 tiketKU. All rights reserved.</small>
            </div>
        </div>
    </footer>

@endsection
