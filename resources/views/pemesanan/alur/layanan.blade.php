
@extends('layouts.app')

@section('content')

<style>
    .layanan-page {
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
        padding: 28px 0;
    }

    /* HEADER */
    .layanan-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }

    .layanan-back {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        color: #475569;
        font-size: 17px;
        text-decoration: none;
        transition: 0.2s;
    }

    .layanan-back:hover {
        background: #f1f5f9;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .layanan-header h2 {
        margin: 0 0 5px;
        color: #172033;
        font-size: 25px;
        font-weight: 700;
    }

    .layanan-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    .layanan-header strong {
        color: #2563eb;
    }

    /* CARD UTAMA */
    .layanan-card {
        padding: 30px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .layanan-card-title {
        margin-bottom: 24px;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0f5;
    }

    .layanan-card-title h5 {
        margin: 0 0 5px;
        color: #172033;
        font-size: 16px;
        font-weight: 700;
    }

    .layanan-card-title p {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    /* GRID LAYANAN */
    .layanan-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .layanan-option {
        position: relative;
        min-height: 90px;
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: 0.2s;
    }

    .layanan-option:hover {
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .layanan-option:has(.layanan-checkbox:checked) {
        border-color: #2563eb;
        background: #eff6ff;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.07);
    }

    .layanan-checkbox {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        margin: 0;
        accent-color: #2563eb;
        cursor: pointer;
    }

    .layanan-option-name {
        color: #263449;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.5;
    }

    .layanan-option:has(.layanan-checkbox:checked) .layanan-option-name {
        color: #1d4ed8;
    }

    /* EMPTY STATE */
    .layanan-empty {
        grid-column: 1 / -1;
        padding: 35px 20px;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        background: #f8fafc;
        color: #64748b;
        text-align: center;
        font-size: 14px;
    }

    .layanan-empty i {
        display: block;
        margin-bottom: 10px;
        color: #94a3b8;
        font-size: 30px;
    }

    /* BUTTON */
    .layanan-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid #edf0f5;
    }

    .layanan-btn {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 10px 18px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .layanan-btn-back {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
    }

    .layanan-btn-back:hover {
        background: #f1f5f9;
        color: #2563eb;
    }

    .layanan-btn-next {
        border: 1px solid #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .layanan-btn-next:hover {
        border-color: #1d4ed8;
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .layanan-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .layanan-page {
            padding: 20px 0;
        }

        .layanan-card {
            padding: 22px;
        }
    }

    @media (max-width: 600px) {
        .layanan-page {
            padding: 15px 0;
        }

        .layanan-header {
            gap: 10px;
            margin-bottom: 18px;
        }

        .layanan-header h2 {
            font-size: 21px;
        }

        .layanan-header p {
            font-size: 12px;
            line-height: 1.5;
        }

        .layanan-back {
            width: 38px;
            height: 38px;
        }

        .layanan-card {
            padding: 17px;
            border-radius: 10px;
        }

        .layanan-grid {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .layanan-option {
            min-height: 70px;
            padding: 14px;
        }

        .layanan-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .layanan-btn {
            width: 100%;
        }
    }
</style>

<div class="container layanan-page">

    {{-- HEADER --}}
    <div class="layanan-header">

        <a href="{{ route('pemesanan.alur.pelanggan') }}"
           class="layanan-back"
           aria-label="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div>
            <h2>Pilih Jenis Pelayanan</h2>
            <p>
                Pilih satu atau lebih layanan untuk pelanggan:
                <strong>{{ $pelanggan['nama'] }}</strong>
            </p>
        </div>

    </div>

    {{-- FORM LAYANAN --}}
    <div class="layanan-card">

        <div class="layanan-card-title">
            <h5>Daftar Pelayanan</h5>
            <p>Pilih layanan yang ingin digunakan oleh pelanggan.</p>
        </div>

        <form
            action="{{ route('pemesanan.alur.layanan.simpan') }}"
            method="POST"
        >
            @csrf

            <div class="layanan-grid">

                @forelse ($layanans as $layanan)

                    <label class="layanan-option">

                        <input
                            class="layanan-checkbox"
                            type="checkbox"
                            name="layanan[]"
                            value="{{ $layanan->id_layanan }}"
                            {{ in_array($layanan->id_layanan, old('layanan', [])) ? 'checked' : '' }}
                        >

                        <span class="layanan-option-name">
                            {{ $layanan->nama_layanan }}
                        </span>

                    </label>

                @empty

                    <div class="layanan-empty">
                        <i class="bi bi-droplet"></i>
                        Belum ada data layanan.
                    </div>

                @endforelse

            </div>

            {{-- TOMBOL --}}
            <div class="layanan-actions">

                <a
                    href="{{ route('pemesanan.alur.pelanggan') }}"
                    class="layanan-btn layanan-btn-back"
                >
                    <i class="bi bi-arrow-left"></i>
                    Kembali
                </a>

                <button
                    type="submit"
                    class="layanan-btn layanan-btn-next"
                >
                    Selanjutnya
                    <i class="bi bi-arrow-right"></i>
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
