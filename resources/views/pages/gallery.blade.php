@extends('layouts.app')
@section('title', 'Galeri Nav Kost')
@section('content')
@php
    $photos = [
        ['area', 'Tampak luar', 'Bagian luar Nav Kost', 'luar.jpg'],
        ['area', 'Area parkir', 'Area parkir Nav Kost', 'parkiran.jpg'],
        ['bathroom', 'Kamar mandi', 'Kamar mandi Nav Kost', 'kamarmandi.jpg'],
        ['room', 'Kamar', 'Kamar Nav Kost', 'kamar.jpg'],
        ['room', 'Kamar', 'Kamar Nav Kost', 'kamar2.jpg'],
        ['room', 'Kamar', 'Kamar Nav Kost', 'kamar3.jpg'],
    ];
    $photos = array_filter($photos, fn ($photo) => is_file(public_path('images/'.$photo[3])));
@endphp
<section class="page-hero"><div class="container"><span class="eyebrow">GALERI NAV KOST</span><h1>Kenali ruangnya,<br><em>bayangkan harimu.</em></h1><p>Foto dokumentasi area dan kamar Nav Kost. Galeri hanya menampilkan foto yang tersedia.</p></div></section>
<section class="section gallery-section"><div class="container">
    <div class="gallery-toolbar"><div class="filter-tabs" role="group" aria-label="Filter foto galeri"><button class="filter-button active" type="button" data-filter="all" aria-pressed="true">Semua</button><button class="filter-button" type="button" data-filter="area" aria-pressed="false">Area kost</button><button class="filter-button" type="button" data-filter="room" aria-pressed="false">Kamar</button><button class="filter-button" type="button" data-filter="bathroom" aria-pressed="false">Kamar mandi</button></div><span class="gallery-count">{{ count($photos) }} FOTO</span></div>
    <div class="gallery-grid">
        @foreach ($photos as [$category,$title,$caption,$file])
        <button class="gallery-item" type="button" data-category="{{ $category }}" data-image="{{ asset('images/'.$file) }}" data-title="{{ $title }}" aria-label="Pratinjau {{ $caption }}"><span class="gallery-image"><img src="{{ asset('images/'.$file) }}" alt="{{ $caption }}" loading="lazy"><span class="gallery-expand" aria-hidden="true">↗</span></span><span class="gallery-caption"><span><strong>{{ $title }}</strong><small>{{ $caption }}</small></span><span>↗</span></span></button>
        @endforeach
    </div>
    @if (count($photos) === 0)
    <p class="gallery-disclaimer">Belum ada foto yang tersedia.</p>
    @endif
</div></section>
<dialog class="gallery-modal" aria-label="Pratinjau foto"><button class="modal-close" type="button" aria-label="Tutup pratinjau">×</button><img src="" alt=""><p></p></dialog>
@endsection
