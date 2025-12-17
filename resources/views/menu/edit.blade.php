@extends('layouts.app')

@section('title', 'Edit Menu - Mofu Cafe')
@section('page-title', 'Edit Menu')

<style>
    /* --- Layout & Cards --- */
    .card-box {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 1.5rem 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        height: 100%;
    }
    .card-title-custom {
        font-size: 1.1rem;
        font-weight: 700;
        color: #5A4635;
        margin-bottom: 1.5rem;
    }

    /* --- Edit Upload Area (Kiri) --- */
    .edit-upload-area {
        width: 100%;
        aspect-ratio: 1 / 1;
        border-radius: 16px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        border: 2px dashed #D7CCC8;
        background-color: #F9F7F2;
    }

    .current-image-bg {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0; left: 0;
        z-index: 1;
    }

    .upload-overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.3);
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s;
    }

    .icon-box-overlay {
        width: 50px; height: 50px;
        background-color: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: #5A4635;
        font-size: 1.5rem;
        margin-bottom: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    
    .text-overlay {
        color: #FFFFFF;
        text-align: center;
        font-size: 0.9rem;
        font-weight: 600;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }

    /* --- Form Fields (Kanan) --- */
    .form-label-custom {
        font-size: 0.75rem;
        font-weight: 700;
        color: #A39685;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }
    .form-control-custom, .form-select-custom {
        border-radius: 8px;
        border: 1px solid #E0E0E0;
        padding: 0.75rem 1rem;
        font-weight: 500;
        color: var(--text-primary);
    }
    .form-control-custom::placeholder { color: #CCC; }
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: var(--brand-accent);
        box-shadow: 0 0 0 3px rgba(198, 156, 109, 0.1);
    }
</style>

@section('content')
<div class="content-card">
    {{-- HEADER & BREADCRUMB --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ url()->previous() }}" class="btn-back-circle" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <span class="text-muted">Produk</span>
            <span class="mx-2 text-muted">/</span>
            <span class="fw-bold" style="color: #5A4635;">Edit: {{ $menu->name }}</span>
        </div>
    </div>

    <form action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            {{-- KOLOM KIRI: FOTO PRODUK --}}
            <div class="col-lg-4">
                <div class="card-box">
                    <h5 class="card-title-custom">Foto Produk</h5>
                    <label for="image" class="edit-upload-area">
                        @if($menu->image)
                            <img id="image-preview" src="{{ asset('storage/menu_images/' . $menu->image) }}" class="current-image-bg" alt="Foto Menu">
                        @else
                            <div id="image-preview" class="current-image-bg" style="background-color: #F0EAE2;"></div>
                        @endif
                        <div class="upload-overlay">
                            <div class="icon-box-overlay">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div class="text-overlay">
                                <div>Ganti foto</div>
                            </div>
                        </div>
                    </label>
                    <div class="text-center text-muted small mt-3">
                        Format: JPG, PNG, WEBP (Max 2MB)
                    </div>
                    <div class="mt-4">
                        <input class="form-control form-control-custom" type="file" id="image" name="image" accept="image/*">
                        @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
            
            {{-- KOLOM KANAN: INFORMASI PRODUK --}}
            <div class="col-lg-8">
                <div class="card-box">
                    <h5 class="card-title-custom">Informasi Produk</h5>
                
                    {{-- Nama Produk --}}
                    <div class="mb-4">
                        <label for="name" class="form-label-custom">NAMA MENU <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-custom @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $menu->name) }}" placeholder="Contoh: Kopi Gula Aren">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- SKU & Kategori --}}
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">KODE SKU</label>
                            <div class="form-control-custom bg-light text-muted d-flex align-items-center" style="height: 45px;">
                                {{ $menu->sku }} <i class="fas fa-lock ms-auto small opacity-50"></i>
                            </div>
                            <input type="hidden" name="sku" value="{{ $menu->sku }}">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="category_id" class="form-label-custom">KATEGORI <span class="text-danger">*</span></label>
                            <select class="form-select form-select-custom @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Promo --}}
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="promo_id" class="form-label-custom">PROMO AKTIF</label>
                            <select class="form-select form-select-custom @error('promo_id') is-invalid @enderror" id="promo_id" name="promo_id">
                                <option value="">-- Tidak Ada Promo --</option>
                                @foreach ($promos as $promo)
                                    <option value="{{ $promo->id }}" {{ old('promo_id', $menu->promo_id) == $promo->id ? 'selected' : '' }}>
                                        {{ $promo->promo_name }} - Potongan {{ $promo->percentage }}%
                                    </option>
                                @endforeach
                            </select>
                            @error('promo_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="price" class="form-label-custom">HARGA (RP) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted" style="border-radius: 8px 0 0 8px; border: 1px solid #E0E0E0;">Rp</span>
                                <input type="number" class="form-control form-control-custom @error('price') is-invalid @enderror" name="price" value="{{ old('price', $menu->price) }}" placeholder="25000" style="border-radius: 0 8px 8px 0;">
                            </div>
                            @error('price') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label-custom">STOK SAAT INI</label>
                            <div class="form-control-custom bg-light text-muted d-flex align-items-center" style="height: 45px;">
                                {{ $menu->stock }} <i class="fas fa-lock ms-auto small opacity-50"></i>
                            </div>
                            <input type="hidden" name="stock" value="{{ $menu->stock }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label-custom">DESKRIPSI MENU</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" rows="5">{{ old('description', $menu->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 pt-4 d-flex justify-content-end gap-2">
            <button type="submit" class="btn-save">
                <i class="fas fa-sync-alt"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Preview Gambar saat ganti foto
    document.getElementById('image').onchange = function (evt) {
        const [file] = this.files
        if (file) {
            document.getElementById('image-preview').src = URL.createObjectURL(file)
            document.getElementById('image-preview').style.objectFit = 'cover'
        }
    }

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            confirmButtonText: 'Selesai',
            confirmButtonColor: '#8B5E3C'
        });
    @endif
</script>
@endsection