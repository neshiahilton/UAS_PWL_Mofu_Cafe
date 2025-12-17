@extends('layouts.app')

@section('title', 'Mesin Kasir - Mofu Cafe')


<style>
    /* Layout Kasir */
    .product-card {
        cursor: pointer; transition: 0.2s; border: 1px solid #F3F4F6;
        border-radius: 12px; overflow: hidden; background: white;
    }
    .product-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-color: #D1D5DB; }
    
    .product-img { height: 120px; object-fit: cover; width: 100%; }
    
    .cart-section {
        background-color: white; border-radius: 16px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.05); height: calc(100vh - 100px); 
        position: sticky; top: 20px; display: flex; flex-direction: column;
    }

    .cart-items { flex: 1; overflow-y: auto; padding: 0 1rem; }
    
    .qty-btn {
        width: 24px; height: 24px; border-radius: 50%; border: 1px solid #ddd;
        background: white; font-size: 0.8rem; display: flex; align-items: center; justify-content: center;
        cursor: pointer;
    }
    .qty-btn:hover { background: #f9f9f9; }
</style>


@section('content')
<div class="row g-4">
    
    {{-- === BAGIAN KIRI: DAFTAR PRODUK === --}}
    <div class="col-md-8">
        {{-- Search Bar --}}
        <div class="input-group mb-4 shadow-sm">
            <span class="input-group-text bg-white border-0 ps-3"><i class="fas fa-search text-muted"></i></span>
            <input type="text" id="searchProduct" class="form-control border-0 py-3" placeholder="Cari menu kopi, snack..." onkeyup="filterProduct()">
        </div>

        {{-- Grid Produk --}}
        <div class="row g-3" id="productGrid">
            @foreach($menus as $menu)
                {{-- Logic Stok: Kalau habis, gak bisa diklik --}}
                <div class="col-md-4 col-sm-6 product-item" 
                     data-name="{{ strtolower($menu->name) }}"
                     onclick="{{ $menu->stock > 0 ? 'addToCart('.$menu->id.', \''.addslashes($menu->name).'\', '.$menu->final_price.', '.$menu->stock.')' : '' }}">
                    
                    <div class="product-card h-100 {{ $menu->stock <= 0 ? 'opacity-50' : '' }}">
                        <div class="position-relative">
                            @if($menu->image)
                                <img src="{{ asset('storage/menu_images/'.$menu->image) }}" class="product-img">
                            @else
                                <div class="product-img bg-light d-flex align-items-center justify-content-center text-muted">
                                    <i class="fas fa-coffee fa-2x"></i>
                                </div>
                            @endif
                            
                            {{-- Badge Stok Habis --}}
                            @if($menu->stock <= 0)
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 text-white fw-bold">
                                    HABIS
                                </div>
                            @endif
                            
                            {{-- Badge Promo --}}
                            @if($menu->promo)
                                <div class="position-absolute top-0 end-0 bg-danger text-white px-2 py-1 small fw-bold rounded-bottom-start">
                                    -{{ $menu->promo->discount_percentage }}%
                                </div>
                            @endif
                        </div>
                        
                        <div class="p-3">
                            <h6 class="fw-bold text-dark mb-1">{{ $menu->name }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-primary fw-bold">Rp {{ number_format($menu->final_price, 0, ',', '.') }}</div>
                                <small class="text-muted">Stok: {{ $menu->stock }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- === BAGIAN KANAN: KERANJANG (CART) === --}}
    <div class="col-md-4">
        <form action="{{ route('transactions.store') }}" method="POST" id="checkoutForm">
            @csrf
            
            <div class="cart-section">
                {{-- Header Keranjang --}}
                <div class="p-4 border-bottom bg-white rounded-top-4">
                    <h5 class="fw-bold mb-3" style="color: #5A4635;"><i class="fas fa-shopping-cart me-2"></i>Current Order</h5>
                    
                    {{-- Pilih Member --}}
                    <div class="form-group">
                        <select class="form-select form-select-sm" name="member_id" id="memberSelect">
                            <option value="">- Tamu (Tanpa Member) -</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }} (Poin: {{ $member->points }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- List Item (Diisi JS) --}}
                <div class="cart-items py-3">
                    <table class="table table-borderless align-middle mb-0">
                        <tbody id="cartTableBody">
                            {{-- Item akan muncul di sini via JS --}}
                        </tbody>
                    </table>
                    
                    {{-- Pesan Kosong --}}
                    <div id="emptyCartMsg" class="text-center text-muted py-5">
                        <i class="fas fa-basket-shopping fa-3x mb-3 opacity-25"></i>
                        <p class="small">Belum ada item dipilih</p>
                    </div>
                </div>

                {{-- Footer Total & Tombol --}}
                <div class="p-4 border-top bg-light rounded-bottom-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold" id="subtotalDisplay">Rp 0</span>
                    </div>
                    {{-- Input Uang Bayar (Opsional buat hitung kembalian di layar) --}}
                    <div class="mb-3">
                        <input type="number" class="form-control" id="payAmount" placeholder="Uang Tunai (Rp)" oninput="calcChange()">
                        <div class="text-end small text-success fw-bold mt-1" id="changeDisplay">Kembalian: Rp 0</div>
                    </div>

                    {{-- Hidden Input untuk kirim data keranjang ke Controller --}}
                    <input type="hidden" name="cart_data" id="cartDataInput">
                    <input type="hidden" name="total_amount" id="totalAmountInput">

                    <button type="button" onclick="submitCheckout()" class="btn w-100 py-3 fw-bold text-white shadow-sm" style="background-color: #8B5E3C;">
                        BAYAR SEKARANG
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // === STATE KERANJANG ===
    let cart = []; // Array untuk menyimpan item belanja

    // 1. Fungsi Tambah ke Keranjang
    function addToCart(id, name, price, maxStock) {
        // Cek apakah item sudah ada di cart?
        let existingItem = cart.find(item => item.id === id);

        if (existingItem) {
            // Kalau sudah ada, cek stok dulu
            if (existingItem.qty < maxStock) {
                existingItem.qty++;
            } else {
                Swal.fire({ icon: 'error', title: 'Stok Habis!', text: 'Stok produk ini tidak mencukupi.', timer: 1500, showConfirmButton: false });
            }
        } else {
            // Kalau belum ada, masukkan item baru
            cart.push({ id: id, name: name, price: price, qty: 1, maxStock: maxStock });
        }
        updateCartUI();
    }

    // 2. Fungsi Update Tampilan Keranjang (Render HTML)
    function updateCartUI() {
        const tbody = document.getElementById('cartTableBody');
        const emptyMsg = document.getElementById('emptyCartMsg');
        const subtotalDisplay = document.getElementById('subtotalDisplay');
        
        tbody.innerHTML = ''; // Bersihkan tabel lama
        let total = 0;

        if (cart.length === 0) {
            emptyMsg.style.display = 'block';
        } else {
            emptyMsg.style.display = 'none';
            
            cart.forEach((item, index) => {
                total += item.price * item.qty;
                
                // Buat baris HTML
                let tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <div class="fw-bold text-dark small">${item.name}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Rp ${item.price.toLocaleString('id-ID')}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                            <span class="fw-bold small" style="width: 20px; text-align: center;">${item.qty}</span>
                            <button type="button" class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                    </td>
                    <td class="text-end fw-bold small">
                        Rp ${(item.price * item.qty).toLocaleString('id-ID')}
                    </td>
                    <td style="width: 10px;">
                        <button type="button" class="btn btn-link text-danger p-0" onclick="removeItem(${index})">
                            <i class="fas fa-times"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        // Update Total di Layar
        subtotalDisplay.innerText = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('totalAmountInput').value = total; // Simpan ke hidden input
        calcChange(); // Hitung ulang kembalian jika ada input uang
    }

    // 3. Fungsi Tambah/Kurang Qty
    function updateQty(index, change) {
        let item = cart[index];
        let newQty = item.qty + change;

        if (newQty > item.maxStock) {
            Swal.fire({ icon: 'warning', title: 'Maksimal Stok', text: 'Stok hanya tersedia ' + item.maxStock, timer: 1000, showConfirmButton: false });
            return;
        }

        if (newQty > 0) {
            item.qty = newQty;
        } else {
            // Kalau qty jadi 0, hapus item? (Opsional, di sini saya biarkan minimal 1)
            // removeItem(index); 
            item.qty = 1; 
        }
        updateCartUI();
    }

    // 4. Hapus Item
    function removeItem(index) {
        cart.splice(index, 1);
        updateCartUI();
    }

    // 5. Hitung Kembalian
    function calcChange() {
        let total = parseInt(document.getElementById('totalAmountInput').value) || 0;
        let pay = parseInt(document.getElementById('payAmount').value) || 0;
        let change = pay - total;
        
        let display = document.getElementById('changeDisplay');
        if (pay > 0) {
            if (change >= 0) {
                display.innerHTML = `Kembalian: <span class="fw-bold">Rp ${change.toLocaleString('id-ID')}</span>`;
                display.classList.remove('text-danger');
                display.classList.add('text-success');
            } else {
                display.innerHTML = `Kurang: <span class="fw-bold">Rp ${Math.abs(change).toLocaleString('id-ID')}</span>`;
                display.classList.remove('text-success');
                display.classList.add('text-danger');
            }
        } else {
            display.innerText = 'Kembalian: Rp 0';
        }
    }

    // 6. Filter Produk (Client Side Search)
    function filterProduct() {
        let keyword = document.getElementById('searchProduct').value.toLowerCase();
        let items = document.querySelectorAll('.product-item');

        items.forEach(item => {
            let name = item.getAttribute('data-name');
            if (name.includes(keyword)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // 7. Submit Checkout
    function submitCheckout() {
        if (cart.length === 0) {
            Swal.fire('Keranjang Kosong', 'Pilih menu dulu sebelum bayar!', 'warning');
            return;
        }

        // Masukkan data JSON cart ke input hidden
        document.getElementById('cartDataInput').value = JSON.stringify(cart);
        
        // Submit Form
        document.getElementById('checkoutForm').submit();
    }
    
    // Notifikasi Sukses dari Controller (Nanti)
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Transaksi Berhasil!', text: "{{ session('success') }}", timer: 2000 });
    @endif
</script>
@endsection