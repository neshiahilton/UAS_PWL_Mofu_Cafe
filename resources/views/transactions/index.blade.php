@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Mofu Cafe')

@section('content')
<style>
    /* Styling khusus sesuai gambar referensi */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .bg-light-green { background-color: #E8F5E9; color: #2E7D32; }
    .bg-light-blue { background-color: #E3F2FD; color: #1565C0; }
    .bg-light-orange { background-color: #FFF3E0; color: #EF6C00; }

    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 25px;
        border: 1px solid #F1F1F1;
    }

    .table-container {
        background: white;
        border-radius: 16px;
        padding: 0;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }

    .table thead th {
        background-color: #F8F9FA;
        color: #6C757D;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding: 15px 20px;
        border: none;
    }

    .table tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #F8F9FA;
        font-size: 13px;
    }

    .invoice-id { color: #8B5E3C; font-weight: 600; }
    
    .member-badge {
        font-size: 11px;
        background: #F1F1F1;
        padding: 2px 8px;
        border-radius: 4px;
        color: #6C757D;
    }

    /* Tombol Mata (View Detail) */
    .btn-view-detail {
        background: #F3F4F6;
        color: #6B7280;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: 0.2s;
        cursor: pointer;
    }
    .btn-view-detail:hover {
        background: #E5E7EB;
        color: #111827;
        transform: scale(1.1);
    }
</style>

@section('content')
<div class="content-card">    
    
    {{-- Header Section --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Riwayat Transaksi</h4>
            <p class="text-muted mb-0">Pantau penjualan dan detail struk.</p>
        </div> 
    </div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon-box bg-light-green">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div>
                <small class="text-muted d-block">Total Penjualan</small>
                <h4 class="fw-bold mb-0">Rp {{ number_format($transactions->sum('total_amount'), 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon-box bg-light-blue">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <small class="text-muted d-block">Transaksi Sukses</small>
                <h4 class="fw-bold mb-0">{{ $transactions->total() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="icon-box bg-light-orange">
                <i class="bi bi-cart3"></i>
            </div>
            <div>
                <small class="text-muted d-block">Rata-rata Order</small>
                @php 
                    $avg = $transactions->total() > 0 ? $transactions->sum('total_amount') / $transactions->total() : 0;
                @endphp
                <h4 class="fw-bold mb-0">Rp {{ number_format($avg, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

    <form action="{{ route('transactions.index') }}" method="GET" class="row g-3">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-3 ps-3"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari No. Invoice..." value="{{ request('search') }}">
            </div>
        </div>    
        <div class="col-md-3">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-3 ps-3"><i class="bi bi-calendar3"></i></span>
                <input type="date" name="date" class="form-control border-start-0" value="{{ request('date') }}">
            </div>
        </div>
    </form>

<div class="table-container">
    <table class="table mb-0">
        <thead>
            <tr>
                <th>Invoice ID</th>
                <th>Waktu</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Total</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trans)
            <tr>
                <td class="invoice-id">#{{ $trans->invoice_code }}</td>
                <td>{{ $trans->created_at->format('H:i A') }}</td>
                <td>
                    <div class="fw-bold">{{ $trans->member->name ?? 'Guest' }}</div>
                    <span class="member-badge">{{ $trans->member_id ? 'Member' : 'Umum' }}</span>
                </td>
                <td>{{ $trans->user->name ?? 'Admin' }}</td>
                <td class="fw-bold">Rp {{ number_format($trans->total_amount, 0, ',', '.') }}</td>
                <td class="text-center">
                    <button type="button" 
                            class="btn-view-detail" 
                            onclick="openTransactionModal(this)"
                            data-invoice="{{ $trans->invoice_code }}"
                            data-date="{{ $trans->created_at->format('d M Y, H:i A') }}"
                            data-kasir="{{ $trans->user->name ?? 'Admin' }}"
                            data-member="{{ $trans->member->name ?? '-' }}"
                            data-email="{{ $trans->member ? $trans->member->email : '-' }}"
                            data-total="{{ $trans->total_amount }}"
                            data-items='@json($trans->details->map(function($item){ 
                                return [
                                    "name" => $item->menu->name,
                                    "qty" => $item->quantity,
                                    "price" => $item->price_snapshot
                                ];
                            }))'>
                        <i class="fas fa-eye"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">Tidak ada data transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
    {{-- Footer Pagination --}}
    <div class="d-flex justify-content-between align-items-center pt-4 mt-2">
        <div class="text-muted small">
            Menampilkan <strong>{{ $transactions->firstItem() }}-{{ $transactions->lastItem() }}</strong> dari <strong>{{ $transactions->total() }}</strong> Menu
        </div>
        <div>
            {{ $transactions->links('pagination::bootstrap-5') }}
        </div>
    </div>

<div class="modal fade" id="showTransactionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header border-0 d-flex justify-content-between align-items-start" 
                 style="background: linear-gradient(135deg, #8D5B44, #5A4635); color: white; padding: 20px;">
                <div>
                    <h5 class="fw-bold mb-0">Detail Transaksi</h5>
                    <small id="modalInvoiceInfo" style="opacity: 0.8;"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4" style="background-color: #fcfcfc;">
                <div class="bg-white shadow-sm p-4 mb-4" style="border-radius: 12px; border: 1px dashed #eee;">
                    <div id="itemList" class="mb-3">
                        </div>

                    <hr style="border-top: 1px dashed #ddd;">

                    <div class="d-flex justify-content-between mb-1 small text-muted">
                        <span>Subtotal</span>
                        <span id="modalSubtotal">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small text-muted">
                        <span>Promo</span>
                        <span id="modalPromo" class="text-danger">-Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0" style="color: #8D5B44;">Total Bayar</h5>
                        <h5 class="fw-bold mb-0" style="color: #8D5B44;" id="modalTotal">Rp 0</h5>
                    </div>
                </div>

                <div class="small text-muted mb-4 px-2">
                    <div class="mb-1">Kasir: <span class="text-dark fw-semibold" id="modalKasir">-</span></div>
                    <div class="mb-1">Member: <span class="text-dark fw-semibold" id="modalMember">-</span></div>
                    <div>Status Email: <span class="badge bg-success-subtle text-success border border-success-subtle" 
                                           style="font-size: 10px; padding: 2px 8px;" id="modalEmailStatus">Terkirim</span></div>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <button class="btn btn-outline-secondary w-100 fw-bold" style="border-radius: 8px; padding: 10px;">
                            <i class="bi bi-printer me-2"></i> Cetak Ulang
                        </button>
                    </div>
                    <div class="col-6" id="btnEmailContainer">
                        <button class="btn btn-dark w-100 fw-bold" 
                                style="background: linear-gradient(135deg, #8D5B44, #5A4635); border: none; border-radius: 8px; padding: 10px;">
                            <i class="bi bi-send me-2"></i> Kirim Email
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openTransactionModal(button) {
    const invoice = button.getAttribute('data-invoice');
    const date = button.getAttribute('data-date');
    const kasir = button.getAttribute('data-kasir');
    const memberName = button.getAttribute('data-member');
    const email = button.getAttribute('data-email');
    const total = parseFloat(button.getAttribute('data-total'));
    const items = JSON.parse(button.getAttribute('data-items'));

    // Info Header
    document.getElementById('modalInvoiceInfo').innerText = `#${invoice} - ${date}`;
    document.getElementById('modalKasir').innerText = kasir;

    // --- LOGIKA MEMBER VS NON-MEMBER ---
    const memberDisplay = document.getElementById('modalMember');
    const emailStatus = document.getElementById('modalEmailStatus');
    const btnEmail = document.getElementById('btnEmailContainer');

    if (memberName !== '-') {
        // Jika Member
        memberDisplay.innerText = `${memberName} (${email})`;
        emailStatus.innerText = 'Terkirim';
        emailStatus.className = 'badge bg-success-subtle text-success border border-success';
        btnEmail.style.display = 'block'; // Tampilkan tombol Kirim Email
    } else {
        // Jika Non-Member (Guest)
        memberDisplay.innerText = '-';
        emailStatus.innerText = '-';
        emailStatus.className = 'text-muted'; 
        btnEmail.style.display = 'none'; // Sembunyikan tombol Kirim Email
    }

    // Render Items (Struk)
    let htmlItems = '';
    let subtotal = 0;
    items.forEach(item => {
        let itemTotal = item.qty * item.price;
        subtotal += itemTotal;
        htmlItems += `
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <div class="fw-bold text-dark">${item.qty}x ${item.name}</div>
                    <small class="text-muted">@ ${new Intl.NumberFormat('id-ID').format(item.price)}</small>
                </div>
                <div class="fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(itemTotal)}</div>
            </div>`;
    });
    
    document.getElementById('itemList').innerHTML = htmlItems;
    document.getElementById('modalSubtotal').innerText = `Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}`;
    document.getElementById('modalPromo').innerText = `-Rp ${new Intl.NumberFormat('id-ID').format(subtotal - total)}`;
    document.getElementById('modalTotal').innerText = `Rp ${new Intl.NumberFormat('id-ID').format(total)}`;

    // Buka Modal
    var myModal = new bootstrap.Modal(document.getElementById('showTransactionModal'));
    myModal.show();
}
</script>
@endsection