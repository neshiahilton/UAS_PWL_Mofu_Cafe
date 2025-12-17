@extends('layouts.app')

@section('title', 'Manajemen Menu')
@section('page-title', 'Manajemen Menu')


<style>
    /* === TABLE STYLING === */
    .table-responsive {
        border-radius: 12px; /* Sudut tabel melengkung */
        overflow: hidden;
    }
    
    /* Header Tabel */
    .table thead th {
        background-color: #EAEAEA; /* Warna abu header sesuai gambar */
        color: #4A4A4A;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }

    /* Baris Data */
    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #F0F0F0;
        font-size: 0.9rem;
    }

    /* === STYLE DASAR BADGE === */
    .badge-cat {
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-block;
        min-width: 90px;      /* Agar lebar badge seragam */
        text-align: center;
        letter-spacing: 0.5px;
    }

    /* === WARNA KATEGORI SESUAI DATABASE === */
    
    /* 1. Coffee & Main Course (Nuansa Coklat/Beige) */
    .cat-coffee { 
        background-color: #F3E5D8 !important; 
        color: #5D4037 !important; 
    }
    
    /* 2. Pastry & Bakery & Snacks (Nuansa Kuning) */
    .cat-pastry { 
        background-color: #FFF9C4; 
        color: #F57F17; /* Kuning agak gelap biar terbaca */
    }
    
    /* 3. Non-Coffee (Nuansa Biru Muda) */
    .cat-non { 
        background-color: #E3F2FD; 
        color: #1565C0; 
    }

    /* === TOMBOL STOK (+) === */
    .btn-stock-add {
        width: 24px; height: 24px;
        background-color: #C8E6C9; /* Hijau muda background */
        color: #2E7D32; /* Hijau tua text */
        border: none;
        border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-stock-add:hover { background-color: #A5D6A7; }

    /* === STATUS PILL === */
    .status-pill {
        padding: 6px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 600;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .st-avail { background: #E8F5E9; color: #2E7D32; }
    .st-out { background: #E0E0E0; color: #757575; }
    .dot { width: 6px; height: 6px; border-radius: 50%; }

    /* === PAGINATION CUSTOM (COKLAT) === */
    .pagination .page-item .page-link {
        color: #8B5E3C; border-color: #EAEAEA;
    }
    .pagination .page-item.active .page-link {
        background-color: #8B5E3C; border-color: #8B5E3C; color: white;
    }

    .tab-active-in {
        background-color: #DCFCE7 !important; color: #166534 !important;
        border: 1px solid #86EFAC !important; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .tab-active-out {
        background-color: #FEE2E2 !important; color: #991B1B !important;
        border: 1px solid #FCA5A5 !important; box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    /* Hapus panah input number */
    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button {
        -webkit-appearance: none; margin: 0;
    }
</style>

@section('content')
<div class="content-card">    
    
    {{-- Header Section --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Menu</h4>
            <p class="text-muted mb-0">Kelola daftar menu, harga, dan stok ketersediaan.</p>
        </div> 
        <a href="{{ route('menu.create') }}" class="btn-add-new">
            <i class="fas fa-plus"></i> Tambah Menu
        </a>
    </div>

   {{-- Filter Bar --}}
    <form action="{{ route('menu.index') }}" method="GET">
        <div class="row g-3 mb-4">
            
            {{-- 1. SEARCH --}}
            <div class="col-md-5">
                <div class="input-group">
                    <button class="input-group-text bg-white border-end-0 rounded-start-3 ps-3" type="submit" style="border-color: #EAEAEA;">
                        <i class="fas fa-search text-muted"></i>
                    </button>
                    <input type="text" 
                           name="search" 
                           class="form-control border-start-0 ps-2" 
                           placeholder="Cari nama menu..."
                           value="{{ request('search') }}"> {{-- Agar tulisan tidak hilang --}}
                </div>
            </div>

            {{-- 2. FILTER KATEGORI --}}
            <div class="col-md-3">
                <select class="form-select text-muted" name="category_id" onchange="this.form.submit()">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </select>
            </div>

            {{-- 3. FILTER STATUS --}}
            <div class="col-md-3">
                <select class="form-select text-muted" name="status" onchange="this.form.submit()">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia (Ready)</option>
                    <option value="empty" {{ request('status') == 'empty' ? 'selected' : '' }}>Habis (Out of Stock)</option>
                </select>
            </div>

        </div>
    </form>

    {{-- Tabel Utama --}}
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th scope="col" class="ps-4">INFO MENU</th>
                    <th scope="col">KATEGORI</th>
                    <th scope="col">HARGA</th>
                    <th scope="col">STOK (PORSI)</th>
                    <th scope="col">STATUS</th>
                    <th scope="col" class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $menu)
                    <tr>
                        {{-- 1. INFO MENU --}}
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                @if($menu->image)
                                    <img src="{{ asset('storage/menu_images/'.$menu->image) }}" 
                                         class="rounded-3" 
                                         style="width: 50px; height: 50px; object-fit: cover;"
                                         alt="{{ $menu->name }}">
                                @else
                                    <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-muted" 
                                         style="width: 50px; height: 50px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                                
                                <div>
                                    <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ $menu->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">SKU: {{ $menu->sku ?? '-' }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- 2. KATEGORI --}}
                        <td>
                        @php
                            // 1. Ambil nama kategori, ubah jadi huruf kecil semua
                            $catName = $menu->category_name ?? 'Uncategorized';
                            $catLower = strtolower($catName);
                            
                            // 2. Default Warna (Coklat/Beige)
                            $badgeClass = 'cat-coffee'; 

                            // 3. Cek Kata Kunci (Lebih aman daripada match persis)
                            if (str_contains($catLower, 'non')) {
                                // Kalau ada kata "non" (misal: Non-Coffee, Non Coffee), jadi Biru
                                $badgeClass = 'cat-non';
                            } 
                            elseif (str_contains($catLower, 'pastry') || str_contains($catLower, 'snack') || str_contains($catLower, 'bakery')) {
                                // Kalau ada kata "pastry", "snack", atau "bakery", jadi Kuning
                                $badgeClass = 'cat-pastry';
                            }
                        @endphp

                        <span class="badge-cat {{ $badgeClass }}">
                            {{ $catName }}
                        </span>
                        </td>

                        {{-- 3. HARGA --}}
                        <td class="text-dark">
                            @if($menu->promo)
                                {{-- TAMPILAN DISKON --}}
                                <div class="d-flex flex-column">
                                    {{-- Harga Asli Dicoret --}}
                                    <small class="text-muted text-decoration-line-through" style="font-size: 0.75rem;">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </small>
                                    
                                    {{-- Harga Setelah Diskon & Badge --}}
                                    <div class="fw-bold text-danger">
                                        Rp {{ number_format($menu->final_price, 0, ',', '.') }}
                                        <span class="badge bg-danger ms-1" style="font-size: 0.6rem;">
                                            -{{ $menu->promo->percentage }}%
                                        </span>
                                    </div>
                                </div>
                            @else
                                {{-- TAMPILAN NORMAL --}}
                                <div class="fw-bold">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </div>
                            @endif
                        </td>

                        {{-- 4. STOK --}}
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <span class="fw-bold" style="font-size: 1rem;">{{ $menu->stock }}</span>
                                
                                {{-- TOMBOL PEMICU MODAL --}}
                                {{-- Kita kirim data menu spesifik ke JS --}}
                                <button type="button" class="btn-stock-add" title="Atur Stok"
                                    onclick="openStockModal({
                                        id: {{ $menu->id }},
                                        name: '{{ addslashes($menu->name) }}',
                                        sku: '{{ $menu->sku ?? '-' }}',
                                        stock: {{ $menu->stock }},
                                        image_url: '{{ $menu->image ? asset('storage/menu_images/'.$menu->image) : '' }}'
                                    })">
                                    <i class="fas fa-plus" style="font-size: 0.7rem;"></i>
                                </button>
                            </div>

                            @if($menu->stock <= 10 && $menu->stock >= 0)
                                <div class="text-danger fw-bold mt-1" style="font-size: 0.65rem;">Stok Menipis!</div>
                            @endif
                        </td>

                        {{-- 5. STATUS --}}
                        <td>
                            @if($menu->stock > 0)
                                <span class="status-pill st-avail">
                                    <span class="dot bg-success"></span> Tersedia
                                </span>
                            @else
                                <span class="status-pill st-out">
                                    <span class="dot bg-secondary"></span> Habis
                                </span>
                            @endif
                        </td>

                        {{-- 6. AKSI --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('menu.show', $menu->id) }}" class="text-secondary" style="font-size: 1.1rem;"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('menu.edit', $menu->id) }}" class="text-secondary" style="font-size: 1.1rem;"><i class="fas fa-pen-to-square"></i></a>
                                <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" class="d-inline form-delete">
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
                        <td colspan="6" class="text-center py-5 text-muted">Data Menu Kosong</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer Pagination --}}
    <div class="d-flex justify-content-between align-items-center pt-4 mt-2">
        <div class="text-muted small">
            Menampilkan <strong>{{ $menus->firstItem() }}-{{ $menus->lastItem() }}</strong> dari <strong>{{ $menus->total() }}</strong> Menu
        </div>
        <div>
            {{ $menus->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>

{{-- === MODAL ATUR STOK (DINAMIS UNTUK INDEX) === --}}
<div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="fw-bold" style="color: #5A4635;">Atur Stok Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form Action akan diisi otomatis oleh JS --}}
            <form id="formUpdateStock" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body px-4 pt-3 pb-4">
                    
                    {{-- 1. Info Produk (Diisi JS) --}}
                    <div class="d-flex align-items-center p-3 mb-4 rounded-3" style="background-color: #FFFCF5;">
                        {{-- Image Placeholder --}}
                        <img id="modalImg" src="" class="rounded d-none" style="width: 50px; height: 50px; object-fit: cover;">
                        <div id="modalImgPlaceholder" class="rounded bg-white d-flex align-items-center justify-content-center text-muted border" style="width: 50px; height: 50px;">
                            <i class="fas fa-image"></i>
                        </div>

                        <div class="ms-3">
                            <div id="modalName" class="fw-bold text-dark">Nama Menu</div>
                            <div class="small text-muted">SKU: <span id="modalSku">-</span></div>
                            <div class="badge bg-white text-dark border mt-1">Stok Saat Ini: <span id="currentStockDisplay">0</span></div>
                        </div>
                    </div>

                    {{-- 2. Tab Switch --}}
                    <input type="hidden" name="type" id="stockType" value="in">
                    <div class="d-flex bg-light p-1 rounded-3 mb-4">
                        <button type="button" class="btn flex-fill fw-bold rounded-3 py-2 transition-all" id="tabIn" onclick="setStockType('in')">
                            <i class="fas fa-arrow-down me-1"></i> Masuk
                        </button>
                        <button type="button" class="btn flex-fill fw-bold rounded-3 py-2 transition-all text-muted" id="tabOut" onclick="setStockType('out')">
                            <i class="fas fa-arrow-up me-1"></i> Keluar
                        </button>
                    </div>

                    {{-- 3. Input Jumlah --}}
                    <div class="mb-2 text-muted fw-bold small">Jumlah Penambahan (Porsi)</div>
                    <div class="input-group mb-4">
                        <button type="button" class="btn btn-outline-secondary" onclick="updateQty(-1)" style="width: 50px;">-</button>
                        <input type="number" name="qty" id="qtyInput" class="form-control text-center fw-bold fs-5" value="0" min="1" oninput="calculateEstimate()">
                        <button type="button" class="btn btn-outline-secondary" onclick="updateQty(1)" style="width: 50px;">+</button>
                    </div>

                    {{-- 4. Estimasi & Error --}}
                    <div class="alert alert-primary border-0 d-flex justify-content-between align-items-center mb-0" style="background-color: #E0F2FE; color: #0284C7;">
                        <span class="fw-bold">Estimasi Akhir:</span>
                        <div class="fs-5 fw-bold">
                            <span class="text-muted text-decoration-line-through me-2 fs-6" id="oldStockTxt">0</span>
                            <i class="fas fa-arrow-right small me-2"></i>
                            <span id="finalStockDisplay">0</span>
                        </div>
                    </div>

                    <div id="stockErrorAlert" class="alert alert-danger border-0 mt-3 d-none align-items-center" style="background-color: #FEE2E2; color: #DC2626;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span class="fw-bold small">Stok tidak boleh minus!</span>
                    </div>

                    {{-- 5. Tombol --}}
                    <div class="d-flex gap-3 mt-4">
                        <button type="button" class="btn btn-outline-secondary flex-fill fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSaveStock" class="btn flex-fill fw-bold text-white" style="background: var(--gradient)">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // === LOGIC STOCK MODAL ===
    let currentMenuStock = 0; // Menyimpan stok menu yang sedang dibuka
    const modalElement = new bootstrap.Modal(document.getElementById('stockModal'));
    
    // Elemen DOM
    const formUpdate = document.getElementById('formUpdateStock');
    const modalName = document.getElementById('modalName');
    const modalSku = document.getElementById('modalSku');
    const modalImg = document.getElementById('modalImg');
    const modalImgPlaceholder = document.getElementById('modalImgPlaceholder');
    const currentStockDisplay = document.getElementById('currentStockDisplay');
    const oldStockTxt = document.getElementById('oldStockTxt');
    
    // Input Logic
    const qtyInput = document.getElementById('qtyInput');
    const stockTypeInput = document.getElementById('stockType');
    const tabIn = document.getElementById('tabIn');
    const tabOut = document.getElementById('tabOut');
    const finalStockDisplay = document.getElementById('finalStockDisplay');
    const stockErrorAlert = document.getElementById('stockErrorAlert');
    const btnSaveStock = document.getElementById('btnSaveStock');

    // 1. Fungsi Utama: Buka Modal & Isi Data
    function openStockModal(data) {
        // Reset Form
        qtyInput.value = 0;
        setStockType('in');
        stockErrorAlert.classList.add('d-none');
        stockErrorAlert.classList.remove('d-flex');
        btnSaveStock.disabled = false;

        // Isi Data Menu ke Modal
        modalName.innerText = data.name;
        modalSku.innerText = data.sku;
        currentStockDisplay.innerText = data.stock;
        oldStockTxt.innerText = data.stock;
        currentMenuStock = parseInt(data.stock); // Simpan ke variabel global script

        // Atur Gambar
        if(data.image_url) {
            modalImg.src = data.image_url;
            modalImg.classList.remove('d-none');
            modalImgPlaceholder.classList.add('d-none');
        } else {
            modalImg.classList.add('d-none');
            modalImgPlaceholder.classList.remove('d-none');
        }

        // Atur URL Form Action secara Dinamis
        // Kita pakai route placeholder lalu replace ID-nya
        let url = "{{ route('menu.updateStock', ':id') }}";
        url = url.replace(':id', data.id);
        formUpdate.action = url;

        // Hitung Estimasi Awal
        calculateEstimate();

        // Tampilkan Modal
        modalElement.show();
    }

    // 2. Fungsi Ganti Tab (Warna-warni)
    function setStockType(type) {
        stockTypeInput.value = type;
        if (type === 'in') {
            tabIn.classList.add('tab-active-in');
            tabIn.classList.remove('text-muted');
            tabOut.classList.remove('tab-active-out'); 
            tabOut.classList.add('text-muted');
        } else {
            tabOut.classList.add('tab-active-out');
            tabOut.classList.remove('text-muted');
            tabIn.classList.remove('tab-active-in');
            tabIn.classList.add('text-muted');
        }
        calculateEstimate();
    }

    // 3. Plus Minus Qty
    function updateQty(amount) {
        let val = parseInt(qtyInput.value) || 0;
        val += amount;
        if (val < 0) val = 0;
        qtyInput.value = val;
        calculateEstimate();
    }

    // 4. Hitung Estimasi
    function calculateEstimate() {
        let inputQty = parseInt(qtyInput.value) || 0;
        let type = stockTypeInput.value;
        let final = currentMenuStock;

        if (type === 'in') {
            final = currentMenuStock + inputQty;
        } else {
            final = currentMenuStock - inputQty;
        }

        finalStockDisplay.innerText = final;

        // Validasi Minus
        if (final < 0) {
            finalStockDisplay.classList.add('text-danger');
            stockErrorAlert.classList.remove('d-none');
            stockErrorAlert.classList.add('d-flex');
            btnSaveStock.disabled = true;
            btnSaveStock.style.opacity = '0.5';
        } else {
            finalStockDisplay.classList.remove('text-danger');
            stockErrorAlert.classList.add('d-none');
            stockErrorAlert.classList.remove('d-flex');
            btnSaveStock.disabled = false;
            btnSaveStock.style.opacity = '1';
        }
    }

    // === EXISTING LOGIC (SWEETALERT & DELETE) ===
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({
                icon: "success", title: "BERHASIL", text: "{{ session('success') }}",
                showConfirmButton: false, timer: 2000
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: "error", title: "GAGAL", text: "{{ session('error') }}",
            });
        @endif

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