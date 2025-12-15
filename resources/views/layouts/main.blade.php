<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>LSP SMKN 1 Purwosari</title>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
        }

        /* SCROLL */
        [id] {
            scroll-margin-top: 90px; 
        }

        /* ANIMASI FADE IN */
        .fade-in {
            opacity: 0;
            transform: translateY(15px);
            animation: fadeIn 1s ease-out forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* GLOW DENYUT UNTUK MAP */
        @keyframes pulseGlow {
            0% { box-shadow: 0 0 18px rgba(80,150,255,0.35); }
            50% { box-shadow: 0 0 34px rgba(80,150,255,0.65); }
            100% { box-shadow: 0 0 18px rgba(80,150,255,0.35); }
        }

        .glow-pulse {
            animation: pulseGlow 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-white">

    {{-- NAVBAR --}}
<nav class="bg-blue-900 text-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto flex justify-between items-center py-4">

        {{-- Logo Title --}}
        <h1 class="font-extrabold text-2xl tracking-wide">
            LSP SMKN 1 PURWOSARI
        </h1>

        {{-- Menu --}}
        <ul class="flex gap-6 text-lg items-center">

            <li><a href="#beranda" class="hover:text-blue-200">Beranda</a></li>
            <li><a href="#profil" class="hover:text-blue-200">Profil</a></li>
            <li><a href="#asesor" class="hover:text-blue-200">Struktur</a></li>
            <li><a href="#skema" class="hover:text-blue-200">Skema</a></li>
            <li><a href="/jadwal" class="hover:text-blue-200">Jadwal</a></li>
            <li><a href="#pengumuman" class="hover:text-blue-200">Pengumuman</a></li>

            {{-- Jika BELUM LOGIN --}}
            @if(!session('logged_in'))
                <li>
                    <a href="{{ route('login') }}"
                    class="bg-white text-blue-800 px-4 py-2 rounded-md font-semibold hover:bg-blue-100 transition">
                        Login
                    </a>
                </li>
            @endif

            {{-- Jika SUDAH LOGIN --}}
            @if(session('logged_in'))
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            class="bg-red-600 px-4 py-2 rounded-md font-semibold hover:bg-red-700 transition">
                            Logout
                        </button>
                    </form>
                </li>
            @endif

        </ul>
    </div>
</nav>


    {{-- CONTENT --}}
    <div class="container mx-auto py-10">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <footer class="bg-blue-900 text-white mt-20 pt-10 pb-6 fade-in">

        <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 px-6">

            {{-- Kolom 1 --}}
            <div class="fade-in" style="animation-delay: 0.2s;">
                <h2 class="font-bold text-xl mb-3 flex items-center gap-2">
                    LSP SMKN 1 Purwosari
                </h2>
                <p class="text-gray-200 text-sm">
                    Lembaga Sertifikasi Profesi yang berkomitmen membangun SDM berdaya saing tinggi dan berkompeten.
                </p>
            </div>

            {{-- Kolom 2 --}}
            <div class="fade-in" style="animation-delay: 0.4s;">
                <h2 class="font-bold text-xl mb-3">Navigasi</h2>
                <ul class="text-gray-200 space-y-2">
                    <li><a href="#beranda" class="hover:text-white">Beranda</a></li>
                    <li><a href="#profil" class="hover:text-white">Profil</a></li>
                    <li><a href="#asesor" class="hover:text-white">Struktur</a></li>
                    <li><a href="#skema" class="hover:text-white">Skema Sertifikasi</a></li>
                    <li><a href="/jadwal" class="hover:text-white">Jadwal</a></li>
                    <li><a href="#pengumuman" class="hover:text-white">Pengumuman</a></li>
                </ul>
            </div>

            {{-- Kolom 3 + MAP BESAR + GLOW --}}
            <div class="fade-in md:col-span-1" style="animation-delay: 0.6s;">
                <h2 class="font-bold text-xl mb-3 flex items-center gap-2">
                    📍 Lokasi Kami
                </h2>

                <a 
                    href="https://www.google.com/maps?q=Jl.+Raya+Purwosari,+Polerejo,+Purwosari,+Pasuruan,+Jawa+Timur+67162" 
                    target="_blank" 
                    class="text-blue-300 hover:text-white underline flex items-center gap-2 text-sm"
                >
                    🗺 Klik untuk membuka di Google Maps
                </a>

                {{-- MAPS EMBED + CORNER BESAR + GLOW --}}
                <div class="mt-4 rounded-2xl overflow-hidden shadow-2xl glow-box fade-in" style="animation-delay: 0.8s;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.046180220273!2d112.743998!3d-7.903372!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7df3d06ebd99d%3A0xd5dfd5175cf5e237!2sSMK%20Negeri%201%20Purwosari!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                        width="100%" 
                        height="260" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy"
                    ></iframe>
                </div>
            </div>

        </div>

        <hr class="border-blue-700 my-6 fade-in" style="animation-delay: 1s;">

        <div class="text-center text-gray-300 text-sm fade-in" style="animation-delay: 1.2s;">
            © {{ date('Y') }} LSP SMKN 1 Purwosari — All Rights Reserved.
        </div>
    </footer>

</body>
</html>