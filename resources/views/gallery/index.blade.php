@extends('layouts.app')

@section('title', 'Galeri - SMK BPPI Baleendah')

@section('content')
<style>
    .gallery-page-item {
        position: relative;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .gallery-page-item img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery-page-item:hover img {
        transform: scale(1.05);
    }

    .gallery-page-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.55);
        color: #fff;
        padding: 8px 12px;
        font-size: 14px;
    }
</style>

<div class="container" style="max-width: 1100px;">
    <h2 class="text-center mt-4 mb-1">Galeri SMK BPPI Baleendah</h2>
    <p class="text-center text-muted mb-4">Kumpulan foto-foto kegiatan di SMK BPPI Baleendah</p>

    @if ($galleries->count())
        <div class="row">
            @foreach ($galleries as $gallery)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="gallery-page-item">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->name }}">
                        <div class="gallery-page-overlay">{{ $gallery->name }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $galleries->links() }}
        </div>
    @else
        <div class="alert alert-info text-center">Belum ada foto di galeri.</div>
    @endif
</div>
@endsection
