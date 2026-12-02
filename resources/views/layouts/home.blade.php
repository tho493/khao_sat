<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
            } else {
                document.documentElement.classList.add('dark');
            }

            window.isHomepage = {{ Request::routeIs('khao-sat.index') ? 'true' : 'false' }};
            const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (!prefersReducedMotion) {
                document.documentElement.classList.add('js-lens');
            }

            if (sessionStorage.getItem('splash_shown') || prefersReducedMotion) {
                document.documentElement.classList.add('no-splash');
            }
        })();
    </script>
    <style>
        /* Critical Splash Prevention & Pre-render Styles */
        html.no-splash #splash-screen {
            display: none !important;
        }

        html.no-splash #main-content {
            visibility: visible !important;
            opacity: 1 !important;
            transition: none !important;
        }

        #splash-screen {
            position: fixed;
            inset: 0;
            z-index: 99999;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            contain: strict;
            transition: opacity 0.4s ease-out;
            will-change: opacity;
        }

        #splash-screen::before {
            content: '';
            position: absolute;
            inset: 0;
            background: #0a0f1e;
            background: radial-gradient(circle at 50% 48%, #162340 0%, #0a0f1e 80%);
            z-index: 0;
            opacity: 1;
            transition: opacity 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        #splash-screen.fade-bg::before {
            opacity: 0 !important;
        }

        #splash-screen.dismissing-splash {
            opacity: 0 !important;
            pointer-events: none !important;
        }

        .splash-brand-row {
            opacity: 0;
            transform: scale(1.08) translateZ(0);
            will-change: transform, opacity;
            transform-origin: center center;
            backface-visibility: hidden;
            transition: opacity 0.45s ease-out, transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="@yield('description', 'Hệ thống khảo sát trực tuyến Trường Đại học Sao Đỏ - Nền tảng thu thập ý kiến hiện đại, bảo mật và dễ sử dụng.')" />
    <title>@yield('title', 'Trang chủ') - Hệ thống khảo sát trực tuyến</title>

    <meta property="og:site_name" content="Hệ thống khảo sát trực tuyến">
    <meta name="keywords"
        content="khảo sát, survey, trực tuyến, online, hệ thống, khảo sát trực tuyến, sdu, sao đỏ, trường đại học sao đỏ" />
    <meta name="author" content="Trường Đại học Sao Đỏ" />
    <meta name="robots" content="index, follow" />
    <meta property="og:title" content="@yield('title', 'Trang chủ') - Hệ thống khảo sát trực tuyến" />
    <meta property="og:description"
        content="@yield('og:description', 'Hệ thống khảo sát trực tuyến Trường Đại học Sao Đỏ - Nền tảng thu thập ý kiến hiện đại, bảo mật và dễ sử dụng.')" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />

    <meta property="og:image" content="@yield('og:image', asset('/image/logo.png'))">
    <meta property="og:image:type" content="@yield('og:image:type', 'image/png')">
    <meta property="og:image:alt" content="Logo Hệ thống khảo sát Trường Đại học Sao Đỏ">
    <meta property="og:image:secure_url" content="@yield('og:image', asset('/image/logo.png'))">
    <meta property="og:image:width" content="@yield('og:image:width', 300)">
    <meta property="og:image:height" content="@yield('og:image:height', 300)">
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
    <meta property="og:locale" content="vi_VN">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- PWA -->
    <meta name="theme-color" content="#174a7e">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">

    <link rel="stylesheet"
        href="{{ asset('css/splash-screen.css') }}?v={{ @filemtime(public_path('css/splash-screen.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/home.css') }}?v={{ @filemtime(public_path('css/home.css')) }}">

    {{-- Seasonal Theme CSS --}}
    @if (date('m') == 12 && date('d') >= 20 && date('d') <= 25)
        <link rel="stylesheet" href="/css/christmas-theme.css">
    @endif
    @if ((date('m') == 12 && date('d') >= 29) || (date('m') == 1 && date('d') <= 3))
        <link rel="stylesheet" href="/css/newyear-theme.css">
    @endif

    <!-- CSS NProgress & SweetAlert2 -->
    <link rel="stylesheet" href="https://unpkg.com/nprogress@0.2.0/nprogress.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://code.jquery.com">

    {{-- Tailwind CSS + Class Dark Mode Config --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    screens: {
                        xs: '420px',
                    },
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* View Transitions API styles for circular theme transition */
        html.theme-transitioning::view-transition-old(root),
        html.theme-transitioning::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }

        html.theme-transitioning::view-transition-old(root) {
            z-index: 1;
        }

        html.theme-transitioning::view-transition-new(root) {
            z-index: 9999;
        }
    </style>
    <script>
        /* Instant Prefetch on Hover/Touch */
        (function () {
            const prefetched = new Set();
            function prefetch(url) {
                if (!url || prefetched.has(url) || url.includes('/admin') || url.includes('/login') || url.includes('/logout') || url.includes('#') || url.startsWith('javascript:')) return;
                prefetched.add(url);
                const link = document.createElement('link');
                link.rel = 'prefetch';
                link.href = url;
                document.head.appendChild(link);
            }
            document.addEventListener('mouseover', function (e) {
                const a = e.target.closest('a');
                if (a && a.href && a.origin === location.origin) {
                    prefetch(a.href);
                }
            }, { passive: true });
            document.addEventListener('touchstart', function (e) {
                const a = e.target.closest('a');
                if (a && a.href && a.origin === location.origin) {
                    prefetch(a.href);
                }
            }, { passive: true });
        })();
    </script>
    @stack('styles')
    @stack('header-scripts')
</head>

<body>
    <a href="#main-content-body"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100000] focus:px-4 focus:py-2.5 focus:rounded-lg focus:bg-yellow-400 focus:text-slate-900 focus:font-bold focus:shadow-lg">
        Chuyển tới nội dung chính
    </a>

    @include('layouts.splash-screen')
    <script src="{{ asset('js/splash-screen.js') }}?v={{ @filemtime(public_path('js/splash-screen.js')) }}"></script>

    <div class="bg-gradient-to-br from-blue-500 to-slate-50 text-slate-800 min-h-screen flex flex-col">
        {{-- Main Content Wrapper --}}
        <div id="main-content" class="flex-1 flex flex-col" style="visibility: hidden;">

            <header class="sticky-header">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between gap-3 py-1.5">
                        <a href="{{ route('khao-sat.index') }}" class="flex items-center gap-2.5 sm:gap-3 rounded-lg py-0.5">
                            <div id="header-logo-container"
                                class="h-10 w-10 sm:h-11 sm:w-11 rounded-full bg-white/95 grid place-items-center shadow-md p-1 flex-shrink-0">
                                <img id="header-logo-img" src="/image/logo.png" alt="Logo Trường Đại học Sao Đỏ"
                                    class="h-full w-full object-contain">
                            </div>
                            <div id="header-text-container"
                                class="hidden min-[320px]:flex flex-col justify-center items-start">
                                <span id="header-title-line"
                                    class="text-white font-extrabold text-sm sm:text-base lg:text-lg leading-tight inline-block tracking-tight">
                                    Hệ thống khảo sát
                                </span>
                                <span class="hidden md:inline-block text-sky-100/85 text-[11px] font-medium leading-tight">
                                    Trường Đại học Sao Đỏ
                                </span>
                            </div>
                        </a>

                        <nav aria-label="Điều hướng chính" class="flex items-center gap-1.5 sm:gap-3">
                            @if (Request::routeIs('khao-sat.index'))
                                <a href="#survey-list"
                                    class="nav-text-link hidden md:inline-flex items-center px-2.5 py-2 text-white/90 hover:text-white text-sm font-medium rounded-lg">
                                    Đợt khảo sát
                                </a>
                                <a href="#faq"
                                    class="nav-text-link hidden lg:inline-flex items-center px-2.5 py-2 text-white/90 hover:text-white text-sm font-medium rounded-lg">
                                    Hỏi đáp
                                </a>
                            @endif

                            <a href="https://saodo.edu.vn/vi/about/Gioi-thieu-ve-truong-Dai-hoc-Sao-Do.html"
                                target="_blank" rel="noopener noreferrer"
                                class="nav-text-link hidden sm:inline-flex items-center px-2.5 py-2 text-white/90 hover:text-white text-xs sm:text-sm font-medium rounded-lg">
                                Giới thiệu
                            </a>

                            <!-- Nút cài đặt PWA -->
                            <button type="button" id="pwa-install-btn"
                                class="hidden min-h-[40px] sm:min-h-[42px] px-3 items-center justify-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-md cursor-pointer"
                                aria-label="Cài đặt ứng dụng" title="Cài đặt ứng dụng">
                                <i class="bi bi-download text-sm" aria-hidden="true"></i>
                                <span class="text-xs sm:text-sm font-semibold hidden xs:inline">Cài đặt</span>
                            </button>

                            <button type="button" id="theme-toggle"
                                class="min-h-[40px] min-w-[40px] sm:min-h-[42px] sm:min-w-[42px] flex items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25 border border-white/15 transition backdrop-blur-sm cursor-pointer"
                                aria-label="Chuyển chế độ sáng hoặc tối" aria-pressed="false" title="Chuyển chế độ sáng/tối">
                                <i id="theme-toggle-icon" class="bi bi-moon-fill text-sm" aria-hidden="true"></i>
                            </button>

                            <a href="{{ route('admin.dashboard') }}"
                                class="min-h-[40px] sm:min-h-[42px] px-3 sm:px-4 inline-flex items-center justify-center gap-1.5 rounded-xl bg-white/15 text-white text-xs sm:text-sm font-semibold hover:bg-white/25 border border-white/15 transition backdrop-blur-sm"
                                title="Truy cập trang quản trị">
                                <i class="bi bi-shield-lock-fill text-sm" aria-hidden="true"></i>
                                <span class="hidden xs:inline">Quản trị</span>
                            </a>

                            <button type="button" id="mobile-nav-toggle"
                                class="md:hidden min-h-[40px] min-w-[40px] flex items-center justify-center rounded-xl bg-white/15 text-white hover:bg-white/25 border border-white/15 transition backdrop-blur-sm cursor-pointer"
                                aria-label="Mở menu điều hướng" aria-expanded="false" aria-controls="mobile-nav-drawer">
                                <i class="bi bi-list text-lg" aria-hidden="true"></i>
                            </button>
                        </nav>
                    </div>
                </div>
                <div id="header-scroll-progress" class="header-scroll-progress" aria-hidden="true"></div>
            </header>

            {{-- Mobile Quick Navigation Drawer --}}
            <div id="mobile-nav-drawer"
                class="hidden md:hidden fixed inset-x-4 z-40 rounded-2xl bg-[#0f2f56]/95 dark:bg-slate-900/95 backdrop-blur-xl border border-white/15 shadow-2xl p-3 text-white transition-all duration-200"
                style="top: calc(var(--header-height, 64px) + 8px);"
                aria-label="Điều hướng di động">
                <div class="flex flex-col gap-1">
                    @if (Request::routeIs('khao-sat.index'))
                        <a href="#survey-list" class="mobile-nav-link flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold">
                            <i class="bi bi-ui-checks-grid text-sky-300" aria-hidden="true"></i>
                            <span>Đợt khảo sát đang mở</span>
                        </a>
                        <a href="#faq" class="mobile-nav-link flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold">
                            <i class="bi bi-question-circle text-sky-300" aria-hidden="true"></i>
                            <span>Câu hỏi thường gặp</span>
                        </a>
                    @else
                        <a href="{{ route('khao-sat.index') }}" class="mobile-nav-link flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold">
                            <i class="bi bi-house-door text-sky-300" aria-hidden="true"></i>
                            <span>Trang chủ khảo sát</span>
                        </a>
                    @endif
                    <a href="https://saodo.edu.vn/vi/about/Gioi-thieu-ve-truong-Dai-hoc-Sao-Do.html"
                        target="_blank" rel="noopener noreferrer"
                        class="mobile-nav-link flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl hover:bg-white/10 text-sm font-semibold">
                        <i class="bi bi-building text-sky-300" aria-hidden="true"></i>
                        <span>Giới thiệu ĐH Sao Đỏ</span>
                    </a>
                </div>
            </div>

            {{-- Page Content --}}
            <main id="main-content-body" class="flex-1">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer
                class="relative text-white pt-14 pb-8 overflow-hidden bg-gradient-to-br from-[#133b66] to-[#1d5ca0]">
                <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-white/5 pointer-events-none" aria-hidden="true"></div>
                <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-white/5 pointer-events-none" aria-hidden="true"></div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-10 relative z-10">

                    <div class="lens-reveal" style="--lens-delay: 0ms;">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="h-14 w-14 rounded-full bg-white/95 grid place-items-center shadow-md p-1 flex-shrink-0">
                                <img src="/image/logo.svg" alt="Logo Trường Đại học Sao Đỏ"
                                    class="h-full w-full object-contain">
                            </div>
                            <div>
                                <h4 class="font-extrabold text-lg sm:text-xl text-white">Trường Đại học Sao Đỏ</h4>
                                <p class="text-white/80 text-xs sm:text-sm">Chất lượng toàn diện - Hợp tác sâu rộng - Phát triển bền vững</p>
                            </div>
                        </div>
                        <p class="text-white/75 text-sm leading-relaxed mb-5">
                            Hệ thống khảo sát trực tuyến nhằm nâng cao chất lượng đào tạo và dịch vụ, lắng nghe ý kiến đóng góp từ các bên liên quan.
                        </p>
                        <div class="flex items-center gap-3">
                            <a href="https://www.facebook.com/truongdhsaodo" target="_blank" rel="noopener noreferrer"
                                class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition text-lg"
                                aria-label="Facebook Trường Đại học Sao Đỏ" title="Facebook">
                                <i class="bi bi-facebook" aria-hidden="true"></i>
                            </a>
                            <a href="mailto:info@saodo.edu.vn"
                                class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition text-lg"
                                aria-label="Gửi email tới info@saodo.edu.vn" title="Email">
                                <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                            </a>
                            <a href="https://saodo.edu.vn" target="_blank" rel="noopener noreferrer"
                                class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition text-lg"
                                aria-label="Website chính thức Trường Đại học Sao Đỏ" title="Website">
                                <i class="bi bi-globe2" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div class="lens-reveal" style="--lens-delay: 80ms;">
                        <h5 class="font-bold text-base sm:text-lg mb-4 tracking-wider text-white">THÔNG TIN LIÊN HỆ</h5>
                        <div class="text-white/85 space-y-3.5 text-sm">
                            <div class="flex items-start gap-3 leading-relaxed">
                                <i class="bi bi-geo-alt-fill text-sky-300 text-base mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                                <span>Số 76, Nguyễn Thị Duệ, Thái Học 2, phường Chu Văn An, thành phố Hải Phòng.</span>
                            </div>
                            <div class="flex items-start gap-3 leading-relaxed">
                                <i class="bi bi-telephone-fill text-sky-300 text-base mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                                <span>Điện thoại: (0220) 3882 402</span>
                            </div>
                            <div class="flex items-start gap-3 leading-relaxed">
                                <i class="bi bi-printer-fill text-sky-300 text-base mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                                <span>Fax: (0220) 3882 921</span>
                            </div>
                            <div class="flex items-start gap-3 leading-relaxed">
                                <i class="bi bi-globe2 text-sky-300 text-base mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                                <a href="https://saodo.edu.vn" class="hover:text-sky-200 underline underline-offset-4 transition"
                                    target="_blank" rel="noopener noreferrer">https://saodo.edu.vn</a>
                            </div>
                        </div>
                    </div>

                    <div class="lens-reveal" style="--lens-delay: 160ms;">
                        <h5 class="font-bold text-base sm:text-lg mb-4 tracking-wider text-white">BẢN ĐỒ</h5>
                        <div id="footer-map-container"
                            class="relative h-52 rounded-xl overflow-hidden shadow-lg border border-white/15 bg-slate-900/40 flex flex-col justify-between p-4">
                            <div>
                                <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-sky-200 mb-1.5">
                                    <i class="bi bi-pin-map-fill" aria-hidden="true"></i>
                                    <span>Trụ sở chính</span>
                                </div>
                                <p class="text-sm font-semibold text-white">Trường Đại học Sao Đỏ</p>
                                <p class="text-xs text-white/80 mt-1 leading-relaxed">
                                    Số 76, Nguyễn Thị Duệ, Thái Học 2, P. Chu Văn An, TP. Hải Phòng
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 pt-3">
                                <button type="button" id="load-footer-map-btn"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white text-[#174a7e] hover:bg-sky-50 text-xs font-bold transition cursor-pointer">
                                    <i class="bi bi-map-fill" aria-hidden="true"></i>
                                    <span>Tải bản đồ tương tác</span>
                                </button>
                                <a href="https://maps.google.com/?q=21.109368,106.393440" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-medium transition">
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                    <span>Google Maps</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 border-t border-white/15 pt-6 text-center text-white/75 text-xs sm:text-sm">
                    © 2025 - {{ date('Y') }} Trường Đại học Sao Đỏ · Hệ thống khảo sát trực tuyến.
                    <span class="text-white/90 block sm:inline mt-1 sm:mt-0">
                        Designed by
                        <a href="https://github.com/tho493" target="_blank" rel="noopener noreferrer"
                            class="text-sky-200 hover:text-white underline underline-offset-2 transition">
                            tho493
                        </a>
                    </span>
                </div>
            </footer>
        </div>
    </div>

    {{-- Interactive Effects Script --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/nprogress@0.2.0/nprogress.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const themeToggleIcon = document.getElementById('theme-toggle-icon');
            const themeToggleBtn = document.getElementById('theme-toggle');

            function syncThemeUI() {
                const isDark = document.documentElement.classList.contains('dark');
                if (themeToggleIcon) {
                    themeToggleIcon.classList.toggle('bi-sun-fill', isDark);
                    themeToggleIcon.classList.toggle('bi-moon-fill', !isDark);
                }
                if (themeToggleBtn) {
                    themeToggleBtn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                }
            }

            syncThemeUI();

            if (themeToggleBtn && themeToggleIcon) {
                themeToggleIcon.style.transition = 'transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';

                function toggleTheme() {
                    const isDark = document.documentElement.classList.contains('dark');
                    if (isDark) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                    syncThemeUI();
                }

                themeToggleBtn.addEventListener('click', function () {
                    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    if (prefersReduced) {
                        toggleTheme();
                        return;
                    }

                    themeToggleIcon.style.transform = 'rotate(180deg) scale(0.3)';

                    setTimeout(() => {
                        if (document.startViewTransition) {
                            const rect = themeToggleBtn.getBoundingClientRect();
                            const x = rect.left + rect.width / 2;
                            const y = rect.top + rect.height / 2;
                            const endRadius = Math.hypot(
                                Math.max(x, window.innerWidth - x),
                                Math.max(y, window.innerHeight - y)
                            );

                            document.documentElement.classList.add('theme-transitioning');
                            const transition = document.startViewTransition(() => {
                                toggleTheme();
                            });

                            transition.ready.then(() => {
                                document.documentElement.animate(
                                    {
                                        clipPath: [
                                            `circle(0px at ${x}px ${y}px)`,
                                            `circle(${endRadius}px at ${x}px ${y}px)`
                                        ]
                                    },
                                    {
                                        duration: 450,
                                        easing: 'ease-in-out',
                                        pseudoElement: '::view-transition-new(root)'
                                    }
                                );
                            });

                            transition.finished.finally(() => {
                                document.documentElement.classList.remove('theme-transitioning');
                            });
                        } else {
                            toggleTheme();
                        }

                        setTimeout(() => {
                            themeToggleIcon.style.transform = 'rotate(360deg) scale(1)';
                            setTimeout(() => {
                                themeToggleIcon.style.transition = 'none';
                                themeToggleIcon.style.transform = 'none';
                                setTimeout(() => {
                                    themeToggleIcon.style.transition = 'transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
                                }, 50);
                            }, 400);
                        }, 50);
                    }, 120);
                });
            }

            // Click-to-load Footer Google Maps
            const loadMapBtn = document.getElementById('load-footer-map-btn');
            const mapContainer = document.getElementById('footer-map-container');
            if (loadMapBtn && mapContainer) {
                loadMapBtn.addEventListener('click', function () {
                    mapContainer.className = 'relative h-52 rounded-xl overflow-hidden shadow-lg border border-white/15 bg-slate-900/40';
                    mapContainer.innerHTML = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3722.080211255413!2d106.39125117529709!3d21.10936808500497!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31357909df4b3bff%3A0xd8784721e55d91ca!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBTYW8gxJDhu48!5e0!3m2!1svi!2s!4v1757063624491!5m2!1svi!2s" class="w-full h-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bản đồ vị trí Trường Đại học Sao Đỏ"></iframe>';
                });
            }

            // Mobile quick-nav drawer
            const mobileNavToggle = document.getElementById('mobile-nav-toggle');
            const mobileNavDrawer = document.getElementById('mobile-nav-drawer');
            if (mobileNavToggle && mobileNavDrawer) {
                const closeMobileNav = () => {
                    mobileNavDrawer.classList.add('hidden');
                    mobileNavToggle.setAttribute('aria-expanded', 'false');
                    const icon = mobileNavToggle.querySelector('i');
                    if (icon) icon.className = 'bi bi-list text-lg';
                };

                mobileNavToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = mobileNavDrawer.classList.contains('hidden');
                    mobileNavDrawer.classList.toggle('hidden', !isHidden);
                    mobileNavToggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                    const icon = mobileNavToggle.querySelector('i');
                    if (icon) icon.className = isHidden ? 'bi bi-x-lg text-base' : 'bi bi-list text-lg';
                });

                mobileNavDrawer.querySelectorAll('.mobile-nav-link').forEach(link => {
                    link.addEventListener('click', closeMobileNav);
                });

                document.addEventListener('click', (e) => {
                    if (!mobileNavDrawer.classList.contains('hidden') && !mobileNavDrawer.contains(e.target) && !mobileNavToggle.contains(e.target)) {
                        closeMobileNav();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') closeMobileNav();
                });
            }
        });

        NProgress.start();
        window.addEventListener('load', () => NProgress.done());
        document.addEventListener('ajax:send', () => NProgress.start());
        document.addEventListener('ajax:complete', () => NProgress.done());
        if (window.jQuery) {
            $(document).on('ajaxStart', () => NProgress.start());
            $(document).on('ajaxStop', () => NProgress.done());
        }

        const header = document.querySelector('header.sticky-header');
        if (header) {
            const scrollProgressBar = document.getElementById('header-scroll-progress');
            let cachedHeaderHeight = header.offsetHeight || 64;
            let lastScrollY = Math.max(0, window.scrollY);
            let wasScrolled = lastScrollY > 40;
            let wasHidden = false;
            let scrollRafId = null;

            function measureHeaderDimensions() {
                cachedHeaderHeight = header.offsetHeight || 64;
                document.documentElement.style.setProperty('--header-height', `${cachedHeaderHeight}px`);
                document.documentElement.style.setProperty(
                    '--sticky-sidebar-top',
                    wasHidden ? '20px' : `${cachedHeaderHeight + 16}px`
                );
            }

            function applyHeaderScrollState() {
                scrollRafId = null;
                const currentScrollY = Math.max(0, window.scrollY);
                const delta = currentScrollY - lastScrollY;

                // Scrolled glass state
                const shouldBeScrolled = currentScrollY > 40;
                if (shouldBeScrolled !== wasScrolled) {
                    wasScrolled = shouldBeScrolled;
                    header.classList.toggle('scrolled', shouldBeScrolled);
                }

                // Hide / reveal with +/- 10px deadzone to eliminate trackpad jitter
                let nextHidden = wasHidden;
                if (currentScrollY <= 96) {
                    nextHidden = false;
                } else if (delta > 10 && currentScrollY > 140) {
                    nextHidden = true;
                } else if (delta < -10) {
                    nextHidden = false;
                }

                if (nextHidden !== wasHidden) {
                    wasHidden = nextHidden;
                    header.classList.toggle('header-hidden', nextHidden);
                    document.documentElement.classList.toggle('header-is-hidden', nextHidden);
                    document.documentElement.style.setProperty(
                        '--sticky-sidebar-top',
                        nextHidden ? '20px' : `${cachedHeaderHeight + 16}px`
                    );
                }

                // Smooth optical progress hairline
                if (scrollProgressBar) {
                    const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                    const ratio = Math.min(1, Math.max(0, currentScrollY / maxScroll));
                    scrollProgressBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
                }

                if (Math.abs(delta) > 10 || currentScrollY <= 96) {
                    lastScrollY = currentScrollY;
                }
            }

            measureHeaderDimensions();
            if (wasScrolled) header.classList.add('scrolled');

            window.addEventListener('resize', () => {
                measureHeaderDimensions();
                applyHeaderScrollState();
            }, { passive: true });

            window.addEventListener('load', () => {
                measureHeaderDimensions();
                applyHeaderScrollState();
            }, { passive: true });

            window.addEventListener('scroll', () => {
                if (!scrollRafId) {
                    scrollRafId = requestAnimationFrame(applyHeaderScrollState);
                }
            }, { passive: true });
        }

        // Global Lens Reveal Observer across all pages
        (function () {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let lensObserver = null;

            function markVisible(el) {
                if (!el || el.classList.contains('is-visible') || el.classList.contains('lens-done')) return;
                el.classList.add('is-visible');
                el.addEventListener('transitionend', function onEnd(e) {
                    if (e.target === el && e.propertyName === 'transform') {
                        el.classList.remove('lens-reveal', 'is-visible');
                        el.classList.add('lens-done');
                        el.removeEventListener('transitionend', onEnd);
                    }
                });
            }

            window.revealLensIn = function (root) {
                const scope = root || document;
                const items = Array.from(scope.querySelectorAll('.lens-reveal'));
                if (!items.length) return;

                if (prefersReduced) {
                    items.forEach(markVisible);
                    return;
                }

                function trigger() {
                    items.forEach(el => {
                        if (lensObserver) lensObserver.unobserve(el);
                        void el.offsetWidth;
                    });
                    requestAnimationFrame(() => {
                        items.forEach(markVisible);
                    });
                }

                if (document.documentElement.classList.contains('no-splash') || sessionStorage.getItem('splash_shown')) {
                    trigger();
                } else {
                    document.addEventListener('splashDismissed', trigger, { once: true });
                    setTimeout(trigger, 3800);
                }
            };

            document.addEventListener('DOMContentLoaded', function () {
                const targets = document.querySelectorAll('.lens-reveal');
                if (!targets.length) return;

                if (prefersReduced || !('IntersectionObserver' in window)) {
                    targets.forEach(markVisible);
                    return;
                }

                function startObserver() {
                    if (lensObserver) return;
                    lensObserver = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                markVisible(entry.target);
                                lensObserver.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.06, rootMargin: '0px 0px -20px 0px' });

                    document.querySelectorAll('.lens-reveal').forEach(el => lensObserver.observe(el));
                }

                if (document.documentElement.classList.contains('no-splash') || sessionStorage.getItem('splash_shown')) {
                    requestAnimationFrame(startObserver);
                } else {
                    document.addEventListener('splashDismissed', startObserver, { once: true });
                    setTimeout(startObserver, 3800);
                }
            });
        })();

        // Shared iOS Numeric Roll Helper
        (function () {
            function parseComparableValue(str) {
                const text = String(str).trim();
                const timerMatch = text.match(/^(\d+):(\d{2})$/);
                if (timerMatch) {
                    return parseInt(timerMatch[1], 10) * 60 + parseInt(timerMatch[2], 10);
                }
                const num = parseFloat(text.replace(/[^\d.-]/g, ''));
                return Number.isNaN(num) ? 0 : num;
            }

            function splitNumericSuffix(str) {
                const text = String(str);
                const match = text.match(/^(.*?)([^0-9:]*)$/);
                return match ? [match[1], match[2]] : [text, ''];
            }

            window.updateNumberWithAnimation = function ($elOrEl, newText) {
                if (!$elOrEl) return;
                const el = $elOrEl.jquery ? $elOrEl[0] : $elOrEl;
                if (!el) return;

                const targetText = String(newText);
                const oldText = el.getAttribute('data-ios-value') ?? el.textContent ?? '';

                if (oldText === targetText) return;
                el.setAttribute('data-ios-value', targetText);

                const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (prefersReduced || !oldText.trim()) {
                    el.textContent = targetText;
                    return;
                }

                const isIncreasing = parseComparableValue(targetText) >= parseComparableValue(oldText);
                const dirClass = isIncreasing ? 'is-up' : 'is-down';

                const [oldBody] = splitNumericSuffix(oldText);
                const [newBody, newSuffix] = splitNumericSuffix(targetText);
                const offset = oldBody.length - newBody.length;

                const fragment = document.createDocumentFragment();

                for (let i = 0; i < newBody.length; i++) {
                    const newChar = newBody[i];
                    const oldIdx = i + offset;
                    const oldChar = oldIdx >= 0 && oldIdx < oldBody.length ? oldBody[oldIdx] : '';

                    if (/\d/.test(newChar) && oldChar !== newChar) {
                        const slot = document.createElement('span');
                        slot.className = 'ios-num-slot';

                        const track = document.createElement('span');
                        track.className = `ios-num-track ${dirClass}`;
                        track.setAttribute('data-prev', oldChar);

                        const curr = document.createElement('span');
                        curr.className = 'ios-num-curr';
                        curr.textContent = newChar;

                        track.appendChild(curr);
                        slot.appendChild(track);
                        fragment.appendChild(slot);
                    } else {
                        const staticSpan = document.createElement('span');
                        staticSpan.className = 'ios-num-static';
                        staticSpan.textContent = newChar;
                        fragment.appendChild(staticSpan);
                    }
                }

                if (newSuffix) {
                    const suffixSpan = document.createElement('span');
                    suffixSpan.className = 'ios-num-static';
                    suffixSpan.textContent = newSuffix;
                    fragment.appendChild(suffixSpan);
                }

                if (!el.classList.contains('progress-bar-dynamic')) {
                    el.classList.add('ios-num-inline');
                }

                el.textContent = '';
                el.appendChild(fragment);
            };
        })();

        // Back-to-top floating button visibility
        document.addEventListener('DOMContentLoaded', function () {
            const backTopBtn = document.getElementById('back-to-top-btn');
            if (!backTopBtn) return;

            function toggleBackTop() {
                const show = window.scrollY > 480;
                backTopBtn.classList.toggle('opacity-0', !show);
                backTopBtn.classList.toggle('translate-y-4', !show);
                backTopBtn.classList.toggle('pointer-events-none', !show);
            }

            toggleBackTop();
            window.addEventListener('scroll', toggleBackTop, { passive: true });
            backTopBtn.addEventListener('click', function () {
                const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
            });
        });
    </script>

    <button type="button" id="back-to-top-btn"
        class="fixed bottom-5 right-5 z-40 min-h-[44px] min-w-[44px] w-11 h-11 rounded-full bg-[#174a7e]/90 hover:bg-[#1f66b3] dark:bg-slate-800/90 dark:hover:bg-slate-700 text-white border border-white/20 dark:border-slate-600/80 shadow-lg backdrop-blur-md flex items-center justify-center transition-all duration-300 opacity-0 translate-y-4 pointer-events-none cursor-pointer"
        aria-label="Lên đầu trang" title="Lên đầu trang">
        <i class="bi bi-arrow-up text-lg" aria-hidden="true"></i>
    </button>

    <!-- PWA Install Banner -->
    <div id="pwa-install-banner"
        class="fixed bottom-4 left-4 right-4 sm:right-auto sm:left-4 z-[100] max-w-md transition-all duration-500 transform translate-y-full opacity-0 hidden">
        <div
            class="glass-effect p-5 rounded-xl shadow-lg flex items-start gap-4 border border-slate-200/60 dark:border-white/10">
            <div class="text-2xl text-emerald-500 mt-1 flex-shrink-0">
                <i class="bi bi-download" aria-hidden="true"></i>
            </div>
            <div class="flex-1">
                <h6 class="font-bold text-slate-800 dark:text-white text-sm mb-1">Cài đặt ứng dụng</h6>
                <p class="text-xs text-slate-600 dark:text-slate-300 mb-3 leading-relaxed">
                    Cài đặt ứng dụng Khảo sát trực tuyến SDU để truy cập nhanh chóng và có trải nghiệm tốt nhất.
                </p>
                <div class="flex justify-end gap-2">
                    <button type="button" id="pwa-banner-dismiss"
                        class="px-3.5 py-2 bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-lg hover:bg-slate-300 dark:hover:bg-slate-600 transition cursor-pointer">
                        Để sau
                    </button>
                    <button type="button" id="pwa-banner-install"
                        class="px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700 transition cursor-pointer">
                        Cài đặt
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- PWA iOS Install Popup -->
    <div id="pwa-ios-popup"
        class="fixed bottom-4 left-4 right-4 sm:right-auto sm:left-4 z-[100] max-w-sm transition-all duration-500 transform translate-y-full opacity-0 hidden">
        <div class="glass-effect p-5 rounded-xl shadow-lg border border-slate-200/60 dark:border-white/10">
            <div class="flex justify-between items-start mb-2">
                <h6 class="font-bold text-slate-800 dark:text-white text-sm">Cài đặt trên iOS</h6>
                <button type="button" id="pwa-ios-dismiss" aria-label="Đóng hướng dẫn cài đặt"
                    class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-500 hover:text-slate-700 dark:text-slate-300 dark:hover:text-white cursor-pointer">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
            <p class="text-xs text-slate-600 dark:text-slate-300 mb-3 leading-relaxed">
                Để cài đặt ứng dụng <strong>Khảo sát trực tuyến SDU</strong> lên iPhone/iPad:
            </p>
            <ol class="text-xs text-slate-700 dark:text-slate-200 space-y-2 list-decimal pl-4">
                <li>Mở trang web này bằng trình duyệt <strong>Safari</strong>.</li>
                <li>Bấm nút <strong>Chia sẻ</strong> <i class="bi bi-box-arrow-up text-blue-500" aria-hidden="true"></i> ở dưới màn hình.</li>
                <li>Cuộn xuống và chọn <strong>Thêm vào MH chính</strong> <i class="bi bi-plus-square" aria-hidden="true"></i>.</li>
            </ol>
        </div>
    </div>

    @stack('scripts')

    <script>
        // Hàm hiển thị thông báo dùng chung cho các trang khảo sát
        function alert(type, title, message) {
            if (arguments.length === 1) {
                message = type;
                type = 'danger';
                title = 'Thông báo';
            } else {
                type = type != null ? type : 'success';
                title = title != null ? title : 'Thông báo';
            }
            const alertClass = type === 'success' ? 'bg-emerald-600 text-white shadow-emerald-500/20' : 'bg-rose-600 text-white shadow-rose-500/20';
            const iconClass = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';

            let toastContainer = document.getElementById('custom-toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'custom-toast-container';
                document.body.appendChild(toastContainer);
            }

            const toastId = 'toast-' + Date.now() + Math.floor(Math.random() * 10000);
            const toastHtml = `
                <div id="${toastId}" class="${alertClass} px-4 py-3 rounded-xl shadow-xl mb-3 flex items-center justify-between border border-white/10 w-full transition-all duration-300 transform translate-y-0 opacity-100" role="alert">
                    <div class="flex items-center gap-3">
                        <i class="bi ${iconClass} text-lg flex-shrink-0" aria-hidden="true"></i>
                        <div class="text-sm font-medium text-left leading-snug">
                            <strong>${title}:</strong> ${message}
                        </div>
                    </div>
                    <button type="button" class="btn-close-toast text-white/70 hover:text-white transition-colors ml-4 text-lg flex-shrink-0 cursor-pointer" aria-label="Đóng thông báo">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
            `;

            toastContainer.insertAdjacentHTML('beforeend', toastHtml);

            const toastElem = document.getElementById(toastId);
            toastElem.querySelector('.btn-close-toast').onclick = function () {
                toastElem.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toastElem.remove(), 300);
            };

            setTimeout(() => {
                if (toastElem) {
                    toastElem.classList.add('opacity-0', 'translate-y-2');
                    setTimeout(() => { if (toastElem) toastElem.remove(); }, 300);
                }
            }, 5000);
        }
    </script>

    <!-- PWA Service Worker & Install Logic -->
    <script>
        let deferredPrompt;
        const installBtn = document.getElementById('pwa-install-btn');
        const installBanner = document.getElementById('pwa-install-banner');
        const bannerDismiss = document.getElementById('pwa-banner-dismiss');
        const bannerInstall = document.getElementById('pwa-banner-install');
        const iosPopup = document.getElementById('pwa-ios-popup');
        const iosDismiss = document.getElementById('pwa-ios-dismiss');

        const isIOS = (navigator.userAgent.includes("Mac") && "ontouchend" in document) || /iPad|iPhone|iPod/.test(navigator.userAgent);
        const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;

        if (isIOS && !isStandalone) {
            if (installBtn) {
                installBtn.classList.remove('hidden');
                installBtn.classList.add('inline-flex');
                installBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    showIOSPopup();
                });
            }
        }

        if (iosDismiss) {
            iosDismiss.addEventListener('click', () => {
                dismissIOSPopup();
                localStorage.setItem('pwa_ios_dismissed', 'true');
            });
        }

        function showIOSPopup() {
            if (iosPopup) {
                iosPopup.classList.remove('hidden');
                setTimeout(() => {
                    iosPopup.classList.remove('translate-y-full', 'opacity-0');
                }, 50);
            }
        }

        function dismissIOSPopup() {
            if (iosPopup) {
                iosPopup.classList.add('opacity-0', 'translate-y-full');
                setTimeout(() => {
                    iosPopup.classList.add('hidden');
                }, 500);
            }
        }

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Service Worker registered successfully:', reg.scope))
                    .catch(err => console.error('Service Worker registration failed:', err));
            });
        }

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;

            if (installBtn) {
                installBtn.classList.remove('hidden');
                installBtn.classList.add('inline-flex');
            }

            if (installBanner && localStorage.getItem('pwa_prompt_dismissed') !== 'true') {
                installBanner.classList.remove('hidden');
                setTimeout(() => {
                    installBanner.classList.remove('translate-y-full', 'opacity-0');
                }, 1500);
            }
        });

        if (installBtn) {
            installBtn.addEventListener('click', () => {
                triggerInstall();
            });
        }

        if (bannerInstall) {
            bannerInstall.addEventListener('click', () => {
                triggerInstall();
            });
        }

        if (bannerDismiss) {
            bannerDismiss.addEventListener('click', () => {
                dismissBanner();
                localStorage.setItem('pwa_prompt_dismissed', 'true');
            });
        }

        function triggerInstall() {
            if (!deferredPrompt) return;
            dismissBanner();
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then((choiceResult) => {
                if (choiceResult.outcome === 'accepted') {
                    if (installBtn) {
                        installBtn.classList.add('hidden');
                        installBtn.classList.remove('inline-flex');
                    }
                }
                deferredPrompt = null;
            });
        }

        function dismissBanner() {
            if (installBanner) {
                installBanner.classList.add('opacity-0', 'translate-y-full');
                setTimeout(() => {
                    installBanner.classList.add('hidden');
                }, 500);
            }
        }

        window.addEventListener('appinstalled', () => {
            if (installBtn) {
                installBtn.classList.add('hidden');
                installBtn.classList.remove('inline-flex');
            }
            dismissBanner();
        });
    </script>
</body>

</html>
