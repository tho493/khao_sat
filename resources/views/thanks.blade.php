@extends('layouts.home')

@section('title', 'Cảm ơn bạn đã tham gia khảo sát')

@section('content')
    <section class="min-h-[calc(100svh-var(--header-height,64px))] flex items-center justify-center px-4 py-12 sm:py-16">
        <div class="w-full max-w-xl">
            <div class="glass-effect lens-reveal p-7 sm:p-11 text-center border border-white/60 dark:border-white/10 shadow-2xl" style="--lens-delay: 0ms;">
                <div class="lens-reveal mb-6 flex justify-center" style="--lens-delay: 80ms;">
                    <div class="w-20 h-20 rounded-2xl bg-emerald-100 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-400/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shadow-inner">
                        <i class="bi bi-check2-circle text-4xl" aria-hidden="true"></i>
                    </div>
                </div>

                <div class="lens-reveal" style="--lens-delay: 140ms;">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200/80 dark:border-emerald-400/30 text-emerald-700 dark:text-emerald-300 text-xs font-bold uppercase tracking-wider mb-3">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        Ghi nhận thành công
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-3">
                        Cảm ơn bạn đã đóng góp ý kiến!
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-md mx-auto">
                        Phản hồi của bạn đã được hệ thống lưu lại an toàn nhằm nâng cao chất lượng đào tạo và dịch vụ tại Trường Đại học Sao Đỏ.
                    </p>
                </div>

                <div class="lens-reveal mt-6 rounded-xl bg-slate-50/90 dark:bg-slate-800/70 border border-slate-200/80 dark:border-slate-700/80 border-l-4 border-l-emerald-500 p-4 text-left flex items-center justify-between gap-4" style="--lens-delay: 210ms;">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Thời gian tiếp nhận</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-slate-100 mt-0.5 tabular-nums">
                            {{ now()->format('H:i:s · d/m/Y') }}
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-100/80 dark:bg-emerald-500/20 px-2.5 py-1 rounded-lg">
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                        <span>Đã đồng bộ</span>
                    </span>
                </div>

                <div class="lens-reveal mt-7 flex flex-col sm:flex-row items-center justify-center gap-3" style="--lens-delay: 280ms;">
                    <a href="{{ route('khao-sat.index') }}"
                        class="w-full sm:w-auto min-h-[46px] px-6 py-3 rounded-xl bg-[#1f66b3] hover:bg-[#174a7e] text-white font-bold text-sm sm:text-base inline-flex items-center justify-center gap-2 transition-all duration-200 hover:-translate-y-0.5 shadow-lg">
                        <i class="bi bi-house-door-fill" aria-hidden="true"></i>
                        <span>Về trang chủ</span>
                    </a>
                    <button type="button" onclick="window.print()"
                        class="w-full sm:w-auto min-h-[46px] px-5 py-3 rounded-xl bg-white/80 dark:bg-slate-800/80 hover:bg-white dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600 font-semibold text-sm sm:text-base inline-flex items-center justify-center gap-2 transition cursor-pointer">
                        <i class="bi bi-printer" aria-hidden="true"></i>
                        <span>In xác nhận</span>
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof window.revealLensIn === 'function') {
            window.revealLensIn(document.getElementById('main-content-body'));
        }
    });
</script>
@endpush
