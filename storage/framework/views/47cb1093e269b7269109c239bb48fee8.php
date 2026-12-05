<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'UKM-IT COS'); ?> — UKM-IT Cyber Open Source</title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'UKM-IT Cyber Open Source — Wadah mahasiswa untuk belajar, berkembang, dan berkolaborasi dalam bidang teknologi informasi dan open source.'); ?>">
    <meta name="robots" content="index, follow">

    
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo.png')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/logo.png')); ?>">

    
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', 'UKM-IT COS'); ?> — UKM-IT Cyber Open Source">
    <meta property="og:description" content="<?php echo $__env->yieldContent('description', 'Wadah mahasiswa untuk belajar, berkembang, dan berkolaborasi dalam bidang teknologi informasi dan open source.'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('images/og-default.png')); ?>">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800&family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="font-sans antialiased text-gray-600 bg-bg-page flex flex-col min-h-screen page-transition-wrap"
      <?php if(isset($isHomePage) && $isHomePage): ?> data-page="home" <?php endif; ?>>

    
    <?php
        $orgLogo   = \App\Models\Setting::get('org_logo');
        $orgName   = \App\Models\Setting::get('org_name', 'UKM-IT COS');
        $instagram = \App\Models\Setting::get('social_instagram');
        $github    = \App\Models\Setting::get('social_github');
        $email     = \App\Models\Setting::get('social_email');
        $isTentangActive   = request()->routeIs('public.tentang') || request()->routeIs('public.organisasi') || request()->routeIs('public.divisi') || request()->routeIs('public.divisi.show');
        $isAktivitasActive = request()->routeIs('public.kegiatan') || request()->routeIs('public.kegiatan.show') || request()->routeIs('public.berita') || request()->routeIs('public.berita.show') || request()->routeIs('public.galeri') || request()->routeIs('public.proyek*');

        // ── Global countdown data (used by navbar preview on every page) ──
        $isHomePage = request()->routeIs('home');
        $globalUpcoming = \App\Models\Activity::where('status', 'published')
            ->where(function ($query) {
                $today = \Illuminate\Support\Carbon::today()->toDateString();
                $query->where('start_date', '>=', $today)
                      ->orWhere(function ($q) use ($today) {
                          $q->where('start_date', '<=', $today)
                            ->whereNotNull('end_date')
                            ->where('end_date', '>=', $today);
                      });
            })
            ->orderBy('start_date', 'asc')
            ->first();
        $globalTargetDt = null;
        $globalEndDt    = null;
        if ($globalUpcoming) {
            $globalTargetDt = \Illuminate\Support\Carbon::parse($globalUpcoming->start_date)->startOfDay()->toIso8601String();
            $globalEndDt    = $globalUpcoming->end_date
                ? \Illuminate\Support\Carbon::parse($globalUpcoming->end_date)->endOfDay()->toIso8601String()
                : null;
        }
    ?>

    <nav class="pub-navbar" id="pub-navbar" role="navigation" aria-label="Navigasi utama"
     style="background: #2563EB;
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.15);
  box-shadow: 0 2px 16px rgba(37, 99, 235, 0.25);
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 50;">
        <div class="section-container h-full flex items-center justify-between gap-4">

            
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5 no-underline shrink-0" aria-label="Beranda <?php echo e($orgName); ?>">
                <?php if($orgLogo): ?>
                    <img src="<?php echo e(asset('images/' . $orgLogo)); ?>" alt="Logo <?php echo e($orgName); ?>" class="h-8 w-auto object-contain">
                <?php else: ?>
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo COS" class="h-8 w-auto object-contain">
                <?php endif; ?>
                <span class="text-xs sm:text-sm font-bold text-white tracking-tight leading-tight max-w-[140px] sm:max-w-none"><?php echo e($orgName); ?></span>
            </a>

            
            
            <div id="navbar-event-preview"
                 class="navbar-event-preview"
                 aria-hidden="true"
                 aria-label="Kegiatan terdekat">

                
                <span class="nep-name" id="nep-name"></span>

                
                <span class="nep-sep" aria-hidden="true">·</span>

                
                <span class="nep-sub">
                    <span class="nep-label">Kegiatan Terdekat</span>
                    <span class="nep-label-sep" aria-hidden="true">·</span>
                    <span class="nep-cd" id="nep-cd"></span>
                </span>

            </div>

            
            <div class="hidden lg:flex items-center gap-0.5">

                <a href="<?php echo e(route('home')); ?>" class="nav-link-pub <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Beranda</a>

                
                <div class="nav-dropdown-wrap" id="dropdown-tentang-wrap">
                    <button id="dropdown-tentang-btn"
                            class="nav-dropdown-trigger <?php echo e($isTentangActive ? 'active' : ''); ?>"
                            aria-expanded="false" aria-haspopup="true" aria-controls="dropdown-tentang-panel" type="button">
                        Tentang
                        <svg class="chevron" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="4 6 8 10 12 6"/></svg>
                    </button>
                    <div id="dropdown-tentang-panel" class="nav-dropdown-panel" role="menu" aria-labelledby="dropdown-tentang-btn">
                        <a href="<?php echo e(route('public.tentang')); ?>" role="menuitem" class="nav-dropdown-item <?php echo e(request()->routeIs('public.tentang') ? 'active' : ''); ?>">
                            <?php if($orgLogo): ?>
                                <img src="<?php echo e(asset('images/' . $orgLogo)); ?>" alt="Logo" class="nav-dropdown-logo">
                            <?php else: ?>
                                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="nav-dropdown-logo">
                            <?php endif; ?>
                            Tentang COS
                        </a>
                        <a href="<?php echo e(route('public.organisasi')); ?>" role="menuitem" class="nav-dropdown-item <?php echo e(request()->routeIs('public.organisasi') ? 'active' : ''); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            Organisasi
                        </a>
                        <a href="<?php echo e(route('public.divisi')); ?>" role="menuitem" class="nav-dropdown-item <?php echo e(request()->routeIs('public.divisi') || request()->routeIs('public.divisi.show') ? 'active' : ''); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            Divisi
                        </a>
                    </div>
                </div>

                
                <div class="nav-dropdown-wrap" id="dropdown-aktivitas-wrap">
                    <button id="dropdown-aktivitas-btn"
                            class="nav-dropdown-trigger <?php echo e($isAktivitasActive ? 'active' : ''); ?>"
                            aria-expanded="false" aria-haspopup="true" aria-controls="dropdown-aktivitas-panel" type="button">
                        Aktivitas
                        <svg class="chevron" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="4 6 8 10 12 6"/></svg>
                    </button>
                    <div id="dropdown-aktivitas-panel" class="nav-dropdown-panel" role="menu" aria-labelledby="dropdown-aktivitas-btn">
                        <a href="<?php echo e(route('public.kegiatan')); ?>" role="menuitem" class="nav-dropdown-item <?php echo e(request()->routeIs('public.kegiatan') || request()->routeIs('public.kegiatan.show') ? 'active' : ''); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            Kegiatan
                        </a>
                        <a href="<?php echo e(route('public.berita')); ?>" role="menuitem" class="nav-dropdown-item <?php echo e(request()->routeIs('public.berita') || request()->routeIs('public.berita.show') ? 'active' : ''); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            Berita
                        </a>
                        <a href="<?php echo e(route('public.galeri')); ?>" role="menuitem" class="nav-dropdown-item <?php echo e(request()->routeIs('public.galeri') ? 'active' : ''); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            Galeri
                        </a>
                        <a href="<?php echo e(route('public.proyek')); ?>" role="menuitem" class="nav-dropdown-item <?php echo e(request()->routeIs('public.proyek*') ? 'active' : ''); ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            Proyek Showcase
                        </a>
                    </div>
                </div>

                <a href="<?php echo e(route('public.kontak')); ?>" class="nav-link-pub <?php echo e(request()->routeIs('public.kontak') ? 'active' : ''); ?>">Kontak</a>

                <div class="ml-3 flex items-center gap-2">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="inline-flex items-center justify-center gap-2 px-3.5 py-1.5 text-sm font-medium rounded-lg text-white bg-white/15 hover:bg-white/25 border border-white/30 transition-colors shadow-sm">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="nav-link-pub">Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="inline-flex items-center justify-center gap-2 px-4 py-1.5 text-sm font-semibold rounded-lg text-white bg-white/20 hover:bg-white/30 border border-white/40 transition-colors shadow-sm">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>

            
            <button id="mobile-menu-btn"
                    class="lg:hidden p-2 rounded-lg hover:bg-white/10 text-white transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-white/30"
                    aria-label="Buka atau tutup menu navigasi"
                    aria-expanded="false"
                    aria-controls="mobile-menu-panel"
                    type="button">
                <div class="hamburger-icon" id="hamburger-icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>
        </div>

        
        <div id="mobile-menu-panel" class="mobile-nav-panel lg:hidden">
            <div class="section-container py-3 pb-5 flex flex-col gap-1">

                <a href="<?php echo e(route('home')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Beranda</a>

                
                <div>
                    <button class="mobile-accordion-trigger"
                            id="mob-acc-tentang-btn"
                            aria-expanded="<?php echo e($isTentangActive ? 'true' : 'false'); ?>"
                            aria-controls="mob-acc-tentang" type="button">
                        <span>Tentang</span>
                        <svg class="acc-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div id="mob-acc-tentang" class="mobile-accordion-content <?php echo e($isTentangActive ? 'open' : ''); ?>">
                        <a href="<?php echo e(route('public.tentang')); ?>" class="mobile-accordion-item <?php echo e(request()->routeIs('public.tentang') ? 'active' : ''); ?> flex items-center gap-2">
                            <?php if($orgLogo): ?>
                                <img src="<?php echo e(asset('images/' . $orgLogo)); ?>" alt="Logo" class="nav-dropdown-logo">
                            <?php else: ?>
                                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="nav-dropdown-logo">
                            <?php endif; ?>
                            Tentang COS
                        </a>
                        <a href="<?php echo e(route('public.organisasi')); ?>" class="mobile-accordion-item <?php echo e(request()->routeIs('public.organisasi') ? 'active' : ''); ?> flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            Organisasi
                        </a>
                        <a href="<?php echo e(route('public.divisi')); ?>" class="mobile-accordion-item <?php echo e(request()->routeIs('public.divisi') || request()->routeIs('public.divisi.show') ? 'active' : ''); ?> flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            Divisi
                        </a>
                    </div>
                </div>

                
                <div>
                    <button class="mobile-accordion-trigger"
                            id="mob-acc-aktivitas-btn"
                            aria-expanded="<?php echo e($isAktivitasActive ? 'true' : 'false'); ?>"
                            aria-controls="mob-acc-aktivitas" type="button">
                        <span>Aktivitas</span>
                        <svg class="acc-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div id="mob-acc-aktivitas" class="mobile-accordion-content <?php echo e($isAktivitasActive ? 'open' : ''); ?>">
                        <a href="<?php echo e(route('public.kegiatan')); ?>" class="mobile-accordion-item <?php echo e(request()->routeIs('public.kegiatan') || request()->routeIs('public.kegiatan.show') ? 'active' : ''); ?> flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            Kegiatan
                        </a>
                        <a href="<?php echo e(route('public.berita')); ?>" class="mobile-accordion-item <?php echo e(request()->routeIs('public.berita') || request()->routeIs('public.berita.show') ? 'active' : ''); ?> flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            Berita
                        </a>
                        <a href="<?php echo e(route('public.galeri')); ?>" class="mobile-accordion-item <?php echo e(request()->routeIs('public.galeri') ? 'active' : ''); ?> flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            Galeri
                        </a>
                        <a href="<?php echo e(route('public.proyek')); ?>" class="mobile-accordion-item <?php echo e(request()->routeIs('public.proyek*') ? 'active' : ''); ?> flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            Proyek Showcase
                        </a>
                    </div>
                </div>

                <a href="<?php echo e(route('public.kontak')); ?>" class="mobile-nav-link <?php echo e(request()->routeIs('public.kontak') ? 'active' : ''); ?>">Kontak</a>

                <div class="h-px bg-white/20 my-2 mx-1"></div>

                <div class="flex gap-2 flex-wrap px-1 pb-1">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex-1 text-center py-2 px-4 rounded-lg text-sm font-medium text-white bg-white/15 hover:bg-white/25 border border-white/30 transition-colors">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="flex-1 text-center py-2 px-4 rounded-lg text-sm font-medium text-white bg-white/15 hover:bg-white/25 border border-white/30 transition-colors">Login</a>
                       
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    
    <main class="flex-grow <?php echo e(request()->routeIs('home') ? '' : 'pt-[68px]'); ?>">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php
        $footerOrgName   = \App\Models\Setting::get('org_name', 'UKM-IT Cyber Open Source');
        $footerOrgLogo   = \App\Models\Setting::get('org_logo');
        $footerOrgDesc   = \App\Models\Setting::get('org_description', 'Unit Kegiatan Mahasiswa Ilmu Teknologi & Coding Student');
        $footerInstagram = \App\Models\Setting::get('social_instagram') ?: \App\Models\Setting::get('instagram_link', 'https://instagram.com/cyberopensource');
        $footerGithub    = \App\Models\Setting::get('social_github') ?: 'https://github.com/ukmitcos';
        $footerDiscord   = \App\Models\Setting::get('social_discord') ?: 'https://discord.gg/ukmitcos';
        $footerYoutube   = \App\Models\Setting::get('social_youtube') ?: 'https://youtube.com/@ukmitcos';
        $footerEmail     = \App\Models\Setting::get('social_email') ?: \App\Models\Setting::get('email_contact', 'ukmcosunitama@gmail.com');
        $footerAddress   = \App\Models\Setting::get('address', 'Universitas Teknologi Akba Makassar (UNITAMA), Jl. Perintis Kemerdekaan, Tamalanrea, Makassar');
    ?>

    <footer class="site-footer" role="contentinfo">
        <div class="section-container">
            <div class="footer-grid">

                
                <div class="footer-col footer-col-identity">
                    
                    <a href="<?php echo e(route('home')); ?>" class="footer-brand" aria-label="Beranda <?php echo e($footerOrgName); ?>">
                        <div class="footer-logo-wrap">
                            <?php if($footerOrgLogo): ?>
                                <img src="<?php echo e(asset('images/' . $footerOrgLogo)); ?>" alt="Logo <?php echo e($footerOrgName); ?>" class="footer-logo-img" />
                            <?php else: ?>
                                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo COS" class="footer-logo-img" onerror="this.onerror=null;this.src='<?php echo e(asset('logo-cos.png')); ?>';" />
                            <?php endif; ?>
                        </div>
                        <span class="footer-brand-name"><?php echo e($footerOrgName); ?></span>
                    </a>

                    
                    <p class="footer-desc">
                        <?php echo e($footerOrgDesc); ?>

                    </p>

                    
                    <div class="footer-social-list" aria-label="Media Sosial Resmi">
                        
                        <a href="<?php echo e($footerGithub); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Kunjungi GitHub Resmi UKM-IT COS">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-github'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                        </a>

                        
                        <a href="<?php echo e($footerInstagram); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Kunjungi Instagram Resmi UKM-IT COS">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-instagram'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                        </a>

                        
                        <a href="<?php echo e($footerDiscord); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Gabung Server Discord Komunitas UKM-IT COS">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.929 1.793 8.18 1.793 12.061 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.894.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.028zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/>
                            </svg>
                        </a>

                        
                        <a href="<?php echo e($footerYoutube); ?>" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Kunjungi Channel YouTube Resmi UKM-IT COS">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-youtube'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                        </a>
                    </div>

                    
                    <div class="footer-contact-list">
                        
                        <a href="mailto:<?php echo e($footerEmail); ?>" class="footer-contact-item" aria-label="Kirim email ke sekretariat">
                            <span class="footer-contact-icon">
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-mail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            </span>
                            <span class="footer-contact-text"><?php echo e($footerEmail); ?></span>
                        </a>

                        
                        <a href="https://maps.google.com/?q=Universitas+Teknologi+Akba+Makassar" target="_blank" rel="noopener noreferrer" class="footer-contact-item" aria-label="Lokasi Sekretariat di Google Maps">
                            <span class="footer-contact-icon">
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-map-pin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            </span>
                            <span class="footer-contact-text"><?php echo e($footerAddress); ?></span>
                        </a>
                    </div>
                </div>

                
                <div class="footer-col footer-col-about">
                    <h4 class="footer-heading">TENTANG KAMI</h4>
                    <nav aria-label="Navigasi Tentang Kami">
                        <ul class="footer-nav-list">
                            <li><a href="<?php echo e(route('public.tentang')); ?>" class="footer-nav-link">Tentang</a></li>
                            <li><a href="<?php echo e(route('public.organisasi')); ?>" class="footer-nav-link">Organisasi</a></li>
                            <li><a href="<?php echo e(route('public.divisi')); ?>" class="footer-nav-link">Divisi</a></li>
                            <li><a href="<?php echo e(route('public.kontak')); ?>" class="footer-nav-link">Kontak</a></li>
                        </ul>
                    </nav>
                </div>

                
                <div class="footer-col footer-col-content">
                    <h4 class="footer-heading">KONTEN</h4>
                    <nav aria-label="Navigasi Konten">
                        <ul class="footer-nav-list">
                            <li><a href="<?php echo e(route('public.kegiatan')); ?>" class="footer-nav-link">Kegiatan</a></li>
                            <li><a href="<?php echo e(route('public.berita')); ?>" class="footer-nav-link">Berita</a></li>
                            <li><a href="<?php echo e(route('public.galeri')); ?>" class="footer-nav-link">Galeri</a></li>
                            <li><a href="<?php echo e(route('public.proyek')); ?>" class="footer-nav-link">Proyek</a></li>
                        </ul>
                    </nav>
                </div>

                
                <div class="footer-col footer-col-join">
                    <h4 class="footer-heading">BERGABUNG</h4>
                    <div class="footer-join-title">Tertarik bergabung bersama kami?</div>
                    <p class="footer-join-desc">Pendaftaran dibuka setiap semester.</p>

                    <div class="footer-join-actions">
                        <a href="<?php echo e(route('register')); ?>" class="footer-btn-primary" aria-label="Daftar Menjadi Anggota UKM-IT COS">
                            <span>Daftar sekarang</span>
                        </a>
                        <a href="<?php echo e($footerGithub); ?>" target="_blank" rel="noopener noreferrer" class="footer-btn-secondary" aria-label="Lihat Repository Resmi UKM-IT COS di GitHub">
                            <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-github'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                            <span>Lihat di GitHub</span>
                        </a>
                    </div>
                </div>

            </div>

            
            <div class="footer-bottom">
                <p class="footer-copyright">
                    &copy; <?php echo e(date('Y')); ?> <?php echo e($footerOrgName); ?>. All rights reserved.
                </p>
                <div class="footer-terminal" aria-label="Terminal command: git clone ukm-it">
                    <span class="footer-terminal-prompt">$</span>
                    <span class="footer-terminal-cmd">git clone ukm-it</span><span class="footer-terminal-cursor">_</span>
                </div>
            </div>
        </div>
    </footer>

    
    <div id="cos-mini-terminal" class="cos-mini-terminal closed" aria-label="Mini Terminal" <?php if(request()->routeIs('home')): ?> style="display: none;" <?php endif; ?>>
        <button class="cos-mini-terminal-toggle" id="mini-terminal-toggle" aria-label="Buka Terminal">
            <span class="icon">>_</span>
            <span class="text">COS</span>
        </button>
        <div class="cos-mini-terminal-window">
            <div class="cos-terminal-titlebar">
                <div class="dots">
                    <span class="dot dot-red"></span>
                    <span class="dot dot-yellow"></span>
                    <span class="dot dot-green"></span>
                </div>
                <span class="title-text">COS Terminal</span>
                <button class="close-btn" id="mini-terminal-close">&times;</button>
            </div>
            <div class="cos-terminal-body" id="mini-terminal-body">
                <!-- Engine will populate this -->
            </div>
        </div>
    </div>

    <script>
    (function () {
        'use strict';

        // ── Navbar scroll effect ──
        var navbar  = document.getElementById('pub-navbar');
        var ticking = false;
        function updateNav() {
            navbar.classList.toggle('scrolled', window.scrollY > 12);
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { requestAnimationFrame(updateNav); ticking = true; }
        }, { passive: true });

        // ── Desktop dropdowns ──
        var dropPairs = [
            { btn: 'dropdown-tentang-btn',   panel: 'dropdown-aktivitas-panel' },
            { btn: 'dropdown-tentang-btn',   panel: 'dropdown-tentang-panel' },
            { btn: 'dropdown-aktivitas-btn', panel: 'dropdown-aktivitas-panel' }
        ];

        function closeAllDropdowns() {
            ['dropdown-tentang-btn','dropdown-aktivitas-btn'].forEach(function (id) {
                var b = document.getElementById(id);
                if (b) b.setAttribute('aria-expanded', 'false');
            });
            ['dropdown-tentang-panel','dropdown-aktivitas-panel'].forEach(function (id) {
                var p = document.getElementById(id);
                if (p) p.classList.remove('open');
            });
        }

        ['tentang','aktivitas'].forEach(function (key) {
            var btn   = document.getElementById('dropdown-' + key + '-btn');
            var panel = document.getElementById('dropdown-' + key + '-panel');
            if (!btn || !panel) return;
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                var wasOpen = panel.classList.contains('open');
                closeAllDropdowns();
                if (!wasOpen) {
                    btn.setAttribute('aria-expanded', 'true');
                    panel.classList.add('open');
                }
            });
        });

        document.addEventListener('click', closeAllDropdowns);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        // ── Mobile menu ──
        var mobileBtn   = document.getElementById('mobile-menu-btn');
        var mobilePanel = document.getElementById('mobile-menu-panel');
        var hamIcon     = document.getElementById('hamburger-icon');

        mobileBtn.addEventListener('click', function () {
            var open = mobilePanel.classList.contains('open');
            mobilePanel.classList.toggle('open', !open);
            hamIcon.classList.toggle('open', !open);
            mobileBtn.setAttribute('aria-expanded', String(!open));
        });

        // ── Mobile accordion ──
        ['tentang','aktivitas'].forEach(function (key) {
            var btn = document.getElementById('mob-acc-' + key + '-btn');
            var con = document.getElementById('mob-acc-' + key);
            if (!btn || !con) return;
            btn.addEventListener('click', function () {
                var open = con.classList.contains('open');
                con.classList.toggle('open', !open);
                btn.setAttribute('aria-expanded', String(!open));
            });
        });

        // ── Navbar countdown preview init ──
        // Called by home.blade.php (or the global script below) after window.COS_COUNTDOWN is ready.
        window.initNavbarCountdown = function (countdown) {
            var navPreview = document.getElementById('navbar-event-preview');
            var nepName    = document.getElementById('nep-name');
            var nepCd      = document.getElementById('nep-cd');

            if (!navPreview) return;

            // Subscribe to countdown ticks — updates nep-cd on every second
            countdown.subscribe(function (state) {
                if (state.isOngoing) {
                    var slug = state.eventSlug || '';
                    var url = slug ? '<?php echo e(url("/kegiatan")); ?>/' + slug : '#';
                    var nameHtml = countdown.eventName ? '<span class="nep-name">' + countdown.eventName + '</span><span class="nep-sep" aria-hidden="true">·</span>' : '';
                    navPreview.innerHTML = nameHtml + '<a href="' + url + '" class="inline-flex items-center justify-center gap-1.5 sm:gap-2 px-2.5 sm:px-4 py-1 sm:py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 hover:bg-emerald-100 transition-colors shadow-sm whitespace-nowrap" style="text-decoration: none;"><span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span><span class="font-semibold text-[10px] sm:text-xs tracking-wide"><span class="hidden sm:inline">Kegiatan </span>Berlangsung</span></a>';
                    navPreview.style.opacity = '1';
                    navPreview.style.pointerEvents = 'auto';
                } else {
                    if (nepName && countdown.eventName && !nepName.textContent) {
                        nepName.textContent = countdown.eventName;
                    }
                    if (nepCd) {
                        nepCd.textContent = state.cdStr || '—';
                    }
                }
            });

            // Mark ready so scroll-morph JS can detect initialization
            navPreview.setAttribute('data-ready', 'true');
        };

        // ── Global navbar countdown (non-home pages) ──
        // On the home page, home.blade.php initialises COS_COUNTDOWN itself.
        // On every other page we initialise it here so the navbar preview ticks.
        <?php if(!$isHomePage && $globalUpcoming): ?>
        (function () {
            var TARGET_ISO = <?php echo json_encode($globalTargetDt, 15, 512) ?>;
            var END_ISO    = <?php echo json_encode($globalEndDt, 15, 512) ?>;
            var EVENT_NAME = <?php echo json_encode($globalUpcoming->title, 15, 512) ?>;
            var EVENT_SLUG = <?php echo json_encode($globalUpcoming->slug, 15, 512) ?>;

            var targetMs = new Date(TARGET_ISO).getTime();
            var endMs    = END_ISO ? new Date(END_ISO).getTime() : null;

            function pad(n) { return n < 10 ? '0' + n : String(n); }
            function fmtCd(d, h, m, s) {
                if (d > 0) return d + 'd ' + pad(h) + 'h ' + pad(m) + 'm ' + pad(s) + 's';
                if (h > 0) return pad(h) + 'h ' + pad(m) + 'm ' + pad(s) + 's';
                return pad(m) + 'm ' + pad(s) + 's';
            }

            window.COS_COUNTDOWN = {
                eventName : EVENT_NAME,
                eventSlug : EVENT_SLUG,
                targetMs  : targetMs,
                endMs     : endMs,
                d: 0, h: 0, m: 0, s: 0,
                cdStr     : '',
                isOngoing : false,
                _subs     : [],
                subscribe : function (fn) {
                    this._subs.push(fn);
                    if (this.cdStr) fn(this);
                },
                _notify : function () {
                    var self = this;
                    this._subs.forEach(function (fn) { fn(self); });
                }
            };

            function tick() {
                var now  = Date.now();
                var diff = targetMs - now;

                if (diff <= 0) {
                    if (endMs && now < endMs) {
                        window.COS_COUNTDOWN.isOngoing = true;
                        window.COS_COUNTDOWN.cdStr     = 'Berlangsung';
                        window.COS_COUNTDOWN._notify();
                    }
                    return;
                }

                var total   = Math.floor(diff / 1000);
                var days    = Math.floor(total / 86400);
                var hours   = Math.floor((total % 86400) / 3600);
                var minutes = Math.floor((total % 3600) / 60);
                var seconds = total % 60;

                window.COS_COUNTDOWN.d     = days;
                window.COS_COUNTDOWN.h     = hours;
                window.COS_COUNTDOWN.m     = minutes;
                window.COS_COUNTDOWN.s     = seconds;
                window.COS_COUNTDOWN.cdStr = fmtCd(days, hours, minutes, seconds);
                window.COS_COUNTDOWN._notify();

                setTimeout(tick, 1000);
            }

            tick();

            // Connect to navbar preview
            if (typeof window.initNavbarCountdown === 'function') {
                window.initNavbarCountdown(window.COS_COUNTDOWN);
            }
        }());
        <?php endif; ?>

    }());
    </script>

    
    <script>
    window.addEventListener('pageshow', function () {
        var wrap = document.querySelector('.page-transition-wrap');
        if (wrap) {
            wrap.classList.remove('page-leaving');
            wrap.classList.add('page-loaded');
        }
    });
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/layouts/public.blade.php ENDPATH**/ ?>