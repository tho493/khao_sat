<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Hệ thống khảo sát</title>

    <!-- PWA -->
    <meta name="theme-color" content="#1e40af">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
    <style>
        /* View Transitions API styles for circular theme transition */
        ::view-transition-old(root),
        ::view-transition-new(root) {
            animation: none;
            mix-blend-mode: normal;
        }

        ::view-transition-old(root) {
            z-index: 1;
        }

        ::view-transition-new(root) {
            z-index: 9999;
        }
    </style>
    @stack('styles')
    <!-- CSS NProgress -->
    <link rel="stylesheet" href="https://unpkg.com/nprogress@0.2.0/nprogress.css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="/css/admin.css">
</head>

<body>

    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}"
                    class="d-flex align-items-center text-decoration-none components w-100">
                    <img src="/image/logo.png" alt="Logo"
                        style="height: 36px; width: 36px; min-width: 36px; object-fit: contain;">
                    <!-- <span class="logo-text fs-5 fw-bold text-dark">Survey SDU</span> -->
                </a>
            </div>

            <ul class="list-unstyled components">
                <li>
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi {{ request()->routeIs('admin.dashboard') ? 'bi-grid-fill' : 'bi-grid' }}"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.mau-khao-sat.index') }}"
                        class="{{ request()->routeIs('admin.mau-khao-sat.*') ? 'active' : '' }}">
                        <i
                            class="bi {{ request()->routeIs('admin.mau-khao-sat.*') ? 'bi-file-earmark-text-fill' : 'bi-file-earmark-text' }}"></i>
                        <span>Mẫu khảo sát</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.dot-khao-sat.index') }}"
                        class="{{ request()->routeIs('admin.dot-khao-sat.*') ? 'active' : '' }}">
                        <i
                            class="bi {{ request()->routeIs('admin.dot-khao-sat.*') ? 'bi-calendar-check-fill' : 'bi-calendar-check' }}"></i>
                        <span>Đợt khảo sát</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.bao-cao.index') }}"
                        class="{{ request()->routeIs('admin.bao-cao.*') ? 'active' : '' }}">
                        <i
                            class="bi {{ request()->routeIs('admin.bao-cao.*') ? 'bi-bar-chart-fill' : 'bi-bar-chart-line' }}"></i>
                        <span>Báo cáo</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.data-source.index') }}"
                        class="{{ request()->routeIs('admin.data-source.*') ? 'active' : '' }}"
                        title="Câu hỏi tùy chỉnh">
                        <i
                            class="bi {{ request()->routeIs('admin.data-source.*') ? 'bi-database-fill' : 'bi-database' }}"></i>
                        <span>Câu hỏi tùy chỉnh</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.nam-hoc.index') }}"
                        class="{{ request()->routeIs('admin.nam-hoc.*') ? 'active' : '' }}" title="Năm học">
                        <i
                            class="bi {{ request()->routeIs('admin.nam-hoc.*') ? 'bi-calendar3-fill' : 'bi-calendar3' }}"></i>
                        <span>Năm học</span>
                    </a>
                </li>
                <hr class="my-2" style="border-color: rgba(0,0,0,0.05); margin: 8px 12px;">
                <li>
                    <a href="{{ route('admin.users.index') }}"
                        class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi {{ request()->routeIs('admin.users.*') ? 'bi-people-fill' : 'bi-people' }}"></i>
                        <span>Người dùng</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.logs.index') }}"
                        class="{{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                        <i
                            class="bi {{ request()->routeIs('admin.logs.*') ? 'bi-journal-richtext' : 'bi-journal-text' }}"></i>
                        <span>Nhật ký</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.dbbackups.index') }}"
                        class="{{ request()->routeIs('admin.dbbackups.*') ? 'active' : '' }}">
                        <i
                            class="bi {{ request()->routeIs('admin.dbbackups.*') ? 'bi-device-hdd-fill' : 'bi-device-hdd' }}"></i>
                        <span>Sao lưu CSDL</span>
                    </a>
                </li>
            </ul>

            <!-- Sidebar Footer (Profile / Dropup) -->
            <div class="sidebar-footer dropup">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    id="sidebarUserDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-container d-flex align-items-center">
                        <i class="bi bi-person-circle fs-4"></i>
                    </div>
                    <span class="user-name ms-3 text-truncate">{{ auth()->user()->hoten ?? 'Admin' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark shadow glass-effect" aria-labelledby="sidebarUserDropdown"
                    style="border-radius: 12px; margin-bottom: 10px; width: calc(100% - 24px); left: 12px;">
                    <li>
                        <a class="dropdown-item py-2" href="{{ route('admin.users.edit', auth()->user()->id) }}">
                            <i class="bi bi-person me-2"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" style="border-color: rgba(255,255,255,0.15);">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="dropdown-item py-2 text-danger d-flex align-items-center border-0 bg-transparent w-100">
                                <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        {{-- Backdrop cho mobile --}}
        <div id="sidebar-backdrop" class="sidebar-backdrop d-lg-none"></div>

        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light top-navbar">
                <span id="text-admin-panel" class="fs-5 fw-bold position-absolute start-50 translate-middle-x">Admin
                    Panel</span>
                <button id="mobileSidebarToggle" class="btn btn-link d-lg-none me-3" aria-label="Mở menu">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <div class="ms-auto d-flex align-items-center gap-2">
                    <button type="button" id="adminCmdKTrigger"
                        class="btn btn-sm d-none d-md-inline-flex align-items-center gap-2 border px-3 py-1 rounded-pill"
                        style="background: rgba(148, 163, 184, 0.12); border-color: rgba(148, 163, 184, 0.28) !important; color: inherit;"
                        title="Mở điều hướng nhanh (Ctrl+K)">
                        <i class="bi bi-search small"></i>
                        <span class="small fw-medium">Đi nhanh...</span>
                        <kbd class="small px-1.5 py-0 rounded" style="background: rgba(148, 163, 184, 0.22); color: inherit; font-size: 0.7rem;">Ctrl+K</kbd>
                    </button>

                    {{-- Nút cài đặt PWA --}}
                    <button id="pwa-install-btn"
                        class="btn btn-success btn-sm d-none align-items-center gap-1.5 shadow-sm"
                        title="Cài đặt ứng dụng">
                        <i class="bi bi-download"></i> <span class="d-none d-sm-inline">Cài đặt</span>
                    </button>

                    {{-- Nút chuyển đổi Theme --}}
                    <button id="adminThemeToggle" class="btn btn-link p-2" aria-label="Đổi chế độ sáng/tối"
                        style="font-size: 1.25rem; color: inherit; text-decoration: none;">
                        <i class="bi bi-sun-fill" id="themeIconLight" style="display:none;"></i>
                        <i class="bi bi-moon-stars-fill" id="themeIconDark" style="display:none;"></i>
                    </button>
                    <div class="profile-dropdown d-lg-none">
                        <div class="dropdown">
                            <button type="button" class="btn btn-link p-1 dropdown-toggle text-decoration-none"
                                style="color: inherit; font-size: 1.25rem;"
                                data-bs-toggle="dropdown" aria-expanded="false" aria-label="Tài khoản">
                                <i class="bi bi-person-circle"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end glass-effect">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.users.edit', auth()->user()->id) }}">
                                        <i class="bi bi-person me-2"></i> Thông tin cá nhân
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i> Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content Area -->
            <main id="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://unpkg.com/nprogress@0.2.0/nprogress.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        NProgress.start();

        window.addEventListener('load', function () {
            NProgress.done();
        });

        document.addEventListener('ajax:send', () => NProgress.start());
        document.addEventListener('ajax:complete', () => NProgress.done());
        if (window.jQuery) {
            $(document).on('ajaxStart', () => NProgress.start());
            $(document).on('ajaxStop', () => NProgress.done());
        }
        $(document).on('page:fetch', function () { NProgress.start(); });
        $(document).on('page:change', function () { NProgress.done(); });
        $(document).on('page:restore', function () { NProgress.remove(); });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const toggleBtn = document.getElementById('mobileSidebarToggle');

            // Mobile toggle
            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('active');
                    backdrop.classList.toggle('show');
                    document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
                });
            }
            if (backdrop) {
                backdrop.addEventListener('click', () => {
                    sidebar.classList.remove('active');
                    backdrop.classList.remove('show');
                    document.body.style.overflow = '';
                });
            }

            // Sidebar sliding highlight
            const navList = sidebar.querySelector('ul.components');
            if (navList) {
                const highlight = document.createElement('div');
                highlight.className = 'sidebar-highlight';
                navList.appendChild(highlight);

                const navLinks = navList.querySelectorAll('li a');
                const activeLink = navList.querySelector('li a.active');

                function moveHighlight(el) {
                    const listRect = navList.getBoundingClientRect();
                    const elRect = el.getBoundingClientRect();
                    highlight.style.top = (elRect.top - listRect.top) + 'px';
                    highlight.style.height = elRect.height + 'px';
                    highlight.style.opacity = '1';
                }

                function resetHighlight() {
                    if (activeLink) {
                        moveHighlight(activeLink);
                    } else {
                        highlight.style.opacity = '0';
                    }
                }

                navLinks.forEach(link => {
                    link.addEventListener('mouseenter', () => moveHighlight(link));
                });

                navList.addEventListener('mouseleave', resetHighlight);

                // Hiển thị highlight trên item active mặc định
                if (activeLink) {
                    // Đợi layout ổn định
                    requestAnimationFrame(() => moveHighlight(activeLink));
                }
            }
        });
    </script>
    @stack('scripts')

    {{-- Quick Jump Command Palette Modal (Ctrl+K) --}}
    <div id="adminCmdKModal" class="admin-cmdk-backdrop d-none" role="dialog" aria-modal="true" aria-label="Điều hướng nhanh">
        <div class="admin-cmdk-dialog">
            <div class="p-3 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-search text-muted"></i>
                <input type="text" id="adminCmdKInput" class="form-control border-0 shadow-none" placeholder="Tìm nhanh trang quản trị..." autocomplete="off">
                <button type="button" id="adminCmdKClose" class="btn btn-sm btn-outline-secondary py-0 px-2">ESC</button>
            </div>
            <div id="adminCmdKList" class="p-2" style="max-height: 340px; overflow-y: auto;"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('adminCmdKModal');
            const input = document.getElementById('adminCmdKInput');
            const list = document.getElementById('adminCmdKList');
            const trigger = document.getElementById('adminCmdKTrigger');
            const closeBtn = document.getElementById('adminCmdKClose');
            if (!modal || !input || !list) return;

            const items = [
                { title: 'Dashboard tổng quan', href: '{{ route('admin.dashboard') }}', icon: 'bi-grid-fill', group: 'Hệ thống' },
                { title: 'Đợt khảo sát', href: '{{ route('admin.dot-khao-sat.index') }}', icon: 'bi-calendar-check-fill', group: 'Khảo sát' },
                { title: 'Tạo đợt khảo sát mới', href: '{{ route('admin.dot-khao-sat.create') }}', icon: 'bi-plus-circle-fill', group: 'Tác vụ nhanh' },
                { title: 'Mẫu khảo sát', href: '{{ route('admin.mau-khao-sat.index') }}', icon: 'bi-file-earmark-text-fill', group: 'Khảo sát' },
                { title: 'Báo cáo & Thống kê', href: '{{ route('admin.bao-cao.index') }}', icon: 'bi-bar-chart-fill', group: 'Phân tích' },
                { title: 'Câu hỏi tùy chỉnh (Data source)', href: '{{ route('admin.data-source.index') }}', icon: 'bi-database-fill', group: 'Khảo sát' },
                { title: 'Quản lý Năm học', href: '{{ route('admin.nam-hoc.index') }}', icon: 'bi-calendar3-fill', group: 'Khảo sát' },
                { title: 'Quản lý Người dùng', href: '{{ route('admin.users.index') }}', icon: 'bi-people-fill', group: 'Quản trị' },
                { title: 'Nhật ký hoạt động', href: '{{ route('admin.logs.index') }}', icon: 'bi-journal-richtext', group: 'Quản trị' },
                { title: 'Sao lưu CSDL', href: '{{ route('admin.dbbackups.index') }}', icon: 'bi-device-hdd-fill', group: 'Quản trị' },
                { title: 'Xem trang chủ khảo sát (Public)', href: '{{ route('khao-sat.index') }}', icon: 'bi-globe2', group: 'Bên ngoài' }
            ];

            let selectedIdx = 0;

            function renderCmdList(filterText) {
                const q = (filterText || '').trim().toLowerCase();
                const matched = items.filter(it => !q || it.title.toLowerCase().includes(q) || it.group.toLowerCase().includes(q));
                selectedIdx = 0;
                if (!matched.length) {
                    list.innerHTML = '<div class="text-center text-muted py-4 small">Không tìm thấy mục phù hợp.</div>';
                    return;
                }
                list.innerHTML = matched.map((it, idx) => `
                    <a href="${it.href}" class="admin-cmdk-item ${idx === 0 ? 'is-selected' : ''}" data-cmdk-idx="${idx}">
                        <span class="d-flex align-items-center gap-2.5 fw-semibold small">
                            <i class="bi ${it.icon} text-primary"></i>
                            <span>${it.title}</span>
                        </span>
                        <span class="badge bg-light text-secondary" style="font-size:0.7rem;">${it.group}</span>
                    </a>
                `).join('');
            }

            function openCmdK() {
                modal.classList.remove('d-none');
                input.value = '';
                renderCmdList('');
                setTimeout(() => input.focus(), 20);
            }

            function closeCmdK() {
                modal.classList.add('d-none');
            }

            if (trigger) trigger.addEventListener('click', openCmdK);
            if (closeBtn) closeBtn.addEventListener('click', closeCmdK);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeCmdK(); });

            input.addEventListener('input', () => renderCmdList(input.value));
            input.addEventListener('keydown', (e) => {
                const els = Array.from(list.querySelectorAll('.admin-cmdk-item'));
                if (!els.length) return;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    selectedIdx = (selectedIdx + 1) % els.length;
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    selectedIdx = (selectedIdx - 1 + els.length) % els.length;
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    els[selectedIdx]?.click();
                    return;
                }
                els.forEach((el, i) => el.classList.toggle('is-selected', i === selectedIdx));
                els[selectedIdx]?.scrollIntoView({ block: 'nearest' });
            });

            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    modal.classList.contains('d-none') ? openCmdK() : closeCmdK();
                } else if (e.key === 'Escape' && !modal.classList.contains('d-none')) {
                    closeCmdK();
                }
            });
        });

        // Hàm hiển thị thông báo
        function alert(type, title, message) {
            if (arguments.length === 1) {
                message = type;
                type = 'danger';
                title = 'Thông báo';
            } else {
                type = type != null ? type : 'success';
                title = title != null ? title : 'Thông báo';
            }
            const alertBg = type === 'success' ? 'background:#059669;' : 'background:#e11d48;';
            const iconClass = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';

            let toastContainer = document.getElementById('custom-toast-container');
            if (!toastContainer) {
                toastContainer = document.createElement('div');
                toastContainer.id = 'custom-toast-container';
                Object.assign(toastContainer.style, { position: 'fixed', top: '24px', right: '24px', zIndex: '99999', maxWidth: '350px' });
                document.body.appendChild(toastContainer);
            }

            const toastId = 'toast-' + Date.now() + Math.floor(Math.random() * 10000);
            const toastHtml = `
                <div id="${toastId}" style="${alertBg} color:#fff; padding:12px 16px; border-radius:12px; margin-bottom:12px; display:flex; align-items:center; justify-content:space-between; min-width:280px; max-width:350px; box-shadow:0 10px 25px rgba(0,0,0,0.3); transition:opacity 0.3s,transform 0.3s;" role="alert">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <i class="bi ${iconClass}" style="font-size:1.1rem;"></i>
                        <div style="font-size:0.875rem;font-weight:500;"><strong>${title}:</strong> ${message}</div>
                    </div>
                    <button onclick="this.parentElement.style.opacity='0';setTimeout(()=>this.parentElement.remove(),300)" style="background:none;border:none;color:rgba(255,255,255,0.7);font-size:1.1rem;cursor:pointer;margin-left:12px;" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            `;

            toastContainer.insertAdjacentHTML('beforeend', toastHtml);

            setTimeout(() => {
                const el = document.getElementById(toastId);
                if (el) { el.style.opacity = '0'; setTimeout(() => { if (el) el.remove(); }, 300); }
            }, 5000);
        }

        // Theme toggle logic
        (function () {
            const iconLight = document.getElementById('themeIconLight');
            const iconDark = document.getElementById('themeIconDark');
            const toggleBtn = document.getElementById('adminThemeToggle');

            function updateIcons() {
                const isDark = document.documentElement.classList.contains('dark');
                if (iconLight && iconDark) {
                    iconLight.style.display = isDark ? 'inline' : 'none';
                    iconDark.style.display = isDark ? 'none' : 'inline';
                }
            }
            updateIcons();

            if (toggleBtn) {
                // Thêm CSS transition cho icon
                if (iconLight) iconLight.style.transition = 'transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
                if (iconDark) iconDark.style.transition = 'transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';

                function toggleTheme() {
                    const isDark = document.documentElement.classList.contains('dark');
                    if (isDark) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    }
                    updateIcons();
                }

                toggleBtn.addEventListener('click', function (event) {
                    const activeIcon = document.documentElement.classList.contains('dark') ? iconLight : iconDark;

                    // Hiệu ứng xoay và thu nhỏ icon trước
                    if (activeIcon) {
                        activeIcon.style.transform = 'rotate(180deg) scale(0.3)';
                    }

                    setTimeout(() => {
                        // Nếu trình duyệt hỗ trợ View Transitions API
                        if (document.startViewTransition) {
                            const rect = toggleBtn.getBoundingClientRect();
                            const x = rect.left + rect.width / 2;
                            const y = rect.top + rect.height / 2;

                            const endRadius = Math.hypot(
                                Math.max(x, window.innerWidth - x),
                                Math.max(y, window.innerHeight - y)
                            );

                            const transition = document.startViewTransition(() => {
                                toggleTheme();
                            });

                            transition.ready.then(() => {
                                const clipPath = [
                                    `circle(0px at ${x}px ${y}px)`,
                                    `circle(${endRadius}px at ${x}px ${y}px)`
                                ];

                                document.documentElement.animate(
                                    {
                                        clipPath: clipPath
                                    },
                                    {
                                        duration: 500,
                                        easing: 'ease-in-out',
                                        pseudoElement: '::view-transition-new(root)'
                                    }
                                );
                            });
                        } else {
                            // Fallback cho trình duyệt không hỗ trợ (ví dụ: Firefox)
                            const overlay = document.createElement('div');
                            Object.assign(overlay.style, {
                                position: 'fixed',
                                inset: '0',
                                zIndex: '999999',
                                pointerEvents: 'none',
                                opacity: '0',
                                transition: 'opacity 0.25s ease-in-out',
                                backgroundColor: document.documentElement.classList.contains('dark') ? 'rgba(255, 255, 255, 0.15)' : 'rgba(15, 23, 42, 0.15)',
                                backdropFilter: 'blur(4px)',
                                webkitBackdropFilter: 'blur(4px)'
                            });
                            document.body.appendChild(overlay);

                            requestAnimationFrame(() => {
                                overlay.style.opacity = '1';
                            });

                            setTimeout(() => {
                                toggleTheme();
                                requestAnimationFrame(() => {
                                    overlay.style.opacity = '0';
                                });
                                setTimeout(() => overlay.remove(), 250);
                            }, 150);
                        }

                        // Khôi phục lại icon sau khi chuyển đổi hoàn tất
                        setTimeout(() => {
                            const newActiveIcon = document.documentElement.classList.contains('dark') ? iconLight : iconDark;
                            if (newActiveIcon) {
                                newActiveIcon.style.transform = 'rotate(360deg) scale(1)';
                                setTimeout(() => {
                                    newActiveIcon.style.transition = 'none';
                                    newActiveIcon.style.transform = 'none';
                                    setTimeout(() => {
                                        newActiveIcon.style.transition = 'transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
                                    }, 50);
                                }, 400);
                            }
                        }, 50);

                    }, 150);
                });
            }
        })();
    </script>

    <!-- PWA Service Worker & Install Logic -->
    <script>
        let deferredPrompt;
        const installBtn = document.getElementById('pwa-install-btn');

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Service Worker registered successfully:', reg.scope))
                    .catch(err => console.error('Service Worker registration failed:', err));
            });
        }

        window.addEventListener('beforeinstallprompt', (e) => {
            // Prevent Chrome 67 and earlier from automatically showing the prompt
            e.preventDefault();
            // Stash the event so it can be triggered later.
            deferredPrompt = e;

            // Show the install button in header
            if (installBtn) {
                installBtn.classList.remove('d-none');
                installBtn.classList.add('d-flex');
            }
        });

        if (installBtn) {
            installBtn.addEventListener('click', () => {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the install prompt');
                        if (installBtn) {
                            installBtn.classList.add('d-none');
                            installBtn.classList.remove('d-flex');
                        }
                    }
                    deferredPrompt = null;
                });
            });
        }

        window.addEventListener('appinstalled', (evt) => {
            console.log('SDU Survey App installed successfully');
            if (installBtn) {
                installBtn.classList.add('d-none');
                installBtn.classList.remove('d-flex');
            }
        });
    </script>
</body>

</html>