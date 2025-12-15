@extends('layouts.main')

@section('content')

<div class="mt-20 mb-28 px-4">

    <h2 class="text-3xl font-bold text-blue-900 text-center mb-10">
        Jadwal Sertifikasi
    </h2>

    <div class="flex flex-col items-center justify-center text-center space-y-5">

        <!-- ICON ANIMASI -->
        <div class="w-32 h-32 animate-bounce opacity-80">
            <img src="https://cdn-icons-png.flaticon.com/512/7421/7421045.png" 
                 class="w-full h-full">
        </div>

        <!-- TEKS KOSONG -->
        <p class="text-xl font-semibold text-gray-700 animate-pulse">
            yah belum ada jadwal saat ini...
            nanti di infoin ya:>
        </p>

        <!-- TOMBOL KEMBALI -->
        <a href="{{ url('/') }}"
           class="mt-6 inline-block bg-blue-700 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-800 transition">
            ← Kembali ke Beranda
        </a>

    </div>

</div>

@endsection