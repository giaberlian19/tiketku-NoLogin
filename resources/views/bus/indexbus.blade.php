@extends('welcome')
@section('title', 'BUS | tiketKU')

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
                            <li><a class="dropdown-item" href="{{ route('pesawat.index') }}">Pesawat</a></li>
                            <li><a class="dropdown-item active" href="{{ route('bus.index') }}">Bus</a></li>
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
                <h4>----BUS----</h4>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="container my-5">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Nama BUS</th>
                        <th>Tujuan</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bus as $b)
                        <tr>
                            <td>{{ $b->nama_bus }}</td>
                            <td>{{ $b->tujuan }}</td>
                            <td>Rp {{ $b->harga }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $b->id }}">
                                    Edit
                                </button>

                                <form action="{{ route('bus.destroy', $b->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="modalEdit{{ $b->id }}">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('bus.update', $b->id) }}">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5>Edit bus</h5>
                                        </div>

                                        <div class="modal-body">
                                            <input class="form-control mb-2" name="nama_bus" value="{{ $b->nama_bus }}">

                                            <input class="form-control mb-2" name="tujuan" value="{{ $b->tujuan }}">

                                            <input class="form-control" name="harga" value="{{ $b->harga }}">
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

            {{ $bus->links() }}
        </div>

        {{-- MODAL TAMBAH --}}
        <div class="modal fade" id="modalTambah">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('bus.store') }}">
                    @csrf

                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Tambah bus</h5>
                        </div>

                        <div class="modal-body">
                            <input class="form-control mb-2" name="nama_bus" placeholder="Nama bus">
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
