
@extends('layouts.app')

@section('content')

<div class="container py-4 detail-layanan-page">

    {{-- HEADER --}}
    <div class="page-header mb-4">
        <div>
            <h2 class="fw-bold mb-2">Detail Layanan</h2>
            <p class="text-muted mb-0">
                Masukkan berat atau jumlah untuk setiap layanan pelanggan:
                <strong>{{ $pelanggan['nama'] }}</strong>
            </p>
        </div>
    </div>

    {{-- FORM DETAIL LAYANAN --}}
    <div class="card detail-main-card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('pemesanan.alur.detail.simpan') }}" method="POST">
                @csrf

                <div class="detail-list">

                    @foreach ($layanans as $index => $layanan)

                        <div class="detail-item mb-3">

                            <div class="detail-item-header">
                                <span class="detail-number">{{ $index + 1 }}</span>
                                <h6 class="fw-bold mb-0">
                                    {{ $layanan['nama_layanan'] }}
                                </h6>
                            </div>

                            <div class="row g-3 align-items-end">

                                {{-- LAYANAN --}}
                                <div class="col-lg-5 col-md-6">
                                    <label class="form-label">Nama Layanan</label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        value="{{ $layanan['nama_layanan'] }}"
                                        readonly
                                    >

                                    <input
                                        type="hidden"
                                        name="layanan[{{ $index }}][id_layanan]"
                                        value="{{ $layanan['id_layanan'] }}"
                                    >
                                </div>

                                {{-- HARGA --}}
                                <div class="col-lg-3 col-md-6">
                                    <label class="form-label">Harga</label>

                                    <input
                                        type="text"
                                        class="form-control harga"
                                        value="Rp {{ number_format($layanan['harga'], 0, ',', '.') }}"
                                        data-harga="{{ $layanan['harga'] }}"
                                        readonly
                                    >
                                </div>

                                {{-- BERAT / JUMLAH --}}
                                <div class="col-lg-2 col-md-6">
                                    <label class="form-label">
                                        {{ $layanan['satuan'] }}
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control berat-jumlah"
                                        name="layanan[{{ $index }}][berat_jumlah]"
                                        min="0.01"
                                        step="0.01"
                                        value="{{ old('layanan.' . $index . '.berat_jumlah', 1) }}"
                                        required
                                    >
                                </div>

                                {{-- SUBTOTAL --}}
                                <div class="col-lg-2 col-md-6">
                                    <label class="form-label">Subtotal</label>

                                    <input
                                        type="text"
                                        class="form-control subtotal"
                                        value="Rp {{ number_format($layanan['harga'], 0, ',', '.') }}"
                                        readonly
                                    >
                                </div>

                            </div>
                        </div>

                    @endforeach

                </div>

                {{-- TOMBOL --}}
                <div class="form-actions mt-4">
                    <a
                        href="{{ route('pemesanan.alur.layanan') }}"
                        class="btn btn-back"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-next">
                        Lanjut
                        <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

{{-- STYLE --}}
<style>
    .detail-layanan-page {
        max-width: 1240px;
    }

    .detail-layanan-page .page-header h2 {
        color: #0f172a;
        font-size: 25px;
    }

    .detail-layanan-page .page-header p {
        font-size: 14px;
    }

    .detail-main-card {
        border-radius: 14px;
        background: #ffffff;
    }

    .detail-item {
        padding: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .detail-item:hover {
        border-color: #bfdbfe;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .detail-item-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        color: #0f172a;
    }

    .detail-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
    }

    .detail-layanan-page .form-label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .detail-layanan-page .form-control {
        min-height: 43px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        color: #1e293b;
        font-size: 14px;
        box-shadow: none;
    }

    .detail-layanan-page .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .detail-layanan-page .form-control[readonly] {
        background: #f8fafc;
        color: #475569;
    }

    .detail-layanan-page .subtotal {
        color: #2563eb !important;
        font-weight: 700;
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
        border: 1px solid #64748b;
        color: #ffffff;
    }

    .btn-back:hover {
        background: #475569;
        border-color: #475569;
        color: #ffffff;
    }

    .btn-next {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #ffffff;
    }

    .btn-next:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #ffffff;
    }

    @media (max-width: 767px) {
        .detail-layanan-page {
            padding-left: 15px;
            padding-right: 15px;
        }

        .detail-layanan-page .page-header h2 {
            font-size: 21px;
        }

        .detail-main-card .card-body {
            padding: 18px !important;
        }

        .detail-item {
            padding: 15px;
        }

        .detail-item-header {
            margin-bottom: 15px;
        }

        .form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }
</style>

{{-- HITUNG SUBTOTAL OTOMATIS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const rows = document.querySelectorAll('.detail-item');

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });
    }

    function hitungSubtotal() {

        rows.forEach(function (row) {

            const hargaInput = row.querySelector('.harga');
            const jumlahInput = row.querySelector('.berat-jumlah');
            const subtotalInput = row.querySelector('.subtotal');

            if (!hargaInput || !jumlahInput || !subtotalInput) {
                return;
            }

            const harga = parseFloat(hargaInput.dataset.harga) || 0;
            const jumlah = parseFloat(jumlahInput.value) || 0;

            const subtotal = harga * jumlah;

            subtotalInput.value = formatRupiah(subtotal);

        });
    }

    document.querySelectorAll('.berat-jumlah').forEach(function (input) {
        input.addEventListener('input', hitungSubtotal);
    });

    hitungSubtotal();

});
</script>

@endsection
