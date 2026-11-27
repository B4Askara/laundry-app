
@extends('layouts.app')

@section('content')

<style>
    .payment-page {
        padding: 10px 0 30px;
    }

    .payment-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .payment-header h1 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .payment-header p {
        color: #64748b;
        margin: 0;
    }

    .payment-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .payment-card-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 22px;
        color: #0f172a;
    }

    .payment-page .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .payment-page .form-control,
    .payment-page .form-select {
        min-height: 44px;
        border-radius: 8px;
        border-color: #cbd5e1;
    }

    .payment-page .form-control:focus,
    .payment-page .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .payment-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .payment-section-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #0f172a;
    }

    .service-list {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
    }

    .service-item {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding-bottom: 13px;
        margin-bottom: 13px;
        border-bottom: 1px solid #e2e8f0;
    }

    .service-item:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
    }

    .service-name {
        font-weight: 600;
        color: #1e293b;
    }

    .service-price {
        font-weight: 600;
        white-space: nowrap;
        color: #334155;
    }

    .payment-total {
        background: #eff6ff;
        border-radius: 9px;
        padding: 15px;
        margin-top: 15px;
    }

    .payment-total strong {
        color: #2563eb;
        font-size: 19px;
    }

    .payment-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .payment-actions .btn {
        min-height: 43px;
        padding: 9px 18px;
        border-radius: 8px;
        font-weight: 600;
    }

    #qris-panel {
        background: #f8fafc;
        border-color: #e2e8f0 !important;
        border-radius: 12px !important;
    }

    @media (max-width: 768px) {
        .payment-card {
            padding: 18px;
        }

        .payment-header h1 {
            font-size: 22px;
        }

        .payment-actions {
            flex-direction: column-reverse;
        }

        .payment-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="container-fluid payment-page">

    <div class="payment-header">
        <div>
            <h1>Pembayaran</h1>
            <p>Proses pembayaran pesanan pelanggan.</p>
        </div>
    </div>

    <div class="payment-card">

        <div class="payment-card-title">
            <i class="bi bi-credit-card me-2"></i>
            Detail Pembayaran
        </div>

        <div class="row g-4">

            {{-- INFORMASI PELANGGAN --}}
            <div class="col-lg-6">
                <div class="payment-section">

                    <div class="payment-section-title">
                        <i class="bi bi-person-circle me-2"></i>
                        Informasi Pesanan
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $pemesanan->pelanggan->nama ?? '-' }}"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="text"
                            class="form-control"
                            value="{{ $pemesanan->tanggal }}"
                            readonly>
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Total Harga</label>
                        <input type="text"
                            class="form-control fw-bold"
                            value="Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}"
                            readonly>
                    </div>

                </div>
            </div>

            {{-- DETAIL LAYANAN --}}
            <div class="col-lg-6">
                <div class="payment-section">

                    <div class="payment-section-title">
                        <i class="bi bi-basket2 me-2"></i>
                        Rincian Layanan
                    </div>

                    <div class="service-list">

                        @foreach($pemesanan->detailPemesanan as $detail)
                            <div class="service-item">
                                <div>
                                    <div class="service-name">
                                        {{ $detail->layanan->nama_layanan ?? '-' }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $detail->berat_jumlah }}
                                        {{ $detail->layanan->satuan ?? '' }}
                                    </small>

                                    @if($detail->pakai_reward)
                                        <div class="small text-success mt-1">
                                            <i class="bi bi-gift-fill"></i>
                                            Menggunakan Reward
                                        </div>
                                    @endif
                                </div>

                                <div class="service-price">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex justify-content-between mt-3">
                            <span class="text-muted">Ongkir</span>
                            <strong>
                                Rp {{ number_format($pemesanan->ongkir, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="payment-total">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Total Pembayaran</span>
                                <strong>
                                    Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <hr class="my-4">

        {{-- FORM PEMBAYARAN --}}
        <div class="payment-card-title">
            <i class="bi bi-wallet2 me-2"></i>
            Form Pembayaran
        </div>

        <form action="{{ route('pembayaran.store', $pemesanan->id_pemesanan) }}"
              method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Jumlah Bayar</label>

                    <input type="number"
                        name="jumlah_bayar"
                        class="form-control"
                        min="{{ $pemesanan->total_harga }}"
                        step="1000"
                        value="{{ old('jumlah_bayar', $pemesanan->total_harga) }}"
                        required>

                    @error('jumlah_bayar')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Metode Pembayaran</label>

                    <select name="metode_pembayaran"
                        id="metode_pembayaran"
                        class="form-select"
                        required>

                        <option value="">-- Pilih Metode --</option>

                        <option value="cash"
                            {{ old('metode_pembayaran') == 'cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="transfer"
                            {{ old('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>
                            Transfer
                        </option>

                        <option value="qris"
                            {{ old('metode_pembayaran') == 'qris' ? 'selected' : '' }}>
                            QRIS
                        </option>

                    </select>

                    @error('metode_pembayaran')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- PANEL QRIS --}}
            <div id="qris-panel"
                class="border p-4 mt-4 text-center"
                style="display: none;">

                <h5 class="fw-bold mb-2">Pembayaran QRIS</h5>

                <p class="text-muted">
                    Scan kode QR berikut menggunakan aplikasi pembayaran.
                </p>

                @if(!empty($pengaturan?->qris_image))

                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::url($pengaturan->qris_image) }}"
                        alt="QRIS Laundry"
                        class="img-fluid rounded border p-2"
                        style="max-width: 300px; max-height: 350px; object-fit: contain;">

                    <p class="small text-muted mt-3 mb-0">
                        Pastikan nominal pembayaran sesuai sebelum melakukan pembayaran.
                    </p>

                @else

                    <div class="alert alert-warning mb-0">
                        Gambar QRIS belum tersedia. Silakan upload gambar QRIS
                        melalui halaman Pengaturan terlebih dahulu.
                    </div>

                @endif

                <div class="alert alert-info text-start mt-3 mb-0">
                    <i class="bi bi-info-circle"></i>
                    Pembayaran belum tercatat hanya dengan memilih QRIS.
                    Klik tombol Proses Pembayaran setelah pembayaran dikonfirmasi.
                    Sistem ini belum memverifikasi pembayaran QRIS secara otomatis.
                </div>

            </div>

            {{-- TOMBOL --}}
            <div class="payment-actions">

                <a href="{{ route('pembayaran.index') }}"
                    class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-credit-card me-1"></i>
                    Proses Pembayaran
                </button>

            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const metode = document.getElementById('metode_pembayaran');
    const panelQris = document.getElementById('qris-panel');

    function tampilkanQris() {
        panelQris.style.display = metode.value === 'qris' ? 'block' : 'none';
    }

    metode.addEventListener('change', tampilkanQris);
    tampilkanQris();
});
</script>

@endsection
