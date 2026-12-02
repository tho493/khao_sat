@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container-fluid py-1">
        {{-- Header Bar --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <div class="text-uppercase fw-bold small text-primary mb-1" style="letter-spacing: 0.08em; font-size: 0.72rem;">
                    Tổng quan hệ thống
                </div>
                <h1 class="h3 fw-bold mb-1">Chào mừng trở lại, {{ Auth::user()->hoten }}</h1>
                <p class="text-muted small mb-0">Theo dõi hoạt động khảo sát trực tuyến · Hôm nay {{ now()->format('d/m/Y') }}</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.bao-cao.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3">
                    <i class="bi bi-bar-chart-line"></i>
                    <span>Xem báo cáo</span>
                </a>
                <a href="{{ route('admin.dot-khao-sat.create') }}" class="btn btn-primary shadow-sm d-inline-flex align-items-center gap-2 rounded-3">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Tạo đợt khảo sát mới</span>
                </a>
            </div>
        </div>

        {{-- Primary KPI Bento Row --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 p-sm-4 d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                Đang hoạt động
                            </div>
                            <div class="h3 fw-bold mb-0 tabular-nums">{{ number_format($kpis['active_surveys']) }}</div>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 48px; height: 48px; background: rgba(37, 99, 235, 0.12); color: #3b82f6;">
                            <i class="bi bi-play-circle-fill fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 p-sm-4 d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                Phản hồi (7 ngày)
                            </div>
                            <div class="h3 fw-bold mb-0 tabular-nums">{{ number_format($kpis['responses_last_7_days']) }}</div>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.12); color: #10b981;">
                            <i class="bi bi-check2-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 p-sm-4 d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                Phản hồi (tháng này)
                            </div>
                            <div class="h3 fw-bold mb-0 tabular-nums">{{ number_format($kpis['total_responses_month']) }}</div>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 48px; height: 48px; background: rgba(14, 165, 233, 0.12); color: #0ea5e9;">
                            <i class="bi bi-calendar3 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 p-sm-4 d-flex align-items-center justify-content-between gap-3">
                        <div>
                            <div class="small fw-bold text-uppercase text-muted mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                Thời gian làm bài TB
                            </div>
                            <div class="h3 fw-bold mb-0 tabular-nums">{{ $kpis['avg_completion_time'] }}</div>
                        </div>
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 48px; height: 48px; background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Today's Snapshot Strip --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h6 fw-bold text-uppercase text-muted mb-0" style="letter-spacing: 0.06em;">
                Nhịp độ hôm nay ({{ now()->format('d/m/Y') }})
            </h2>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 40px; height: 40px; background: rgba(34, 197, 94, 0.12); color: #22c55e;">
                            <i class="bi bi-check2-all fs-5"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Phiếu hoàn thành</div>
                            <div class="h5 fw-bold mb-0 tabular-nums">{{ number_format($todayStats['completed']) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 40px; height: 40px; background: rgba(6, 182, 212, 0.12); color: #06b6d4;">
                            <i class="bi bi-pencil-square fs-5"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Phiếu mới bắt đầu</div>
                            <div class="h5 fw-bold mb-0 tabular-nums">{{ number_format($todayStats['started']) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 40px; height: 40px; background: rgba(59, 130, 246, 0.12); color: #3b82f6;">
                            <i class="bi bi-plus-circle-dotted fs-5"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Đợt KS mới tạo</div>
                            <div class="h5 fw-bold mb-0 tabular-nums">{{ number_format($todayStats['new']) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 40px; height: 40px; background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                            <i class="bi bi-calendar-x fs-5"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-semibold">Đợt KS hết hạn</div>
                            <div class="h5 fw-bold mb-0 tabular-nums">{{ number_format($todayStats['ending']) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-7">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-header bg-transparent py-3 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold">Xu hướng phản hồi (30 ngày qua)</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">Theo ngày</span>
                    </div>
                    <div class="card-body p-3 p-sm-4">
                        <div style="height: 300px;"><canvas id="responseTrendChart"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-header bg-transparent py-3 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold">Top 5 Mẫu KS được dùng nhiều nhất</h6>
                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill">Tần suất</span>
                    </div>
                    <div class="card-body p-3 p-sm-4">
                        <div style="height: 300px;"><canvas id="topTemplatesChart"></canvas></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Activity & Closing Soon --}}
        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-header bg-transparent py-3 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold d-flex align-items-center gap-2">
                            <i class="bi bi-hourglass-split text-warning"></i>
                            <span>Khảo sát sắp kết thúc (3 ngày tới)</span>
                        </h6>
                    </div>
                    <div class="card-body p-2 p-sm-3">
                        @if($endingSoonSurveys->isNotEmpty())
                            <div class="list-group list-group-flush">
                                @foreach($endingSoonSurveys as $dot)
                                    <a href="{{ route('admin.dot-khao-sat.show', $dot) }}"
                                        class="list-group-item list-group-item-action rounded-3 border-0 mb-1 d-flex justify-content-between align-items-center gap-2">
                                        <div class="min-w-0">
                                            <div class="fw-bold text-truncate">{{ Str::limit($dot->ten_dot, 48) }}</div>
                                            <small class="text-muted tabular-nums">Hạn cuối: {{ $dot->denngay }}</small>
                                        </div>
                                        <span class="badge bg-warning text-dark rounded-pill flex-shrink-0">
                                            còn {{ $dot->denngay->diffForHumans(now(), null, true, 2) }}
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-muted py-4 small">
                                <i class="bi bi-check2-circle fs-4 d-block mb-1 opacity-50"></i>
                                Không có khảo sát nào sắp kết thúc.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card admin-kpi-card shadow-sm h-100">
                    <div class="card-header bg-transparent py-3 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 fw-bold d-flex align-items-center gap-2">
                            <i class="bi bi-activity text-primary"></i>
                            <span>Hoạt động gần đây</span>
                        </h6>
                    </div>
                    <div class="card-body p-2 p-sm-3">
                        <div class="list-group list-group-flush">
                            @forelse($recentActivities as $activity)
                                <div class="list-group-item border-0 rounded-3 mb-1 d-flex justify-content-between align-items-center gap-2">
                                    <div class="small">
                                        <strong>{{ $activity->nguoiThucHien->hoten ?? 'N/A' }}</strong> đã
                                        {{ $activity->hanhdong == 'create' ? 'tạo' : ($activity->hanhdong == 'update' ? 'cập nhật' : 'xóa') }}
                                        <span class="text-primary fw-semibold">{{ $activity->bang_thaydoi }} #{{ $activity->id_banghi }}</span>
                                    </div>
                                    <small class="text-muted flex-shrink-0 tabular-nums">{{ $activity->thoigian->diffForHumans() }}</small>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4 small">
                                    <i class="bi bi-inbox fs-4 d-block mb-1 opacity-50"></i>
                                    Chưa có hoạt động nào.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const isDark = document.documentElement.classList.contains('dark');
                const tickColor = isDark ? '#94a3b8' : '#64748b';
                const gridColor = isDark ? 'rgba(255, 255, 255, 0.06)' : 'rgba(15, 23, 42, 0.06)';

                // Biểu đồ Xu hướng Phản hồi
                const trendCtx = document.getElementById('responseTrendChart')?.getContext('2d');
                if (trendCtx) {
                    const trendData = @json($responseTrendChart);
                    const grad = trendCtx.createLinearGradient(0, 0, 0, 280);
                    grad.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
                    grad.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

                    new Chart(trendCtx, {
                        type: 'line',
                        data: {
                            labels: trendData.labels,
                            datasets: [{
                                label: 'Số phản hồi',
                                data: trendData.values,
                                borderColor: '#3b82f6',
                                backgroundColor: grad,
                                borderWidth: 2.5,
                                pointRadius: 2,
                                pointHoverRadius: 5,
                                fill: true,
                                tension: 0.38
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { ticks: { color: tickColor }, grid: { display: false } },
                                y: { beginAtZero: true, ticks: { precision: 0, color: tickColor }, grid: { color: gridColor } }
                            },
                            plugins: { legend: { display: false } }
                        }
                    });
                }

                // Biểu đồ Top Mẫu Khảo sát
                const templatesCtx = document.getElementById('topTemplatesChart')?.getContext('2d');
                if (templatesCtx) {
                    const templatesData = @json($topTemplatesChart);
                    new Chart(templatesCtx, {
                        type: 'bar',
                        data: {
                            labels: templatesData.map(item => item.ten_mau.substring(0, 22) + (item.ten_mau.length > 22 ? '...' : '')),
                            datasets: [{
                                label: 'Số lần sử dụng',
                                data: templatesData.map(item => item.dot_khao_sat_count),
                                backgroundColor: ['#3b82f6', '#10b981', '#0ea5e9', '#f59e0b', '#8b5cf6'],
                                borderRadius: 6
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                x: { beginAtZero: true, ticks: { precision: 0, color: tickColor }, grid: { color: gridColor } },
                                y: { ticks: { color: tickColor }, grid: { display: false } }
                            },
                            plugins: { legend: { display: false } }
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
