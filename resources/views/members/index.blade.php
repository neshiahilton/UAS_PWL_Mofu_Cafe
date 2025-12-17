@extends('layouts.app')

@section('title', 'Daftar Member')

@section('content')
<div class="content-card">
    
    {{-- Header Section --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #5A4635;">Loyalty Member</h4>
            <p class="text-muted mb-0">Kelola data pelanggan dan poin reward.</p>
        </div>
        <button class="btn-add-new" data-bs-toggle="modal" data-bs-target="#addMemberModal">
            <i class="fas fa-plus me-1"></i> Daftar Member
        </button>
    </div>

    {{-- Alert Error Validasi (Muncul jika ada input salah) --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 mb-4 rounded-3">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Search Bar --}}
    <form action="{{ route('members.index') }}" method="GET">
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <div class="input-group">
                    <button class="input-group-text bg-white border-end-0 rounded-start-3 ps-3" type="submit">
                        <i class="fas fa-search text-muted"></i>
                    </button>
                    <input type="text" name="search" class="form-control border-start-0 ps-2" 
                           placeholder="Cari nama atau no hp..." value="{{ request('search') }}">
                </div>
            </div>
        </div>
    </form>

    {{-- Tabel Member --}}
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background-color: #F9FAFB;">
                <tr>
                    <th class="ps-4 text-secondary text-uppercase" style="font-size: 0.75rem;">Nama Member</th>
                    <th class="text-secondary text-uppercase" style="font-size: 0.75rem;">Kontak</th>
                    <th class="text-secondary text-uppercase" style="font-size: 0.75rem;">Poin Loyalty</th>
                    <th class="text-secondary text-uppercase" style="font-size: 0.75rem;">Nilai Tukar</th>
                    <th class="text-center text-secondary text-uppercase" style="font-size: 0.75rem;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td class="ps-4 fw-bold text-dark">{{ $member->name }}</td>
                    <td>
                        <div class="small text-dark fw-semibold"><i class="fas fa-phone-alt me-1 text-muted"></i> {{ $member->phone }}</div>
                        <div class="small text-muted">{{ $member->email ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-warning text-dark px-3">
                            <i class="fas fa-star me-1"></i> {{ $member->points }} Poin
                        </span>
                    </td>
                    <td>
                        {{-- Hitungan: 1 Poin = Rp 1.000 --}}
                        <div class="fw-bold text-success small">
                            Setara Rp {{ number_format($member->points * 1000, 0, ',', '.') }}
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            {{-- Tombol Edit (Trigger JS) --}}
                            <button type="button" class="btn btn-sm btn-light text-primary"
                                onclick="editMember({{ $member }})">
                                <i class="fas fa-edit"></i>
                            </button>
                            
                            {{-- Form Delete --}}
                            <form action="{{ route('members.destroy', $member->id) }}" method="POST" class="d-inline form-delete">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light text-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">Belum ada data member.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $members->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- === MODAL TAMBAH MEMBER === --}}
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold" style="color: #5A4635;">Tambah Member Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('members.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Andi Saputra">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NO HP (WAJIB)</label>
                        <input type="number" name="phone" class="form-control" required placeholder="08123...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">EMAIL (OPSIONAL)</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-bold" style="background-color: #8B5E3C;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- === MODAL EDIT MEMBER === --}}
<div class="modal fade" id="editMemberModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold" style="color: #5A4635;">Edit Data Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditMember" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                        <input type="text" name="name" id="editName" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">NO HP</label>
                            <input type="number" name="phone" id="editPhone" class="form-control">
                        </div>
                        
                        {{-- BAGIAN POIN KITA KUNCI --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-muted">POIN SAAT INI</label>
                            {{-- class="form-control-plaintext" membuat input terlihat menyatu dengan background --}}
                            {{-- readonly membuat user tidak bisa mengetik --}}
                            <input type="text" id="editPoints" class="form-control-plaintext fw-bold fs-5 text-warning" readonly>
                            <small class="text-muted" style="font-size: 0.7rem;">*Poin bertambah otomatis dari transaksi</small>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">EMAIL</label>
                        <input type="email" name="email" id="editEmail" class="form-control">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-bold" style="background-color: #0284C7;">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Logic SweetAlert (Sama kayak Menu)
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Swal.fire({ icon: "success", title: "Berhasil", text: "{{ session('success') }}", showConfirmButton: false, timer: 1500 });
        @endif

        document.querySelectorAll('.form-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Hapus Member?', text: "Data poin juga akan hilang!", icon: 'warning',
                    showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
                }).then((result) => { if (result.isConfirmed) this.submit(); });
            });
        });
    });

    // Logic Edit Member (Isi Modal Otomatis)
    function editMember(data) {
        // Isi form dengan data JSON dari tombol
        document.getElementById('editName').value = data.name;
        document.getElementById('editPhone').value = data.phone;
        document.getElementById('editEmail').value = data.email;
        document.getElementById('editPoints').value = data.points;

        // Set URL Form Action update secara dinamis
        let url = "{{ route('members.update', ':id') }}";
        url = url.replace(':id', data.id);
        document.getElementById('formEditMember').action = url;

        // Tampilkan Modal
        new bootstrap.Modal(document.getElementById('editMemberModal')).show();
    }
</script>
@endsection