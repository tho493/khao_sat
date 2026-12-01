@extends('layouts.home')

@section('title', $message)

@push('styles')
    <style>
        .closed-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100svh - var(--header-height, 64px));
            padding: 32px 16px;
        }

        .closed-card {
            position: relative;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 22px;
            max-width: 640px;
            width: 100%;
            box-shadow: 0 20px 50px -15px rgba(15, 23, 42, 0.2);
        }

        .closed-sheen {
            background: linear-gradient(
                112deg,
                transparent 28%,
                rgba(255, 255, 255, 0.22) 48%,
                rgba(56, 189, 248, 0.14) 54%,
                transparent 72%
            );
            transform: translate3d(-120%, 0, 0);
            pointer-events: none;
        }

        .closed-card.is-visible .closed-sheen,
        .closed-card.lens-done .closed-sheen {
            animation: closedCardSheen 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.12s forwards;
        }

        @keyframes closedCardSheen {
            0% {
                transform: translate3d(-120%, 0, 0);
                opacity: 0;
            }
            30% {
                opacity: 1;
            }
            100% {
                transform: translate3d(125%, 0, 0);
                opacity: 0;
            }
        }

        html.dark .closed-card {
            background: rgba(15, 23, 42, 0.78) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 24px 60px -16px rgba(0, 0, 0, 0.55);
        }
    </style>
@endpush

@section('content')
    <div class="closed-container">
        <div class="closed-card lens-reveal p-7 sm:p-11" style="--lens-delay: 0ms;">
            <div class="closed-sheen absolute inset-0 z-0" aria-hidden="true"></div>

            <div class="relative z-10 text-center">
                {{-- Icon --}}
                <div class="lens-reveal mb-6 flex justify-center" style="--lens-delay: 80ms;">
                    @if ($reason == 'not_started_yet')
                        <div class="w-20 h-20 rounded-2xl bg-sky-100 dark:bg-sky-500/15 border border-sky-200 dark:border-sky-400/30 flex items-center justify-center text-sky-600 dark:text-sky-400 shadow-inner">
                            <i class="bi bi-hourglass-split text-4xl" aria-hidden="true"></i>
                        </div>
                    @else
                        <div class="w-20 h-20 rounded-2xl bg-rose-100 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-400/30 flex items-center justify-center text-rose-600 dark:text-rose-400 shadow-inner">
                            <i class="bi bi-lock-fill text-4xl" aria-hidden="true"></i>
                        </div>
                    @endif
                </div>

                {{-- Tiêu đề & tên đợt --}}
                <div class="lens-reveal" style="--lens-delay: 140ms;">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-3">
                        {{ $message ?? 'Không thể truy cập khảo sát' }}
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                        Bạn không thể tham gia vào đợt khảo sát:
                        <strong class="block mt-1 text-base sm:text-lg text-slate-900 dark:text-white font-bold">
                            “{{ $dotKhaoSat->ten_dot }}”
                        </strong>
                    </p>
                </div>

                {{-- Lý do --}}
                <div class="lens-reveal mt-5" style="--lens-delay: 200ms;">
                    @if ($reason == 'not_started_yet')
                        <div class="inline-flex items-center gap-2.5 px-4 py-3 rounded-xl bg-sky-50 dark:bg-sky-500/15 border border-sky-200 dark:border-sky-400/30 text-sky-800 dark:text-sky-300 text-sm font-medium text-left">
                            <i class="bi bi-info-circle-fill flex-shrink-0" aria-hidden="true"></i>
                            <span>Khảo sát chưa bắt đầu. Vui lòng quay lại khi đợt mở.</span>
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2.5 px-4 py-3 rounded-xl bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-400/30 text-rose-800 dark:text-rose-300 text-sm font-medium text-left">
                            <i class="bi bi-x-circle-fill flex-shrink-0" aria-hidden="true"></i>
                            <span>Khảo sát đã kết thúc hoặc đã được đóng lại.</span>
                        </div>
                    @endif
                </div>

                {{-- Thời gian khảo sát --}}
                <div class="lens-reveal mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 text-left rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/80 dark:border-slate-700/80 border-l-4 border-l-[#1f66b3] dark:border-l-sky-400 p-4"
                    style="--lens-delay: 260ms;">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Bắt đầu</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ \Carbon\Carbon::parse($dotKhaoSat->tungay)->format('H:i, d/m/Y') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1">Kết thúc</p>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ \Carbon\Carbon::parse($dotKhaoSat->denngay)->format('H:i, d/m/Y') }}
                        </p>
                    </div>
                </div>

                {{-- Nút quay lại --}}
                <div class="lens-reveal mt-7" style="--lens-delay: 320ms;">
                    <a href="{{ route('khao-sat.index') }}"
                        class="min-h-[46px] px-6 py-3 rounded-xl bg-[#1f66b3] hover:bg-[#174a7e] text-white font-bold text-sm sm:text-base inline-flex items-center justify-center gap-2 transition-all duration-200 hover:-translate-x-0.5 shadow-lg">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i>
                        <span>Quay về danh sách khảo sát</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.revealLensIn === 'function') {
            window.revealLensIn(document.querySelector('.closed-container'));
        }
    });
</script>
@endpush
