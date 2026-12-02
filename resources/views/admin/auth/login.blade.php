<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Quản trị - Hệ thống khảo sát</title>

    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteKey = env('RECAPTCHA_SITE_KEY');
        if (in_array(request()->ip(), ['127.0.0.1', '::1']) || in_array(request()->getHost(), ['localhost', '127.0.0.1'])) {
            if (empty($siteKey) || (!str_starts_with($siteKey, '1x') && !str_starts_with($siteKey, '2x') && !str_starts_with($siteKey, '3x'))) {
                $siteKey = '1x00000000000000000000AA';
            }
        }
    @endphp
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --surface-page: #f1f5f9;
            --surface-card: #ffffff;
            --surface-input: #f8fafc;
            --border-subtle: #e2e8f0;
            --text-main: #0f172a;
            --text-sub: #475569;
            --text-muted: #64748b;
            --brand-primary: #1f66b3;
            --brand-hover: #174a7e;
        }

        html.dark {
            --surface-page: #060d1b;
            --surface-card: #0f172a;
            --surface-input: rgba(30, 41, 59, 0.72);
            --border-subtle: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-sub: #cbd5e1;
            --text-muted: #94a3b8;
            --brand-primary: #2563eb;
            --brand-hover: #1d4ed8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Be Vietnam Pro', system-ui, -apple-system, sans-serif;
            background-color: var(--surface-page);
            color: var(--text-main);
            min-height: 100svh;
            margin: 0;
            display: flex;
        }

        .portal-shell {
            width: 100%;
            min-height: 100svh;
            display: grid;
            grid-template-columns: 1fr;
        }

        @media (min-width: 992px) {
            .portal-shell {
                grid-template-columns: 1.18fr 0.82fr;
            }
        }

        /* Left Architectural Campus Panel */
        .portal-hero {
            position: relative;
            display: none;
            flex-direction: column;
            justify-content: flex-end;
            padding: 3rem 3.5rem;
            overflow: hidden;
            background: #0b1c36;
            color: #ffffff;
        }

        @media (min-width: 992px) {
            .portal-hero {
                display: flex;
            }
        }

        .portal-hero-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: 55% 30%;
            transform: scale(1.03);
            filter: saturate(1.06);
        }

        .portal-hero-scrim {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(8, 17, 34, 0.25) 0%, rgba(8, 17, 34, 0.52) 58%, rgba(6, 13, 27, 0.94) 100%),
                linear-gradient(90deg, rgba(11, 28, 54, 0.85) 0%, rgba(11, 28, 54, 0.48) 65%, rgba(11, 28, 54, 0.28) 100%);
        }

        .portal-hero-content {
            position: relative;
            z-index: 2;
        }

        /* Right Form Panel */
        .portal-form-pane {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            background-color: var(--surface-page);
        }

        .theme-switch-btn {
            position: absolute;
            top: 1.25rem;
            right: 1.25rem;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            color: var(--text-sub);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .theme-switch-btn:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }

        .login-wrapper {
            width: 100%;
            max-width: 430px;
            animation: cardFocusIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes cardFocusIn {
            from {
                opacity: 0;
                transform: translateY(12px) scale(1.02);
                filter: blur(4px);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        .login-card {
            background: var(--surface-card);
            border-radius: 1.35rem;
            box-shadow: 0 24px 60px -20px rgba(15, 23, 42, 0.16);
            padding: 2.25rem 2rem;
            border: 1px solid var(--border-subtle);
        }

        html.dark .login-card {
            box-shadow: 0 24px 60px -16px rgba(0, 0, 0, 0.55);
        }

        .logo-section {
            width: 68px;
            height: 68px;
            margin: 0 auto 1.15rem;
            border-radius: 50%;
            background: #ffffff;
            padding: 6px;
            display: grid;
            place-items: center;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.1);
        }

        .logo-section img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .login-header h3 {
            font-weight: 800;
            color: var(--text-main);
            font-size: 1.4rem;
            letter-spacing: -0.02em;
            margin-bottom: 0.35rem;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 0;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-sub);
            font-size: 0.85rem;
            margin-bottom: 0.4rem;
        }

        .form-control,
        .input-group-text,
        .btn-login,
        #togglePassword {
            height: 46px;
        }

        .form-control {
            background-color: var(--surface-input) !important;
            border: 1px solid var(--border-subtle) !important;
            color: var(--text-main) !important;
            padding: 0.5rem 0.9rem;
            font-size: 0.92rem;
            box-shadow: none !important;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .input-group-text {
            background-color: var(--surface-input) !important;
            color: var(--text-muted) !important;
            border: 1px solid var(--border-subtle) !important;
        }

        #togglePassword {
            background-color: var(--surface-input) !important;
            border: 1px solid var(--border-subtle) !important;
            color: var(--text-muted) !important;
        }

        .form-control:focus {
            background-color: var(--surface-card) !important;
            border-color: var(--brand-primary) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18) !important;
        }

        .input-error {
            border-color: #ef4444 !important;
        }

        .input-error:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.18) !important;
        }

        .form-control::placeholder {
            color: var(--text-muted);
            opacity: 0.75;
        }

        .btn-login {
            background: var(--brand-primary);
            color: #ffffff;
            border: none;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.95rem;
            width: 100%;
            transition: background-color 0.2s ease, transform 0.15s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 22px -8px rgba(37, 99, 235, 0.5);
        }

        .btn-login:hover {
            background: var(--brand-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-login:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
        }

        .recaptcha-container {
            display: flex;
            justify-content: center;
            margin: 1.25rem 0;
            min-height: 70px;
            transform: scale(0.95);
            transform-origin: center;
        }

        .back-link {
            text-align: center;
            margin-top: 1.35rem;
        }

        .back-link a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-link a:hover {
            color: var(--brand-primary);
        }

        .footer-text {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.78rem;
            margin-top: 1.25rem;
        }
    </style>
</head>
<body>
    <div class="portal-shell">
        {{-- Left Architectural Brand Panel --}}
        <aside class="portal-hero" aria-hidden="true">
            <img src="{{ asset('image/img_sdu.jpg') }}" alt="Khuôn viên Trường Đại học Sao Đỏ" class="portal-hero-img">
            <div class="portal-hero-scrim"></div>

            <div class="portal-hero-content mt-auto" style="max-width: 480px;">
                <div class="text-uppercase fw-bold mb-2" style="font-size: 0.78rem; letter-spacing: 0.14em; color: rgba(186, 230, 253, 0.9);">
                    Trường Đại học Sao Đỏ
                </div>
                <h1 class="fw-bold mb-2" style="font-size: 2.25rem; line-height: 1.15; letter-spacing: -0.025em; color: #ffffff;">
                    Hệ thống Khảo sát Trực tuyến
                </h1>
                <p class="mb-0" style="color: rgba(226, 232, 240, 0.84); font-size: 0.96rem; line-height: 1.6;">
                    Khu vực quản trị đợt khảo sát, mẫu câu hỏi và tổng hợp báo cáo.
                </p>
            </div>
        </aside>

        {{-- Right Login Form Pane --}}
        <main class="portal-form-pane">
            <button type="button" id="loginThemeToggle" class="theme-switch-btn" aria-label="Đổi chế độ sáng/tối" title="Đổi chế độ sáng/tối">
                <i class="bi bi-moon-fill" id="loginThemeIcon"></i>
            </button>

            <div class="login-wrapper">
                <div class="login-card">
                    <div class="logo-section">
                        <img src="/image/logo.png" alt="Logo Trường Đại học Sao Đỏ">
                    </div>

                    <div class="login-header text-center mb-4">
                        <h3>Đăng nhập Quản trị</h3>
                        <p>Hệ thống Khảo sát Trực tuyến · SDU</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger border-0 small p-3 text-center mb-4 rounded-3 bg-danger bg-opacity-10 text-danger fade show">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="/login" id="loginForm">
                        @csrf
                        <div class="mb-3">
                            <label for="tendangnhap" class="form-label">Tên đăng nhập</label>
                            <div class="input-group">
                                <span class="input-group-text {{ $errors->any() ? 'input-error bg-danger bg-opacity-10 text-danger' : '' }}"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control {{ $errors->any() ? 'input-error' : '' }}" id="tendangnhap" name="tendangnhap" value="{{ old('tendangnhap') }}" placeholder="Nhập tên đăng nhập" required autofocus autocomplete="username">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="matkhau" class="form-label">Mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text {{ $errors->any() ? 'input-error bg-danger bg-opacity-10 text-danger' : '' }}"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control border-end-0 {{ $errors->any() ? 'input-error' : '' }}" id="matkhau" name="matkhau" placeholder="Nhập mật khẩu" required autocomplete="current-password">
                                <button class="btn btn-outline-secondary border-start-0 {{ $errors->any() ? 'input-error' : '' }}" type="button" id="togglePassword" tabindex="-1" aria-label="Hiện hoặc ẩn mật khẩu">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="recaptcha-container">
                            <div class="cf-turnstile" data-sitekey="{{ $siteKey }}" data-response-field-name="g-recaptcha-response"></div>
                        </div>

                        <button type="submit" class="btn btn-login" id="loginBtn">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                        </button>
                    </form>

                    <div class="back-link">
                        <a href="{{ route('khao-sat.index') }}">
                            <i class="bi bi-arrow-left me-1"></i> Quay lại trang chủ khảo sát
                        </a>
                    </div>
                </div>

                <div class="footer-text">
                    &copy; {{ date('Y') }} Trường Đại học Sao Đỏ.
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            const themeBtn = document.getElementById('loginThemeToggle');
            const themeIcon = document.getElementById('loginThemeIcon');

            function syncLoginThemeIcon() {
                if (!themeIcon) return;
                const isDark = document.documentElement.classList.contains('dark');
                themeIcon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
            }

            syncLoginThemeIcon();

            if (themeBtn) {
                themeBtn.addEventListener('click', () => {
                    const isDark = document.documentElement.classList.contains('dark');
                    document.documentElement.classList.toggle('dark', !isDark);
                    localStorage.setItem('theme', isDark ? 'light' : 'dark');
                    syncLoginThemeIcon();
                });
            }
        })();

        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('matkhau');
            const icon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
            passwordInput.focus();
        });

        const CSRF_STALE_MS = 10 * 60 * 1000;
        const CSRF_KEEPALIVE_MS = 15 * 60 * 1000;
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        let lastTokenRefreshAt = Date.now();
        let refreshInFlight = null;

        function setSubmitLoading(loading) {
            loginBtn.disabled = loading;
            loginBtn.innerHTML = loading
                ? '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Đang đăng nhập...'
                : '<i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập';
        }

        function refreshCsrfToken() {
            if (refreshInFlight) return refreshInFlight;

            const controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
            const timeoutId = controller ? setTimeout(() => controller.abort(), 4000) : null;

            refreshInFlight = fetch('/refresh-csrf-token', {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                signal: controller ? controller.signal : undefined,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(res => (res.ok ? res.json() : null))
                .then(data => {
                    if (data && data.csrf_token) {
                        const tokenInput = loginForm.querySelector('input[name="_token"]');
                        if (tokenInput) tokenInput.value = data.csrf_token;
                        const metaTag = document.querySelector('meta[name="csrf-token"]');
                        if (metaTag) metaTag.setAttribute('content', data.csrf_token);
                        lastTokenRefreshAt = Date.now();
                    }
                })
                .catch(() => {})
                .finally(() => {
                    if (timeoutId) clearTimeout(timeoutId);
                    refreshInFlight = null;
                });

            return refreshInFlight;
        }

        // Trigger SW update if an older cached SW is installed at root scope
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistration().then(reg => {
                if (reg) reg.update();
            }).catch(() => {});
        }

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                setSubmitLoading(false);
                refreshCsrfToken();
            }
        });

        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible' && (Date.now() - lastTokenRefreshAt >= CSRF_STALE_MS)) {
                refreshCsrfToken();
            }
        });

        setInterval(function () {
            if (document.visibilityState === 'visible') {
                refreshCsrfToken();
            }
        }, CSRF_KEEPALIVE_MS);

        // Form submission state (+ silent CSRF refresh if the login tab sat open idle)
        loginForm.addEventListener('submit', function (e) {
            if (Date.now() - lastTokenRefreshAt >= CSRF_STALE_MS) {
                e.preventDefault();
                setSubmitLoading(true);
                refreshCsrfToken().finally(() => {
                    HTMLFormElement.prototype.submit.call(loginForm);
                });
                return;
            }
            setSubmitLoading(true);
        });
    </script>
</body>
</html>
