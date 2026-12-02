@extends('layouts.app')
@section('title', 'Fasilitas & Tata Tertib')
@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">NYAMAN BERSAMA</span><h1>Fasilitas untuk keseharian,<br><em>aturan untuk kenyamanan.</em></h1><p>Kenali fasilitas bersama dan kebiasaan baik yang mendukung suasana tinggal rapi, nyaman, dan saling menghargai.</p></div></section>
<section class="section facilities-section"><div class="container">
    <div class="section-heading compact"><div><span class="eyebrow">FASILITAS BERSAMA</span><h2>Yang menunjang <em>aktivitasmu.</em></h2></div><p>Fasilitas dan ketentuan aktual bisa berbeda. Silakan konfirmasi sebelum survei atau booking.</p></div>
    <div class="amenity-grid">
        @foreach ([['01','Parkir motor','Area parkir motor untuk penghuni. .','⌁'],['02','Kamar mandi','Kamar mandi untuk menunjang kebutuhan sehari-hari. Konfirmasi tipe dan fasilitasnya saat survei.','◌'],['03','Dapur & jemuran','Area bersama untuk kebutuhan dapur dan menjemur pakaian. Gunakan secara bergantian dan jaga kebersihan.','⌂'],['04','Wi-Fi & listrik','Ketersediaan Wi-Fi, listrik, serta apakah sudah termasuk biaya kamar perlu dikonfirmasi langsung.','⌁']] as [$number,$title,$text,$icon])
        <article class="amenity-card"><span class="amenity-number">{{ $number }}</span><span class="amenity-icon">{{ $icon }}</span><h3>{{ $title }}</h3><p>{{ $text }}</p></article>
        @endforeach
    </div>
</div></section>
<section class="rules-section"><div class="container rules-grid"><div><span class="eyebrow">TATA TERTIB PENGHUNI</span><h2>Ruang bersama terasa nyaman saat <em>kita saling menjaga.</em></h2><p>Pedoman berikut adalah panduan umum. Ketentuan resmi dapat ditanyakan langsung kepada pengelola.</p><a href="{{ route('contact') }}" class="text-link">Tanyakan aturan lengkap <span>→</span></a></div><div class="rules-list">
    @foreach ([['01','Jam bertamu','Hormati waktu istirahat penghuni lain dan ikuti ketentuan jam bertamu yang berlaku.'],['02','Jaga kebersihan','Rapikan barang pribadi dan bersihkan area bersama setelah digunakan.'],['03','Tertib & saling menghargai','Jaga ketenangan, keamanan, serta kenyamanan bersama di lingkungan kost.'],['04','Gunakan fasilitas dengan baik','Gunakan fasilitas bersama secara bertanggung jawab dan laporkan jika ada kendala.']] as [$number,$title,$text])
    <article><span>{{ $number }}</span><div><h3>{{ $title }}</h3><p>{{ $text }}</p></div><b>+</b></article>
    @endforeach
</div></div></section>
<section class="simple-cta container"><p>Ingin tahu kondisi fasilitas secara langsung?</p><a class="button button-dark" href="{{ $whatsapp('Halo, saya ingin bertanya tentang fasilitas dan tata tertib di Nav Kost Blitar. Bisa minta detailnya?') }}" target="_blank" rel="noopener noreferrer">Tanya fasilitas <span>↗</span></a></section>
@endsection
