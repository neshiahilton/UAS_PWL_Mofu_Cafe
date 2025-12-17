@extends('layouts.app')

@section('title', 'Detail Menu - Mofu Cafe')
@section('page-title', 'Detail Menu')

<style>
    /* --- Layout & Cards --- */
    .card-box1 {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 1.5rem 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        height: 575px;
    }

    .card-box2 {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 1.5rem 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        height: 350px;
    }

    .card-box3 {
    background-color: #FFFFFF;
    border-radius: 16px;
    padding: 1.5rem 2rem;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    height: 200px;
    }

    .card-title-custom {
        font-size: 1.1rem;
        font-weight: 700;
        color: #5A4635;
        margin-bottom: 1.5rem;
    }

    /* --- Image & Price Card (Kiri Atas) --- */
    .product-image-display {
        width: 100%;
        aspect-ratio: 5 / 4 ;
        object-fit: cover;
        border-radius: 16px;
        margin-bottom: 1.5rem;
    }
    .price-tag {
        font-size: 1.75rem;
        font-weight: 800;
        color: #5A4635;
        line-height: 1;
    }
    .price-label {
        font-size: 0.85rem;
        color: #9CA3AF;
        margin-bottom: 1.5rem;
    }
    
    /* Tombol Action */
    .btn-action-group { display: flex; flex-direction: column; gap: 10px; }
    
    .btn-edit-custom {
        background-color: #E0F2FE; color: #0284C7; border: none;
        padding: 0.75rem; border-radius: 10px; font-weight: 600; width: 100%; transition: 0.2s;
    }
    .btn-edit-custom:hover { background-color: #BAE6FD; color: #0369A1; }

    .btn-delete-custom {
        background-color: #FEE2E2; color: #DC2626; border: none;
        padding: 0.75rem; border-radius: 10px; font-weight: 600; width: 100%; transition: 0.2s;
    }
    .btn-delete-custom:hover { background-color: #FECACA; color: #B91C1C; }

    /* --- Info Card (Kanan Atas) --- */
    .info-label {
        font-size: 0.75rem;
        color: #9CA3AF;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .info-value {
        font-size: 1rem;
        color: #374151;
        font-weight: 600;
    }
    .badge-category {
        background-color: #F3E8DD;
        color: #8B5E3C;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }
    .desc-box {
        background-color: #F9FAFB;
        border-radius: 12px;
        padding: 1rem;
        color: #6B7280;
        font-size: 0.95rem;
        line-height: 1.6;
        min-height: 80px;
    }

    /* --- Statistik Card (Kiri Bawah) --- */
    .stat-item {
        display: flex; align-items: center; justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #F3F4F6;
    }
    .stat-item:last-child { border-bottom: none; }
    .stat-icon {
        width: 40px; height: 40px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-right: 12px; font-size: 1.1rem;
    }
    .bg-icon-orange { background-color: #FFEDD5; color: #F97316; }
    .bg-icon-green { background-color: #DCFCE7; color: #22C55E; }

    /* --- Stok Card (Kanan Bawah) --- */
    .stock-badge {
        background-color: #FFF7ED;
        border: 1px solid #FFEDD5;
        color: #9A3412;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 700;
    }
    .btn-stock-add {
        background: var(--gradient); color: white; border: none;
        padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600;
        flex: 1; transition: 0.2s;
    }
    .btn-stock-add:hover {  transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 94, 60, 0.3); }

    /* Helper class untuk Tab Active */
    .tab-active {
        background-color: #8B5E3C !important; /* Background JADI COKLAT */
        color: #FFFFFF !important;           /* Teks JADI PUTIH */
        border: 1px solid #8B5E3C !important; /* Border Coklat */
        box-shadow: 0 4px 6px rgba(139, 94, 60, 0.2); /* Sedikit bayangan */
        opacity: 1 !important;
    }
    /* Menghilangkan panah di input number */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>

@section('content')
<div class="content-card">
    
    {{-- HEADER & BREADCRUMB --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        {{-- Tombol Kembali--}}
        <a href="{{ route('menu.index') }}" class="btn-back-circle" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <span class="text-muted">Produk</span>
            <span class="mx-2 text-muted">/</span>
            <span class="fw-bold" style="color: #5A4635;">{{ $menu->name }}</span>
        </div>
    </div>

    {{-- GRID UTAMA (ROW) --}}
    <div class="row">
        
        {{-- === KOLOM KIRI (Berisi 2 Card) === --}}
        <div class="col-lg-4">
            
            {{-- CARD 1: FOTO PRODUK & HARGA --}}
            <div class="card-box1 mb-4">
                <h5 class="card-title-custom">Foto Produk</h5>
                
                {{-- Foto --}}
                @if($menu->image)
                    <img src="{{ asset('storage/menu_images/' . $menu->image) }}" alt="{{ $menu->name }}" class="product-image-display shadow-sm">
                @else
                    <div class="product-image-display d-flex align-items-center justify-content-center bg-light text-muted">
                        <i class="fas fa-image fa-3x opacity-25"></i>
                    </div>
                @endif

                {{-- Harga --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    
                    {{-- BAGIAN KIRI: HARGA & LABEL --}}
                    @if($menu->promo)
                        {{-- TAMPILAN JIKA ADA PROMO --}}
                        <div class="mb-3">
                            {{-- Harga Asli Coret --}}
                            <div class="text-muted text-decoration-line-through small">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </div>
                            
                            {{-- Harga Akhir (Merah) --}}
                            <div class="price-tag text-danger">
                                Rp {{ number_format($menu->final_price, 0, ',', '.') }}
                            </div>
                        </div>
                    @else
                        {{-- TAMPILAN NORMAL --}}
                            <div class="price-tag">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                    @endif

                        {{-- BAGIAN KANAN: BADGE STOK --}}
                        <div class="stock-badge">
                            Stok: <span class="fs-6 fw-bold ms-1">{{ $menu->stock }}</span>
                        </div>

                </div>
                {{-- Tombol Action --}}
                <div class="btn-action-group">
                    <a href="{{ route('menu.edit', $menu->id) }}" class="btn-edit-custom text-center text-decoration-none">
                        <i class="fas fa-edit me-2"></i> Edit Menu
                    </a>
                    
                    {{-- Form Delete --}}
                    <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="form-delete">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete-custom">
                            <i class="fas fa-trash-alt me-2"></i> Hapus Menu
                        </button>
                    </form>
                </div>
            </div>
        </div>


        {{-- === KOLOM KANAN (Berisi 2 Card) === --}}
        <div class="col-lg-8">
            
            {{-- CARD 3: INFORMASI PRODUK --}}
            <div class="card-box2 mb-4">
                <h5 class="card-title-custom">Informasi Produk</h5>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="info-label">NAMA PRODUK</div>
                        <div class="info-value">{{ $menu->name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">SKU CODE</div>
                        <div class="info-value font-monospace">{{ $menu->sku }}</div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="info-label">KATEGORI</div>
                        <div class="badge-category">
                            {{ $menu->category ? $menu->category->name : 'Tanpa Kategori' }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">DISKON AKTIF</div>
                        
                        @if($menu->promo)
                            {{-- JIKA ADA PROMO --}}
                            <div class="d-flex align-items-center gap-2">
                                {{-- Badge Persenan --}}
                                <span class="badge bg-danger rounded-pill px-3">
                                    <i class="fas fa-percent me-1"></i> {{ $menu->promo->percentage }}%
                                </span>
                                
                                {{-- Nama Promo --}}
                                <span class="fw-bold text-dark" style="font-size: 0.9rem;">
                                    {{ $menu->promo->promo_name }}
                                </span>
                            </div>
                            
                            {{-- Deskripsi Kecil (Opsional) --}}
                            @if($menu->promo->description)
                                <div class="text-muted small mt-1 fst-italic">
                                    "{{Str::limit($menu->promo->description, 50) }}"
                                </div>
                            @endif
                        @else
                            {{-- JIKA TIDAK ADA --}}
                            <div class="info-value text-muted fst-italic">- Tidak Ada -</div>
                        @endif
                    </div>
                </div>

                <div class="mb-2">
                    <div class="info-label">DESKRIPSI</div>
                    <div class="desc-box">
                        {!! $menu->description !!} 
                    </div>
                </div>
            </div>
            
             <div class="card-box3 mb-4">
                <h6 class="fw-bold mb-3" style="color: #5A4635;">Statistik Penjualan</h6>
                
                <div class="stat-item">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-icon-orange"><i class="fas fa-shopping-cart"></i></div>
                        <span class="text-muted fw-semibold">Terjual</span>
                    </div>
                    <span class="fw-bold">0 Porsi</span>
                </div>

                <div class="stat-item">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-icon-green"><i class="fas fa-money-bill-wave"></i></div>
                        <span class="text-muted fw-semibold">Pendapatan</span>
                    </div>
                    <span class="fw-bold">Rp 0</span>
                </div>
            </div>
        </div>
    </div> 
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Notifikasi sukses atau gagal
        @if(session('success'))
            Swal.fire({
                icon: "success", title: "BERHASIL", text: "{{ session('success') }}",
                showConfirmButton: false, timer: 2000
            });
        @endif

        // Konfirmasi hapus data
        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin hapus data ini?',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'warning', showCancelButton: true,
                    confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!', cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) { this.submit(); }
                });
            });
        });
    });
</script>
@endsection