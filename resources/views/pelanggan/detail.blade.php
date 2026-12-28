
@extends('layouts.pelanggan')

@section('title', $menu->nama_menu)

@section('content')

<section class="detail-section">
    <div class="container">

        <a href="{{ route('pelanggan.index') }}#menu"
           class="back-link">
            &larr; Kembali ke Daftar Menu
        </a>

        <div class="detail-card">
            <div class="row g-0">

                <div class="col-lg-6">
                    <div class="detail-image-wrapper">

                        @if($menu->foto)
                            <img
                                src="{{ asset('storage/' . $menu->foto) }}"
                                alt="{{ $menu->nama_menu }}"
                                class="detail-image"
                            >
                        @else
                            <div class="detail-no-image">
                                Foto menu belum tersedia
                            </div>
                        @endif

                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="detail-content">

                        <span class="detail-category">
                            {{ $menu->category->nama_kategori ?? 'Tanpa Kategori' }}
                        </span>

                        <h1>{{ $menu->nama_menu }}</h1>

                        <h3 class="detail-price">
                            Rp{{ number_format($menu->harga, 0, ',', '.') }}
                        </h3>

                        <hr>

                        <div class="detail-info">
                            <h5>Deskripsi Menu</h5>
                            <p>
                                {{ $menu->deskripsi ?: 'Belum ada deskripsi menu.' }}
                            </p>
                        </div>

                        <div class="detail-info">
                            <h5>Status Halal</h5>

                            @if($menu->status_halal)
                                <span class="status-badge halal">
                                    Terverifikasi Halal
                                </span>
                            @else
                                <span class="status-badge unknown">
                                    Belum diketahui
                                </span>
                            @endif
                        </div>

                        <div class="detail-info">
                            <h5>Informasi Alergen</h5>
                            <p>
                                {{ $menu->informasi_alergen ?: 'Belum ada informasi alergen.' }}
                            </p>
                        </div>

                        <a
                            href="{{ route('pelanggan.index') }}#menu"
                            class="btn btn-cafeku mt-3"
                        >
                            Lihat Menu Lainnya
                        </a>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
    .detail-section {
        padding: 55px 0 80px;
    }

    .back-link {
        display: inline-block;
        color: #227b72;
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .back-link:hover {
        color: #183d3b;
    }

    .detail-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(24, 61, 59, 0.08);
    }

    .detail-image-wrapper {
        height: 100%;
        min-height: 480px;
        background: #eaf1ef;
    }

    .detail-image {
        width: 100%;
        height: 100%;
        min-height: 480px;
        object-fit: cover;
    }

    .detail-no-image {
        min-height: 480px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #819092;
    }

    .detail-content {
        padding: 45px;
    }

    .detail-category {
        display: inline-block;
        color: #227b72;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .detail-content h1 {
        color: #183d3b;
        font-size: 32px;
        margin-bottom: 15px;
    }

    .detail-price {
        color: #227b72;
        font-weight: 800;
        margin-bottom: 25px;
    }

    .detail-info {
        margin-top: 22px;
    }

    .detail-info h5 {
        color: #183d3b;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .detail-info p {
        color: #71817f;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 700;
    }

    .status-badge.halal {
        color: #176b3a;
        background: #e4f5e9;
    }

    .status-badge.unknown {
        color: #80631d;
        background: #fff4d6;
    }

    @media (max-width: 768px) {
        .detail-content {
            padding: 25px;
        }

        .detail-image-wrapper,
        .detail-image,
        .detail-no-image {
            min-height: 280px;
        }
    }
</style>
@endpush
