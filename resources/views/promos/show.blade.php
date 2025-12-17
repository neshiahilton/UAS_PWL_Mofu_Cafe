@extends('layouts.app')

@section('title', 'Detail Promo - Mofu Cafe')
@section('page-title', 'Detail Promo')

<style>
    /* --- Layout & Cards --- */
    .card-box1 {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 1.5rem 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        height: 620px; /* Sedikit lebih tinggi untuk menampung detail deskripsi */
    }

    .card-box2 {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 1.5rem 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        height: 380px;
        overflow-y: auto;
    }

    .card-box3 {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 1.5rem 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        height: 220px;
    }

    .card-title-custom {
        font-size: 1.1rem;
        font-weight: 700;
        color: #5A4635;
        margin-bottom: 1.5rem;
    }

    /* --- Promo Icon Area (Kiri Atas) --- */
    .promo-display-area {
        width: 100%;
        aspect-ratio: 5 / 4;
        background-color: #F9F7F2;
        border-radius: 16px;
        margin-bottom: 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid #F1EDE9;
    }
    /* Kiri: Card Utama */
    .promo-main-card {
        background: white;
        border-radius: 24px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        border: none;
    }

    .discount-circle {
        width: 80px;
        height: 80px;
        background: #E7F9ED;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        color: #000000;
    }

    /* Style Dasar Pill */
    .status-pill {
        padding: 6px 16px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12px;
        display: inline-block;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Warna Jika Aktif (Hijau) */
    .pill-active {
        background: #E7F9ED;
        color: #2ECC71;
    }

    /* Warna Jika Tidak Aktif (Muted/Abu-abu) */
    .pill-inactive {
        background: #F3F4F6;
        color: #9CA3AF;
    }

    .date-box {
        background: #FFFFFF;
        border-radius: 16px;
        padding: 15px;
        display: flex;
        align-items: center;
        margin-top: 12px;
        border: 1px solid #F1F1F1;
    }
    
    /* Tombol Action */
    .btn-action-group { display: flex; flex-direction: column; gap: 10px; margin-top: 1rem; }
    
    .btn-edit-custom {
        background-color: #E0F2FE; color: #0284C7; border: none;
        padding: 0.75rem; border-radius: 10px; font-weight: 600; width: 100%; transition: 0.2s;
        display: block; text-align: center; text-decoration: none;
    }
    .btn-edit-custom:hover { background-color: #BAE6FD; color: #0369A1; }

    .btn-delete-custom {
        background-color: #FEE2E2; color: #DC2626; border: none;
        padding: 0.75rem; border-radius: 10px; font-weight: 600; width: 100%; transition: 0.2s;
    }
    .btn-delete-custom:hover { background-color: #FECACA; color: #B91C1C; }

    /* --- Statistik Card --- */
    .stat-item {
        display: flex; align-items: center; justify-content: space-between;
        padding: 0.7rem 0;
        border-bottom: 1px solid #F3F4F6;
    }
    .stat-item:last-child { border-bottom: none; }
    .stat-icon {
        width: 35px; height: 35px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-right: 12px; font-size: 1rem;
    }
    .bg-icon-brown { background-color: #F3E8DD; color: #8B5E3C; }
    .bg-icon-blue { background-color: #E0F2FE; color: #0284C7; }
</style>

@section('content')
<div class="content-card">
    
    {{-- HEADER & BREADCRUMB --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('promos.index') }}" class="btn-back-circle" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <span class="text-muted">Marketing</span>
            <span class="mx-2 text-muted">/</span>
            <span class="fw-bold" style="color: #5A4635;">Detail Promo: {{ $promo->promo_name }}</span>
        </div>
    </div>

    <div class="row">
        {{-- === KOLOM KIRI: IDENTITAS PROMO === --}}
        <div class="col-lg-4">
            <div class="card-box1 mb-4">
                <span class="status-pill {{ strtolower($promo->status) == 'active' ? 'pill-active' : 'pill-inactive' }}">
                ● {{ strtolower($promo->status) == 'active' ? 'Aktif' : 'Non-Aktif' }}
                </span>
            
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="discount-circle">
                        <i class="fas fa-percent"></i>
                    </div>
                    <div class="text-end">
                        <p class="text-muted small mb-0">BESAR DISKON</p>
                        <h1 class="fw-bold m-0" style="font-size: 2.5rem; color: #2D3436;">
                            {{ is_numeric($promo->percentage) ? $promo->percentage : '0' }}%
                        </h1>
                    </div>
                </div>

                <h3 class="fw-bold mb-1 text-dark">{{ $promo->promo_name }}</h3>
                <p class="text-muted mb-4 medium">{{ $promo->description_promo }}</p>

                <div class="date-box">
                    <i class="far fa-calendar-alt me-3 text-muted" style="font-size: 1.2rem;"></i>
                    <div>
                        <small class="text-muted d-block">Mulai</small>
                        <span class="fw-bold small">{{ \Carbon\Carbon::parse($promo->tanggal_mulai)->format('d M Y') }}</span>
                    </div>
                </div>

                {{-- Baris Selesai (Jika ada kolomnya di DB, jika tidak pakai tanggal_selesai saja dulu) --}}
                <div class="date-box">
                    <i class="far fa-calendar-check me-3 text-muted" style="font-size: 1.2rem;"></i>
                    <div>
                        <small class="text-muted d-block">Selesai</small>
                        <span class="fw-bold small">{{ \Carbon\Carbon::parse($promo->tanggal_selesai)->format('d M Y') }}</span>
                    </div>
                </div>
                {{-- Tombol Action --}}
                <div class="btn-action-group">
                    <a href="{{ route('promos.edit', $promo->id) }}" class="btn-edit-custom text-center text-decoration-none">
                        <i class="fas fa-edit me-2"></i> Edit Promo
                    </a>
                    
                    {{-- Form Delete --}}
                    <form action="{{ route('promos.destroy', $promo->id) }}" method="POST" class="form-delete">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete-custom">
                            <i class="fas fa-trash-alt me-2"></i> Hapus Promo
                        </button>
                    </form>
                </div>
            </div>
        </div>

       
        {{-- === KOLOM KANAN (Berisi 2 Card) === --}}
        <div class="col-lg-8">
            
            {{-- CARD 2: TABEL PRODUK TERKAIT --}}
            <div class="card-box2 mb-4">
            
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0 text-dark">Produk Terdaftar</h5>
                    <span class="badge bg-light text-dark border px-3 py-2" style="border-radius: 10px;">
                        {{ optional($promo->menus)->count() ?? 0 }} Produk
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-products">
                        <thead>
                            <tr>
                                <th>Menu</th>
                                <th>Kategori</th>
                                <th>Harga Asli</th>
                                <th>Harga Diskon</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($promo->menus ?? [] as $menu)
                                <tr>
                                    <td class="fw-bold text-dark">{{ $menu->name }}</td>
                                    <td><span class="text-muted small">{{ $menu->category->name ?? 'None' }}</span></td>
                                    <td><del class="text-muted small">Rp {{ number_format($menu->price, 0, ',', '.') }}</del></td>
                                    <td class="text-success fw-bold">
                                        @php
                                            $diskon = is_numeric($promo->percentage) ? $promo->percentage : 0;
                                            $hargaFinal = $menu->price - ($menu->price * ($diskon / 100));
                                        @endphp
                                        Rp {{ number_format($hargaFinal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50">
                                        <p class="text-muted">Belum ada produk yang didaftarkan pada promo ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if(optional($promo->menus)->count() > 0)
                    <div class="text-center mt-4">
                        <small class="text-muted">Menampilkan {{ $promo->menus->count() }} produk</small>
                    </div>
                @endif
            </div>

            {{-- CARD 3: STATISTIK PENGGUNAAN --}}
            <div class="card-box3 mb-4">
                <h6 class="fw-bold mb-3" style="color: #5A4635;">Statistik Penggunaan</h6>
                
                <div class="stat-item">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-icon-brown"><i class="fas fa-utensils"></i></div>
                        <span class="text-muted fw-semibold">Produk Terkait</span>
                    </div>
                    <span class="fw-bold">{{ $promo->menus->count() }} Items</span>
                </div>

                <div class="stat-item">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-icon-blue">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <span class="text-muted fw-semibold">Transaksi Terpakai</span>
                    </div>
                    {{-- Menampilkan jumlah transaksi yang menggunakan promo ini --}}
                    <span class="fw-bold">{{ $transaksiTerpakai }} Transaksi</span>
                </div>
            </div>
        </div>
    </div> 
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({ icon: "success", title: "BERHASIL", text: "{{ session('success') }}", showConfirmButton: false, timer: 2000 });
        @endif

        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus promo ini?',
                    text: "Produk terkait tidak akan lagi mendapatkan potongan harga!",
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