
@extends('layouts.app')

@section('content')

<div class="container py-4 pilih-reward-page">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-2">Pilih Reward</h2>

        <p class="text-muted mb-0">
            Pilih reward yang ingin digunakan oleh pelanggan:
            <strong>{{ $pelanggan['nama'] }}</strong>
        </p>
    </div>

    {{-- PESAN ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm main-card">
        <div class="card-body p-4">

            {{-- INFORMASI STEMPEL --}}
            <div class="stamp-summary mb-4">

                <div class="stamp-icon">
                    <i class="bi bi-award-fill"></i>
                </div>

                <div>
                    <span class="summary-label">Stempel Pelanggan</span>

                    <div class="stamp-total">
                        {{ $pelanggan['stempel'] }}
                        <span>Stempel</span>
                    </div>

                    <small class="text-muted">
                        Gunakan stempel untuk menukarkan reward.
                    </small>
                </div>

            </div>

            <hr class="section-divider">

            <form
                action="{{ route('pemesanan.alur.reward.simpan') }}"
                method="POST"
            >
                @csrf

                {{-- PILIH REWARD --}}
                <div class="mb-4">

                    <div class="section-heading mb-3">
                        <div class="heading-icon">
                            <i class="bi bi-gift-fill"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">Daftar Reward</h5>
                            <p class="text-muted small mb-0">
                                Pilih reward yang memenuhi persyaratan.
                            </p>
                        </div>
                    </div>

                    <label class="form-label fw-semibold">
                        Reward
                    </label>

                    <select
                        name="id_reward"
                        class="form-select reward-select"
                    >

                        <option value="">
                            Tidak menggunakan reward
                        </option>

                        @forelse ($rewards as $reward)

                            @php
                                $layananCocok = false;

                                foreach ($detailLayanan as $layanan) {
                                    if ($layanan['id_layanan'] == $reward->id_layanan) {
                                        $layananCocok = true;
                                        break;
                                    }
                                }

                                $stempelCukup =
                                    $pelanggan['stempel'] >= $reward->minimal_stempel;
                            @endphp

                            <option
                                value="{{ $reward->id_reward }}"
                                @disabled(!$layananCocok || !$stempelCukup)
                                @selected(old('id_reward') == $reward->id_reward)
                            >
                                {{ $reward->nama_reward }}
                                - {{ $reward->minimal_stempel }} stempel

                                @if (!$layananCocok)
                                    (Layanan tidak dipilih)
                                @elseif (!$stempelCukup)
                                    (Stempel belum cukup)
                                @endif
                            </option>

                        @empty

                            <option value="" disabled>
                                Belum ada reward
                            </option>

                        @endforelse

                    </select>

                    <small class="text-muted d-block mt-2">
                        Reward yang belum memenuhi persyaratan akan dinonaktifkan.
                    </small>

                </div>

                {{-- INFORMASI SYARAT --}}
                <div class="reward-notice">

                    <div class="notice-icon">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>

                    <div>
                        <strong>Ketentuan Penggunaan Reward</strong>

                        <ul class="mb-0 mt-2">
                            <li>Jumlah stempel pelanggan harus mencukupi.</li>
                            <li>Layanan reward harus termasuk dalam pesanan.</li>
                            <li>Reward yang tidak memenuhi syarat tidak dapat dipilih.</li>
                        </ul>
                    </div>

                </div>

                {{-- TOMBOL --}}
                <div class="form-actions mt-4">

                    <a
                        href="{{ route('pemesanan.alur.poin') }}"
                        class="btn btn-back"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="btn btn-next"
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
    .pilih-reward-page {
        max-width: 1240px;
    }

    .pilih-reward-page h2 {
        color: #0f172a;
        font-size: 25px;
    }

    .pilih-reward-page .main-card {
        border-radius: 14px;
        background: #ffffff;
    }

    .stamp-summary {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 20px;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        background: #eff6ff;
    }

    .stamp-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 27px;
    }

    .summary-label {
        color: #475569;
        font-size: 13px;
        font-weight: 600;
    }

    .stamp-total {
        color: #1d4ed8;
        font-size: 26px;
        font-weight: 800;
    }

    .stamp-total span {
        font-size: 13px;
        font-weight: 600;
    }

    .stamp-summary small {
        font-size: 12px;
    }

    .section-divider {
        margin: 24px 0;
        border-color: #e2e8f0;
        opacity: 1;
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
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 19px;
    }

    .section-heading h5 {
        color: #0f172a;
        font-size: 16px;
    }

    .section-heading p {
        font-size: 12px;
    }

    .pilih-reward-page .form-label {
        color: #334155;
        font-size: 13px;
    }

    .reward-select {
        min-height: 46px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        box-shadow: none;
    }

    .reward-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .pilih-reward-page .form-text,
    .pilih-reward-page small {
        font-size: 12px;
    }

    .reward-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px;
        border: 1px solid #bfdbfe;
        border-radius: 10px;
        background: #f8fbff;
    }

    .notice-icon {
        color: #2563eb;
        font-size: 19px;
    }

    .reward-notice strong {
        color: #1e40af;
        font-size: 13px;
    }

    .reward-notice ul {
        padding-left: 18px;
        color: #475569;
        font-size: 12px;
        line-height: 1.9;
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
        .pilih-reward-page h2 {
            font-size: 21px;
        }

        .pilih-reward-page .main-card .card-body {
            padding: 18px !important;
        }

        .stamp-summary {
            padding: 16px;
            gap: 13px;
        }

        .stamp-icon {
            width: 48px;
            height: 48px;
            font-size: 23px;
        }

        .stamp-total {
            font-size: 23px;
        }

        .reward-notice {
            padding: 14px;
        }

        .form-actions .btn {
            flex: 1;
            padding: 10px 12px;
        }
    }
</style>

@endsection
