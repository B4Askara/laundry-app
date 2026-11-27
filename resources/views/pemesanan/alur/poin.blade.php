
@extends('layouts.app')

@section('content')

<div class="container py-4 poin-stempel-page">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-2">Poin / Stempel</h2>

        <p class="text-muted mb-0">
            Cek jumlah stempel pelanggan sebelum memilih reward.
        </p>
    </div>

    <div class="card border-0 shadow-sm main-card">
        <div class="card-body p-4">

            {{-- INFORMASI PELANGGAN --}}
            <div class="customer-section mb-4">

                <div class="customer-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="customer-info">
                    <span class="section-label">Informasi Pelanggan</span>

                    <h5 class="fw-bold mb-2">
                        {{ $pelanggan['nama'] }}
                    </h5>

                    <p class="text-muted mb-0">
                        <i class="bi bi-telephone me-1"></i>
                        {{ $pelanggan['no_hp'] ?: '-' }}
                    </p>
                </div>

            </div>

            {{-- JUMLAH STEMPEL --}}
            <div class="stamp-card mb-4">

                <div class="stamp-icon">
                    <i class="bi bi-award-fill"></i>
                </div>

                <div>
                    <span class="stamp-label">Total Stempel Pelanggan</span>

                    <div class="stamp-count">
                        {{ $pelanggan['stempel'] }}
                        <span>Stempel</span>
                    </div>

                    <p class="stamp-description mb-0">
                        Kumpulkan stempel untuk mendapatkan layanan gratis.
                    </p>
                </div>

            </div>

            {{-- LAYANAN DIPILIH --}}
            <div class="service-section mb-4">

                <div class="section-heading mb-3">
                    <div class="heading-icon">
                        <i class="bi bi-basket2-fill"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-0">Layanan yang Dipilih</h6>
                        <small class="text-muted">
                            Daftar layanan dalam transaksi ini
                        </small>
                    </div>
                </div>

                <div class="service-list">

                    @forelse ($detailLayanan as $layanan)

                        <div class="service-item">

                            <div class="service-name">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ $layanan['nama_layanan'] }}
                            </div>

                            <span class="service-quantity">
                                {{ $layanan['berat_jumlah'] }}
                                {{ $layanan['satuan'] }}
                            </span>

                        </div>

                    @empty

                        <p class="text-muted mb-0">
                            Belum ada layanan yang dipilih.
                        </p>

                    @endforelse

                </div>

            </div>

            {{-- INFORMASI BONUS STEMPEL --}}
            <div class="stamp-notice">

                <div class="notice-icon">
                    <i class="bi bi-info-circle-fill"></i>
                </div>

                <div>
                    <strong>Bonus Stempel</strong>

                    <p class="mb-0">
                        Setiap transaksi yang berhasil dibayar akan mendapatkan
                        <strong>+1 stempel</strong>.
                    </p>
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="form-actions mt-4">

                <a
                    href="{{ route('pemesanan.alur.pengambilan') }}"
                    class="btn btn-back"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <a
                    href="{{ route('pemesanan.alur.reward') }}"
                    class="btn btn-next"
                >
                    Lanjut
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>

        </div>
    </div>

</div>

<style>
    .poin-stempel-page {
        max-width: 1240px;
    }

    .poin-stempel-page h2 {
        color: #0f172a;
        font-size: 25px;
    }

    .poin-stempel-page .main-card {
        border-radius: 14px;
        background: #ffffff;
    }

    .customer-section {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .customer-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 24px;
    }

    .section-label {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 12px;
    }

    .customer-info h5 {
        color: #0f172a;
        font-size: 17px;
    }

    .customer-info p {
        font-size: 13px;
    }

    .stamp-card {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 22px;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        background: #eff6ff;
    }

    .stamp-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 29px;
    }

    .stamp-label {
        color: #475569;
        font-size: 13px;
        font-weight: 600;
    }

    .stamp-count {
        margin: 3px 0;
        color: #1d4ed8;
        font-size: 27px;
        font-weight: 800;
    }

    .stamp-count span {
        font-size: 14px;
        font-weight: 600;
    }

    .stamp-description {
        color: #64748b;
        font-size: 12px;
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
        border-radius: 10px;
        background: #f1f5f9;
        color: #2563eb;
        font-size: 18px;
    }

    .section-heading h6 {
        color: #0f172a;
        font-size: 14px;
    }

    .section-heading small {
        font-size: 12px;
    }

    .service-list {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .service-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .service-item:last-child {
        border-bottom: none;
    }

    .service-name {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .service-name i {
        color: #16a34a;
    }

    .service-quantity {
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    .stamp-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        background: #f8fbff;
        color: #1e40af;
    }

    .notice-icon {
        font-size: 19px;
    }

    .stamp-notice strong {
        font-size: 13px;
    }

    .stamp-notice p {
        margin-top: 4px;
        color: #475569;
        font-size: 13px;
        line-height: 1.5;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .form-actions .btn {
        min-height: 42px;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-back {
        background: #64748b;
        border-color: #64748b;
        color: #ffffff;
    }

    .btn-back:hover {
        background: #475569;
        color: #ffffff;
    }

    .btn-next {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    .btn-next:hover {
        background: #1d4ed8;
        color: #ffffff;
    }

    @media (max-width: 767px) {
        .poin-stempel-page h2 {
            font-size: 21px;
        }

        .poin-stempel-page .main-card .card-body {
            padding: 18px !important;
        }

        .stamp-card {
            padding: 16px;
            gap: 13px;
        }

        .stamp-icon {
            width: 48px;
            height: 48px;
            font-size: 24px;
        }

        .stamp-count {
            font-size: 23px;
        }

        .service-item {
            padding: 12px;
        }

        .form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }
</style>

@endsection
