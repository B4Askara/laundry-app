
@extends('layouts.app')

@section('content')

<div class="container py-4 metode-pengambilan-page">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-2">Metode Pengambilan</h2>

        <p class="text-muted mb-0">
            Pilih metode pengambilan untuk pelanggan:
            <strong>{{ $pelanggan['nama'] }}</strong>
        </p>
    </div>

    {{-- CARD UTAMA --}}
    <div class="card border-0 shadow-sm main-card">
        <div class="card-body p-4">

            <div class="mb-4">
                <h5 class="fw-bold mb-1">Pilih Metode</h5>
                <p class="text-muted small mb-0">
                    Tentukan bagaimana pelanggan akan menerima pesanannya.
                </p>
            </div>

            <form
                action="{{ route('pemesanan.alur.pengambilan.simpan') }}"
                method="POST"
            >
                @csrf

                {{-- PILIHAN PENGAMBILAN --}}
                <div class="row g-3">

                    @forelse ($pengambilans as $pengambilan)

                        <div class="col-md-6">

                            <label class="option-card w-100">

                                <input
                                    type="radio"
                                    name="id_pengambilan"
                                    value="{{ $pengambilan->id_pengambilan }}"
                                    class="form-check-input option-radio"
                                    {{ old('id_pengambilan') == $pengambilan->id_pengambilan ? 'checked' : '' }}
                                    required
                                >

                                <div class="option-content">

                                    <div class="option-icon">
                                        @if ($pengambilan->metode === 'diantar')
                                            <i class="bi bi-truck"></i>
                                        @else
                                            <i class="bi bi-shop"></i>
                                        @endif
                                    </div>

                                    <div class="option-info">

                                        <h6 class="fw-bold mb-1">
                                            {{ ucfirst($pengambilan->metode) }}
                                        </h6>

                                        @if ($pengambilan->metode === 'diantar')

                                            <p class="text-muted small mb-2">
                                                Pesanan akan diantarkan kepada pelanggan.
                                            </p>

                                            <span class="ongkir-label">
                                                Ongkir:
                                                Rp {{ number_format($pengambilan->ongkir, 0, ',', '.') }}
                                            </span>

                                        @else

                                            <p class="text-muted small mb-0">
                                                Pelanggan mengambil pesanan langsung di tempat.
                                            </p>

                                            <span class="gratis-label">
                                                Tanpa biaya tambahan
                                            </span>

                                        @endif

                                    </div>

                                </div>

                            </label>

                        </div>

                    @empty

                        <div class="col-12">
                            <div class="alert alert-warning mb-0">
                                Belum ada metode pengambilan.
                            </div>
                        </div>

                    @endforelse

                </div>

                {{-- TOMBOL --}}
                <div class="form-actions mt-4">

                    <a
                        href="{{ route('pemesanan.alur.detail') }}"
                        class="btn btn-back"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="btn btn-next"
                        {{ $pengambilans->isEmpty() ? 'disabled' : '' }}
                    >
                        Lanjut
                        <i class="bi bi-arrow-right ms-1"></i>
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<style>
    .metode-pengambilan-page {
        max-width: 1240px;
    }

    .metode-pengambilan-page h2 {
        color: #0f172a;
        font-size: 25px;
    }

    .metode-pengambilan-page .main-card {
        border-radius: 14px;
        background: #ffffff;
    }

    .metode-pengambilan-page .option-card {
        display: block;
        position: relative;
        height: 100%;
        padding: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .metode-pengambilan-page .option-card:hover {
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .metode-pengambilan-page .option-card:has(.option-radio:checked) {
        border-color: #2563eb;
        background: #eff6ff;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.08);
    }

    .metode-pengambilan-page .option-content {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding-left: 25px;
    }

    .metode-pengambilan-page .option-radio {
        position: absolute;
        top: 23px;
        left: 20px;
        margin: 0;
        cursor: pointer;
    }

    .metode-pengambilan-page .option-radio:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }

    .metode-pengambilan-page .option-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 22px;
    }

    .metode-pengambilan-page .option-info h6 {
        color: #0f172a;
        font-size: 15px;
    }

    .metode-pengambilan-page .option-info p {
        font-size: 13px;
        line-height: 1.5;
    }

    .metode-pengambilan-page .ongkir-label,
    .metode-pengambilan-page .gratis-label {
        display: inline-block;
        font-size: 12px;
        font-weight: 600;
    }

    .metode-pengambilan-page .ongkir-label {
        color: #2563eb;
    }

    .metode-pengambilan-page .gratis-label {
        color: #15803d;
    }

    .metode-pengambilan-page .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .metode-pengambilan-page .form-actions .btn {
        min-height: 42px;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .metode-pengambilan-page .btn-back {
        background: #64748b;
        border-color: #64748b;
        color: #ffffff;
    }

    .metode-pengambilan-page .btn-back:hover {
        background: #475569;
        color: #ffffff;
    }

    .metode-pengambilan-page .btn-next {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    .metode-pengambilan-page .btn-next:hover {
        background: #1d4ed8;
        color: #ffffff;
    }

    .metode-pengambilan-page .btn-next:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    @media (max-width: 767px) {
        .metode-pengambilan-page h2 {
            font-size: 21px;
        }

        .metode-pengambilan-page .main-card .card-body {
            padding: 18px !important;
        }

        .metode-pengambilan-page .option-card {
            padding: 17px;
        }

        .metode-pengambilan-page .form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }
</style>

@endsection
