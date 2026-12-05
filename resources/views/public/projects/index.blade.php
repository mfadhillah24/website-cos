@extends('layouts.public')

@section('title', 'Proyek & Karya Inovasi')
@section('description', 'Kumpulan aplikasi, sistem, dan proyek inovatif yang dikembangkan oleh anggota UKM-IT Cyber Open Source.')

@section('content')

{{-- PAGE HEADER --}}
<section class="bg-white border-b border-gray-200 py-12 md:py-20 relative overflow-hidden">
    {{-- Abstract Geometric Background Shapes --}}
    <x-cos-shapes variant="project" />

    <div class="section-container relative z-10">
        <div class="max-w-3xl">
            <div class="flex items-center gap-2.5 mb-3">
                <span class="inline-block w-6 h-[2.5px] bg-[#2563EB] rounded-full" aria-hidden="true"></span>
                <span class="text-xs font-bold tracking-wider uppercase text-[#2563EB] font-sans">
                    Showcase Digital
                </span>
            </div>
            <h1 class="cos-heading text-4xl md:text-5xl font-bold tracking-tight mb-4 text-[#102A56]"
                style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                Proyek & Inovasi<br>
                <span class="text-[#2563EB]">Anggota COS</span>
            </h1>
            <p class="text-base md:text-lg text-gray-600 leading-relaxed font-sans">
                Eksplorasi karya nyata mahasiswa UKM-IT Cyber Open Source mulai dari sistem manajemen, aplikasi kasir, tools, hingga game edukasi.
            </p>
        </div>
    </div>
</section>

{{-- PROJECTS GRID SECTION --}}
<section class="section-spacing bg-[#F8FAFC] relative overflow-hidden">
    {{-- Abstract Geometric Background Shapes --}}
    <x-cos-shapes variant="project" />

    <div class="section-container relative z-10">
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 items-stretch mb-12">
                @foreach($projects as $project)
                    <div class="h-full">
                        <x-project-flip-card :project="$project" />
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="flex justify-center mt-10">
                {{ $projects->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-200 shadow-sm">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-1">Belum Ada Proyek</h3>
                <p class="text-sm text-gray-500 max-w-sm mx-auto">
                    Proyek inovasi saat ini sedang dalam proses pengembangan oleh tim pengembang COS.
                </p>
            </div>
        @endif
    </div>
</section>

@endsection
