@extends('layouts.main')

@section('content')

{{-- HERO SECTION --}}
<div id="beranda" 
     class="relative w-full h-screen rounded-lg shadow-lg overflow-hidden mb-40 pb-20">

    <!-- Background image blur -->
    <img src="/img/smk.jpg" 
         alt="Banner LSP"
         class="absolute inset-0 w-full h-full object-cover filter blur-sm -scale-x-100" />

    <!-- Overlay gelap -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/50 to-black/30"></div>

    <!-- Konten -->
    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">

        <h1 class="text-4xl md:text-5xl font-extrabold text-white drop-shadow-lg mb-4">
            Selamat Datang di<br>LSP SMKN 1 Purwosari
        </h1>

        <p class="text-white text-lg md:text-xl drop-shadow mb-6">
            Lembaga Sertifikasi Profesi Berbasis Kompetensi Nasional
        </p>

        <div class="flex gap-4">
            <a href="#tentang"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold shadow-md transition">
               Tentang Kami
            </a>

            <a href="#skema"
               class="bg-white text-blue-700 hover:bg-gray-200 px-6 py-3 rounded-xl font-semibold shadow-md transition">
               Lihat Skema
            </a>
        </div>

    </div>

</div>


{{-- TENTANG KAMI --}}
<div class="mt-40" id="tentang">
    <h2 class="text-3xl font-bold text-blue-900 mb-8 text-center">
        Tentang Kami
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        {{-- Card 1 --}}
        <div class="bg-white shadow-md rounded-2xl p-6 text-center hover:shadow-xl transition">
            <img src="/img/visi.jpg" 
                 alt="Visi LSP" 
                 class="w-24 h-24 object-cover rounded-full mx-auto mb-4 shadow">
            <h3 class="text-xl font-bold text-blue-800 mb-2">Visi</h3>
            <p class="text-gray-700">
                Menjadi lembaga sertifikasi profesi yang unggul dan terpercaya dalam membangun SDM berkompeten.
            </p>
        </div>

        {{-- Card 2 --}}
        <div class="bg-white shadow-md rounded-2xl p-6 text-center hover:shadow-xl transition">
            <img src="/img/misi.jpg" 
                 alt="Misi LSP" 
                 class="w-24 h-24 object-cover rounded-full mx-auto mb-4 shadow">
            <h3 class="text-xl font-bold text-blue-800 mb-2">Misi</h3>
            <p class="text-gray-700">
                Menyelenggarakan sertifikasi profesi yang objektif, konsisten, dan sesuai standar industri.
            </p>
        </div>

        {{-- Card 3 --}}
        <div class="bg-white shadow-md rounded-2xl p-6 text-center hover:shadow-xl transition">
            <img src="/img/tujuan.jpg" 
                 alt="Tujuan LSP" 
                 class="w-24 h-24 object-cover rounded-full mx-auto mb-4 shadow">
            <h3 class="text-xl font-bold text-blue-800 mb-2">Tujuan</h3>
            <p class="text-gray-700">
                Mempersiapkan peserta didik agar mampu bersaing dan memenuhi kebutuhan dunia kerja profesional.
            </p>
        </div>

    </div>
</div>


