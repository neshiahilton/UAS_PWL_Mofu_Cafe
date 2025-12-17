@extends('layouts.app')

@section('title', 'Edit Kategori - Mofu Cafe')
@section('page-title', 'Edit Kategori')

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
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 1rem;
    }

    /* --- Form Fields --- */
    .form-label-custom {
        font-size: 0.75rem;
        font-weight: 700;
        color: #A39685;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }
    
    .form-control-custom {
        border-radius: 8px;
        border: 1px solid #E0E0E0;
        padding: 0.75rem 1rem;
        font-weight: 500;
        color: #333;
        transition: all 0.3s;
    }
    
    .form-control-custom::placeholder { color: #CCC; }
    
    .form-control-custom:focus {
        border-color: #C69C6D;
        box-shadow: 0 0 0 3px rgba(198, 156, 109, 0.1);
        outline: none;
    }

    /* --- Button --- */
    .btn-save {
        background-color: #5A4635;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-save:hover {
        background-color: #423226;
        color: #fff;
        transform: translateY(-1px);
    }
</style>

@section('content')
<div class="content-card">
    
    {{-- HEADER & BREADCRUMB --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('category.index') }}" class="btn-back-circle" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="breadcrumb-text">
            <span class="text-muted">Master Data</span>
            <span class="mx-2 text-muted">/</span>
            <span class="text-muted">Kategori</span>
            <span class="mx-2 text-muted">/</span>
            <span class="fw-bold text-dark">Edit: {{ $category->name }}</span>
        </div>
    </div>

    {{-- FORM SECTION --}}
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            {{-- Perhatikan route: category.update --}}
            <form action="{{ route('category.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- WAJIB ADA UNTUK UPDATE --}}
                
                <div class="card-box">
                    <h5 class="card-title-custom">Edit Informasi Kategori</h5>

                    {{-- Nama Kategori --}}
                    <div class="mb-4">
                        <label for="name" class="form-label-custom">NAMA KATEGORI <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control form-control-custom @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               {{-- Isi value dengan data lama ($category->name) --}}
                               value="{{ old('name', $category->name) }}" 
                               placeholder="Contoh: Coffee, Non-Coffee">
                        @error('name')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label for="description" class="form-label-custom">DESKRIPSI</label>
                        <textarea class="form-control form-control-custom @error('description') is-invalid @enderror" 
                                  name="description" 
                                  id="description" 
                                  rows="5" 
                                  placeholder="Deskripsi kategori...">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol Update --}}
                    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-sync-alt"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
@endsection