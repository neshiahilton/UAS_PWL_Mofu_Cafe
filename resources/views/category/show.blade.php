@extends('layouts.app')

@section('title', 'Detail Kategori - Mofu Cafe')
@section('page-title', 'Detail Kategori')

<style>
    .card-box {
        background-color: #FFFFFF;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    }
    .label-custom {
        font-size: 0.75rem;
        font-weight: 700;
        color: #A39685;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
        display: block;
    }
    .value-custom {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
    }
    .description-box {
        background-color: #F9FAFB;
        border: 1px solid #F3F4F6;
        border-radius: 12px;
        padding: 1.5rem;
        color: #555;
        line-height: 1.6;
    }
    .btn-edit {
        background: var(--gradient);
        color: white;
        padding: 0.6rem 1.5rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
        border: none;
    }
    .btn-edit:hover {
        transform: translateY(-2px); color: white;
    }
</style>

@section('content')
<div class="content-card">
    
    {{-- HEADER & BREADCRUMB --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        {{-- Tombol Kembali ke Index --}}
        <a href="{{ route('category.index') }}" class="btn-back-circle" title="Kembali">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="breadcrumb-text">
            <span class="text-muted">Master Data</span>
            <span class="mx-2 text-muted">/</span>
            <span class="text-muted">Kategori</span>
            <span class="mx-2 text-muted">/</span>
            <span class="fw-bold text-dark">Detail</span>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-box">
                
                {{-- Judul Bagian --}}
                <div class="d-flex justify-content-between align-items-start mb-4 border-bottom pb-3">
                    <div>
                        <h4 class="fw-bold" style="color: #5A4635;">{{ $category->name }}</h4>
                        <span class="badge bg-light text-muted border">ID: #{{ $category->id }}</span>
                    </div>
                    
                    {{-- Tombol Edit di Pojok Kanan Atas Card --}}
                    <a href="{{ route('category.edit', $category->id) }}" class="btn-edit">
                        <i class="fas fa-pencil-alt me-1"></i> Edit Data
                    </a>
                </div>

                {{-- Informasi Detail --}}
                <div class="mb-4">
                    <span class="label-custom">NAMA KATEGORI</span>
                    <div class="value-custom">{{ $category->name }}</div>
                </div>

                <div class="mb-4">
                    <span class="label-custom">DESKRIPSI</span>
                    <div class="description-box">
                        @if($category->description)
                            {{-- Gunakan {!! !!} karena deskripsi pakai CKEditor (HTML) --}}
                            {!! $category->description !!}
                        @else
                            <span class="text-muted fst-italic">Tidak ada deskripsi untuk kategori ini.</span>
                        @endif
                    </div>
                </div>

                {{-- Footer: Info Tanggal --}}
                <div class="row mt-5 pt-3 border-top">
                    <div class="col-md-6">
                        <small class="text-muted d-block">Dibuat pada:</small>
                        <span class="fw-semibold text-dark small">
                            {{ $category->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>
                    <div class="col-md-6 text-md-end mt-2 mt-md-0">
                        <small class="text-muted d-block">Terakhir diupdate:</small>
                        <span class="fw-semibold text-dark small">
                            {{ $category->updated_at->format('d M Y, H:i') }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection