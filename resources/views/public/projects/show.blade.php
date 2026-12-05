@extends('layouts.public')

@section('title', $project->title . ' — Proyek Showcase')
@section('description', $project->summary)

@section('content')

@php
    $accent = $project->accent_config;
    $status = $project->status_config;
    $stacks = is_array($project->stack) ? $project->stack : [];
    $features = is_array($project->features) ? $project->features : [];
@endphp

{{-- BREADCRUMB & HEADER --}}
<section class="bg-white border-b border-gray-200 py-8 md:py-12 relative overflow-hidden">
    {{-- Abstract Geometric Background Shapes --}}
    <x-cos-shapes variant="project" />

    <div class="section-container relative z-10">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs md:text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-secondary-blue transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('public.proyek') }}" class="hover:text-secondary-blue transition-colors">Proyek</a>
            <span>/</span>
            <span class="text-gray-900 font-medium truncate max-w-[200px] md:max-w-none">{{ $project->title }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $status['badge'] ?? 'bg-gray-100 text-gray-700 border-gray-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] ?? 'bg-gray-400' }}"></span>
                        {{ $project->status }}
                    </span>
                    <span class="text-xs px-2.5 py-1 rounded-md font-mono font-bold"
                          style="background: {{ $accent['bg'] }}; color: {{ $accent['text'] }};">
                        {{ strtoupper($project->accent) }}
                    </span>
                </div>
                <h1 class="cos-heading text-3xl md:text-4xl lg:text-5xl font-bold text-[#102A56] tracking-tight mb-3"
                    style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                    {{ $project->title }}
                </h1>
                <p class="text-base md:text-lg text-gray-600 max-w-3xl leading-relaxed font-sans">
                    {{ $project->summary }}
                </p>
            </div>

            {{-- Action CTAs --}}
            <div class="flex items-center gap-3 shrink-0">
                @if($project->demo_url)
                    <a href="{{ $project->demo_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm text-white bg-secondary-blue hover:bg-blue-600 shadow-sm transition-all">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Live Demo
                    </a>
                @endif

                @if($project->repo_url)
                    <a href="{{ $project->repo_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-sm text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 shadow-sm transition-all">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                        GitHub
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- MAIN DETAILS SECTION --}}
<section class="section-spacing bg-[#F8FAFC] relative overflow-hidden">
    {{-- Abstract Geometric Background Shapes --}}
    <x-cos-shapes variant="project" />

    <div class="section-container relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

            {{-- Main Column: Cover/Preview + Description --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Cover Image --}}
                <div class="rounded-2xl overflow-hidden bg-white border border-gray-200 shadow-sm">
                    @if($project->cover_url)
                        <img src="{{ $project->cover_url }}" alt="{{ $project->title }}" class="w-full h-auto max-h-[460px] object-cover">
                    @else
                        <div class="w-full h-72 flex flex-col items-center justify-center p-6"
                             style="background: {{ $accent['bg'] }}; color: {{ $accent['primary'] }};">
                            <div class="w-20 h-20 rounded-2xl flex items-center justify-center mb-3 bg-white/80 shadow-sm">
                                @if($project->icon === 'cash-register')
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                                @elseif($project->icon === 'wallet')
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>
                                @elseif($project->icon === 'gamepad')
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><line x1="15" y1="13" x2="15.01" y2="13"/><line x1="18" y1="11" x2="18.01" y2="11"/><rect x="2" y="6" width="20" height="12" rx="2"/></svg>
                                @else
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                                @endif
                            </div>
                            <span class="font-bold text-sm tracking-wide text-gray-700 uppercase">Preview Wireframe</span>
                        </div>
                    @endif
                </div>

                {{-- Deskripsi Proyek --}}
                <div class="bg-white rounded-2xl p-6 md:p-8 border border-gray-200 shadow-sm">
                    <h2 class="text-xl md:text-2xl font-extrabold text-primary-navy mb-4">
                        Tentang Proyek
                    </h2>
                    <div class="prose max-w-none text-gray-700 leading-relaxed text-sm md:text-base space-y-4">
                        {!! nl2br(e($project->description ?? $project->summary)) !!}
                    </div>
                </div>

                {{-- Gallery Screenshot jika ada --}}
                @if($project->images && $project->images->count() > 0)
                    <div class="bg-white rounded-2xl p-6 md:p-8 border border-gray-200 shadow-sm">
                        <h2 class="text-xl md:text-2xl font-extrabold text-primary-navy mb-4">
                            Tangkapan Layar & Dokumentasi
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($project->images as $img)
                                <div class="rounded-xl overflow-hidden border border-gray-200 group">
                                    <img src="{{ $img->image_url }}" alt="{{ $img->caption ?? $project->title }}"
                                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                    @if($img->caption)
                                        <p class="text-xs text-gray-500 p-2 bg-gray-50 border-t border-gray-100">
                                            {{ $img->caption }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar Column: Meta, Tech Stack, Features --}}
            <div class="space-y-6">
                {{-- Tech Stack Card --}}
                <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-800 mb-4">
                        Teknologi Digunakan
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @forelse($stacks as $item)
                            <span class="px-3 py-1.5 rounded-lg text-xs font-mono font-medium bg-gray-100 text-gray-800 border border-gray-200">
                                {{ $item }}
                            </span>
                        @empty
                            <span class="text-xs text-gray-400">Tidak ada data tech stack</span>
                        @endforelse
                    </div>
                </div>

                {{-- Fitur Utama Card --}}
                <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                    <h3 class="text-sm font-bold uppercase tracking-wider text-gray-800 mb-4">
                        Fitur Utama
                    </h3>
                    <ul class="space-y-3">
                        @forelse($features as $feat)
                            <li class="flex items-start gap-2.5 text-xs md:text-sm text-gray-700">
                                <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 mt-0.5"
                                      style="background: {{ $accent['bg'] }}; color: {{ $accent['primary'] }};">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span class="font-medium">{{ $feat }}</span>
                            </li>
                        @empty
                            <li class="text-xs text-gray-400">Belum ada daftar fitur spesifik</li>
                        @endforelse
                    </ul>
                </div>
            </div>

        </div>

        {{-- RELATED PROJECTS --}}
        @if(isset($relatedProjects) && $relatedProjects->count() > 0)
            <div class="mt-16 pt-12 border-t border-gray-200">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-extrabold text-primary-navy tracking-tight">
                        Proyek Lainnya
                    </h2>
                    <a href="{{ route('public.proyek') }}" class="text-sm font-semibold text-secondary-blue hover:text-blue-700">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 items-stretch">
                    @foreach($relatedProjects as $rel)
                        <div class="h-full">
                            <x-project-flip-card :project="$rel" />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

@endsection