{{-- PROFIL --}}
<div id="profil" class="mt-40 scroll-animate">

    <h2 class="text-3xl font-bold text-blue-900 mb-10 text-center scroll-animate">
        Profil LSP SMKN 1 Purwosari
    </h2>

    <!-- Grid utama -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

        <!-- Foto profil -->
        <div class="flex justify-center scroll-animate">
            <img src="/img/lsp.JPG"
                 alt="Foto LSP"
                 class="w-full max-w-2xl rounded-3xl shadow-2xl object-cover transform transition duration-700 hover:scale-105">
        </div>

        <!-- Deskripsi -->
        <div class="scroll-animate">
            <p class="text-black leading-relaxed text-lg font-bold">
        LSP SMKN 1 Purwosari adalah lembaga sertifikasi profesi yang bertugas 
        menyelenggarakan uji kompetensi bagi peserta didik untuk menjamin 
        mereka memiliki kemampuan sesuai kebutuhan dunia kerja modern.
         </p>

            <p class="mt-4 text-black leading-relaxed text-lg font-bold">
        LSP mengedepankan mutu, objektivitas, dan profesionalisme dengan 
        standar nasional berdasarkan SKKNI untuk menghasilkan lulusan 
        berkompetensi tinggi.
            </p>

            <!-- Box point-point -->
            <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">

                <div class="scroll-animate bg-white shadow-md hover:shadow-xl transition rounded-2xl p-6 text-center border-t-4 border-blue-600">
                    <h3 class="text-lg font-bold text-blue-800 mb-2">Legalitas</h3>
                    <p class="text-gray-700 text-sm">
                        Terlisensi resmi oleh BNSP sebagai LSP P1.
                    </p>
                </div>

                <div class="scroll-animate bg-white shadow-md hover:shadow-xl transition rounded-2xl p-6 text-center border-t-4 border-green-600">
                    <h3 class="text-lg font-bold text-blue-800 mb-2">Unit Kompetensi</h3>
                    <p class="text-gray-700 text-sm">
                        Menyelenggarakan uji kompetensi berbasis SKKNI.
                    </p>
                </div>

                <div class="scroll-animate bg-white shadow-md hover:shadow-xl transition rounded-2xl p-6 text-center border-t-4 border-yellow-500">
                    <h3 class="text-lg font-bold text-blue-800 mb-2">Tujuan</h3>
                    <p class="text-gray-700 text-sm">
                        Mencetak SDM profesional, unggul, dan siap kerja.
                    </p>
                </div>

            </div>
        </div>

    </div>
</div>


{{-- DATA ASESOR --}}
<div id="asesor" class="mt-40 scroll-animate">

    <h2 class="text-3xl font-bold text-blue-900 mb-10 text-center">
        Data Asesor LSP SMKN 1 Purwosari
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        @php
            $asesors = [
                ["nama" => "Veny Wulandari", "no" => "000.008723 2022", "dom" => "Kota Pasuruan, Jawa Timur"],
                ["nama" => "Winoto", "no" => "000.006658 2016", "dom" => "Pasuruan, Jawa Timur"],
                ["nama" => "Lutfi Ansori, S.Kom", "no" => "000.002766 2015", "dom" => "Kota Pasuruan, Jawa Timur"],
                ["nama" => "Fatmah Djawas, ST., M.Pd", "no" => "000.002768 2015", "dom" => "Kota Malang, Jawa Timur"],
                ["nama" => "Basuki Rachmad, S.Pd.", "no" => "000.001981 2015", "dom" => "Malang, Jawa Timur"],
                ["nama" => "Gabriel Wao, ST", "no" => "000.002783 2015", "dom" => "Malang, Jawa Timur"],
                ["nama" => "Muhamad Hariyanto, S. Pd., M.Pd", "no" => "000.002791.2015", "dom" => "Malang, Jawa Timur"],
                ["nama" => "Julianto, S.Pd", "no" => "000.004141 2015", "dom" => "Pasuruan, Jawa Timur"],
                ["nama" => "Raditya Wahyu Sasono", "no" => "000.003690 2019", "dom" => "Malang, Jawa Timur"],
            ];
        @endphp

        @foreach ($asesors as $a)
            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-6 text-center border-t-4 border-blue-600 scroll-animate">

                <!-- Foto profil bulat -->
                <div class="mx-auto w-24 h-24 rounded-full overflow-hidden bg-gray-100 shadow-md">
                    <img src="/img/foto profil.jpg"
                        alt="User Icon"
                        class="w-full h-full object-cover">
                </div>

                <h3 class="text-xl font-bold text-blue-800 mt-4">{{ $a['nama'] }}</h3>

                <p class="text-gray-700 mt-2 text-sm">
                    <span class="font-semibold">Nomor Registrasi:</span><br>
                    {{ $a['no'] }}
                </p>

                <p class="text-gray-700 mt-2 text-sm">
                    <span class="font-semibold">Domisili:</span><br>
                    {{ $a['dom'] }}
                </p>

            </div>
        @endforeach
    </div>
</div>



