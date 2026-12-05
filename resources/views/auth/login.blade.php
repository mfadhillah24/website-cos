<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login &mdash; UKM-IT COS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800&family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="font-sans antialiased text-gray-600 bg-bg-page min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    {{-- Background Abstract Geometric Shapes --}}
    <x-cos-shapes variant="auth" />
    
    <div class="w-full max-w-md relative z-10">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                @if(\App\Models\Setting::get('org_logo'))
                    <img src="{{ asset('images/' . \App\Models\Setting::get('org_logo')) }}" alt="Logo" class="h-10 w-auto object-contain">
                @else
                    <div class="w-10 h-10 bg-primary-navy rounded-xl flex items-center justify-center">
                        <x-lucide-layers class="w-5 h-5" />
                    </div>
                @endif
                <span class="text-xl font-bold text-gray-900 tracking-tight">{{ \App\Models\Setting::get('org_name', 'UKM-IT COS') }}</span>
            </a>
        </div>

        {{-- Login Card --}}
        <div class="ui-card p-8 shadow-md">
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold tracking-tight text-[#102A56] mb-2" style="font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;">
                    Selamat Datang <span class="text-[#2563EB]">Kembali</span>
                </h1>
                <p class="text-sm text-gray-500">Silakan login menggunakan kredensial Anda.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="form-label cos-form-label">Email / NTA</label>
                    <input type="text" name="email" id="email" class="cos-form-input ui-input" placeholder="Masukkan email atau NTA" value="{{ old('email') }}" required autofocus>
                    @error('email') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="form-label cos-form-label">Password</label>
                    <input type="password" name="password" id="password" class="cos-form-input ui-input" placeholder="••••••••" required>
                    @error('password') <p class="invalid-feedback cos-form-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between mt-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="cos-form-checkbox">
                        <span class="text-sm text-gray-600">Ingat Saya</span>
                    </label>
                </div>

                <div class="pt-4">
                    <button type="submit" class="cos-btn cos-btn-primary w-full py-2.5">
                        <x-lucide-log-out class="w-5 h-5" />
                        Masuk ke Dashboard
                    </button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
