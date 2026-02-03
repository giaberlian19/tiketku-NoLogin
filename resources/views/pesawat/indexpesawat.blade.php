@extends('welcome')
@section('title', 'pesawat | tiketKU')

@section('content')

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg bg-success  sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand text-light mx-5" href="{{ route('halaman') }}">tiketKU</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
                aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse " id="navbarScroll">
                <ul class="navbar-nav mx-auto my-lg-0 navbar-nav-scroll">
                    <li class="nav-item ">
                        <a class="nav-link text-light mx-3" href="{{ route('halaman') }}">HOME</a>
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
                            <li><a class="dropdown-item active" href="{{ route('pesawat.index') }}">Pesawat</a></li>
                            <li><a class="dropdown-item " href="{{ route('bus.index') }}">Bus</a></li>
                            <li><a class="dropdown-item" href="{{ route('ferry.index') }}">Kapal</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <button class="btn btn-primary mx-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                            Tambah
                        </button>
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
                <h4>----pesawat----</h4>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="container my-5">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama maskapai</th>
                        <th>Tujuan</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pesawat as $p)
                        <tr>
                            <td>{{ $p->nama_pesawat }}</td>
                            <td>{{ $p->tujuan }}</td>
                            <td>Rp {{ $p->harga }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $p->id }}">
                                    Edit
                                </button>

                                <form action="{{ route('pesawat.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="modalEdit{{ $p->id }}">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('pesawat.update', $p->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit pesawat</h5>
                                        </div>

                                        <div class="modal-body">
                                            <input class="form-control mb-2" name="nama_pesawat"
                                                value="{{ $p->nama_pesawat }}">

                                            <input class="form-control mb-2" name="tujuan" value="{{ $p->tujuan }}">

                                            <input class="form-control" name="harga" value="{{ $p->harga }}">
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-warning">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
            {{ $pesawat->links() }}
        </div>

        {{-- MODAL TAMBAH --}}
        <div class="modal fade" id="modalTambah">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('pesawat.store') }}">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Tambah pesawat</h5>
                        </div>
                        <div class="modal-body">
                            <input class="form-control mb-2" name="nama_pesawat" placeholder="Nama pesawat">
                            <input class="form-control mb-2" name="tujuan" placeholder="Tujuan">
                            <input class="form-control" name="harga" placeholder="Harga">
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
@endsection
