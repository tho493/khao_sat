<!DOCTYPE html>
<html lang="vi">

<head>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
            } else {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $currentStatusCode = $statusCode ?? 500;
        if (isset($exception)) {
            if (method_exists($exception, 'getStatusCode')) {
                $currentStatusCode = $exception->getStatusCode();
            } elseif (method_exists($exception, 'getCode') && $exception->getCode()) {
                $currentStatusCode = $exception->getCode();
            }
        }
        $currentStatusCode = (int) $currentStatusCode ?: 500;

        $messages = [
            400 => 'Yêu cầu không hợp lệ',
            401 => 'Chưa xác thực truy cập',
            403 => 'Truy cập bị từ chối',
            404 => 'Không tìm thấy trang',
            405 => 'Phương thức không được phép',
            419 => 'Phiên làm việc đã hết hạn',
            422 => 'Dữ liệu gửi lên không hợp lệ',
            429 => 'Thao tác quá nhanh, vui lòng đợi',
            500 => 'Lỗi máy chủ nội bộ',
            502 => 'Cổng kết nối tạm thời gián đoạn',
            503 => 'Hệ thống đang bảo trì hoặc quá tải',
            504 => 'Hết thời gian phản hồi máy chủ',
        ];
        $errorTitle = $message ?? ($messages[$currentStatusCode] ?? 'Đã xảy ra sự cố không mong muốn');

        $iconClass = match (true) {
            $currentStatusCode === 419 => 'bi-clock-history',
            $currentStatusCode === 403 || $currentStatusCode === 401 => 'bi-shield-lock-fill',
            $currentStatusCode === 404 => 'bi-compass',
            $currentStatusCode >= 500 => 'bi-hdd-network-fill',
            default => 'bi-exclamation-triangle-fill',
        };

        $detailText = match (true) {
            $currentStatusCode === 419 => 'Phiên làm việc đã hết hạn do mở trang quá lâu hoặc trình duyệt xóa cookie phiên. Hãy tải lại trang để lấy mã bảo mật mới.',
            $currentStatusCode >= 500 => 'Hệ thống gặp sự cố trong lúc xử lý yêu cầu. Dữ liệu đã gửi trước đó không bị ảnh hưởng, bạn vui lòng thử lại sau ít phút.',
            $currentStatusCode === 403 => 'Bạn không có quyền truy cập vào tài nguyên hoặc chức năng này.',
            $currentStatusCode === 404 => 'Đường dẫn bạn truy cập không tồn tại, đã đổi tên hoặc đợt khảo sát đã được gỡ bỏ.',
            default => $message ?? 'Vui lòng tải lại trang hoặc quay về danh sách khảo sát đang mở.',
        };
    @endphp
    <title>Lỗi {{ $currentStatusCode }} - Hệ thống khảo sát</title>
    <meta name="description" content="Đã xảy ra lỗi {{ $currentStatusCode }} trong quá trình xử lý yêu cầu.">
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bg-top: #eff6ff;
            --bg-bottom: #f8fafc;
            --card-bg: rgba(255, 255, 255, 0.9);
            --card-border: rgba(15, 23, 42, 0.08);
            --text-main: #0f172a;
            --text-sub: #475569;
            --accent-bg: rgba(239, 68, 68, 0.1);
            --accent-fg: #dc2626;
            --accent-border: rgba(239, 68, 68, 0.25);
            --detail-bg: #f8fafc;
            --detail-border: #e2e8f0;
            --brand: #1f66b3;
            --brand-hover: #174a7e;
        }

        html.dark {
            --bg-top: #0b1c36;
            --bg-bottom: #060d1b;
            --card-bg: rgba(15, 23, 42, 0.84);
            --card-border: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-sub: #cbd5e1;
            --accent-bg: rgba(248, 113, 113, 0.14);
            --accent-fg: #fca5a5;
            --accent-border: rgba(248, 113, 113, 0.28);
            --detail-bg: rgba(30, 41, 59, 0.7);
            --detail-border: rgba(255, 255, 255, 0.08);
            --brand: #2563eb;
            --brand-hover: #1d4ed8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100svh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            font-family: "Be Vietnam Pro", system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at top right, var(--bg-top), var(--bg-bottom));
            color: var(--text-main);
        }

        .error-card {
            width: 100%;
            max-width: 560px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 36px 28px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.28);
            text-align: center;
            animation: cardFocusIn 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes cardFocusIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(1.03);
                filter: blur(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
                filter: blur(0);
            }
        }

        .error-icon-wrap {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            border-radius: 18px;
            background: var(--accent-bg);
            border: 1px solid var(--accent-border);
            color: var(--accent-fg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            background: var(--accent-bg);
            border: 1px solid var(--accent-border);
            color: var(--accent-fg);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-variant-numeric: tabular-nums;
            margin-bottom: 12px;
        }

        h1 {
            margin: 0 0 12px;
            font-size: clamp(1.35rem, 3vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.25;
        }

        .detail-box {
            margin: 18px 0 22px;
            padding: 16px 18px;
            border-radius: 14px;
            background: var(--detail-bg);
            border: 1px solid var(--detail-border);
            border-left: 4px solid var(--accent-fg);
            color: var(--text-sub);
            font-size: 14px;
            line-height: 1.65;
            text-align: left;
        }

        .redirect-note {
            font-size: 13px;
            color: var(--text-sub);
            margin: 0 0 22px;
        }

        #countdown {
            font-weight: 800;
            color: var(--brand);
            font-variant-numeric: tabular-nums;
        }

        html.dark #countdown {
            color: #38bdf8;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-primary,
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            font-family: inherit;
            cursor: pointer;
            transition: transform 0.18s ease, background-color 0.18s ease;
        }

        .btn-primary {
            background: var(--brand);
            color: #ffffff;
            border: none;
            box-shadow: 0 10px 22px -8px rgba(31, 102, 179, 0.5);
        }

        .btn-primary:hover {
            background: var(--brand-hover);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--detail-border);
        }

        .btn-secondary:hover {
            background: var(--detail-bg);
        }

        .brand-foot {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px solid var(--detail-border);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--text-sub);
        }

        .brand-foot img {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }
    </style>
