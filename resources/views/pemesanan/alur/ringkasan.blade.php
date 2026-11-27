
@extends('layouts.app')

@section('content')

<div class="container py-4 ringkasan-page">

    {{-- HEADER --}}
    <div class="page-header mb-4">
        <div>
            <h2 class="fw-bold mb-2">Ringkasan Pesanan</h2>
            <p class="text-muted mb-0">
                Periksa kembali pesanan sebelum melanjutkan ke pembayaran.
            </p>
        </div>

        <span class="step-badge">
            <i class="bi bi-receipt me-1"></i>
            Langkah 6
        </span>
    </div>

    {{-- PESAN SUKSES --}}
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <strong class="d-block mb-2">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                Terdapat kesalahan:
            </strong>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DATA PELANGGAN --}}
    <div class="card summary-card border-0 shadow-sm mb-4">

        <div class="card-header">
            <div class="section-heading">
                <div class="heading-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <h5>Data Pelanggan</h5>
                    <small>Informasi pelanggan pemesan</small>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="info-label">Nama Pelanggan</div>
                    <div class="info-value">
                        {{ $pelanggan['nama'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Nomor HP</div>
                    <div class="info-value">
                        {{ $pelanggan['no_hp'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-label">Alamat</div>
                    <div class="info-value">
                        {{ $pelanggan['alamat'] ?? '-' }}
                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- DETAIL LAYANAN --}}
    <div class="card summary-card border-0 shadow-sm mb-4">

        <div class="card-header">
            <div class="section-heading">
                <div class="heading-icon">
                    <i class="bi bi-basket2-fill"></i>
                </div>

                <div>
                    <h5>Detail Layanan</h5>
                    <small>Daftar layanan yang dipesan pelanggan</small>
                </div>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="ps-4">Layanan</th>
                            <th>Harga</th>
                            <th>Berat / Jumlah</th>
                            <th class="pe-4">Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($detailLayanan as $detail)

                            <tr>

                                <td class="ps-4">
                                    <div class="service-name">
                                        {{ $detail['nama_layanan'] }}
                                    </div>

                                    @if (!empty($detail['pakai_reward']))
                                        <span class="reward-badge">
                                            <i class="bi bi-gift-fill me-1"></i>
                                            Reward Gratis
                                        </span>
                                    @endif
                                </td>

                                <td class="price-text">
                                    Rp {{ number_format($detail['harga'], 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ rtrim(rtrim(number_format($detail['berat_jumlah'], 2, ',', '.'), '0'), ',') }}
                                    {{ $detail['satuan'] ?? '' }}
                                </td>

                                <td class="pe-4 fw-bold">
                                    Rp {{ number_format($detail['subtotal'], 0, ',', '.') }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

        </div>

    </div>

    {{-- PENGAMBILAN DAN TOTAL --}}
    <div class="row g-4">

        {{-- PENGAMBILAN --}}
        <div class="col-lg-6">

            <div class="card summary-card border-0 shadow-sm h-100">

                <div class="card-header">
                    <div class="section-heading">
                        <div class="heading-icon">
                            <i class="bi bi-truck"></i>
                        </div>

                        <div>
                            <h5>Pengambilan</h5>
                            <small>Metode penerimaan pesanan</small>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <div class="detail-row">
                        <span>Metode Pengambilan</span>
                        <strong>
                            {{ $pengambilan['metode'] ?? '-' }}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Biaya Pengantaran</span>
                        <strong>
                            Rp {{ number_format($ongkir, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr class="section-divider">

                    <div class="section-heading mb-3">
                        <div class="heading-icon">
                            <i class="bi bi-gift"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-0">Reward Digunakan</h6>
                        </div>
                    </div>

                    @if ($reward)

                        <div class="reward-info">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>
                                {{ $reward['nama_reward'] ?? 'Reward' }}
                            </strong>
                        </div>

                        <small class="text-muted">
                            Potongan diberikan pada layanan yang memenuhi syarat reward.
                        </small>

                    @else

                        <p class="text-muted mb-0 small">
                            Tidak menggunakan reward.
                        </p>

                    @endif

                </div>

            </div>

        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="col-lg-6">

            <div class="card summary-card border-0 shadow-sm h-100">

                <div class="card-header">
                    <div class="section-heading">
                        <div class="heading-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>

                        <div>
                            <h5>Total Pembayaran</h5>
                            <small>Rincian biaya pesanan</small>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <div class="detail-row">
                        <span>Subtotal Layanan</span>
                        <strong>
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Ongkir</span>
                        <strong>
                            Rp {{ number_format($ongkir, 0, ',', '.') }}
                        </strong>
                    </div>

                    <hr class="section-divider">

                    <div class="total-box">
                        <span>Total Tagihan</span>

                        <strong>
                            Rp {{ number_format($totalHarga, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- TOMBOL AKSI --}}
    <div class="form-actions mt-4">

        <button
            type="button"
            class="btn btn-back"
            onclick="window.history.back()"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </button>

        <form
            action="{{ route('pemesanan.alur.konfirmasi') }}"
            method="POST"
            onsubmit="this.querySelector('button[type=submit]').disabled = true;
                      this.querySelector('button[type=submit]').innerText = 'Memproses...';"
        >
            @csrf

            <button type="submit" class="btn btn-next">
                Konfirmasi & Lanjut Pembayaran
                <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

    </div>

</div>

<style>
    .ringkasan-page {
        max-width: 1240px;
    }

    .ringkasan-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .ringkasan-page h2 {
        color: #0f172a;
        font-size: 25px;
    }

    .ringkasan-page .page-header p {
        font-size: 14px;
    }

    .step-badge {
        display: inline-flex;
        align-items: center;
        padding: 9px 14px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .summary-card {
        overflow: hidden;
        border-radius: 13px;
        background: #ffffff;
    }

    .summary-card .card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .section-heading h5 {
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .section-heading h6 {
        color: #0f172a;
    }

    .section-heading small {
        color: #64748b;
        font-size: 12px;
    }

    .info-label {
        margin-bottom: 6px;
        color: #64748b;
        font-size: 12px;
    }

    .info-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .ringkasan-page .table thead th {
        padding-top: 15px;
        padding-bottom: 15px;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .ringkasan-page .table tbody td {
        padding-top: 16px;
        padding-bottom: 16px;
        color: #334155;
        font-size: 13px;
        border-color: #f1f5f9;
    }

    .service-name {
        color: #0f172a;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .price-text {
        white-space: nowrap;
    }

    .reward-badge {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 6px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 600;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 17px;
        color: #64748b;
        font-size: 13px;
    }

    .detail-row strong {
        color: #1e293b;
        text-align: right;
    }

    .section-divider {
        border-color: #e2e8f0;
        opacity: 1;
        margin: 20px 0;
    }

    .reward-info {
        display: inline-block;
        margin-bottom: 8px;
        padding: 9px 12px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
    }

    .total-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .total-box span {
        color: #0f172a;
        font-size: 15px;
        font-weight: 700;
    }

    .total-box strong {
        color: #2563eb;
        font-size: 21px;
        font-weight: 800;
        text-align: right;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .form-actions .btn {
        min-height: 43px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-back {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
    }

    .btn-back:hover {
        background: #f1f5f9;
        color: #334155;
    }

    .btn-next {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #ffffff;
    }

    .btn-next:hover {
        background: #1d4ed8;
        color: #ffffff;
    }

    .btn-next:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    @media (max-width: 767px) {
        .ringkasan-page h2 {
            font-size: 21px;
        }

        .ringkasan-page .page-header {
            align-items: flex-start;
        }

        .ringkasan-page .page-header p {
            font-size: 12px;
        }

        .step-badge {
            padding: 7px 9px;
            font-size: 11px;
        }

        .summary-card .card-header {
            padding: 14px 16px;
        }

        .summary-card .card-body {
            padding: 17px !important;
        }

        .total-box strong {
            font-size: 17px;
        }

        .form-actions {
            align-items: stretch;
        }

        .form-actions form {
            flex: 1;
        }

        .form-actions .btn {
            width: 100%;
            height: 100%;
            padding: 10px;
            font-size: 12px;
        }
    }
</style>

@endsection
