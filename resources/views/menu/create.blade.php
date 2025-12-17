@extends('layouts.app')

@section('title', 'Tambah Menu Baru - Mofu Cafe')
@section('page-title', 'Tambah Menu Baru')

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

    /* --- Upload Area (Kiri) --- */
    .upload-area {
        width: 100%;
        aspect-ratio: 1 / 1; /* Kotak Persegi */
        border: 2px dashed #D7CCC8;
        border-radius: 12px;
        background-color: #F9F7F2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: all 0.3s;
    }
    .upload-placeholder {
        text-align: center;
        color: #A39685;
    }
    .upload-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #D7CCC8;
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
        {{-- Tombol Kembali--}}
        <a href="{{ url()->previous() }}" class="btn-back-circle" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="breadcrumb-text">
            <span class="text-muted">Produk</span>
            <span class="mx-2 text-muted">/</span>
            <span class="fw-bold text-dark">Tambah Menu Baru</span>
        </div>
    </div>

    <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
           
        {{-- KOLOM KIRI: FOTO PRODUK --}}
            <div class="col-lg-4">
                <div class="card-box">
                    <h5 class="card-title-custom">Foto Produk</h5>
                    
                    {{-- Area Upload--}}
                    <label for="image" class="upload-area" id="upload-dropzone">
                        
                        <img id="image-preview" src="" alt="Preview" style="display: none;">
                        
                        <div class="upload-placeholder" id="upload-placeholder">
                            <i class="fas fa-image upload-icon"></i>
                            <div class="fw-bold">Upload foto</div>
                        </div>
                    </label>
                    <div class="text-center text-muted small mt-3">
                        Format: JPG, PNG, WEBP (Max 2MB)
                    </div>
                    <div class="mt-4">
                        <input class="form-control form-control-custom @error('image') is-invalid @enderror" type="file" id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                        <input type="text" class="form-control form-control-custom @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Kopi Gula Aren">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                {{-- SKU & Kategori --}}
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="sku" class="form-label-custom">KODE SKU <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-custom @error('sku') is-invalid @enderror" name="sku" value="{{ old('sku') }}" placeholder="Contoh: COF-001">
                        @error('sku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="category_id" class="form-label-custom">KATEGORI <span class="text-danger">*</span></label>
                        <select class="form-select form-select-custom @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Promo --}}
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label for="promo_id" class="form-label-custom">DISKON PROMO (OPSIONAL)</label>
                        <select class="form-select form-select-custom @error('promo_id') is-invalid @enderror" id="promo_id" name="promo_id">
                            <option value="">-- Tanpa Promo --</option>
                            @foreach ($promos as $promo)
                                <option value="{{ $promo->id }}" {{ old('promo_id') == $promo->id ? 'selected' : '' }}>
                                    {{ $promo->promo_name }} - Potongan  {{ $promo->percentage}}%
                                </option>
                           @endforeach
                        </select>
                        @error('promo_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Row 3: Harga & Stok --}}
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label for="price" class="form-label-custom">HARGA (RP) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted" style="border-radius: 8px 0 0 8px; border: 1px solid #E0E0E0;">Rp</span>
                            <input type="number" class="form-control form-control-custom @error('price') is-invalid @enderror" name="price" value="{{ old('price') }}" placeholder="25000" style="border-radius: 0 8px 8px 0;">
                        </div>
                        @error('price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-4">
                        <label for="stock" class="form-label-custom">STOK AWAL <span class="text-danger">*</span></label>
                        <input type="number" class="form-control form-control-custom @error('stock') is-invalid @enderror" name="stock" value="{{ old('stock') }}" placeholder="100">
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label-custom">DESKRIPSI MENU</label>
                    <textarea class="form-control form-control-custom @error('description') is-invalid @enderror" name="description" id="description" rows="5" placeholder="Tuliskan deskripsi menu yang menarik...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
        
        {{-- Tombol Simpan --}}
        <div class="mt-4 pt-4 d-flex justify-content-end gap-2">
            <button type="submit" class="btn-save">
                <i class="fas fa-save me-1"></i> Simpan Menu
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    // Preview Gambar saat upload
    document.getElementById('image').onchange = function (evt) {
        const [file] = this.files
        if (file) {
            document.getElementById('image-preview').src = URL.createObjectURL(file)
            document.getElementById('image-preview').style.display = 'block'
            document.getElementById('upload-placeholder').style.display = 'none'
        }
    }
</script>
@endsection