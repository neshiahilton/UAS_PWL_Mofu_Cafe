@extends('layouts.app')

@section('title', 'Manajemen Promo - Mofu Cafe')
@section('page-title', 'Manajemen Promo')

<style>

    .mofu-card-custom {
    background-color: #FFFFFF;
    border-radius: 24px !important;
    overflow: hidden !important; 
    border: none;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
}
    .kpi-wrapper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .card-kpi {
        padding: 25px;
        display: flex;
        align-items: center;
    }

    .icon-circle-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        font-size: 22px;
    }

    .bg-total { background-color: #E7F1FF; color: #4D96FF; }
    .bg-aktif { background-color: #E7F9ED; color: #2ECC71; }
    .bg-nonaktif { background-color: #FFE7E7; color: #E74C3C; }

    .kpi-label { color: #A0A0A0; font-size: 15px; font-weight: 500; margin: 0; }
    .kpi-value { color: #333333; font-size: 32px; font-weight: 800; margin: 0; }

    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }
    
    .table thead th {
        background-color: #EAEAEA;
        color: #4A4A4A;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #F0F0F0;
        font-size: 0.9rem;
    }

    .badge-promo-code {
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-block;
        min-width: 100px;
        text-align: center;
        letter-spacing: 1px;
        background-color: #F3E5D8;
        color: #5D4037;
    }

    .status-pill {
        padding: 6px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .st-active { background: #E8F5E9; color: #2E7D32; }
    .st-inactive { background: #F5F5F5; color: #757575; }
    .dot { width: 6px; height: 6px; border-radius: 50%; }

</style>

@section('content')
<div class="content-card">    
    
    {{-- Header Section --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Promo</h4>
            <p class="text-muted mb-0">Kelola kupon diskon dan penawaran khusus kafe.</p>
        </div> 
        <a href="{{ route('promos.create') }}" class="btn-add-new">
            <i class="fas fa-plus"></i> Tambah Promo
        </a>
    </div>

          {{-- Kartu Ringkasan --}}
        <div class="kpi-wrapper">
            <div class="mofu-card-custom card-kpi">
                <div class="icon-circle-box bg-total"><i class="fas fa-tag"></i></div>
                <div>
                    <p class="kpi-label">Total</p>
                    <h3 class="kpi-value">{{ $totalPromos }}</h3>
                </div>
            </div>
            <div class="mofu-card-custom card-kpi">
                <div class="icon-circle-box bg-aktif"><i class="fas fa-check"></i></div>
                <div>
                    <p class="kpi-label">Aktif</p>
                    <h3 class="kpi-value">{{ $activeCount }}</h3>
                </div>
            </div>
            <div class="mofu-card-custom card-kpi">
                <div class="icon-circle-box bg-nonaktif"><i class="fas fa-times"></i></div>
                <div>
                    <p class="kpi-label">Tidak Aktif</p>
                    <h3 class="kpi-value">{{ $inactiveCount }}</h3>
                </div>
            </div>
        </div>

    {{-- Tabel Utama --}}
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col" class="ps-4">NAMA PROMO</th>
                    <th scope="col">KETERANGAN</th>
                    <th scope="col">DISKON</th>
                    <th scope="col">STATUS</th>
                    <th scope="col" class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($promos as $promo)
                    <tr>
                        {{-- 1. KODE PROMO --}}
                        <td class="ps-4">
                                <div class="fw-bold text-dark">{{ $promo->promo_name ?? 'Promo Regular' }}</div>
                        </td>

                        {{-- 2. KETERANGAN --}}
                        <td>
                            <div class="text-muted">{{ Str::limit($promo->description_promo, 40) ?? 'Tidak ada deskripsi' }}</div>
                        </td>

                        {{-- 3. DISKON --}}
                        <td>
                            <div class="fw-bold text-success">
                                 {{ number_format($promo->percentage, 0, ',', '.') }} %
                            </div>
                        </td>

                        {{-- 4. STATUS --}}
                        <td>
                            @if(in_array(strtolower($promo->status), ['active', 'aktif']))
                                <span class="status-pill st-active">
                                    <span class="dot bg-success"></span> Aktif
                                </span>
                            @else
                                <span class="status-pill st-inactive">
                                    <span class="dot bg-secondary"></span> Non-Aktif
                                </span>
                            @endif
                        </td>

                        {{-- 5. AKSI --}}
                        <td>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="{{ route('promos.show', $promo->id) }}" class="text-secondary" style="font-size: 1.1rem;"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('promos.edit', $promo->id) }}" class="text-secondary" style="font-size: 1.1rem;"><i class="fas fa-pen-to-square"></i></a>
                                <form action="{{ route('promos.destroy', $promo->id) }}" method="POST" class="d-inline form-delete">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="border-0 bg-transparent text-secondary p-0" style="font-size: 1.1rem;">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Data Promo Kosong</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer Pagination --}}
    <div class="d-flex justify-content-between align-items-center pt-4 mt-2">
        <div class="text-muted small">
            Menampilkan <strong>{{ $promos->firstItem() }}</strong> sampai <strong>{{ $promos->lastItem() }}</strong>
        </div>
        <div>
            {{ $promos->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // SweetAlert untuk Delete (Sama persis logic-nya)
        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus promo ini?',
                    text: "Kode ini tidak akan bisa digunakan lagi di kasir!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) { this.submit(); }
                });
            });
        });
    });
</script>
@endsection