{{-- ----- SKEMA ----- --}}
<div id="skema" class="mt-40 scroll-animate">
    <h2 class="text-3xl font-bold text-blue-900 mb-8 text-center">Skema Sertifikasi</h2>

    @php
        $skema_list = [
            'SKEMA SERTIFIKASI KKNI LEVEL II PADA KOMPETENSI KEAHLIAN AGRIBISNIS TANAMAN PANGAN DAN HORTIKULTURA',
            'SKEMA SERTIFIKASI KKNI LEVEL II PADA KOMPETENSI KEAHLIAN AGRIBISNIS PENGOLAHAN HASIL PERTANIAN',
            'Skema Sertifikasi Kualifikasi II Bidang Jasa Pembuatan Barang-Barang dari Logam Subbidang Pengelasan',
            'Chassis & Suspension Junior Technician',
            'SKEMA SERTIFIKASI KKNI LEVEL II PADA KOMPETENSI KEAHLIAN TEKNIK KOMPUTER DAN JARINGAN',
            'Junior Technical Support Pusat Data (Data Center Technical Support Junior)',
            'Asisten Pemrogram Junior (Junior Assistant Programmer)',
            'Content Creator Junior',
        ];

        $color_circle = [
            'bg-red-200 text-red-700',
            'bg-green-200 text-green-700',
            'bg-blue-200 text-blue-700',
            'bg-yellow-200 text-yellow-700',
            'bg-purple-200 text-purple-700',
            'bg-pink-200 text-pink-700',
            'bg-green-200 text-green-700',
            'bg-gray-200 text-gray-700',
            'bg-cyan-200 text-cyan-700',
        ];
    @endphp

    {{-- SAFELIST HIDDEN --}}
    <div class="hidden">
        bg-red-200 text-red-700 bg-green-200 text-green-700 bg-blue-200 text-blue-700
        bg-yellow-200 text-yellow-700 bg-purple-200 text-purple-700 bg-pink-200 text-pink-700
        bg-green-200 text-green-700 bg-gray-200 text-gray-700 bg-cyan-200 text-cyan-700
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($skema_list as $index => $judul)
            @php
                $cls = $color_circle[$index % count($color_circle)];
            @endphp

            <div class="scroll-animate group bg-white rounded-xl shadow-md p-6 
                        transition duration-500 hover:scale-105 hover:bg-blue-700 
                        hover:text-white cursor-pointer">

                {{-- Nomor (TIDAK berubah jadi putih lagi) --}}
                <div class="w-14 h-14 mx-auto mb-4 flex items-center justify-center 
                            rounded-full font-bold text-2xl transition {{ $cls }} 
                            group-hover:scale-110">
                    {{ $index + 1 }}
                </div>

                {{-- Judul Skema --}}
                <h3 class="text-base font-semibold text-center text-gray-800 
                           group-hover:text-white transition leading-relaxed">
                    {{ $judul }}
                </h3>

            </div>
        @endforeach
    </div>
</div>


{{-- ----- ANIMASI SCROLL ----- --}}
<style>
    .scroll-animate {
        opacity: 0;
        transform: translateY(35px);
        transition: all 0.7s ease-out;
    }
    .scroll-animate.show {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<script>
    const anim = document.querySelectorAll('.scroll-animate');

    const observer = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) e.target.classList.add('show');
        });
    }, { threshold: 0.2 });

    anim.forEach(el => observer.observe(el));
</script>


