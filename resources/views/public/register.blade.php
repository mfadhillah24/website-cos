    @extends('layouts.public')

@section('title', 'Pendaftaran Anggota')
@section('description', 'Formulir pendaftaran anggota baru UKM-IT Cyber Open Source.')

@section('content')
{{-- PAGE HEADER --}}
<x-cos-page-header
    align="center"
    eyebrow="Bergabung Bersama Kami"
    titleNavy="Pendaftaran Anggota"
    titleBlue="UKM-IT COS"
    description="Isi formulir di bawah ini dengan data yang valid untuk mendaftar sebagai calon anggota UKM-IT COS."
    shapeVariant="auth"
/>

<section class="section-spacing relative overflow-hidden">
    {{-- Abstract Geometric Background Shapes --}}
    <x-cos-shapes variant="auth" />

    <div class="section-container relative z-10">
        <div class="max-w-4xl mx-auto">
            <div class="ui-card p-6 md:p-10 shadow-md border-t-4 border-t-secondary-blue">
                <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    {{-- Informasi Dasar --}}
                    <div>
                        <x-form.section title="Informasi Dasar Calon Anggota" description="Lengkapi biodata diri Anda sesuai kartu identitas yang berlaku.">
                            <x-slot:icon>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </x-slot:icon>
                        </x-form.section>

                        <div class="cos-form-grid">
                            <div>
                                <label for="name" class="form-label cos-form-label">Nama Lengkap <span class="cos-required">*</span></label>
                                <input type="text" name="name" id="name" class="cos-form-input ui-input" placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}" required>
                                @error('name') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="nim" class="form-label cos-form-label">NIM (Nomor Induk Mahasiswa) <span class="cos-required">*</span></label>
                                <input type="text" name="nim" id="nim" class="cos-form-input ui-input" placeholder="Misal: 202100123" value="{{ old('nim') }}" required>
                                @error('nim') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="form-label cos-form-label">Alamat Email <span class="cos-required">*</span></label>
                                <input type="email" name="email" id="email" class="cos-form-input ui-input" placeholder="contoh@email.com" value="{{ old('email') }}" required>
                                @error('email') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="phone" class="form-label cos-form-label">Nomor WhatsApp <span class="cos-required">*</span></label>
                                <input type="text" name="phone" id="phone" class="cos-form-input ui-input" placeholder="Misal: 08123456789" value="{{ old('phone') }}" required>
                                @error('phone') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="birth_place" class="form-label cos-form-label">Tempat Lahir <span class="cos-required">*</span></label>
                                <input type="text" name="birth_place" id="birth_place" class="cos-form-input ui-input" placeholder="Tempat Lahir" value="{{ old('birth_place') }}" required>
                                @error('birth_place') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="birth_date" class="form-label cos-form-label">Tanggal Lahir <span class="cos-required">*</span></label>
                                <input type="date" name="birth_date" id="birth_date" class="cos-form-input ui-input" value="{{ old('birth_date') }}" required>
                                @error('birth_date') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="cos-col-span-full">
                                <label for="address" class="form-label cos-form-label">Alamat Lengkap <span class="cos-required">*</span></label>
                                <textarea name="address" id="address" rows="3" class="cos-form-input ui-input" placeholder="Alamat domisili saat ini" required>{{ old('address') }}</textarea>
                                @error('address') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Data Akademik & Organisasi --}}
                    <div>
                        <x-form.section title="Data Akademik & Pilihan Divisi" description="Tentukan program studi dan minat divisi yang ingin Anda kembangkan di UKM-IT COS.">
                            <x-slot:icon>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                </svg>
                            </x-slot:icon>
                        </x-form.section>

                        <div class="cos-form-grid">
                            <div>
                                <label for="study_program" class="form-label cos-form-label">Program Studi <span class="cos-required">*</span></label>
                                <select name="study_program" id="study_program" class="cos-form-input ui-input" required>
                                    <option value="">-- Pilih Program Studi --</option>
                                    <option value="Teknik Informatika" {{ old('study_program') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                                    <option value="Sistem Informasi" {{ old('study_program') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                                    <option value="Teknologi Informasi" {{ old('study_program') == 'Teknologi Informasi' ? 'selected' : '' }}>Teknologi Informasi</option>
                                    <option value="Pendidikan Teknologi Informasi" {{ old('study_program') == 'Pendidikan Teknologi Informasi' ? 'selected' : '' }}>Pendidikan Teknologi Informasi</option>
                                    <option value="Bisnis Digital" {{ old('study_program') == 'Bisnis Digital' ? 'selected' : '' }}>Bisnis Digital</option>
                                </select>
                                @error('study_program') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="batch_year" class="form-label cos-form-label">Tahun Angkatan <span class="cos-required">*</span></label>
                                <input type="number" name="batch_year" id="batch_year" class="cos-form-input ui-input" placeholder="Misal: 2023" value="{{ old('batch_year') }}" required min="2000" max="{{ date('Y') }}">
                                @error('batch_year') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="cos-col-span-full">
                                <label for="division_id" class="form-label cos-form-label">Pilih Divisi <span class="cos-required">*</span></label>
                                <select name="division_id" id="division_id" class="cos-form-input ui-input" required>
                                    <option value="">-- Pilih Divisi --</option>
                                    @foreach($divisions ?? [] as $div)
                                        <option value="{{ $div->id }}" {{ old('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>
                                    @endforeach
                                </select>
                                @error('division_id') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                            <div class="cos-col-span-full">
                                <label for="reason" class="form-label cos-form-label">Alasan Bergabung <span class="cos-required">*</span></label>
                                <textarea name="reason" id="reason" rows="3" class="cos-form-input ui-input" placeholder="Ceritakan singkat alasan Anda ingin bergabung dengan UKM-IT COS" required>{{ old('reason') }}</textarea>
                                @error('reason') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="cos-btn cos-btn-primary px-8 py-3 text-base w-full sm:w-auto">
                            Kirim Pendaftaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
