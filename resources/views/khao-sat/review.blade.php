@extends('layouts.home')
@section('title', 'Kết quả khảo sát của bạn')

@push('styles')
<style>
    @media print {
        header.sticky-header,
        footer,
        #back-to-top-btn,
        #pwa-install-banner,
        #pwa-ios-popup,
        .review-actions {
            display: none !important;
        }

        body,
        #main-content,
        .review-wrap {
            background: #ffffff !important;
            color: #0f172a !important;
            padding: 0 !important;
        }

        .review-receipt {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            background: #ffffff !important;
        }

        .review-answer-card {
            break-inside: avoid;
            page-break-inside: avoid;
            border-color: #cbd5e1 !important;
            background: #ffffff !important;
        }
    }
</style>
@endpush

@section('content')
    @php
        $phieuInfo = $reviewData['phieu_info'] ?? [];
        $personalAnswers = $reviewData['personal_info_answers'] ?? [];
        $surveyAnswers = $reviewData['survey_answers'] ?? [];
        $totalQuestions = (int) ($reviewData['total_questions'] ?? 0);
        $personalCount = (int) ($reviewData['personal_info_count'] ?? 0);
        $surveyCount = (int) ($reviewData['survey_questions_count'] ?? 0);
    @endphp

    <section class="review-wrap py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="review-receipt glass-effect lens-reveal overflow-hidden border border-white/60 dark:border-white/10 shadow-2xl" role="region" aria-labelledby="kh-sr-head" style="--lens-delay: 0ms;">

                {{-- Architectural Receipt Header --}}
                <div class="relative overflow-hidden bg-gradient-to-br from-[#0f2f56] via-[#174a7e] to-[#1f66b3] dark:from-[#0b1c36] dark:via-[#112749] dark:to-[#173968] text-white p-6 sm:p-8 border-b border-white/15">
                    <div class="absolute -right-8 -top-8 w-44 h-44 rounded-full bg-white/5 pointer-events-none" aria-hidden="true"></div>

                    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-emerald-400/20 border border-emerald-300/35 text-emerald-300 flex items-center justify-center flex-shrink-0 shadow-inner">
                                <i class="bi bi-patch-check-fill text-2xl sm:text-3xl" aria-hidden="true"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-sky-200 mb-1">
                                    Biên nhận phiếu khảo sát
                                </span>
                                <h1 id="kh-sr-head" class="text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                                    Đã hoàn thành khảo sát
                                </h1>
                                <p class="text-sm text-sky-100/90 mt-1 leading-relaxed">
                                    {{ $phieuInfo['ten_dot'] ?? 'Đợt khảo sát' }} · Cảm ơn bạn đã đóng góp ý kiến
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 flex-shrink-0">
                            <div class="rounded-xl bg-white/10 border border-white/20 px-3 py-2.5 text-center backdrop-blur-sm">
                                <div class="review-kpi-num text-lg sm:text-xl font-extrabold text-white tabular-nums" data-target="{{ $totalQuestions }}">
                                    {{ $totalQuestions }}
                                </div>
                                <div class="text-[11px] text-sky-100/80 font-medium mt-0.5">Tổng câu</div>
                            </div>
                            <div class="rounded-xl bg-white/10 border border-white/20 px-3 py-2.5 text-center backdrop-blur-sm">
                                <div class="review-kpi-num text-lg sm:text-xl font-extrabold text-white tabular-nums" data-target="{{ $personalCount }}">
                                    {{ $personalCount }}
                                </div>
                                <div class="text-[11px] text-sky-100/80 font-medium mt-0.5">Cá nhân</div>
                            </div>
                            <div class="rounded-xl bg-white/10 border border-white/20 px-3 py-2.5 text-center backdrop-blur-sm">
                                <div class="review-kpi-num text-lg sm:text-xl font-extrabold text-white tabular-nums" data-target="{{ $surveyCount }}">
                                    {{ $surveyCount }}
                                </div>
                                <div class="text-[11px] text-sky-100/80 font-medium mt-0.5">Nội dung</div>
                            </div>
                        </div>
                    </div>

                    @if(!empty($reviewData['has_duplicate_answer']))
                        <div class="relative z-10 mt-5 rounded-xl bg-amber-500/20 border border-amber-300/40 px-4 py-3 text-sm text-amber-100 flex items-start gap-2.5">
                            <i class="bi bi-exclamation-triangle-fill text-amber-300 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                            <span>Một hoặc nhiều câu trả lời của bạn đã được ghi nhận trước đó trong đợt khảo sát này. Vui lòng không gửi lặp lại nhiều lần.</span>
                        </div>
                    @endif
                </div>

                <div class="p-5 sm:p-8 space-y-8">
                    {{-- Metadata Grid --}}
                    <div aria-labelledby="block-info" class="lens-reveal" style="--lens-delay: 80ms;">
                        <h2 id="block-info" class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2 mb-4">
                            <i class="bi bi-person-badge text-[#1f66b3] dark:text-sky-400" aria-hidden="true"></i>
                            <span>Thông tin phiếu khảo sát</span>
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div class="rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/80 dark:border-white/10 p-3.5">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                    <i class="bi bi-hash" aria-hidden="true"></i> Mã định danh
                                </p>
                                <p class="mt-1 font-mono font-bold text-slate-900 dark:text-white text-sm sm:text-base">
                                    #{{ $phieuInfo['id'] ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/80 dark:border-white/10 p-3.5">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                    <i class="bi bi-calendar-check" aria-hidden="true"></i> Thời gian nộp
                                </p>
                                <p class="mt-1 font-semibold text-slate-900 dark:text-white text-sm tabular-nums">
                                    {{ $phieuInfo['thoi_gian_nop'] ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/80 dark:border-white/10 p-3.5">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                    <i class="bi bi-stopwatch" aria-hidden="true"></i> Thời gian làm
                                </p>
                                <p class="mt-1 font-semibold text-slate-900 dark:text-white text-sm tabular-nums">
                                    {{ $phieuInfo['thoi_gian_lam_bai'] ?? 'N/A' }}
                                </p>
                            </div>
                            <div class="rounded-xl bg-white/80 dark:bg-slate-800/75 border border-slate-200/80 dark:border-white/10 p-3.5">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 flex items-center gap-1.5">
                                    <i class="bi bi-laptop" aria-hidden="true"></i> Thiết bị
                                </p>
                                <p class="mt-1 font-semibold text-slate-900 dark:text-white text-sm truncate" title="{{ $phieuInfo['thiet_bi'] ?? 'N/A' }}">
                                    {{ $phieuInfo['thiet_bi'] ?? 'N/A' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Personal Info Answers --}}
                    @if(!empty($personalAnswers))
                        <div aria-labelledby="block-pi" class="lens-reveal" style="--lens-delay: 140ms;">
                            <h2 id="block-pi" class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2 mb-4">
                                <i class="bi bi-person-circle text-[#1f66b3] dark:text-sky-400" aria-hidden="true"></i>
                                <span>Thông tin người tham gia</span>
                            </h2>
                            <div class="rounded-2xl overflow-hidden border border-slate-200/80 dark:border-white/10 bg-white/80 dark:bg-slate-800/60 divide-y divide-slate-200/70 dark:divide-white/10">
                                @foreach($personalAnswers as $answer)
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-1.5 sm:gap-4 px-4 py-3 text-sm">
                                        <div class="sm:col-span-5 font-semibold text-slate-600 dark:text-slate-300">
                                            {{ $answer['cau_hoi'] }}
                                        </div>
                                        <div class="sm:col-span-7 font-bold text-slate-900 dark:text-white">
                                            {{ $answer['cau_tra_loi'] }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Survey Question Answers --}}
                    @if(!empty($surveyAnswers))
                        <div aria-labelledby="block-survey" class="lens-reveal" style="--lens-delay: 190ms;">
                            <h2 id="block-survey" class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white flex items-center gap-2 mb-4">
                                <i class="bi bi-card-checklist text-[#1f66b3] dark:text-sky-400" aria-hidden="true"></i>
                                <span>Chi tiết câu trả lời khảo sát</span>
                            </h2>

                            <div class="space-y-3">
                                @foreach($surveyAnswers as $index => $answer)
                                    <div class="review-answer-card lens-reveal rounded-2xl bg-white/85 dark:bg-slate-800/70 border border-slate-200/80 dark:border-white/10 border-l-4 border-l-[#1f66b3] dark:border-l-sky-400 p-4 sm:p-5 transition hover:-translate-y-0.5 hover:shadow-md" style="--lens-delay: {{ min($loop->index, 8) * 35 }}ms;">
                                        <div class="flex items-start gap-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#1f66b3] dark:bg-sky-500 text-white text-xs font-bold flex-shrink-0 mt-0.5 tabular-nums">
                                                Câu {{ $index + 1 }}
                                            </span>
                                            <div class="min-w-0 flex-1">
                                                <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-snug">
                                                    {{ $answer['cau_hoi'] }}
                                                </h3>

                                                <div class="mt-2.5 pt-2.5 border-t border-slate-200/70 dark:border-white/10 text-sm text-slate-700 dark:text-slate-200">
                                                    @if(is_array($answer['cau_tra_loi']))
                                                        <ul class="space-y-1.5">
                                                            @forelse($answer['cau_tra_loi'] as $item)
                                                                <li class="flex items-start gap-2">
                                                                    <i class="bi bi-check2-square text-[#1f66b3] dark:text-sky-400 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                                                                    <span class="font-medium">{{ $item }}</span>
                                                                </li>
                                                            @empty
                                                                <li class="text-slate-400 dark:text-slate-500 italic">(Không trả lời)</li>
                                                            @endforelse
                                                        </ul>
                                                    @else
                                                        <p class="flex items-start gap-2 font-medium">
                                                            <i class="bi bi-chat-quote-fill text-[#1f66b3] dark:text-sky-400 mt-0.5 flex-shrink-0" aria-hidden="true"></i>
                                                            <span>{{ $answer['cau_tra_loi'] ?: '(Không trả lời)' }}</span>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(empty($personalAnswers) && empty($surveyAnswers))
                        <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-8 text-center">
                            <i class="bi bi-inbox text-4xl text-slate-400" aria-hidden="true"></i>
                            <p class="text-slate-600 dark:text-slate-400 mt-2 text-sm">Không có dữ liệu câu trả lời.</p>
                        </div>
                    @endif

                    {{-- Footer Actions --}}
                    <div class="review-actions pt-4 border-t border-slate-200/80 dark:border-white/10 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <button type="button" onclick="window.print()"
                            class="w-full sm:w-auto min-h-[46px] px-6 py-2.5 rounded-xl bg-[#1f66b3] hover:bg-[#174a7e] text-white font-bold text-sm sm:text-base inline-flex items-center justify-center gap-2 transition shadow-md cursor-pointer">
                            <i class="bi bi-printer-fill" aria-hidden="true"></i>
                            <span>In / Lưu PDF biên nhận</span>
                        </button>
                        <a href="{{ route('khao-sat.index') }}"
                            class="w-full sm:w-auto min-h-[46px] px-6 py-2.5 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 font-semibold text-sm sm:text-base inline-flex items-center justify-center gap-2 transition">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i>
                            <span>Quay lại danh sách</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.revealLensIn === 'function') {
                window.revealLensIn(document.querySelector('.review-wrap'));
            }

            if (typeof window.updateNumberWithAnimation === 'function') {
                document.querySelectorAll('.review-kpi-num').forEach(el => {
                    const target = el.getAttribute('data-target');
                    if (!target) return;
                    el.setAttribute('data-ios-value', '0');
                    setTimeout(() => window.updateNumberWithAnimation(el, target), 220);
                });
            }

            @if(!empty($isNewSubmission))
                if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                const scriptConfetti = document.createElement('script');
                scriptConfetti.src = "https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js";
                scriptConfetti.defer = true;
                scriptConfetti.onload = function () {
                    const duration = 3500;
                    const end = Date.now() + duration;
                    (function frame() {
                        confetti({ particleCount: 4, angle: 60, spread: 58, origin: { x: 0, y: 0.55 } });
                        confetti({ particleCount: 4, angle: 120, spread: 58, origin: { x: 1, y: 0.55 } });
                        if (Date.now() < end) requestAnimationFrame(frame);
                    }());
                };
                document.head.appendChild(scriptConfetti);
            @endif
        });
    </script>
    @endpush
@endsection
