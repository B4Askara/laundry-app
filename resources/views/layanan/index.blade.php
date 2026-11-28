
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Layanan</h2>

        <a href="{{ route('layanan.create') }}" class="btn btn-primary">
            + Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TABEL DATA LAYANAN --}}
    <div class="card mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Daftar Layanan</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Layanan</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Satuan</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($layanans as $layanan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $layanan->nama_layanan }}</td>

                                <td>{{ ucfirst($layanan->kategori) }}</td>

                                <td>
                                    Rp {{ number_format($layanan->harga, 0, ',', '.') }}
                                </td>

                                <td>{{ $layanan->satuan }}</td>

                                <td>
                                    <a href="{{ route('layanan.show', $layanan->id_layanan) }}"
                                       class="btn btn-info btn-sm">
                                        Detail
                                    </a>

                                    <a href="{{ route('layanan.edit', $layanan->id_layanan) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('layanan.destroy', $layanan->id_layanan) }}"
                                          method="POST"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus layanan ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data layanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- TABEL BIAYA PENGAMBILAN --}}
    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">Biaya Pengambilan</h5>
                <p class="text-muted mb-0">
                    Atur biaya tambahan untuk pengantaran pesanan pelanggan.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th width="70">No</th>
                            <th>Metode Pengambilan</th>
                            <th>Biaya</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Ambil Sendiri</td>
                            <td>Rp 0</td>
                            <td>
                                <span class="badge bg-secondary">Tetap</span>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Diantar</td>

                            <td colspan="2">
                                <form action="{{ route('layanan.ongkir.update') }}"
                                      method="POST"
                                      class="d-flex flex-wrap gap-2 align-items-center">

                                    @csrf
                                    @method('PUT')

                                    <div class="input-group" style="max-width: 250px;">
                                        <span class="input-group-text">Rp</span>

                                        <input type="number"
                                               name="ongkir"
                                               class="form-control"
                                               value="{{ old('ongkir', $pengaturan->ongkir) }}"
                                               min="0"
                                               max="99999999"
                                               step="1"
                                               required>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="bi bi-save"></i>
                                        Simpan
                                    </button>

                                </form>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
