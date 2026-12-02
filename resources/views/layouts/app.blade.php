<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f6f1">
    <meta name="description" content="@yield('description', 'Nav Kost, hunian nyaman dan terjangkau di Gedog, Sananwetan, Kota Blitar.')">
    <title>@yield('title', 'Nav Kost Blitar') · Nav Kost</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @php
        $navigation = [
            ['label' => 'Beranda', 'route' => 'home'],
            ['label' => 'Kamar', 'route' => 'rooms'],
            ['label' => 'Fasilitas', 'route' => 'facilities'],
            ['label' => 'Galeri', 'route' => 'gallery'],
            ['label' => 'Lokasi', 'route' => 'location'],
            ['label' => 'Kontak', 'route' => 'contact'],
        ];
    @endphp
    <div class="topline"><span>Hunian nyaman, harga bersahabat</span><span class="topline-location">Gedog · Sananwetan · Blitar</span></div>
    <header class="site-header">
        <div class="header-inner container">
            <a class="brand" href="{{ route('home') }}" aria-label="Nav Kost — Beranda">
                <img src="{{ asset('nav-kost-logo.svg') }}" alt="Nav Kost">
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Buka menu">
                <span></span><span></span><span></span>
            </button>
            <nav class="navigation" id="primary-navigation" aria-label="Navigasi utama">
                @foreach ($navigation as $item)
                    <a href="{{ route($item['route']) }}" @if (request()->routeIs($item['route'])) aria-current="page" class="active" @endif>{{ $item['label'] }}</a>
                @endforeach
                <a class="nav-cta" href="{{ $whatsapp('Halo, saya ingin bertanya tentang Nav Kost Blitar. Boleh minta informasi lebih lanjut?') }}" target="_blank" rel="noopener noreferrer">Hubungi kami <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>
    <main>
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-about">
                <a href="{{ route('home') }}"><img src="{{ asset('nav-kost-logo.svg') }}" alt="Nav Kost" class="footer-logo"></a>
                <p>Tempat pulang yang nyaman di Gedog, Sananwetan, Kota Blitar.</p>
            </div>
            <div><h3>Jelajahi</h3><a href="{{ route('rooms') }}">Pilihan kamar</a><a href="{{ route('facilities') }}">Fasilitas & aturan</a><a href="{{ route('location') }}">Lokasi</a></div>
            <div><h3>Hubungi</h3><a href="tel:+6285743216849">0857-4321-6849</a><a href="{{ route('contact') }}">Pertanyaan & FAQ</a><span>Gedog, Sananwetan, Blitar</span></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} Nav Kost Blitar</span><span>Informasi harga dan ketersediaan dapat dikonfirmasi melalui WhatsApp.</span></div>
    </footer>
    <a class="whatsapp-float" href="{{ $whatsapp('Halo, saya ingin bertanya tentang Nav Kost Blitar. Apakah ada kamar yang tersedia?') }}" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp Nav Kost">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.8 11.8 0 0 0 12.1 0C5.55 0 .22 5.33.22 11.88c0 2.09.55 4.13 1.59 5.93L.12 24l6.34-1.66a11.9 11.9 0 0 0 5.64 1.44h.01c6.55 0 11.88-5.33 11.89-11.88a11.8 11.8 0 0 0-3.48-8.42ZM12.1 21.76a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.67-.24-.38a9.86 9.86 0 0 1-1.52-5.23c0-5.48 4.46-9.94 9.93-9.94a9.88 9.88 0 0 1 7.03 2.91 9.88 9.88 0 0 1 2.91 7.04c0 5.48-4.46 9.94-9.95 9.94Zm5.45-7.45c-.3-.15-1.77-.87-2.04-.97-.28-.1-.48-.15-.68.15-.2.3-.78.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.47-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.18-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.03-.53-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.49s1.07 2.89 1.22 3.09c.15.2 2.11 3.22 5.12 4.52.72.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.18-1.42-.08-.13-.28-.2-.58-.35Z"/></svg>
    </a>
    <script>
        window.navKostWhatsApp = (message) => `https://wa.me/6285743216849?text=${encodeURIComponent(message)}`;
    </script>
</body>
</html>
