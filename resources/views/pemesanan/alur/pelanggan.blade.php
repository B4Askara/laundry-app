
@extends('layouts.app')

@section('content')

<style>
    .pelanggan-page {
        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
        padding: 28px 0;
    }

    /* HEADER */
    .pelanggan-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 24px;
    }

    .pelanggan-back {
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

    .pelanggan-back:hover {
        background: #f1f5f9;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .pelanggan-header h2 {
        margin: 0 0 5px;
        color: #172033;
        font-size: 25px;
        font-weight: 700;
    }

    .pelanggan-header p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
    }

    /* CARD */
    .pelanggan-card {
        padding: 30px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .pelanggan-card-title {
        margin-bottom: 24px;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0f5;
    }

    .pelanggan-card-title h5 {
        margin: 0 0 5px;
        color: #172033;
        font-size: 16px;
        font-weight: 700;
    }

    .pelanggan-card-title p {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    /* FORM */
    .pelanggan-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .pelanggan-form-group {
        position: relative;
        margin-bottom: 21px;
    }

    .pelanggan-form-group.full-width {
        grid-column: 1 / -1;
    }

    .pelanggan-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #263449;
        font-size: 14px;
        font-weight: 600;
    }

    .pelanggan-form-control {
        width: 100%;
        min-height: 46px;
        padding: 11px 14px;
        border: 1px solid #dce2ea;
        border-radius: 8px;
        background: #fff;
        color: #263449;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: 0.2s;
    }

    .pelanggan-form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .pelanggan-form-control::placeholder {
        color: #a0aec0;
    }

    textarea.pelanggan-form-control {
        min-height: 115px;
        resize: vertical;
    }

    /* SEARCH RESULTS */
    .pelanggan-search-results {
        top: 100%;
        left: 0;
        max-height: 220px;
        overflow-y: auto;
        margin-top: 5px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.10);
    }

    .pelanggan-search-results .list-group-item {
        padding: 12px 14px;
        border-color: #edf0f5;
        font-size: 13px;
        text-align: left;
    }

    .pelanggan-search-results .list-group-item:hover {
        background: #eff6ff;
    }

    /* BUTTON */
    .pelanggan-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 8px;
        padding-top: 22px;
        border-top: 1px solid #edf0f5;
    }

    .pelanggan-next-btn {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 10px 18px;
        border: none;
        border-radius: 8px;
        background: #2563eb;
        color: #fff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s;
    }

    .pelanggan-next-btn:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .pelanggan-page {
            padding: 20px 0;
        }

        .pelanggan-card {
            padding: 22px;
        }

        .pelanggan-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .pelanggan-form-group.full-width {
            grid-column: auto;
        }
    }

    @media (max-width: 600px) {
        .pelanggan-page {
            padding: 15px 0;
        }

        .pelanggan-header {
            gap: 10px;
            margin-bottom: 18px;
        }

        .pelanggan-header h2 {
            font-size: 21px;
        }

        .pelanggan-header p {
            font-size: 12px;
            line-height: 1.5;
        }

        .pelanggan-back {
            width: 38px;
            height: 38px;
        }

        .pelanggan-card {
            padding: 17px;
            border-radius: 10px;
        }

        .pelanggan-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .pelanggan-next-btn {
            width: 100%;
        }
    }
</style>

