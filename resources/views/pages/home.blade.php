@extends('layouts.app')
@section('title', 'Kost Nyaman & Terjangkau di Blitar')
@section('description', 'Kenali Nav Kost di Gedog, Sananwetan, Blitar. Pilih kamar mulai Rp 250.000 per bulan.')
@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><span class="eyebrow-dot"></span> TEMPAT TINGGAL DI BLITAR</span>
            <h1>Ruang nyaman untuk <em>memulai hari.</em></h1>
            <p class="hero-intro">Temukan suasana tinggal yang sederhana dan bersahabat di kawasan Gedog, Sananwetan. Pilih kamar sesuai kebutuhan dan anggaranmu.</p>
            <div class="hero-actions"><a class="button button-dark" href="{{ route('rooms') }}">Lihat pilihan kamar <span>↗</span></a><a class="text-link" href="{{ route('location') }}">Jelajahi lokasi <span>→</span></a></div>
            <div class="hero-facts"><div><strong>3 pilihan</strong><span>tipe kamar</span></div><i></i><div><strong>Mulai Rp 250 ribu</strong><span>per bulan</span></div><i></i><div><strong>Gedog</strong><span>Sananwetan, Blitar</span></div></div>
        </div>
        @if (is_file(public_path('images/luar.jpg')))
        <div class="hero-visual">
            <img src="{{ asset('images/luar.jpg') }}" alt="Tampak depan Nav Kost">
            <div class="image-note"><span class="note-icon">⌂</span><span><strong>Nav Kost, Blitar</strong><small>Lokasi nyaman untuk keseharianmu</small></span></div>
            <div class="hero-index">01 <span>/</span> 01</div>
        </div>
        @endif
    </div>
</section>
<section class="trust-strip"><div class="container trust-inner"><span>TINGGAL LEBIH PRAKTIS</span><p>Lokasi lingkungan yang akrab, pilihan harga yang jelas, dan komunikasi yang mudah.</p><a href="{{ route('contact') }}">Tanya langsung <span>↗</span></a></div></section>
<section class="section section-prices">
    <div class="container">
        <div class="section-heading"><div><span class="eyebrow">PILIHAN KAMAR</span><h2>Temukan yang pas<br>untuk <em>kebutuhanmu.</em></h2></div><a class="text-link" href="{{ route('rooms') }}">Bandingkan semua kamar <span>→</span></a></div>
        <div class="price-grid">
            @foreach ([['Ekonomis','250.000','Sederhana dan efisien untuk kebutuhan harian.','01'],['Standar','320.000','Kenyamanan ekstra untuk rutinitasmu.','02'],['Nyaman','335.000','Pilihan lebih leluasa untuk beristirahat.','03']] as [$name,$price,$description,$number])
                <article class="price-card"><div class="card-topline"><span>{{ $number }} / TIPE</span><span class="price-spark">✳</span></div><h3>{{ $name }}</h3><p>{{ $description }}</p><div class="card-price"><span>Rp</span>{{ $price }}<small> / bulan</small></div><a href="{{ $whatsapp('Halo, saya tertarik dengan kamar tipe '.$name.' di Nav Kost Blitar (Rp '.$price.' per bulan). Apakah masih tersedia?') }}" target="_blank" rel="noopener noreferrer" class="card-link">Tanya tipe ini <span>↗</span></a></article>
            @endforeach
        </div>
        <p class="small-note">Rincian perlengkapan dan ketersediaan kamar dapat berubah. Hubungi kami untuk konfirmasi terbaru.</p>
    </div>
</section>
<section class="section section-feature">
    <div class="container feature-grid">
        @if (is_file(public_path('images/parkiran.jpg')))
        <div class="feature-photo"><img src="{{ asset('images/parkiran.jpg') }}" alt="Area parkir Nav Kost"><span>Area parkir Nav Kost</span></div>
        @endif
        <div class="feature-copy"><span class="eyebrow">LEBIH DARI SEKADAR KAMAR</span><h2>Nyaman untuk ditinggali,<br><em>mudah untuk dijalani.</em></h2><p>Hal-hal penting untuk keseharian seperti parkir motor, area bersama, dan akses informasi yang mudah. Tanyakan detail fasilitas yang tersedia saat ini kepada kami.</p><div class="feature-list"><div><span>01</span><strong>Area bersama</strong><small>Ruang untuk kebutuhan sehari-hari</small></div><div><span>02</span><strong>Lokasi strategis</strong><small>Di kawasan Gedog, Sananwetan</small></div><div><span>03</span><strong>Kontak mudah</strong><small>Respons pertanyaan melalui WhatsApp</small></div></div><a href="{{ route('facilities') }}" class="button button-outline">Lihat fasilitas & aturan <span>→</span></a></div>
    </div>
</section>
<section class="closing-cta"><div class="container closing-inner"><div><span class="eyebrow">SEDANG CARI KAMAR?</span><h2>Yuk, mulai dengan<br><em>bertanya dulu.</em></h2></div><a class="button button-light" href="{{ $whatsapp('Halo, saya sedang mencari kamar kost di Blitar. Boleh minta info kamar yang tersedia di Nav Kost?') }}" target="_blank" rel="noopener noreferrer">Tanya kamar via WhatsApp <span>↗</span></a></div></section>
@endsection