</head>

<body>
    <main class="error-card" role="main">
        <div class="error-icon-wrap" aria-hidden="true">
            <i class="bi {{ $iconClass }}"></i>
        </div>

        <div class="status-chip">
            <span>HTTP {{ $currentStatusCode }}</span>
        </div>

        <h1>{{ $errorTitle }}</h1>

        <div class="detail-box">
            {{ $detailText }}
        </div>

        <p class="redirect-note" id="redirect-status">
            Tự động chuyển về trang chủ sau <span id="countdown">5</span> giây...
        </p>

        <div class="actions">
            <a href="{{ url('/') }}" class="btn-primary">
                <i class="bi bi-house-door-fill" aria-hidden="true"></i>
                <span>Về trang chủ ngay</span>
            </a>
            <button type="button" class="btn-secondary" onclick="window.location.reload()">
                <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                <span>Tải lại trang</span>
            </button>
        </div>

        <div class="brand-foot">
            <img src="{{ asset('image/logo.png') }}" alt="Logo SDU">
            <span>Hệ thống khảo sát trực tuyến · Trường Đại học Sao Đỏ</span>
        </div>
    </main>

    <script>
        (function () {
            let countdown = 5;
            const countdownEl = document.getElementById('countdown');
            const statusCode = {{ $currentStatusCode }};
            const isIosSafari = /iPhone|iPad|iPod/i.test(navigator.userAgent) && /Safari/i.test(navigator.userAgent);

            if (statusCode === 419 && isIosSafari) {
                tryRefreshToken();
            } else {
                startCountdown();
            }

            function tryRefreshToken() {
                fetch('/refresh-csrf-token', {
                    method: 'GET',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.csrf_token) {
                            const metaTag = document.querySelector('meta[name="csrf-token"]');
                            if (metaTag) {
                                metaTag.setAttribute('content', data.csrf_token);
                            }
                            setTimeout(() => window.location.reload(), 1000);
                        } else {
                            startCountdown();
                        }
                    })
                    .catch(() => startCountdown());
            }

            function startCountdown() {
                const interval = setInterval(() => {
                    countdown--;
                    if (countdownEl) {
                        countdownEl.textContent = Math.max(0, countdown);
                    }
                    if (countdown <= 0) {
                        clearInterval(interval);
                        window.location.href = '{{ url('/') }}';
                    }
                }, 1000);
            }
        })();
    </script>
</body>

</html>