<div class="container pelanggan-page">

    {{-- HEADER --}}
    <div class="pelanggan-header">

        <a href="{{ route('pemesanan.index') }}"
           class="pelanggan-back"
           aria-label="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div>
            <h2>Data Pelanggan</h2>
            <p>Cari pelanggan melalui nama atau masukkan data pelanggan baru.</p>
        </div>

    </div>

    {{-- FORM PELANGGAN --}}
    <div class="pelanggan-card">

        <div class="pelanggan-card-title">
            <h5>Informasi Pelanggan</h5>
            <p>Lengkapi informasi pelanggan sebelum melanjutkan pesanan.</p>
        </div>

        <form action="#" method="POST" id="formPelanggan">
            @csrf

            <input type="hidden" id="id_pelanggan" name="id_pelanggan">

            <div class="pelanggan-form-grid">

                {{-- NAMA PELANGGAN --}}
                <div class="pelanggan-form-group position-relative">

                    <label for="nama">Nama Pelanggan</label>

                    <input
                        type="text"
                        class="pelanggan-form-control"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama pelanggan"
                        autocomplete="off"
                        required
                    >

                    <div
                        id="hasilPelanggan"
                        class="list-group position-absolute w-100 pelanggan-search-results"
                        style="z-index: 1000; display: none;"
                    ></div>

                </div>

                {{-- NOMOR HP --}}
                <div class="pelanggan-form-group">

                    <label for="no_hp">Nomor HP</label>

                    <input
                        type="text"
                        class="pelanggan-form-control"
                        id="no_hp"
                        name="no_hp"
                        placeholder="Masukkan nomor HP"
                        required
                    >

                </div>

                {{-- ALAMAT --}}
                <div class="pelanggan-form-group full-width">

                    <label for="alamat">Alamat</label>

                    <textarea
                        class="pelanggan-form-control"
                        id="alamat"
                        name="alamat"
                        rows="3"
                        placeholder="Masukkan alamat pelanggan"
                        required
                    ></textarea>

                </div>

            </div>

            <input
                type="hidden"
                id="stempel"
                value="0"
            >

            {{-- TOMBOL LANJUT --}}
            <div class="pelanggan-actions">

                <button
                    type="submit"
                    class="pelanggan-next-btn"
                >
                    Selanjutnya
                    <i class="bi bi-arrow-right"></i>
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const namaInput = document.getElementById('nama');
    const noHpInput = document.getElementById('no_hp');
    const alamatInput = document.getElementById('alamat');
    const stempelInput = document.getElementById('stempel');
    const idPelangganInput = document.getElementById('id_pelanggan');

    const hasilPelanggan = document.getElementById('hasilPelanggan');

    let timeout = null;

    // CARI PELANGGAN
    function cariPelanggan() {

        const keyword = namaInput.value.trim();

        if (keyword.length === 0) {
            hasilPelanggan.innerHTML = '';
            hasilPelanggan.style.display = 'none';
            return;
        }

        fetch(
            '{{ route("pemesanan.cari-pelanggan") }}?q=' +
            encodeURIComponent(keyword)
        )
        .then(response => response.json())
        .then(data => {

            hasilPelanggan.innerHTML = '';

            if (data.length === 0) {

                const kosong = document.createElement('div');
                kosong.className = 'list-group-item text-muted';
                kosong.textContent = 'Pelanggan tidak ditemukan.';

                hasilPelanggan.appendChild(kosong);
                hasilPelanggan.style.display = 'block';

                return;
            }

            data.forEach(function (pelanggan) {

                const item = document.createElement('button');

                item.type = 'button';
                item.className = 'list-group-item list-group-item-action';

                const nama = document.createElement('strong');
                nama.textContent = pelanggan.nama;

                const nomor = document.createElement('small');
                nomor.className = 'text-muted d-block';
                nomor.textContent = pelanggan.no_hp ?? '-';

                item.appendChild(nama);
                item.appendChild(nomor);

                item.addEventListener('click', function () {

                    namaInput.value = pelanggan.nama;
                    noHpInput.value = pelanggan.no_hp ?? '';
                    alamatInput.value = pelanggan.alamat ?? '';
                    stempelInput.value = pelanggan.stempel ?? 0;

                    idPelangganInput.value = pelanggan.id_pelanggan;

                    hasilPelanggan.style.display = 'none';
                    hasilPelanggan.innerHTML = '';

                });

                hasilPelanggan.appendChild(item);

            });

            hasilPelanggan.style.display = 'block';

        })
        .catch(error => {
            console.error('Gagal mencari pelanggan:', error);
        });

    }

    // AUTOCOMPLETE NAMA
    namaInput.addEventListener('input', function () {

        const keyword = this.value.trim();

        clearTimeout(timeout);

        if (idPelangganInput.value !== '') {
            idPelangganInput.value = '';
            stempelInput.value = 0;
        }

        if (keyword.length === 0) {
            hasilPelanggan.style.display = 'none';
            hasilPelanggan.innerHTML = '';
            return;
        }

        timeout = setTimeout(cariPelanggan, 300);

    });

    // TUTUP HASIL PENCARIAN
    document.addEventListener('click', function (event) {

        if (
            !namaInput.contains(event.target) &&
            !hasilPelanggan.contains(event.target)
        ) {
            hasilPelanggan.style.display = 'none';
        }

    });

});
</script>

@endsection
