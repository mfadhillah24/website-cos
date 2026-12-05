@extends('layouts.public')
@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center py-20 relative overflow-hidden">
    {{-- Abstract Geometric Background Shapes --}}
    <x-cos-shapes variant="auth" />

    <div class="section-container text-center relative z-10">
        <div class="max-w-xl mx-auto ui-card p-12 relative overflow-hidden bg-white shadow-md">
            
            <div class="relative z-10">
                <h1 class="text-7xl font-extrabold text-[#102A56] mb-4 opacity-20">404</h1>
                <h2 class="cos-heading text-2xl md:text-3xl font-bold text-[#102A56] mb-4"
                    style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                    Halaman <span class="text-[#2563EB]">Tidak Ditemukan</span>
                </h2>
                <p class="text-gray-500 mb-8 leading-relaxed">
                    Maaf, halaman yang Anda cari mungkin telah dipindahkan, dihapus, atau memang tidak pernah ada.
                </p>
                <a href="{{ route('home') }}" class="btn-primary">
                    <x-lucide-arrow-left class="w-5 h-5" />
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
