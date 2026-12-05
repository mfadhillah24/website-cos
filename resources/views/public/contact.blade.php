@extends('layouts.public')

@section('title', 'Kontak')
@section('description', 'Hubungi UKM-IT Cyber Open Source untuk informasi lebih lanjut atau kerjasama.')

@section('content')

{{-- PAGE HEADER --}}
<x-cos-page-header
    eyebrow="Hubungi Kami"
    titleNavy="Pusat Informasi"
    titleBlue="& Bantuan"
    description="Punya pertanyaan tentang UKM-IT COS? Ingin berkolaborasi? Jangan ragu untuk mengirimkan pesan kepada kami melalui form di bawah ini."
    shapeVariant="contact"
/>

<section class="section-spacing relative overflow-hidden">
    {{-- Abstract Geometric Background Shapes --}}
    <x-cos-shapes variant="contact" />

    <div class="section-container relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            {{-- FORM SECTION --}}
            <div class="lg:col-span-8">
                <div class="ui-card p-6 md:p-10">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan Baru</h2>
                    
                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 flex items-start gap-3">
                            <x-lucide-check-circle class="w-5 h-5 mt-0.5" />
                            <div>
                                <h4 class="font-semibold">Pesan Berhasil Terkirim!</h4>
                                <p class="text-sm mt-1">Terima kasih telah menghubungi kami. Tim kami akan segera menindaklanjuti pesan Anda.</p>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('public.kontak.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="cos-form-grid">
                            <div>
                                <label for="name" class="form-label cos-form-label">Nama Lengkap <span class="cos-required">*</span></label>
                                <input type="text" name="name" id="name" class="cos-form-input ui-input" placeholder="Masukkan nama Anda" value="{{ old('name') }}" required>
                                @error('name') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="form-label cos-form-label">Email / No. WA <span class="cos-required">*</span></label>
                                <input type="text" name="email" id="email" class="cos-form-input ui-input" placeholder="contoh@email.com atau 0812..." value="{{ old('email') }}" required>
                                @error('email') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="cos-col-span-full">
                                <label for="subject" class="form-label cos-form-label">Subjek Pesan <span class="cos-required">*</span></label>
                                <input type="text" name="subject" id="subject" class="cos-form-input ui-input" placeholder="Topik atau alasan menghubungi kami" value="{{ old('subject') }}" required>
                                @error('subject') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="cos-col-span-full">
                                <label for="message" class="form-label cos-form-label">Isi Pesan <span class="cos-required">*</span></label>
                                <textarea name="message" id="message" rows="5" class="cos-form-input ui-input" placeholder="Tuliskan pesan atau pertanyaan Anda di sini..." required>{{ old('message') }}</textarea>
                                @error('message') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="cos-btn cos-btn-primary w-full md:w-auto px-8">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                Kirim Pesan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- SIDEBAR: Info Kontak --}}
            <div class="lg:col-span-4">
                <div class="ui-card flex flex-col overflow-hidden">
                    <div class="p-6 md:p-8 pb-4 border-b border-gray-100 bg-gray-50/30">
                        <h3 class="font-bold text-gray-900 text-lg">Informasi Kontak</h3>
                    </div>
                    
                    @php
                        $email = \App\Models\Setting::get('social_email');
                        $instagram = \App\Models\Setting::get('social_instagram');
                        $whatsapp = \App\Models\Setting::get('contact_whatsapp') ?? \App\Models\Setting::get('social_whatsapp');
                    @endphp

                    <ul class="flex flex-col">
                        
                        {{-- 1. SEKRETARIAT --}}
                        <li class="flex items-start gap-4 px-6 md:px-8 py-4 border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors group">
                            <div class="w-9 h-9 bg-white border border-gray-200 group-hover:border-primary-navy/30 group-hover:bg-primary-navy/5 rounded-lg flex items-center justify-center text-gray-500 group-hover:text-primary-navy shrink-0 transition-colors shadow-sm">
                                <x-lucide-map-pin class="w-4 h-4" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] tracking-widest text-gray-700 mb-1">Sekretariat</p>
                                <p class="text-sm font-bold text-gray-900 leading-snug">Universitas Teknologi Akba Makassar</p>
                                <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Jl. Perintis Kemerdekaan, Tamalanrea, Kec. Tamalanrea, Kota Makassar, Sulawesi Selatan 90245</p>
                            </div>
                        </li>

                        {{-- 2. WHATSAPP --}}
                        <li class="flex items-start gap-4 px-6 md:px-8 py-4 border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors group">
                            <div class="w-9 h-9 bg-white border border-gray-200 group-hover:border-primary-navy/30 group-hover:bg-primary-navy/5 rounded-lg flex items-center justify-center text-gray-500 group-hover:text-primary-navy shrink-0 transition-colors shadow-sm">
                                <x-lucide-phone class="w-4 h-4" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] tracking-widest text-gray-700 mb-1">WhatsApp</p>
                                @if($whatsapp)
                                    @php 
                                        $waLink = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp);
                                        if(strpos($waLink, 'https://wa.me/0') === 0) {
                                            $waLink = 'https://wa.me/62' . substr(preg_replace('/[^0-9]/', '', $whatsapp), 1);
                                        }
                                    @endphp
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-gray-900 hover:text-primary-navy transition-colors truncate block focus:outline-none focus:underline">
                                        {{ $whatsapp }}
                                    </a>
                                @else
                                    <a href="https://wa.me/6281346712939" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-gray-900 hover:text-primary-navy transition-colors truncate block focus:outline-none focus:underline">
                                        6281346712939
                                    </a>
                                @endif
                            </div>
                        </li>

                        {{-- 3. INSTAGRAM --}}
                        <li class="flex items-start gap-4 px-6 md:px-8 py-4 border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors group">
                            <div class="w-9 h-9 bg-white border border-gray-200 group-hover:border-primary-navy/30 group-hover:bg-primary-navy/5 rounded-lg flex items-center justify-center text-gray-500 group-hover:text-primary-navy shrink-0 transition-colors shadow-sm">
                                <x-lucide-instagram class="w-4 h-4" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] tracking-widest text-gray-700  mb-1">Instagram</p>
                                @if($instagram)
                                    <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-gray-900 hover:text-primary-navy transition-colors truncate block focus:outline-none focus:underline">
                                        {{ '@' . trim(parse_url($instagram, PHP_URL_PATH), '/') }}
                                    </a>
                                @else
                                    <a href="https://instagram.com/cyberopensource" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-gray-900 hover:text-primary-navy transition-colors truncate block focus:outline-none focus:underline">
                                        @cyberopensource
                                    </a>
                                @endif
                            </div>
                        </li>

                        {{-- 4. EMAIL --}}
                        <li class="flex items-start gap-4 px-6 md:px-8 py-4 border-b border-gray-100 last:border-0 hover:bg-gray-50/50 transition-colors group">
                            <div class="w-9 h-9 bg-white border border-gray-200 group-hover:border-primary-navy/30 group-hover:bg-primary-navy/5 rounded-lg flex items-center justify-center text-gray-500 group-hover:text-primary-navy shrink-0 transition-colors shadow-sm">
                                <x-lucide-mail class="w-4 h-4" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] tracking-widest text-gray-700 mb-1">Email</p>
                                @if($email)
                                    <a href="mailto:{{ $email }}" class="text-sm font-bold text-gray-900 hover:text-primary-navy transition-colors truncate block focus:outline-none focus:underline">
                                        {{ $email }}
                                    </a>
                                @else
                                    <a href="mailto:ukmcosunitama@gmail.com" class="text-sm font-bold text-gray-900 hover:text-primary-navy transition-colors truncate block focus:outline-none focus:underline">
                                        ukmcosunitama@gmail.com
                                    </a>
                                @endif
                            </div>
                        </li>

                    </ul>
                </div>
            </div>
            
        </div>
    </div>
</section>
@endsection
