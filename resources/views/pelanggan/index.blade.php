@extends('layouts.pelanggan')

@section('title', 'Beranda')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <span class="hero-label">SELAMAT DATANG DI CAFEKU</span>

                <h1 class="hero-title">
                    Sajian Lezat,<br>
                    Cerita Hangat.
                </h1>

                <p class="hero-description">
                    Nikmati berbagai pilihan makanan dan minuman
                    favorit dengan cita rasa yang istimewa.
                </p>

                <a href="#menu" class="btn btn-cafeku">
                    Jelajahi Menu
                </a>
            </div>

            <div class="col-lg-6 text-center mt-4 mt-lg-0">
                <img
                    src="https://images.unsplash.com/photo-1546549032-9571cd6b27df?w=900"
                    alt="Hidangan CafeKu"
                    class="hero-image"
                >
            </div>

        </div>
    </div>
</section>


<!-- KATEGORI SECTION -->
<section class="container category-section">

    <div class="section-heading">
        <span class="section-label">PILIHAN KAMI</span>
        <h2>Kategori Menu</h2>
        <p>Temukan hidangan sesuai selera Anda.</p>
    </div>

    <div class="category-list">

        <a href="{{ route('pelanggan.index') }}"
           class="category-item {{ !request('category') ? 'active' : '' }}">
            Semua Menu
        </a>

        @foreach($categories as $category)
            <a
                href="{{ route('pelanggan.index', ['category' => $category->id]) }}"
                class="category-item {{ request('category') == $category->id ? 'active' : '' }}"
            >
                {{ $category->nama_kategori }}
            </a>
        @endforeach

    </div>

</section>


<!-- MENU SECTION -->
<section class="container menu-section" id="menu">

    <div class="section-heading">
        <span class="section-label">DAFTAR HIDANGAN</span>

        <h2>
            {{ request('category') ? 'Menu Pilihan' : 'Menu Favorit Kami' }}
        </h2>

        <p>Pilihan makanan dan minuman untuk menemani harimu.</p>
    </div>


    <div class="row g-4">

        @forelse($menus as $menu)

            <div class="col-md-6 col-lg-4">

                <div class="menu-card">

                    <div class="menu-image-wrapper">

                        @if($menu->foto)
                            <img
                                src="{{ asset('storage/' . $menu->foto) }}"
                                alt="{{ $menu->nama_menu }}"
                                class="menu-image"
                            >
                        @else
                            <div class="menu-no-image">
                                Foto belum tersedia
                            </div>
                        @endif

                    </div>

                    <div class="menu-card-body">

                        <span class="menu-category">
                            {{ $menu->category->nama_kategori ?? 'Tanpa Kategori' }}
                        </span>

                        <h5>{{ $menu->nama_menu }}</h5>

                        <p class="menu-description">
                            {{ Str::limit($menu->deskripsi, 85) }}
                        </p>

                        <div class="menu-card-footer">

                            <span class="menu-price">
                                Rp{{ number_format($menu->harga, 0, ',', '.') }}
                            </span>

                            <a
                                href="{{ route('pelanggan.detail', $menu->id) }}"
                                class="btn btn-detail"
                            >
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="empty-menu">
                    <h5>Menu belum tersedia</h5>
                    <p>Silakan kembali lagi untuk melihat pilihan menu kami.</p>
                </div>
            </div>

        @endforelse

    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $menus->links() }}
    </div>

</section>

@endsection


@push('styles')

<style>
    /* HERO */
    .hero-section {
        background: #eaf1ef;
        padding: 85px 0;
    }

    .hero-label,
    .section-label {
        color: #227b72;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .hero-title {
        color: #183d3b;
        font-size: clamp(38px, 5vw, 58px);
        line-height: 1.15;
        margin: 18px 0;
    }

    .hero-description {
        color: #71817f;
        font-size: 16px;
        line-height: 1.8;
        max-width: 480px;
        margin-bottom: 28px;
    }

    .hero-image {
        width: 100%;
        max-width: 480px;
        height: 340px;
        object-fit: cover;
        border-radius: 24px;
    }

    /* SECTION */
    .category-section,
    .menu-section {
        padding-top: 65px;
    }

    .section-heading {
        margin-bottom: 28px;
    }

    .section-heading h2 {
        color: #183d3b;
        margin-top: 10px;
        font-size: 30px;
    }

    .section-heading p {
        color: #819092;
    }

    /* CATEGORY */
    .category-list {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .category-item {
        padding: 10px 22px;
        border: 1px solid #dce5e2;
        border-radius: 30px;
        text-decoration: none;
        color: #183d3b;
        background: white;
        font-weight: 600;
        transition: 0.2s;
    }

    .category-item:hover,
    .category-item.active {
        background: #227b72;
        color: white;
        border-color: #227b72;
    }

    /* MENU CARD */
    .menu-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 5px 20px rgba(24, 61, 59, 0.06);
        transition: 0.2s;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(24, 61, 59, 0.12);
    }

    .menu-image-wrapper {
        height: 220px;
        background: #eaf1ef;
    }

    .menu-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .menu-no-image {
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #819092;
    }

    .menu-card-body {
        padding: 22px;
    }

    .menu-category {
        color: #227b72;
        font-size: 12px;
        font-weight: 700;
    }

    .menu-card-body h5 {
        color: #183d3b;
        margin-top: 10px;
    }

    .menu-description {
        color: #819092;
        font-size: 14px;
        min-height: 42px;
    }

    .menu-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
    }

    .menu-price {
        color: #183d3b;
        font-size: 17px;
        font-weight: 800;
    }

    .btn-detail {
        background: #227b72;
        color: white;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .btn-detail:hover {
        background: #183d3b;
        color: white;
    }

    .empty-menu {
        text-align: center;
        background: white;
        border-radius: 15px;
        padding: 50px 20px;
        color: #819092;
    }

    .empty-menu h5 {
        color: #183d3b;
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 55px 0;
        }

        .hero-image {
            height: 260px;
        }
    }
</style>

@endpush
