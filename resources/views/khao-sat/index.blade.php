@extends('layouts.home')

@section('title', 'Trang chủ')

@section('content')
    @php
        $surveys = $dotKhaoSats ?? collect();
        $totalActiveSurveys = $surveys->count();
        $totalResponses = $surveys->sum('responses_count');
        $nextClosingSurvey = $surveys->first();
        $schoolYears = $surveys->map(fn ($s) => $s->namHoc?->namhoc)->filter()->unique()->values();

        $defaultFaqs = collect([
            (object) [
                'question' => 'Thông tin trả lời khảo sát có được bảo mật và ẩn danh không?',
                'answer' => 'Có. Các ý kiến đóng góp được hệ thống tổng hợp phục vụ công tác đảm bảo và nâng cao chất lượng đào tạo, dịch vụ của Nhà trường. Dữ liệu phản hồi được bảo vệ và không sử dụng cho mục đích ngoài khảo sát.',
            ],
            (object) [
                'question' => 'Mỗi đợt khảo sát mất khoảng bao lâu để hoàn thành?',
                'answer' => 'Trung bình từ 2 đến 4 phút. Phiếu khảo sát được chia theo từng nhóm câu hỏi rõ ràng và có thanh tiến trình giúp bạn theo dõi số câu đã trả lời.',
            ],
            (object) [
                'question' => 'Nếu đang làm dở hoặc muốn biết đợt nào đã tham gia thì sao?',
                'answer' => 'Sau khi nộp phiếu thành công, trình duyệt sẽ tự động đánh dấu trạng thái "Đã khảo sát" trên danh sách đợt khảo sát để bạn dễ dàng theo dõi và không làm trùng lặp.',
            ],
            (object) [
                'question' => 'Tôi gặp lỗi không truy cập được đợt khảo sát thì liên hệ ai?',
                'answer' => 'Bạn vui lòng kiểm tra lại thời hạn mở đợt hiển thị trên thẻ khảo sát, hoặc liên hệ bộ phận quản trị hệ thống qua email info@saodo.edu.vn hoặc điện thoại (0220) 3882 402.',
            ],
        ]);

        $faqItems = (isset($faqs) && $faqs->isNotEmpty()) ? $faqs : $defaultFaqs;
        $urgentCount = 0;
        $now = now();

        foreach ($surveys as $item) {
            if (!$item->isClosed() && !$now->gt($item->denngay) && !$now->lt($item->tungay)) {
                $daysToEnd = (int) $now->diffInDays($item->denngay);
                if ($daysToEnd <= 7) {
                    $urgentCount++;
                }
            }
        }
    @endphp

    {{-- 1. CAMPUS ARCHITECTURAL HERO --}}
    <section id="hero-section" class="hero-section hero-full-screen relative overflow-hidden w-full bg-[#0b1c36] text-white flex flex-col justify-between">
        <div class="hero-depth-stage absolute -inset-[8%] pointer-events-none" aria-hidden="true">
            <img src="{{ asset('image/img_sdu.jpg') }}"
                alt="Khuôn viên Trường Đại học Sao Đỏ"
                fetchpriority="high"
                class="hero-campus-img w-full h-full object-cover object-[62%_30%] select-none pointer-events-none" />
        </div>
        <div class="hero-campus-scrim absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="hero-spotlight absolute inset-0 pointer-events-none" aria-hidden="true"></div>

        <div class="hero-fg-layer flex-1 flex items-center w-full relative z-10">
            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
                <div class="max-w-xl lg:max-w-2xl">
                    <div class="flex items-center gap-3 mb-5 hero-reveal-item" style="--reveal-delay: 0ms;">
                        <span class="hero-accent-line w-8 h-0.5 bg-red-500 flex-shrink-0" aria-hidden="true"></span>
                        <span class="text-xs sm:text-sm font-bold uppercase tracking-[0.16em] text-slate-200">
                            Trường Đại học Sao Đỏ
                        </span>
                    </div>

                    <h1 class="font-extrabold tracking-tight text-4xl sm:text-5xl lg:text-[60px] leading-[1.08] text-white">
                        <span class="hero-clip-line">
                            <span class="hero-clip-inner" style="--reveal-delay: 90ms;">Khảo sát chất lượng</span>
                        </span>
                        <span class="hero-clip-line">
                            <span class="hero-clip-inner text-sky-200 mt-1" style="--reveal-delay: 190ms;">trực tuyến</span>
                        </span>
                    </h1>

                    <p class="mt-5 text-base sm:text-lg text-slate-200/95 max-w-lg leading-relaxed hero-reveal-item" style="--reveal-delay: 280ms;">
                        Tiếp nhận phản hồi của sinh viên, giảng viên và doanh nghiệp về hoạt động đào tạo, cơ sở vật chất và dịch vụ hỗ trợ.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4 hero-reveal-item" style="--reveal-delay: 360ms;">
                        <a href="#survey-list"
                            class="group min-h-[48px] px-6 py-3 rounded-lg bg-white hover:bg-sky-50 text-slate-950 font-bold text-sm sm:text-base inline-flex items-center gap-2.5 transition-all duration-200 hover:-translate-y-0.5 shadow-lg">
                            <span>Chọn đợt khảo sát</span>
                            <i class="bi bi-arrow-down text-base transition-transform duration-200 group-hover:translate-y-0.5" aria-hidden="true"></i>
                        </a>

                        <a href="#faq"
                            class="min-h-[44px] px-2 py-2 text-sm sm:text-base font-medium text-white/90 hover:text-white underline underline-offset-4 decoration-white/40 hover:decoration-white transition-colors">
                            Câu hỏi thường gặp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Summary Ledger --}}
        <div class="relative z-10 border-t border-white/15 bg-slate-950/45 backdrop-blur-sm hero-reveal-item" style="--reveal-delay: 440ms;">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-2.5 text-xs sm:text-sm text-slate-200">
                <div class="flex flex-wrap items-center gap-x-5 gap-y-1.5">
                    <span>
                        Đợt đang mở: <strong class="text-white font-bold">{{ $totalActiveSurveys }}</strong>
                    </span>
                    <span class="text-white/30 hidden sm:inline" aria-hidden="true">|</span>
                    <span>
                        Lượt đã gửi: <strong class="text-white font-bold">{{ number_format($totalResponses) }}</strong>
                    </span>
                    <span class="text-white/30 hidden sm:inline" aria-hidden="true">|</span>
                    <span>
                        Đã hoàn thành: <strong class="text-white font-bold"><span id="hero-user-completed">0</span>/{{ $totalActiveSurveys }}</strong>
                    </span>
                </div>

                @if ($nextClosingSurvey)
                    @php
                        $nextDays = (int) $now->diffInDays($nextClosingSurvey->denngay);
                        $nextHint = $now->gt($nextClosingSurvey->denngay)
                            ? 'Đã hết hạn'
                            : ($nextDays > 0 ? "còn {$nextDays} ngày" : 'hết hạn hôm nay');
                    @endphp
                    <a href="{{ route('khao-sat.show', $nextClosingSurvey->id) }}"
                        class="inline-flex items-center gap-2 text-sky-200 hover:text-white font-medium transition-colors truncate max-w-full md:max-w-md">
                        <span class="text-slate-300 flex-shrink-0">Sắp hết hạn:</span>
                        <span class="truncate underline underline-offset-2">{{ $nextClosingSurvey->ten_dot }}</span>
                        <span class="text-amber-300 flex-shrink-0">({{ $nextHint }})</span>
                        <i class="bi bi-arrow-right flex-shrink-0" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- 3. SURVEY DIRECTORY SECTION --}}
    <section class="bg-slate-50 dark:bg-slate-900 py-12 sm:py-16 lg:py-20" id="survey-list">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 lens-reveal" style="--lens-delay: 0ms;">
                <div>
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#1f66b3] dark:text-sky-400 mb-2">
                        Danh sách hoạt động
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Các Khảo sát Đang diễn ra
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl">
                        Hãy chọn đợt khảo sát phù hợp để chia sẻ ý kiến và đóng góp xây dựng Nhà trường.
                    </p>
                </div>

                @if($surveys->isNotEmpty())
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 self-start md:self-auto shadow-sm">
                        <i class="bi bi-collection-fill text-[#1f66b3] dark:text-sky-400" aria-hidden="true"></i>
                        <span>Hiển thị <strong id="visible-survey-count">{{ $totalActiveSurveys }}</strong> / {{ $totalActiveSurveys }} đợt</span>
                    </div>
                @endif
            </div>

            @if($surveys->isNotEmpty())
                {{-- Search & Filter Toolbar --}}
                <div
                    class="lens-reveal mb-8 p-4 rounded-2xl bg-white dark:bg-slate-800/90 border border-slate-200/90 dark:border-slate-700/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4"
                    style="--lens-delay: 60ms;">
                    <div class="relative flex-1 max-w-md">
                        <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none" aria-hidden="true"></i>
                        <input type="search" id="survey-search-input"
                            class="w-full min-h-[44px] pl-10 pr-10 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700 text-sm text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-[#1f66b3] dark:focus:border-sky-400 focus:ring-2 focus:ring-[#1f66b3]/20 focus:outline-none transition"
                            placeholder="Tìm theo tên đợt khảo sát, năm học..."
                            aria-label="Tìm kiếm đợt khảo sát">
                        <button type="button" id="survey-search-clear"
                            class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-white items-center justify-center cursor-pointer"
                            aria-label="Xóa từ khóa tìm kiếm">
                            <i class="bi bi-x-lg text-xs" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div id="survey-filter-group" role="group" aria-label="Lọc trạng thái khảo sát"
                            class="survey-filter-group flex flex-wrap items-center gap-1.5 p-1 rounded-xl bg-slate-100 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700/80">
                            <span id="survey-filter-indicator" class="survey-filter-indicator" aria-hidden="true"></span>
                            <button type="button" data-filter="all" aria-pressed="true"
                                class="survey-filter-btn relative z-10 min-h-[38px] px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors cursor-pointer text-white">
                                Tất cả (<span data-filter-count="all">{{ $totalActiveSurveys }}</span>)
                            </button>
                            <button type="button" data-filter="pending" aria-pressed="false"
                                class="survey-filter-btn relative z-10 min-h-[38px] px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors cursor-pointer text-slate-700 dark:text-slate-200 hover:text-slate-900 dark:hover:text-white">
                                Chưa tham gia (<span data-filter-count="pending">{{ $totalActiveSurveys }}</span>)
                            </button>
                            <button type="button" data-filter="completed" aria-pressed="false"
                                class="survey-filter-btn relative z-10 min-h-[38px] px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors cursor-pointer text-slate-700 dark:text-slate-200 hover:text-slate-900 dark:hover:text-white">
                                Đã khảo sát (<span data-filter-count="completed">0</span>)
                            </button>
                            <button type="button" data-filter="urgent" aria-pressed="false"
                                class="survey-filter-btn relative z-10 min-h-[38px] px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors cursor-pointer text-slate-700 dark:text-slate-200 hover:text-slate-900 dark:hover:text-white">
                                Sắp hết hạn (<span data-filter-count="urgent">{{ $urgentCount }}</span>)
                            </button>
                        </div>

                        <div role="group" aria-label="Chế độ hiển thị" class="hidden md:inline-flex items-center p-1 rounded-xl bg-slate-100 dark:bg-slate-900/70 border border-slate-200 dark:border-slate-700/80">
                            <button type="button" id="view-mode-grid" aria-pressed="true" title="Xem dạng lưới"
                                class="survey-view-btn w-9 h-9 rounded-lg flex items-center justify-center bg-[#1f66b3] text-white transition cursor-pointer">
                                <i class="bi bi-grid-fill text-sm" aria-hidden="true"></i>
                            </button>
                            <button type="button" id="view-mode-list" aria-pressed="false" title="Xem dạng danh sách"
                                class="survey-view-btn w-9 h-9 rounded-lg flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition cursor-pointer">
                                <i class="bi bi-list-ul text-base" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>

                @if($schoolYears->count() > 1)
                    <div id="survey-year-group" class="lens-reveal -mt-4 mb-6 flex flex-wrap items-center gap-2" style="--lens-delay: 80ms;">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mr-1">
                            <i class="bi bi-mortarboard-fill mr-1" aria-hidden="true"></i>Năm học:
                        </span>
                        <button type="button" data-year="all" aria-pressed="true"
                            class="survey-year-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#1f66b3] text-white border border-transparent transition cursor-pointer">
                            Tất cả năm
                        </button>
                        @foreach($schoolYears as $sy)
                            <button type="button" data-year="{{ $sy }}" aria-pressed="false"
                                class="survey-year-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:border-[#1f66b3] transition cursor-pointer">
                                {{ $sy }}
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Survey Cards Grid --}}
                <div id="survey-cards-grid" class="grid gap-6 lg:gap-8 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($surveys as $dot)
                        @php
                            $startDate = $dot->tungay;
                            $endDate = $dot->denngay;
                            $totalSeconds = $startDate->diffInSeconds($endDate);
                            $timeElapsedPercent = 100;
                            if ($totalSeconds > 0) {
                                $passedSeconds = $startDate->diffInSeconds($now);
                                $timeElapsedPercent = min(100, max(0, ($passedSeconds / $totalSeconds) * 100));
                            }

                            $responsesCount = $dot->responses_count ?? 0;
                            $daysLeft = (int) $now->diffInDays($endDate);
                            $isClosedOrExpired = $dot->isClosed() || $now->gt($endDate);
                            $isUpcoming = $now->lt($startDate);
                            $isUrgent = !$isClosedOrExpired && !$isUpcoming && $daysLeft <= 7;

                            if ($isClosedOrExpired) {
                                $remainingText = 'Đã kết thúc';
                                $timeElapsedPercent = 100;
                            } elseif ($isUpcoming) {
                                $remainingText = 'Chưa bắt đầu';
                                $timeElapsedPercent = 0;
                            } elseif ($daysLeft > 0) {
                                $remainingText = "Còn {$daysLeft} ngày";
                            } else {
                                $remainingText = 'Còn ' . $endDate->diffForHumans($now, null, true);
                            }

                            $hasCustomImage = !empty($dot->image_url) && !\Illuminate\Support\Str::endsWith($dot->image, 'image/logo.png');
                            $schoolYear = $dot->namHoc?->namhoc;
                            $templateName = $dot->mauKhaoSat?->ten_mau;
                            $cardSummary = $dot->mota ?: $templateName;
                            $searchPayload = trim(implode(' ', array_filter([$dot->ten_dot, $cardSummary, $schoolYear, $templateName])));
                        @endphp

                        <a href="{{ route('khao-sat.show', $dot->id) }}"
                            data-survey-id="{{ $dot->id }}"
                            data-school-year="{{ $schoolYear ?? '' }}"
                            data-search-text="{{ mb_strtolower($searchPayload, 'UTF-8') }}"
                            data-completed="0"
                            data-urgent="{{ $isUrgent ? '1' : '0' }}"
                            style="--lens-delay: {{ min($loop->index, 5) * 55 }}ms; view-transition-name: survey-card-{{ $dot->id }};"
                            class="group survey-card-link lens-reveal rounded-2xl bg-white dark:bg-slate-800/95 border border-slate-200/90 dark:border-slate-700/80 overflow-hidden flex flex-col">

                            {{-- Card Cover Media --}}
                            <div class="survey-cover-media relative aspect-[16/9] overflow-hidden bg-slate-900">
                                @if ($hasCustomImage)
                                    <img src="{{ $dot->image }}" alt="{{ $dot->ten_dot }}" loading="lazy"
                                        class="survey-cover-visual w-full h-full object-cover" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-slate-900/15 to-transparent"></div>
                                @else
                                    <div class="survey-cover-visual w-full h-full bg-gradient-to-br from-[#0d223f] to-[#1a497d] flex flex-col justify-end p-4 relative overflow-hidden">
                                        <div class="absolute -right-4 -bottom-5 text-white/[0.07] text-[96px] leading-none pointer-events-none select-none">
                                            <i class="bi bi-mortarboard-fill" aria-hidden="true"></i>
                                        </div>
                                        <span class="text-[11px] font-bold uppercase tracking-widest text-sky-200/90 relative z-10">
                                            Đại học Sao Đỏ · {{ $schoolYear ?? 'Khảo sát' }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Status Badges --}}
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 z-10">
                                    @if ($isClosedOrExpired)
                                        <span class="px-2.5 py-1 rounded-lg bg-rose-600/95 text-white text-[11px] font-bold uppercase tracking-wide shadow-sm">
                                            Đã kết thúc
                                        </span>
                                    @elseif ($isUpcoming)
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-800/90 text-white text-[11px] font-bold uppercase tracking-wide shadow-sm">
                                            Chưa bắt đầu
                                        </span>
                                    @elseif ($daysLeft <= 3)
                                        <span class="px-2.5 py-1 rounded-lg bg-amber-500 text-slate-950 text-[11px] font-bold uppercase tracking-wide shadow-sm">
                                            Sắp đóng
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-lg bg-[#1f66b3]/95 text-white text-[11px] font-bold uppercase tracking-wide shadow-sm">
                                            Đang diễn ra
                                        </span>
                                    @endif

                                    <span class="survey-completed-pill hidden items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-bold shadow-sm">
                                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                        <span>Đã khảo sát</span>
                                    </span>
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-5 sm:p-6 flex-1 flex flex-col">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400 mb-2.5">
                                    @if ($schoolYear)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-blue-50 dark:bg-sky-500/10 text-[#1f66b3] dark:text-sky-300 font-semibold border border-blue-200/70 dark:border-sky-500/20">
                                            <i class="bi bi-mortarboard-fill" aria-hidden="true"></i>
                                            {{ $schoolYear }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 font-medium">
                                            <i class="bi bi-journal-text" aria-hidden="true"></i>
                                            Khảo sát SDU
                                        </span>
                                    @endif

                                    <span class="inline-flex items-center gap-1 font-medium">
                                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                                        Hạn: {{ $endDate->format('d/m/Y') }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-bold text-slate-900 dark:text-slate-50 leading-snug line-clamp-2 group-hover:text-[#1f66b3] dark:group-hover:text-sky-300 transition-colors">
                                    {{ $dot->ten_dot }}
                                </h3>

                                @if ($cardSummary)
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed">
                                        {{ $cardSummary }}
                                    </p>
                                @endif

                                {{-- Campaign Window Progress --}}
                                <div class="mt-auto pt-5">
                                    <div class="flex items-center justify-between text-xs font-medium text-slate-600 dark:text-slate-300 mb-1.5">
                                        <span>Thời gian mở đợt</span>
                                        <span class="font-bold {{ $isUrgent ? 'text-amber-600 dark:text-amber-400' : 'text-slate-800 dark:text-slate-100' }}">
                                            {{ $remainingText }}
                                        </span>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                                        <div class="survey-time-fill h-full rounded-full {{ $isUrgent ? 'bg-amber-500' : 'bg-[#2a76c9] dark:bg-sky-400' }}"
                                            style="width: {{ round($timeElapsedPercent) }}%"></div>
                                    </div>
                                </div>

                                {{-- Card Footer --}}
                                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700/80 flex items-center justify-between gap-3">
                                    <div class="inline-flex items-center gap-1.5 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                        <i class="bi bi-people-fill text-[#1f66b3] dark:text-sky-400" aria-hidden="true"></i>
                                        <span><strong class="text-slate-900 dark:text-white">{{ number_format($responsesCount) }}</strong> lượt</span>
                                    </div>

                                    <span
                                        class="survey-action-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1f66b3] group-hover:bg-[#174a7e] text-white text-xs sm:text-sm font-bold transition-colors shadow-sm">
                                        <span>Tham gia</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Empty Search/Filter Result --}}
                <div id="survey-empty-filter"
                    class="hidden text-center py-12 px-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-700 text-slate-400 flex items-center justify-center text-2xl mb-3">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Không tìm thấy đợt khảo sát phù hợp</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                        Thử thay đổi từ khóa hoặc chọn lại bộ lọc trạng thái.
                    </p>
                    <button type="button" id="reset-survey-filters"
                        class="mt-4 min-h-[40px] px-4 py-2 rounded-xl bg-[#1f66b3] hover:bg-[#174a7e] text-white text-sm font-semibold transition cursor-pointer">
                        Đặt lại bộ lọc
                    </button>
                </div>
            @else
                <div class="text-center py-14 px-6 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-blue-50 dark:bg-sky-500/10 text-[#1f66b3] dark:text-sky-400 flex items-center justify-center text-3xl mb-4">
                        <i class="bi bi-inbox" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white">Hiện chưa có đợt khảo sát nào</h3>
                    <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-md mx-auto">
                        Hiện tại chưa có đợt khảo sát nào đang trong thời gian mở. Vui lòng quay lại sau.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. FAQ ACCORDION SECTION --}}
    <section id="faq" class="bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <div class="lg:col-span-4 lens-reveal" style="--lens-delay: 0ms;">
                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#1f66b3] dark:text-sky-400 mb-2">
                        Hỗ trợ người tham gia
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Câu hỏi thường gặp
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                        Giải đáp nhanh các thắc mắc phổ biến trước khi bắt đầu điền phiếu khảo sát trực tuyến.
                    </p>
                    <a href="mailto:info@saodo.edu.vn"
                        class="mt-5 inline-flex items-center gap-2 min-h-[44px] px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-100 text-sm font-semibold border border-slate-200 dark:border-slate-700 transition">
                        <i class="bi bi-envelope-fill text-[#1f66b3] dark:text-sky-400" aria-hidden="true"></i>
                        <span>Liên hệ hỗ trợ</span>
                    </a>
                </div>

                <div class="lg:col-span-8 space-y-3" id="faq-accordion">
                    @foreach ($faqItems as $idx => $faq)
                        @php
                            $faqPanelId = 'faq-panel-' . $idx;
                            $isFirst = $idx === 0;
                        @endphp
                        <div class="lens-reveal rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 overflow-hidden" style="--lens-delay: {{ min($idx, 5) * 60 }}ms;">
                            <button type="button"
                                class="faq-toggle w-full min-h-[56px] px-5 py-4 text-left flex items-center justify-between gap-4 cursor-pointer hover:bg-slate-100/70 dark:hover:bg-slate-800/60 transition"
                                aria-expanded="{{ $isFirst ? 'true' : 'false' }}"
                                aria-controls="{{ $faqPanelId }}">
                                <span class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-snug">
                                    {{ $faq->question }}
                                </span>
                                <i class="bi bi-chevron-down faq-chevron text-slate-500 dark:text-slate-400 transition-transform duration-300 flex-shrink-0 {{ $isFirst ? 'rotate-180' : '' }}"
                                    aria-hidden="true"></i>
                            </button>
                            <div id="{{ $faqPanelId }}"
                                class="faq-panel faq-panel-grid {{ $isFirst ? 'is-open' : '' }}"
                                aria-hidden="{{ $isFirst ? 'false' : 'true' }}">
                                <div class="faq-panel-inner">
                                    <div class="px-5 pb-4 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                        @php
                                            $rawAnswer = (string) ($faq->answer ?? '');
                                            $cleanAnswer = strip_tags($rawAnswer, '<br><strong><b><em><i><u><p><ul><ol><li>');
                                            $cleanAnswer = preg_replace('/<(\/?(?:br|strong|b|em|i|u|p|ul|ol|li))\b[^>]*>/i', '<$1>', $cleanAnswer);
                                            if (!preg_match('/<br\s*\/?>/i', $cleanAnswer)) {
                                                $cleanAnswer = nl2br($cleanAnswer, false);
                                            }
                                        @endphp
                                        <div class="pt-2 border-t border-slate-200/70 dark:border-slate-800 space-y-1.5">
                                            {!! $cleanAnswer !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const heroSection = document.getElementById('hero-section');
            const surveyCards = Array.from(document.querySelectorAll('.survey-card-link'));
            const searchInput = document.getElementById('survey-search-input');
            const searchClear = document.getElementById('survey-search-clear');
            const filterGroup = document.getElementById('survey-filter-group');
            const filterIndicator = document.getElementById('survey-filter-indicator');
            const filterButtons = Array.from(document.querySelectorAll('.survey-filter-btn'));
            const yearButtons = Array.from(document.querySelectorAll('.survey-year-btn'));
            const cardsGrid = document.getElementById('survey-cards-grid');
            const viewModeGridBtn = document.getElementById('view-mode-grid');
            const viewModeListBtn = document.getElementById('view-mode-list');
            const emptyState = document.getElementById('survey-empty-filter');
            const resetFiltersBtn = document.getElementById('reset-survey-filters');
            const visibleCountEl = document.getElementById('visible-survey-count');
            const heroUserCompletedEl = document.getElementById('hero-user-completed');

            let activeFilter = 'all';
            let activeYear = 'all';

            // Grid vs Compact List view preference
            function applyViewMode(mode) {
                if (!cardsGrid) return;
                const isList = mode === 'list';
                cardsGrid.classList.toggle('is-list-mode', isList);
                if (viewModeGridBtn) {
                    viewModeGridBtn.setAttribute('aria-pressed', isList ? 'false' : 'true');
                    viewModeGridBtn.className = `survey-view-btn w-9 h-9 rounded-lg flex items-center justify-center transition cursor-pointer ${isList ? 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' : 'bg-[#1f66b3] text-white'}`;
                }
                if (viewModeListBtn) {
                    viewModeListBtn.setAttribute('aria-pressed', isList ? 'true' : 'false');
                    viewModeListBtn.className = `survey-view-btn w-9 h-9 rounded-lg flex items-center justify-center transition cursor-pointer ${isList ? 'bg-[#1f66b3] text-white' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'}`;
                }
            }

            if (cardsGrid && (viewModeGridBtn || viewModeListBtn)) {
                const savedView = localStorage.getItem('survey_view_mode');
                if (savedView === 'list') applyViewMode('list');
                if (viewModeGridBtn) {
                    viewModeGridBtn.addEventListener('click', () => {
                        localStorage.setItem('survey_view_mode', 'grid');
                        applyViewMode('grid');
                    });
                }
                if (viewModeListBtn) {
                    viewModeListBtn.addEventListener('click', () => {
                        localStorage.setItem('survey_view_mode', 'list');
                        applyViewMode('list');
                    });
                }
            }

            // Hero entrance (wait for splash if showing on first session visit)
            function startHeroEntrance() {
                if (!heroSection || heroSection.classList.contains('hero-run')) return;
                requestAnimationFrame(() => {
                    heroSection.classList.add('hero-run');
                });
            }

            if (heroSection) {
                if (prefersReduced || document.documentElement.classList.contains('no-splash') || sessionStorage.getItem('splash_shown')) {
                    startHeroEntrance();
                } else {
                    document.addEventListener('splashDismissed', startHeroEntrance, { once: true });
                    setTimeout(startHeroEntrance, 3800);
                }

                // Multi-layer Campus Depth (Scroll Parallax + Desktop Pointer Perspective)
                if (!prefersReduced) {
                    let scrollTicking = false;
                    let targetMx = 0;
                    let targetMy = 0;
                    let currentMx = 0;
                    let currentMy = 0;
                    let mouseRafId = null;

                    function updateScrollDepth() {
                        const scrollY = window.scrollY;
                        const heroHeight = heroSection.offsetHeight || 600;
                        const progress = Math.min(1, Math.max(0, scrollY / heroHeight));

                        const bgY = progress * 56;
                        const bgScale = 1.04 + progress * 0.08;
                        const fgY = progress * -32;
                        const fgOpacity = Math.max(0.35, 1 - progress * 0.85);

                        heroSection.style.setProperty('--hero-scroll-y', `${bgY.toFixed(1)}px`);
                        heroSection.style.setProperty('--hero-scroll-scale', bgScale.toFixed(4));
                        heroSection.style.setProperty('--hero-fg-y', `${fgY.toFixed(1)}px`);
                        heroSection.style.setProperty('--hero-fg-opacity', fgOpacity.toFixed(3));
                    }

                    updateScrollDepth();
                    window.addEventListener('scroll', function () {
                        if (scrollTicking) return;
                        scrollTicking = true;
                        requestAnimationFrame(() => {
                            updateScrollDepth();
                            scrollTicking = false;
                        });
                    }, { passive: true });

                    const canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
                    if (canHover) {
                        function tickMouseDepth() {
                            currentMx += (targetMx - currentMx) * 0.12;
                            currentMy += (targetMy - currentMy) * 0.12;

                            heroSection.style.setProperty('--hero-mx', `${currentMx.toFixed(2)}px`);
                            heroSection.style.setProperty('--hero-my', `${currentMy.toFixed(2)}px`);
                            heroSection.style.setProperty('--hero-fg-mx', `${(-currentMx * 0.32).toFixed(2)}px`);
                            heroSection.style.setProperty('--hero-fg-my', `${(-currentMy * 0.32).toFixed(2)}px`);

                            if (Math.abs(targetMx - currentMx) > 0.05 || Math.abs(targetMy - currentMy) > 0.05) {
                                mouseRafId = requestAnimationFrame(tickMouseDepth);
                            } else {
                                mouseRafId = null;
                            }
                        }

                        heroSection.addEventListener('mousemove', function (e) {
                            const rect = heroSection.getBoundingClientRect();
                            if (!rect.width || !rect.height) return;

                            const nx = (e.clientX - rect.left) / rect.width - 0.5;
                            const ny = (e.clientY - rect.top) / rect.height - 0.5;

                            targetMx = -nx * 28;
                            targetMy = -ny * 18;

                            heroSection.style.setProperty('--spot-x', `${((nx + 0.5) * 100).toFixed(1)}%`);
                            heroSection.style.setProperty('--spot-y', `${((ny + 0.5) * 100).toFixed(1)}%`);

                            if (!mouseRafId) {
                                mouseRafId = requestAnimationFrame(tickMouseDepth);
                            }
                        }, { passive: true });

                        heroSection.addEventListener('mouseleave', function () {
                            targetMx = 0;
                            targetMy = 0;
                            if (!mouseRafId) {
                                mouseRafId = requestAnimationFrame(tickMouseDepth);
                            }
                        });
                    }
                }
            }

            function normalizeText(str) {
                return (str || '')
                    .toString()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/đ/g, 'd')
                    .replace(/Đ/g, 'D')
                    .toLowerCase()
                    .trim();
            }

            // Hydrate completion status from localStorage
            let completedTotal = 0;
            let urgentTotal = 0;

            surveyCards.forEach(card => {
                const surveyId = card.getAttribute('data-survey-id');
                const isCompleted = Boolean(localStorage.getItem(`survey_completed_${surveyId}`));
                const isUrgent = card.getAttribute('data-urgent') === '1';

                if (isUrgent) urgentTotal++;
                card.setAttribute('data-search-normalized', normalizeText(card.getAttribute('data-search-text')));

                if (isCompleted) {
                    completedTotal++;
                    card.setAttribute('data-completed', '1');

                    const pill = card.querySelector('.survey-completed-pill');
                    if (pill) {
                        pill.classList.remove('hidden');
                        pill.classList.add('inline-flex');
                    }

                    const btn = card.querySelector('.survey-action-btn');
                    if (btn) {
                        btn.innerHTML = '<i class="bi bi-check-circle-fill" aria-hidden="true"></i><span>Đã khảo sát</span>';
                        btn.className = 'survey-action-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 group-hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold transition-colors shadow-sm';
                    }
                }
            });

            if (heroUserCompletedEl) {
                if (completedTotal > 0 && typeof window.updateNumberWithAnimation === 'function') {
                    setTimeout(() => window.updateNumberWithAnimation(heroUserCompletedEl, String(completedTotal)), 320);
                } else {
                    heroUserCompletedEl.textContent = String(completedTotal);
                }
            }

            const countMap = {
                all: surveyCards.length,
                pending: Math.max(0, surveyCards.length - completedTotal),
                completed: completedTotal,
                urgent: urgentTotal,
            };

            Object.entries(countMap).forEach(([key, val]) => {
                const el = document.querySelector(`[data-filter-count="${key}"]`);
                if (el) el.textContent = String(val);
            });

            // Segmented Filter Pill Indicator
            function positionFilterIndicator(activeBtn) {
                if (!filterGroup || !filterIndicator || !activeBtn) return;
                const groupRect = filterGroup.getBoundingClientRect();
                const btnRect = activeBtn.getBoundingClientRect();
                const x = btnRect.left - groupRect.left;
                const y = btnRect.top - groupRect.top;

                filterIndicator.style.width = `${btnRect.width}px`;
                filterIndicator.style.height = `${btnRect.height}px`;
                filterIndicator.style.transform = `translate3d(${x}px, ${y}px, 0)`;
                filterIndicator.style.opacity = '1';
            }

            const initialActiveBtn = filterButtons.find(b => b.getAttribute('data-filter') === activeFilter);
            if (initialActiveBtn) {
                requestAnimationFrame(() => positionFilterIndicator(initialActiveBtn));
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(() => {
                        const currentBtn = filterButtons.find(b => b.getAttribute('data-filter') === activeFilter);
                        positionFilterIndicator(currentBtn);
                    });
                }
            }

            window.addEventListener('resize', () => {
                const currentBtn = filterButtons.find(b => b.getAttribute('data-filter') === activeFilter);
                positionFilterIndicator(currentBtn);
            }, { passive: true });

            function applyFilters() {
                const query = normalizeText(searchInput ? searchInput.value : '');
                if (searchClear) {
                    searchClear.classList.toggle('hidden', query.length === 0);
                    searchClear.classList.toggle('inline-flex', query.length > 0);
                }

                let visible = 0;
                surveyCards.forEach(card => {
                    const isCompleted = card.getAttribute('data-completed') === '1';
                    const isUrgent = card.getAttribute('data-urgent') === '1';
                    const cardYear = card.getAttribute('data-school-year') || '';
                    const text = card.getAttribute('data-search-normalized') || '';

                    const matchesFilter =
                        activeFilter === 'all' ||
                        (activeFilter === 'pending' && !isCompleted) ||
                        (activeFilter === 'completed' && isCompleted) ||
                        (activeFilter === 'urgent' && isUrgent);

                    const matchesYear = activeYear === 'all' || cardYear === activeYear;
                    const matchesQuery = !query || text.includes(query);
                    const shouldShow = matchesFilter && matchesYear && matchesQuery;

                    card.classList.toggle('hidden', !shouldShow);
                    if (shouldShow) {
                        if (!card.classList.contains('lens-done')) {
                            card.classList.add('is-visible');
                        }
                        visible++;
                    }
                });

                if (visibleCountEl) {
                    if (typeof window.updateNumberWithAnimation === 'function') {
                        window.updateNumberWithAnimation(visibleCountEl, String(visible));
                    } else {
                        visibleCountEl.textContent = String(visible);
                    }
                }
                if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
            }

            function setActiveYear(nextYear) {
                activeYear = nextYear;
                yearButtons.forEach(btn => {
                    const isSelected = btn.getAttribute('data-year') === nextYear;
                    btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                    btn.className = isSelected
                        ? 'survey-year-btn px-3 py-1.5 rounded-lg text-xs font-bold bg-[#1f66b3] text-white border border-transparent transition cursor-pointer'
                        : 'survey-year-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:border-[#1f66b3] transition cursor-pointer';
                });
                applyFilters();
            }

            yearButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    setActiveYear(btn.getAttribute('data-year') || 'all');
                });
            });

            function setActiveFilter(nextFilter) {
                activeFilter = nextFilter;
                let selectedBtn = null;

                filterButtons.forEach(btn => {
                    const isSelected = btn.getAttribute('data-filter') === nextFilter;
                    btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                    if (isSelected) {
                        selectedBtn = btn;
                        btn.className = 'survey-filter-btn relative z-10 min-h-[38px] px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors cursor-pointer text-white';
                    } else {
                        btn.className = 'survey-filter-btn relative z-10 min-h-[38px] px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-semibold transition-colors cursor-pointer text-slate-700 dark:text-slate-200 hover:text-slate-900 dark:hover:text-white';
                    }
                });

                positionFilterIndicator(selectedBtn);
                applyFilters();
            }

            filterButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    setActiveFilter(btn.getAttribute('data-filter') || 'all');
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }

            if (searchClear && searchInput) {
                searchClear.addEventListener('click', () => {
                    searchInput.value = '';
                    applyFilters();
                    searchInput.focus();
                });
            }

            if (resetFiltersBtn) {
                resetFiltersBtn.addEventListener('click', () => {
                    if (searchInput) searchInput.value = '';
                    if (yearButtons.length) setActiveYear('all');
                    setActiveFilter('all');
                });
            }

            // Smooth CSS Grid FAQ Accordion
            const faqButtons = document.querySelectorAll('.faq-toggle');
            faqButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const panelId = button.getAttribute('aria-controls');
                    const panel = panelId ? document.getElementById(panelId) : null;
                    const chevron = button.querySelector('.faq-chevron');
                    const isExpanded = button.getAttribute('aria-expanded') === 'true';

                    button.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
                    if (panel) {
                        panel.classList.toggle('is-open', !isExpanded);
                        panel.setAttribute('aria-hidden', isExpanded ? 'true' : 'false');
                    }
                    if (chevron) chevron.classList.toggle('rotate-180', !isExpanded);
                });
            });
        });
    </script>
@endsection