{{-- PROSES SERTIFIKASI --}}
<div id="proses" class="mt-20 px-4">

    <h2 class="text-3xl font-bold text-blue-900 text-center mb-10">
        Proses Sertifikasi
    </h2>

    <div class="grid md:grid-cols-2 gap-10 items-center">

        {{-- GAMBAR ILUSTRASI --}}
        <div class="flex justify-center">
            <img src="https://cdn-icons-png.flaticon.com/512/9079/9079250.png" 
                 class="w-72 drop-shadow-lg animate-fade-in">
        </div>

        {{-- CAROUSEL PROSES --}}
        <div class="relative">

            <div id="prosesSlider" class="overflow-hidden rounded-2xl shadow-lg bg-white">
                <div class="flex transition-transform duration-700">

                    {{-- STEP 1 --}}
                    <div class="min-w-full p-6">
                        <h3 class="text-xl font-bold text-blue-800 flex items-center gap-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/9071/9071520.png" class="w-10">
                            Registrasi Akun
                        </h3>
                        <p class="mt-3 text-gray-700 leading-relaxed">
                            Peserta membuat akun dan mengisi data identitas untuk mengikuti sertifikasi.
                        </p>
                    </div>

                    {{-- STEP 2 --}}
                    <div class="min-w-full p-6">
                        <h3 class="text-xl font-bold text-blue-800 flex items-center gap-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/992/992651.png" class="w-10">
                            Mengisi APL-01
                        </h3>
                        <p class="mt-3 text-gray-700 leading-relaxed">
                            Peserta mengisi form APL-01 sebagai pendaftaran skema kompetensi.
                        </p>
                    </div>

                    {{-- STEP 3 --}}
                    <div class="min-w-full p-6">
                        <h3 class="text-xl font-bold text-blue-800 flex items-center gap-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="w-10">
                            Mengisi APL-02
                        </h3>
                        <p class="mt-3 text-gray-700 leading-relaxed">
                            Peserta mengunggah bukti pendukung kompetensi ke form APL-02.
                        </p>
                    </div>

                    {{-- STEP 4 --}}
                    <div class="min-w-full p-6">
                        <h3 class="text-xl font-bold text-blue-800 flex items-center gap-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/9079/9079268.png" class="w-10">
                            Uji Kompetensi
                        </h3>
                        <p class="mt-3 text-gray-700 leading-relaxed">
                            Asesor melakukan observasi, wawancara, dan demonstrasi kerja.
                        </p>
                    </div>

                    {{-- STEP 5 --}}
                    <div class="min-w-full p-6">
                        <h3 class="text-xl font-bold text-blue-800 flex items-center gap-3">
                            <img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" class="w-10">
                            Rekomendasi & Sertifikat
                        </h3>
                        <p class="mt-3 text-gray-700 leading-relaxed">
                            Peserta menerima hasil kompeten & sertifikat diterbitkan oleh LSP.
                        </p>
                    </div>

                </div>
            </div>

            {{-- BUTTON NEXT & PREV --}}
            <div class="flex justify-between mt-4 px-2">
                <button onclick="prosesPrev()" class="bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <button onclick="prosesNext()" class="bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>

        </div>

    </div>
</div>

<script>
    let prosesIndex = 0;
    const prosesSlider = document.getElementById('prosesSlider').children[0];
    const prosesTotal = prosesSlider.children.length;

    function updateProses() {
        prosesSlider.style.transform = translateX(-${prosesIndex * 100}%);
    }

    function prosesNext() {
        prosesIndex = (prosesIndex + 1) % prosesTotal;
        updateProses();
    }

    function prosesPrev() {
        prosesIndex = (prosesIndex - 1 + prosesTotal) % prosesTotal;
        updateProses();
    }

    // Auto Slide
    setInterval(prosesNext, 3500);
</script>



{{-- PENGUMUMAN --}}
<div id="pengumuman" class="mt-20">

    <h2 class="text-3xl font-bold text-blue-900 text-center mb-10">
        Pengumuman Terbaru
    </h2>

    @if ($pengumuman->count() > 0)

        <div class="grid md:grid-cols-2 gap-6 px-4">
            @foreach ($pengumuman as $p)
                <div class="bg-white shadow-lg border border-blue-100 rounded-2xl p-6 hover:shadow-xl transition duration-300">

                    <h3 class="text-xl font-bold text-blue-800">{{ $p->judul }}</h3>

                    <p class="text-gray-700 mt-3 leading-relaxed">
                        {{ Str::limit($p->isi, 150) }}
                    </p>

                    <p class="text-sm text-gray-500 mt-4">
                        <i class="fa-regular fa-calendar"></i>
                        {{ $p->created_at->format('d M Y') }}
                    </p>

                </div>
            @endforeach
        </div>

    @else

        <div class="flex flex-col items-center text-center space-y-4 my-14">

            <div class="w-28 h-28 opacity-80 animate-bounce">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076500.png" class="w-full h-full opacity-80">
            </div>

            <p class="text-xl font-semibold text-gray-700 animate-pulse">
                Tidak ada pengumuman untuk saat ini.
            </p>

        </div>

    @endif
</div>


@endsection