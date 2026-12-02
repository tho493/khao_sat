@extends('layouts.home')

@section('title',$dotKhaoSat->ten_dot)
@section('description',$dotKhaoSat->mota)
@section('og:description',$dotKhaoSat->mota)
@if ($dotKhaoSat->image_url)
    @section('og:image',asset($dotKhaoSat->image_url))
    @php
        $imagePath = public_path($dotKhaoSat->image_url);
        if (file_exists($imagePath)) {
            $imageSize = getimagesize($imagePath);
            if ($imageSize !== false) {
                $imageWidth = $imageSize[0];
                $imageHeight = $imageSize[1];
                $imageMimeType = $imageSize['mime'] ?? 'image/png';
            }
        }
    @endphp
    @if (isset($imageWidth) && isset($imageHeight))
        @section('og:image:width', $imageWidth)
        @section('og:image:height', $imageHeight)
        @section('og:image:type', $imageMimeType)
    @endif
@endif

@push('header-scripts')
    <script src='https://cdn.jsdelivr.net/npm/disable-devtool'></script>
    <script>/* Obfuscated by tho493 */function _0x1e7c() { var _0x4de245 = ['OK...\x20bạn\x20thì\x20giỏi\x20rồi\x20🥲', 'Ơ...\x20sao\x20lại\x20bật\x20DevTools?\x20🤨', 'margin-top:20px;\x20color:#8b8b94;', 'length', '649968ggjWBE', 'Không\x20tin\x20à?\x20Vào\x20console\x20gõ\x2010000\x20lần\x20true', '16917sFRYqS', '90MBETym', '2135944RTjJbU', 'body', 'DOMContentLoaded', 'createElement', 'align-items:center', 'contains', 'innerHTML', 'cssText', 'join', 'justify-content:center', 'Không\x20có\x20flag\x20đâu\x20😅', '21qsgJsP', 'button:hover\x20{\x20transform:translateY(-2px);\x20background:#1d4ed8;\x20}', 'cursor:pointer;\x20background:#2563eb;\x20color:#fff;\x20transition:.2s;', '<div\x20class=\x22sub\x22\x20id=\x22sub\x22>Tắt\x20devtool\x20và\x20reload\x20để\x20tiếp\x20tục</div>', '104915HSBRmS', 'toString', 'font-family:inherit;', 'font-size:15px;\x20transition:.4s;\x20min-height:24px;', '__guard_', 'textContent', 'documentElement', '4964860pJBFnB', 'span', 'loading', 'function', '<div\x20id=\x22typing\x22\x20style=\x22', '759936MrRoZj', 'inset:0', 'cursor', 'padding:14px\x2034px;\x20font-size:15px;\x20font-weight:600;', 'typing', '@keyframes\x20blink\x20{\x2050%\x20{\x20opacity:0\x20}\x20}', 'Đẳng\x20cấp\x20quá,\x20không\x20dám\x20bug\x20🤣', 'undefined', 'display:flex', 'getElementById', '</div>', 'slice', 'font-family:Inter,system-ui,sans-serif', '<button\x20onclick=\x22location.reload()\x22>Reload</button>', 'position:fixed', 'margin-top:40px;\x20border:none;\x20border-radius:14px;', 'appendChild', '__devtoolWarningFn', '</style>', 'line-height:1.2;\x20min-height:140px;', '\x22></div>', 'overflow:hidden', 'from', '4393314IXLxxN', '300DzrzSm', '<div\x20style=\x22text-align:center;max-width:760px;padding:40px\x22>', '.sub\x20{']; _0x1e7c = function () { return _0x4de245; }; return _0x1e7c(); } var _0x20e7dc = _0xe2c6; (function (_0x1a768d, _0x180aec) { var _0x35380c = _0xe2c6, _0x3a60a0 = _0x1a768d(); while (!![]) { try { var _0x53f40d = parseInt(_0x35380c(0x1ac)) / 0x1 + -parseInt(_0x35380c(0x18d)) / 0x2 + parseInt(_0x35380c(0x18f)) / 0x3 * (-parseInt(_0x35380c(0x186)) / 0x4) + -parseInt(_0x35380c(0x1a0)) / 0x5 * (parseInt(_0x35380c(0x190)) / 0x6) + parseInt(_0x35380c(0x19c)) / 0x7 * (parseInt(_0x35380c(0x191)) / 0x8) + parseInt(_0x35380c(0x185)) / 0x9 + -parseInt(_0x35380c(0x1a7)) / 0xa; if (_0x53f40d === _0x180aec) break; else _0x3a60a0['push'](_0x3a60a0['shift']()); } catch (_0xe09b68) { _0x3a60a0['push'](_0x3a60a0['shift']()); } } }(_0x1e7c, 0x779c1), (function () { var _0x2ab05f = _0xe2c6, _0xeefa7d = ![], _0x54aed0 = null, _0x4ebcb3 = _0x2ab05f(0x1a4) + Math['random']()[_0x2ab05f(0x1a1)](0x24)[_0x2ab05f(0x179)](0x2); function _0x2bce33() { var _0x2b82b1 = _0x2ab05f; if (!_0xeefa7d) return; if (_0x54aed0 && document[_0x2b82b1(0x1a6)][_0x2b82b1(0x196)](_0x54aed0)) return; if (!document[_0x2b82b1(0x192)]) { document['readyState'] === _0x2b82b1(0x1a9) ? document['addEventListener'](_0x2b82b1(0x193), _0x2bce33) : setTimeout(_0x2bce33, 0x32); return; } document[_0x2b82b1(0x192)][_0x2b82b1(0x197)] = ''; var _0x376305 = document[_0x2b82b1(0x194)]('div'); _0x376305['id'] = _0x4ebcb3, _0x376305['style'][_0x2b82b1(0x198)] = [_0x2b82b1(0x17c), _0x2b82b1(0x16f), 'z-index:2147483647', 'background:#09090b', _0x2b82b1(0x176), _0x2b82b1(0x195), _0x2b82b1(0x19a), _0x2b82b1(0x183), _0x2b82b1(0x17a), 'color:#fff'][_0x2b82b1(0x199)](';'), _0x376305['innerHTML'] = ['<style>', _0x2b82b1(0x173), '.cursor\x20{\x20animation:blink\x20.8s\x20infinite;\x20}', _0x2b82b1(0x188), _0x2b82b1(0x18b), _0x2b82b1(0x1a3), '}', 'button\x20{', _0x2b82b1(0x17d), _0x2b82b1(0x171), _0x2b82b1(0x19e), _0x2b82b1(0x1a2), '}', _0x2b82b1(0x19d), _0x2b82b1(0x180), _0x2b82b1(0x187), _0x2b82b1(0x1ab), 'margin-top:30px;\x20font-size:56px;\x20font-weight:800;', _0x2b82b1(0x181), _0x2b82b1(0x182), _0x2b82b1(0x19f), _0x2b82b1(0x17b), _0x2b82b1(0x178)][_0x2b82b1(0x199)](''), document['body'][_0x2b82b1(0x17e)](_0x376305), _0x54aed0 = _0x376305; var _0x4c4a5d = ['Làm\x20gì\x20đấy...\x20👀', _0x2b82b1(0x18a), 'Định\x20debug\x20em\x20à?\x20😭', _0x2b82b1(0x19b), _0x2b82b1(0x189), _0x2b82b1(0x174), _0x2b82b1(0x18e)], _0xba1618 = document[_0x2b82b1(0x177)](_0x2b82b1(0x172)), _0xe89456 = 0x0; function _0x32cda0(_0x1999d9) { var _0x591d85 = _0x2b82b1; if (!_0xba1618) return; _0xba1618[_0x591d85(0x197)] = ''; var _0x5bbcdb = Array[_0x591d85(0x184)](_0x1999d9), _0x377c8f = 0x0, _0x1d3947 = setInterval(function () { var _0x2ba884 = _0x591d85; _0xba1618[_0x2ba884(0x1a5)] = _0x5bbcdb[_0x2ba884(0x179)](0x0, _0x377c8f++)['join'](''); var _0x2984ce = document[_0x2ba884(0x194)](_0x2ba884(0x1a8)); _0x2984ce['className'] = _0x2ba884(0x170), _0x2984ce['textContent'] = '|', _0xba1618['appendChild'](_0x2984ce); if (_0x377c8f > _0x5bbcdb[_0x2ba884(0x18c)]) clearInterval(_0x1d3947); }, 0x2d); } function _0x76b11e() { _0x32cda0(_0x4c4a5d[_0xe89456]), _0xe89456 = (_0xe89456 + 0x1) % _0x4c4a5d['length']; } _0x76b11e(), setInterval(_0x76b11e, 0x1194); } function _0x40af43() { if (_0xeefa7d) return; _0xeefa7d = !![], _0x2bce33(), setInterval(_0x2bce33, 0x1f4); } window[_0x2ab05f(0x17f)] = _0x40af43; }())); typeof DisableDevtool !== _0x20e7dc(0x175) && DisableDevtool({ 'ondevtoolopen': function (_0x562588, _0x46a640) { var _0x6364cd = _0x20e7dc; window[_0x6364cd(0x17f)] && window[_0x6364cd(0x17f)](); }, 'clearLog': !![], 'disableMenu': !![], 'interval': 0xc8 }); function _0xe2c6(_0x4d9e74, _0x20e3ca) { _0x4d9e74 = _0x4d9e74 - 0x16f; var _0x1e7c28 = _0x1e7c(); var _0xe2c666 = _0x1e7c28[_0x4d9e74]; return _0xe2c666; } setInterval(function () { var _0x1e55ce = _0x20e7dc; typeof window[_0x1e55ce(0x17f)] !== _0x1e55ce(0x1aa) && (document['body'][_0x1e55ce(0x197)] = '', location['reload']()); }, 0x3e8);</script>
@endpush

@push('styles')
<style>
    /* ── DevTool Warning ─────────────────────────────────── */
    .devtool-warning {
        position: fixed;
        inset: 0;
        z-index: 2147483647;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(10, 15, 30, 0.97);
        font-family: 'Be Vietnam Pro', system-ui, sans-serif;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .devtool-warning__card {
        text-align: center;
        color: #fff;
        padding: 44px 36px;
        max-width: 460px;
        width: 90%;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.13);
        border-radius: 24px;
        box-shadow: 0 32px 80px rgba(0, 0, 0, 0.55);
    }

    .devtool-warning__icon {
        font-size: 56px;
        margin-bottom: 20px;
        line-height: 1;
    }

    .devtool-warning__title {
        margin: 0 0 14px;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .devtool-warning__desc {
        margin: 0 0 28px;
        font-size: 14px;
        line-height: 1.75;
        color: rgba(255, 255, 255, 0.68);
    }

    .devtool-warning__btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 11px 28px;
        border-radius: 12px;
        border: none;
        cursor: pointer;
        background: #3b82f6;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        font-family: inherit;
        transition: background 0.2s ease, transform 0.15s ease;
    }

    .devtool-warning__btn:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }

    .devtool-warning__btn:active {
        transform: translateY(0);
    }
    .progress-section {
        position: sticky;
        top: var(--sticky-sidebar-top, 92px);
        transition: top 0.42s cubic-bezier(0.22, 1, 0.36, 1);
    }
    
    @media (max-width: 1023px) {
        .progress-section {
            position: static;
            transition: none;
        }
    }

    .form-input, .form-textarea, .form-radio, .form-checkbox {
        transition: all 0.2s ease-in-out;
    }

     .flash-effect {
            position: relative;
            z-index: 1;
        }

    .flash-effect::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: inherit;
        z-index: -1;
        animation: flashAnimation 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) 3 forwards;
    }

    @keyframes flashAnimation {
        0% {
            box-shadow: 0 0 0 0px rgba(79, 70, 229, 0.4);
        }
        100% {
            box-shadow: 0 0 0 20px rgba(79, 70, 229, 0);
        }
    }

    .flash-effect-input {
        animation: flashInputAnimation 1s ease-out 3;
    }

    @keyframes flashInputAnimation {
        0% {
            box-shadow: 0 0 0 0px rgba(79, 70, 229, 0);
        }
        25% {
            box-shadow: 0 0 0 5px rgba(79, 70, 229, 0.3);
        }
        100% {
            box-shadow: 0 0 0 0px rgba(79, 70, 229, 0);
        }
    }

    .unanswered-question {
        background-color: rgba(254, 202, 202, 0.35) !important; /* red-200 with opacity */
        border-color: rgba(248, 113, 113, 0.7) !important; /* red-400 with opacity */
        transition: all 0.25s ease-in-out;
    }

    .unanswered-question label:first-child {
        color: #991b1b !important; /* red-800 for question text */
    }

    html.dark .unanswered-question {
        background-color: rgba(127, 29, 29, 0.35) !important;
        border-color: rgba(248, 113, 113, 0.7) !important;
    }

    html.dark .unanswered-question label:first-child {
        color: #fecaca !important;
    }

    .question-card {
        scroll-margin-top: 90px;
    }

    .question-card:focus-within {
        background-color: rgba(239, 246, 255, 0.5) !important; /* blue-50 with opacity */
        border-color: #3b82f6 !important; /* blue-500 */
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        transition: all 0.3s ease-in-out;
    }

    #survey-timer,
    #survey-timer-collapsed,
    #answeredCount,
    #totalCount,
    #requiredCount,
    #optionalCount,
    #answeredCountCollapsed,
    #totalCountCollapsed {
        font-variant-numeric: tabular-nums;
    }

    .shake-effect {
        animation: shake 0.5s ease-in-out;
        border-color: rgba(239, 68, 68, 0.8) !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2) !important;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        15%, 45%, 75% { transform: translateX(-6px); }
        30%, 60%, 90% { transform: translateX(6px); }
    }

    /* Dark mode support for survey-completed-screen */
    html.dark #survey-completed-screen .bg-gradient-to-br {
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(59, 130, 246, 0.15)) !important;
    }

    html.dark #survey-completed-screen h1 {
        color: #f8fafc !important;
    }

    html.dark #survey-completed-screen p.text-slate-600 {
        color: #cbd5e1 !important;
    }

    html.dark #btn-redo-survey {
        background-color: #334155 !important;
        color: #e2e8f0 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }

    html.dark #btn-redo-survey:hover {
        background-color: #475569 !important;
        color: #ef4444 !important;
    }

    html.dark #btn-home-completed {
        background-color: #1e293b !important;
        color: #f1f5f9 !important;
        border-color: rgba(255, 255, 255, 0.12) !important;
    }

    html.dark #btn-home-completed:hover {
        background-color: #334155 !important;
    }


    html.dark #completed-submission-id {
        background-color: #1e293b !important;
        color: #cbd5e1 !important;
    }

    /* Slide transition for survey pages */
    #survey-pages-container {
        position: relative;
        scroll-margin-top: 90px;
        transition: height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    #survey-pages-container.animating {
        overflow: hidden;
    }
    
    #survey-pages-container.animating .survey-page {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 10;
        pointer-events: none;
        will-change: transform, opacity;
    }
    
    #survey-pages-container.animating .survey-page.active-slide {
        z-index: 20;
        pointer-events: auto;
    }

    /* Keyframes for sliding transition with optical lens focus */
    .slide-out-left {
        animation: slideOutLeft-effect 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .slide-in-right {
        animation: slideInRight-effect 0.42s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .slide-out-right {
        animation: slideOutRight-effect 0.38s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .slide-in-left {
        animation: slideInLeft-effect 0.42s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @keyframes slideOutLeft-effect {
        from { transform: translateX(0) scale(1); opacity: 1; filter: blur(0); }
        to { transform: translateX(-100%) scale(0.97); opacity: 0; filter: blur(4px); }
    }
    @keyframes slideInRight-effect {
        from { transform: translateX(100%) scale(1.03); opacity: 0; filter: blur(5px); }
        to { transform: translateX(0) scale(1); opacity: 1; filter: blur(0); }
    }
    @keyframes slideOutRight-effect {
        from { transform: translateX(0) scale(1); opacity: 1; filter: blur(0); }
        to { transform: translateX(100%) scale(0.97); opacity: 0; filter: blur(4px); }
    }
    @keyframes slideInLeft-effect {
        from { transform: translateX(-100%) scale(1.03); opacity: 0; filter: blur(5px); }
        to { transform: translateX(0) scale(1); opacity: 1; filter: blur(0); }
    }

    #mobile-sticky-nav.is-at-bottom {
        opacity: 0;
        transform: translate3d(0, 120%, 0);
        pointer-events: none;
    }
</style>
@endpush

@php
    $conditionalMap = $mauKhaoSat->cauHoi
        ->whereNotNull('cau_dieukien_id')
        ->mapWithKeys(function ($item) use ($mauKhaoSat) {
            $condition = json_decode($item->dieukien_hienthi, true);
            $parentQuestion = $mauKhaoSat->cauHoi->firstWhere('id', $item->cau_dieukien_id);
            return [$item->id => [
                'parentId' => $item->cau_dieukien_id,
                'parentType' => $parentQuestion ? $parentQuestion->loai_cauhoi : null,
                'requiredValue' => (string)($condition['value'] ?? null),
                'isOriginallyRequired' => (bool)$item->batbuoc
            ]];
        });
    $questionCounterGlobal = 0;
@endphp

@section('content')
    @if(!empty($adminModeWarning))
        <div id="admin-warning" class="mb-4 sm:mb-6 px-3 sm:px-0" style="position: sticky; top: var(--sticky-sidebar-top, 76px); transition: top 0.42s cubic-bezier(0.22, 1, 0.36, 1); z-index: 50;">
            <div class="glass-effect bg-yellow-100/70 border-l-4 border-yellow-300 text-yellow-800 p-3 sm:p-4 rounded shadow flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-0 backdrop-blur-md">
                <div class="flex items-start gap-2 flex-1">
                    <i class="bi bi-exclamation-triangle-fill mt-0.5 flex-shrink-0"></i>
                    <span class="text-sm sm:text-base">{{ $adminModeWarning }}</span>
                </div>
                <div class="ml-auto flex gap-2 w-full sm:w-auto">
                    <a href="{{ route('admin.dot-khao-sat.show', $dotKhaoSat->id) }}" class="inline-flex items-center justify-center px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700 transition flex-1 sm:flex-initial">
                        <i class="bi bi-speedometer2 mr-1"></i> <span class="hidden xs:inline">Về trang quản trị</span><span class="xs:hidden">Quản trị</span>
                    </a>
                    <button type="button" onclick="document.getElementById('admin-warning').style.display='none';" class="inline-flex items-center justify-center px-2 py-1.5 bg-gray-200 text-gray-700 text-xs font-semibold rounded hover:bg-gray-300 transition flex-shrink-0" title="Ẩn cảnh báo">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Màn hình đã hoàn thành (Ẩn mặc định) -->
    <div id="survey-completed-screen" class="hidden container mx-auto py-12 px-4">
        <div class="lens-reveal max-w-2xl mx-auto glass-effect p-8 sm:p-12 text-center rounded-2xl shadow-2xl relative overflow-hidden" style="--lens-delay: 0ms;">
            <div class="absolute inset-0 bg-gradient-to-br from-green-50 to-blue-50 -z-10 opacity-50"></div>
            
            <div class="mb-6 relative z-10 lens-reveal" style="--lens-delay: 80ms;">
                 <div class="w-24 h-24 bg-green-100 dark:bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto border border-emerald-200/70 dark:border-emerald-400/30 shadow-inner">
                    <i class="bi bi-check-lg text-5xl text-green-600 dark:text-emerald-400"></i>
                 </div>
            </div>

            <h1 class="relative z-10 text-3xl sm:text-4xl font-extrabold text-slate-800 mb-4 lens-reveal" style="--lens-delay: 140ms;">
                Bạn đã hoàn thành khảo sát này!
            </h1>
            <p class="relative z-10 text-slate-600 text-lg mb-8 lens-reveal" style="--lens-delay: 200ms;">
                Cảm ơn bạn đã đóng góp ý kiến quý báu. Câu trả lời của bạn đã được hệ thống ghi nhận.
            </p>

            <div class="relative z-10 flex flex-col sm:flex-row justify-center gap-4 lens-reveal" style="--lens-delay: 260ms;">
                 <a id="btn-review-answers" href="#" class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-500/25">
                    <i class="bi bi-eye mr-2"></i> Xem lại đáp án
                </a>
                
                 <button id="btn-redo-survey" type="button" class="inline-flex items-center justify-center px-6 py-3 bg-white text-slate-700 border border-slate-200 font-bold rounded-xl hover:bg-slate-50 hover:text-red-600 transition shadow-sm cursor-pointer">
                    <i class="bi bi-arrow-repeat mr-2"></i> Làm lại
                </button>

                <a id="btn-home-completed" href="{{ route('khao-sat.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-slate-100 text-slate-800 border border-slate-200 font-bold rounded-xl hover:bg-slate-200 transition">
                    <i class="bi bi-house mr-2"></i> Trang chủ
                </a>
            </div>
            
             <p class="relative z-10 mt-8 text-xs text-slate-400 lens-reveal" style="--lens-delay: 320ms;">
                Mã phiếu: <span id="completed-submission-id" class="font-mono bg-slate-100 px-2 py-1 rounded"></span>
            </p>
        </div>
    </div>

    <div id="survey-main-container" class="container mx-auto py-6 sm:py-8 md:py-12 px-3 sm:px-4 md:px-8">
        <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8 xl:gap-12">

                <!-- Nội dung khảo sát -->
                <div class="w-full lg:w-2/3 space-y-6">
                    
                    {{-- Header của khảo sát --}}
                    <div class="glass-effect lens-reveal p-4 sm:p-6 text-center" style="--lens-delay: 0ms; view-transition-name: survey-card-{{ $dotKhaoSat->id }};">
                        <nav class="text-xs sm:text-sm text-slate-600 mb-3 sm:mb-4 flex flex-wrap justify-center items-center gap-1">
                            <a href="{{ url('/') }}" class="hover:text-blue-700">Trang chủ</a>
                            <span>/</span>
                            <a href="{{ route('khao-sat.index') }}" class="hover:text-blue-700">Khảo sát</a>
                            <span>/</span>
                            <span class="font-semibold text-slate-800">{{ Str::limit($dotKhaoSat->ten_dot, 30) }}</span>
                        </nav>
                        <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-slate-800 mb-2 px-2">{{ $dotKhaoSat->ten_dot }}</h1>
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mb-2 px-2 text-left sm:text-center leading-relaxed">{{ $dotKhaoSat->mota ? $dotKhaoSat->mota : "Khảo sát này không có mô tả" }}</p>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                            Hạn cuối: {{ $dotKhaoSat->denngay ? $dotKhaoSat->denngay->format('d/m/Y H:i') : '' }}
                        </p>
                    </div>

                    <form id="formKhaoSat" method="POST" action="{{ route('khao-sat.store', $dotKhaoSat) }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="metadata[thoigian_batdau]" id="thoigian_batdau">
                        <input type="hidden" name="metadata[thoigian_hoanthanh]" id="thoigian_hoanthanh">

                        <!-- Thông tin người trả lời -->
                        <div class="glass-effect lens-reveal" id="personal-info-section" style="--lens-delay: 70ms;">
                            <div class="bg-white/60 dark:bg-slate-800/70 rounded-t-xl px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-200/60 dark:border-white/10">
                                <h5 class="text-slate-800 font-bold text-base sm:text-lg m-0">Thông tin của bạn</h5>
                            </div>
                            <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
                                @if(isset($personalInfoQuestions) && $personalInfoQuestions->count())
                                    @foreach($personalInfoQuestions as $cauHoi)
                                        @php
                                            $questionCounterGlobal++;
                                            $isConditionalChild = isset($conditionalMap[$cauHoi->id]);
                                            $isRequired = $cauHoi->batbuoc;
                                        @endphp
                                        <div class="question-card bg-white/30 p-3 sm:p-4 rounded-lg border border-white/30"
                                             id="question-{{ $cauHoi->id }}"
                                             data-question-id="{{ $cauHoi->id }}"
                                             data-question-num="{{ $questionCounterGlobal }}"
                                             data-page-index="-1"
                                             data-originally-required="{{ $isRequired ? 'true' : 'false' }}"
                                             @if($isConditionalChild)
                                                        data-conditional-parent-id="{{ $conditionalMap[$cauHoi->id]['parentId'] }}"
                                                        data-conditional-required-value="{{ $conditionalMap[$cauHoi->id]['requiredValue'] }}"
                                                @endif>
                                            <label class="block font-bold text-slate-800 mb-2 sm:mb-3 text-base sm:text-lg">
                                                <span class="text-blue-600 dark:text-sky-400">Câu {{ $questionCounterGlobal }}:</span>
                                                {{ $cauHoi->noidung_cauhoi }}
                                                @if($isRequired)<span class="text-red-600 dark:text-rose-400">*</span>@endif
                                            </label>
                                            @switch($cauHoi->loai_cauhoi)
                                                @case('single_choice')
                                                    <div 
                                                        class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                        x-data="{
                                                            selected: '',
                                                            setSelected(val) { 
                                                                this.selected = val;
                                                            },
                                                        }">
                                                        @foreach($cauHoi->phuongAnTraLoi as $phuongAn)
                                                            <label
                                                                @click="setSelected('{{ $phuongAn->id }}')"
                                                                class="selectable-likert-card flex flex-row items-center p-4 rounded-xl border cursor-pointer transition w-full min-h-[56px] text-center bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                :class="selected == '{{ $phuongAn->id }}' 
                                                                    ? 'bg-blue-100/80 ring-4 ring-blue-400/40 text-blue-800' 
                                                                    : 'text-slate-700'">
                                                                <input 
                                                                    type="radio" 
                                                                    class="sr-only" 
                                                                    name="cau_tra_loi[{{ $cauHoi->id }}]" 
                                                                    value="{{ $phuongAn->id }}" 
                                                                    x-model="selected"
                                                                    {{ $isRequired ? 'required' : '' }}>
                                                                
                                                                <div 
                                                                    class="flex items-center justify-center w-5 h-5 sm:w-7 sm:h-7 rounded-full border-2 transition-all mr-4"
                                                                    :class="selected == '{{ $phuongAn->id }}'
                                                                        ? 'bg-blue-500 border-blue-600' 
                                                                        : 'bg-white/80 border-blue-300'">
                                                                    <template x-if="selected == '{{ $phuongAn->id }}'">
                                                                        <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                                            <circle cx="10" cy="10" r="5" />
                                                                        </svg>
                                                                    </template>
                                                                </div>
                                                                
                                                                <span 
                                                                    class="text-[14px] sm:text-base leading-snug text-left flex-1"
                                                                    :class="selected == '{{ $phuongAn->id }}' ? 'font-bold' : 'font-normal'">
                                                                    {{ $phuongAn->noidung }}
                                                                </span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    @break

                                                @case('multiple_choice')
                                                    <div 
                                                        class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                        x-data="{
                                                            selected: [],
                                                        }"
                                                    >
                                                        @foreach($cauHoi->phuongAnTraLoi as $phuongAn)
                                                            <label
                                                                class="selectable-likert-card flex flex-row items-center p-4 rounded-xl border cursor-pointer transition w-full min-h-[56px] text-center bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                :class="selected.includes('{{ $phuongAn->id }}')
                                                                    ? 'bg-blue-100/80 ring-4 ring-blue-400/40 text-blue-800' 
                                                                    : 'text-slate-700'">
                                                                <input 
                                                                    type="checkbox" 
                                                                    class="sr-only"
                                                                    name="cau_tra_loi[{{ $cauHoi->id }}][]" 
                                                                    value="{{ $phuongAn->id }}"
                                                                    x-model="selected"
                                                                    @click.stop
                                                                >
                                                                <div 
                                                                    class="flex items-center justify-center w-5 h-5 sm:w-7 sm:h-7 rounded-md border-2 transition-all mr-4"
                                                                    :class="selected.includes('{{ $phuongAn->id }}')
                                                                        ? 'bg-blue-500 border-blue-600' 
                                                                        : 'bg-white/80 border-blue-300'">
                                                                    <template x-if="selected.includes('{{ $phuongAn->id }}')">
                                                                        <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 20 20" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l4 4 6-7" />
                                                                        </svg>
                                                                    </template>
                                                                </div>
                                                                
                                                                <span 
                                                                    class="text-[14px] sm:text-base leading-snug text-left flex-1"
                                                                    :class="selected.includes('{{ $phuongAn->id }}') ? 'font-bold' : 'font-normal'">
                                                                    {{ $phuongAn->noidung }}
                                                                </span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    @break

                                                @case('text')
                                                    <textarea class="form-textarea mt-2 w-full rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                            name="cau_tra_loi[{{ $cauHoi->id }}]" rows="4"
                                                            placeholder="Nhập câu trả lời của bạn..."
                                                            {{ $isRequired ? 'required' : '' }}></textarea>
                                                    @break

                                                @case('likert')
                                                    <div
                                                            class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                            x-data="{
                                                                selected: '{{ $isRequired && isset($cauHoi->phuongAnTraLoi) ? ($cauHoi->phuongAnTraLoi->last()->id ?? '') : '' }}',
                                                                dirty: false,
                                                                setSelected(val) { this.selected = val; this.dirty = true; },
                                                            }">
                                                            @if($isRequired && isset($cauHoi->phuongAnTraLoi) && $cauHoi->phuongAnTraLoi->count())
                                                                <div x-show="!dirty" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-500/10 border border-amber-200/70 dark:border-amber-400/25 px-2.5 py-0.5 rounded-full w-fit mb-0.5">
                                                                    <i class="bi bi-stars text-[10px]" aria-hidden="true"></i>
                                                                    <span>Gợi ý mặc định · Chạm để đổi</span>
                                                                </div>
                                                            @endif
                                                            @foreach($cauHoi->phuongAnTraLoi as $phuongAn)
                                                                <label
                                                                    @click="setSelected('{{ $phuongAn->id }}')"
                                                                    class="selectable-likert-card flex flex-row items-center p-4 rounded-xl border cursor-pointer transition w-full min-h-[56px] text-center bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                    :class="selected == '{{ $phuongAn->id }}' 
                                                                        ? 'bg-blue-100/80 ring-4 ring-blue-400/40 text-blue-800' 
                                                                        : 'text-slate-700'">
                                                                    <input type="radio" class="sr-only" name="cau_tra_loi[{{ $cauHoi->id }}]" value="{{ $phuongAn->id }}" x-model="selected"
                                                                        {{ $isRequired ? 'required' : '' }}>
                                                                    
                                                                    <div 
                                                                        class="flex items-center justify-center w-5 h-5 sm:w-7 sm:h-7 rounded-full border-2 transition-all mr-4"
                                                                        :class="selected == '{{ $phuongAn->id }}'
                                                                            ? 'bg-blue-500 border-blue-600' 
                                                                            : 'bg-white/80 border-blue-300'">
                                                                        <template x-if="selected == '{{ $phuongAn->id }}'">
                                                                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                                                <circle cx="10" cy="10" r="5" />
                                                                            </svg>
                                                                        </template>
                                                                    </div>
                                                                    
                                                                    <span 
                                                                        class="text-[14px] sm:text-base leading-snug text-left flex-1"
                                                                        :class="selected == '{{ $phuongAn->id }}' ? 'font-bold' : 'font-normal'">
                                                                        {{ $phuongAn->noidung }}
                                                                    </span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    @break

                                                @case('rating')
                                                    <div class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                        x-data="{
                                                            selected: '',
                                                            hoverVal: 0,
                                                            setSelected(val) { this.selected = val },
                                                        }">
                                                        <div class="grid grid-cols-5 gap-2 w-full" @mouseleave="hoverVal = 0">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <label
                                                                    @click="setSelected('{{ $i }}')"
                                                                    @mouseenter="hoverVal = {{ $i }}"
                                                                    class="selectable-likert-card flex flex-col items-center justify-center h-14 sm:h-16 rounded-xl border cursor-pointer transition-all bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                    :class="Number(hoverVal || selected || 0) >= {{ $i }} ? 'bg-blue-100/80 ring-2 ring-blue-400/50 text-blue-800 font-bold' : 'text-slate-700 font-normal'">
                                                                    <input type="radio" class="sr-only" name="cau_tra_loi[{{ $cauHoi->id }}]" value="{{ $i }}" x-model="selected" {{ $isRequired ? 'required' : '' }}>
                                                                    <span class="text-sm sm:text-base leading-none font-extrabold tabular-nums">{{ $i }}</span>
                                                                    <i class="bi mt-1 text-xs transition-transform" :class="Number(hoverVal || selected || 0) >= {{ $i }} ? 'bi-star-fill text-amber-500 scale-110' : 'bi-star text-slate-400'" aria-hidden="true"></i>
                                                                </label>
                                                            @endfor
                                                        </div>
                                                        <div class="flex items-center justify-between text-[11px] font-medium text-slate-500 dark:text-slate-400 px-0.5">
                                                            <span>1 · Chưa hài lòng</span>
                                                            <span>5 · Rất hài lòng</span>
                                                        </div>
                                                    </div>
                                                    @break

                                                @case('date')
                                                    <input type="date" class="form-input mt-2 w-full rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                                name="cau_tra_loi[{{ $cauHoi->id }}]"
                                                                {{ $isRequired ? 'required' : '' }}>
                                                    @break

                                                @case('number')
                                                    <input inputmode="decimal" pattern="[0-9]*" type="text" 
                                                        class="form-input mt-2 w-full rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                        name="cau_tra_loi[{{ $cauHoi->id }}]"
                                                        placeholder="Nhập số..."
                                                        {{ $isRequired ? 'required' : '' }}
                                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                    @break

                                                @case('custom_select')
                                                     <div class="flex justify-center">
                                                            <select class="form-input mt-2 w-full max-w-2xl rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                                    name="cau_tra_loi[{{ $cauHoi->id }}]" {{ $isRequired ? 'required' : '' }}>
                                                                <option value="">-- {{ $cauHoi->noidung_cauhoi }} --</option>
                                                                @if($cauHoi->dataSource)
                                                                    @foreach($cauHoi->dataSource->values as $value)
                                                                        <option value="{{ $value->value }}">{{ $value->label }}</option>
                                                                    @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    @break

                                            @endswitch
                                        </div>
                                    @endforeach
                                @else
                                    <div class="glass-effect p-6 text-center text-slate-600">
                                        Trang khảo sát này không yêu cầu thông tin cá nhân.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Stepper theo trang -->
                        @if($questionsByPage->count() > 1)
                            <div id="survey-stepper" class="glass-effect lens-reveal p-3 sm:px-5 sm:py-3.5" style="--lens-delay: 110ms;">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                        Lộ trình khảo sát
                                    </span>
                                    <span class="text-xs font-bold text-blue-600 dark:text-sky-400 tabular-nums" id="stepper-page-label">
                                        Phần 1 / {{ $questionsByPage->count() }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Chuyển phần khảo sát">
                                    @foreach($questionsByPage as $stepPageNumber => $stepQuestions)
                                        <button type="button"
                                            class="survey-step-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer {{ $loop->first ? 'bg-blue-600 text-white shadow-sm' : 'bg-white/70 dark:bg-slate-800/80 text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700 hover:border-blue-400' }}"
                                            data-step-index="{{ $loop->index }}">
                                            <span>Phần {{ $stepPageNumber }}</span>
                                            <span class="opacity-75 text-[10px]">({{ $stepQuestions->count() }})</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Phần câu hỏi khảo sát -->
                        <div id="survey-pages-container">
                            @forelse($questionsByPage as $pageNumber => $questionsOnPage)
                                <div class="survey-page" id="survey-page-{{ $pageNumber }}" style="{{ !$loop->first ? 'display: none;' : '' }}">
                                    <div class="glass-effect {{ $loop->first ? 'lens-reveal' : '' }}" style="--lens-delay: 130ms;">
                                        <div class="bg-white/60 dark:bg-slate-800/70 rounded-t-xl px-4 sm:px-6 py-3 sm:py-4 border-b border-slate-200/60 dark:border-white/10">
                                            <h5 class="text-slate-800 font-bold text-base sm:text-lg m-0">Phần {{ $pageNumber }}/{{ $questionsByPage->count() }}</h5>
                                        </div>
                                        <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
                                            @foreach($questionsOnPage as $cauHoi)
                                                @php
                                                    $questionCounterGlobal++;
                                                    $isConditionalChild = isset($conditionalMap[$cauHoi->id]);
                                                    $isRequired = $cauHoi->batbuoc;
                                                @endphp
                                                <div class="question-card bg-white/30 p-3 sm:p-4 rounded-lg border border-white/30"
                                                     id="question-{{ $cauHoi->id }}"
                                                     data-question-id="{{ $cauHoi->id }}"
                                                     data-question-num="{{ $questionCounterGlobal }}"
                                                     data-page-index="{{ $loop->parent->index }}"
                                                     data-originally-required="{{ $isRequired ? 'true' : 'false' }}"
                                                     @if($isConditionalChild)
                                                        data-conditional-parent-id="{{ $conditionalMap[$cauHoi->id]['parentId'] }}"
                                                        data-conditional-required-value="{{ $conditionalMap[$cauHoi->id]['requiredValue'] }}"
                                                     @endif>
                                                    <label class="block font-bold text-slate-800 mb-2 sm:mb-3 text-base sm:text-lg">
                                                        <span class="text-blue-600 dark:text-sky-400">Câu {{ $questionCounterGlobal }}:</span>
                                                        {{ $cauHoi->noidung_cauhoi }}
                                                        @if($isRequired)<span class="text-red-600 dark:text-rose-400">*</span>@endif
                                                    </label>
                                                    @switch($cauHoi->loai_cauhoi)
                                                        @case('single_choice')
                                                    <div 
                                                        class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                        x-data="{
                                                            selected: '',
                                                            setSelected(val) { 
                                                                this.selected = val;
                                                            },
                                                        }">
                                                        @foreach($cauHoi->phuongAnTraLoi as $phuongAn)
                                                            <label
                                                                @click="setSelected('{{ $phuongAn->id }}')"
                                                                class="selectable-likert-card flex flex-row items-center p-4 rounded-xl border cursor-pointer transition w-full min-h-[56px] text-center bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                :class="selected == '{{ $phuongAn->id }}' 
                                                                    ? 'bg-blue-100/80 ring-4 ring-blue-400/40 text-blue-800' 
                                                                    : 'text-slate-700'">
                                                                <input 
                                                                    type="radio" 
                                                                    class="sr-only" 
                                                                    name="cau_tra_loi[{{ $cauHoi->id }}]" 
                                                                    value="{{ $phuongAn->id }}" 
                                                                    x-model="selected"
                                                                    {{ $isRequired ? 'required' : '' }}>
                                                                
                                                                <div 
                                                                    class="flex items-center justify-center w-5 h-5 sm:w-7 sm:h-7 rounded-full border-2 transition-all mr-4"
                                                                    :class="selected == '{{ $phuongAn->id }}'
                                                                        ? 'bg-blue-500 border-blue-600' 
                                                                        : 'bg-white/80 border-blue-300'">
                                                                    <template x-if="selected == '{{ $phuongAn->id }}'">
                                                                        <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                                            <circle cx="10" cy="10" r="5" />
                                                                        </svg>
                                                                    </template>
                                                                </div>
                                                                
                                                                <span 
                                                                    class="text-[14px] sm:text-base leading-snug text-left flex-1"
                                                                    :class="selected == '{{ $phuongAn->id }}' ? 'font-bold' : 'font-normal'">
                                                                    {{ $phuongAn->noidung }}
                                                                </span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                    @break

                                                    @case('multiple_choice')
                                                        <div 
                                                            class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                            x-data="{
                                                                selected: [],
                                                            }">
                                                            @foreach($cauHoi->phuongAnTraLoi as $phuongAn)
                                                                <label
                                                                    class="selectable-likert-card flex flex-row items-center p-4 rounded-xl border cursor-pointer transition w-full min-h-[56px] text-center bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                    :class="selected.includes('{{ $phuongAn->id }}')
                                                                        ? 'bg-blue-100/80 ring-4 ring-blue-400/40 text-blue-800' 
                                                                        : 'text-slate-700'">
                                                                    <input 
                                                                        type="checkbox" 
                                                                        class="sr-only"
                                                                        name="cau_tra_loi[{{ $cauHoi->id }}][]" 
                                                                        value="{{ $phuongAn->id }}"
                                                                        x-model="selected"
                                                                        @click.stop
                                                                    >
                                                                    <div 
                                                                        class="flex items-center justify-center w-5 h-5 sm:w-7 sm:h-7 rounded-md border-2 transition-all mr-4"
                                                                        :class="selected.includes('{{ $phuongAn->id }}')
                                                                            ? 'bg-blue-500 border-blue-600' 
                                                                            : 'bg-white/80 border-blue-300'">
                                                                        <template x-if="selected.includes('{{ $phuongAn->id }}')">
                                                                            <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 20 20" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l4 4 6-7" />
                                                                            </svg>
                                                                        </template>
                                                                    </div>
                                                                    
                                                                    <span 
                                                                        class="text-[14px] sm:text-base leading-snug text-left flex-1"
                                                                        :class="selected.includes('{{ $phuongAn->id }}') ? 'font-bold' : 'font-normal'">
                                                                        {{ $phuongAn->noidung }}
                                                                    </span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                        @break
                                                            
                                                        @case('text')
                                                            <textarea class="form-textarea mt-2 w-full rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                                    name="cau_tra_loi[{{ $cauHoi->id }}]" rows="4"
                                                                    placeholder="Nhập câu trả lời của bạn..."
                                                                    {{ $isRequired ? 'required' : '' }}></textarea>
                                                            @break
                                                        
                                                        @case('likert')
                                                        <div
                                                            class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                            x-data="{
                                                                selected: '{{ $isRequired && isset($cauHoi->phuongAnTraLoi) ? ($cauHoi->phuongAnTraLoi->last()->id ?? '') : '' }}',
                                                                dirty: false,
                                                                setSelected(val) { this.selected = val; this.dirty = true; },
                                                            }">
                                                            @if($isRequired && isset($cauHoi->phuongAnTraLoi) && $cauHoi->phuongAnTraLoi->count())
                                                                <div x-show="!dirty" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-500/10 border border-amber-200/70 dark:border-amber-400/25 px-2.5 py-0.5 rounded-full w-fit mb-0.5">
                                                                    <i class="bi bi-stars text-[10px]" aria-hidden="true"></i>
                                                                    <span>Gợi ý mặc định · Chạm để đổi</span>
                                                                </div>
                                                            @endif
                                                            @foreach($cauHoi->phuongAnTraLoi as $phuongAn)
                                                                <label
                                                                    @click="setSelected('{{ $phuongAn->id }}')"
                                                                    class="selectable-likert-card flex flex-row items-center p-4 rounded-xl border cursor-pointer transition w-full min-h-[56px] text-center bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                    :class="selected == '{{ $phuongAn->id }}' 
                                                                        ? 'bg-blue-100/80 ring-4 ring-blue-400/40 text-blue-800' 
                                                                        : 'text-slate-700'">
                                                                    <input type="radio" class="sr-only" name="cau_tra_loi[{{ $cauHoi->id }}]" value="{{ $phuongAn->id }}" x-model="selected"
                                                                        {{ $isRequired ? 'required' : '' }}>
                                                                    
                                                                    <div 
                                                                        class="flex items-center justify-center w-5 h-5 sm:w-7 sm:h-7 rounded-full border-2 transition-all mr-4"
                                                                        :class="selected == '{{ $phuongAn->id }}'
                                                                            ? 'bg-blue-500 border-blue-600' 
                                                                            : 'bg-white/80 border-blue-300'">
                                                                        <template x-if="selected == '{{ $phuongAn->id }}'">
                                                                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                                                <circle cx="10" cy="10" r="5" />
                                                                            </svg>
                                                                        </template>
                                                                    </div>
                                                                    
                                                                    <span 
                                                                        class="text-[14px] sm:text-base leading-snug text-left flex-1"
                                                                        :class="selected == '{{ $phuongAn->id }}' ? 'font-bold' : 'font-normal'">
                                                                        {{ $phuongAn->noidung }}
                                                                    </span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                        @break
                
                                                        @case('rating')
                                                            <div class="flex flex-col justify-center items-stretch mt-3 gap-2"
                                                                x-data="{
                                                                    selected: '',
                                                                    hoverVal: 0,
                                                                    setSelected(val) { this.selected = val },
                                                                }">
                                                                <div class="grid grid-cols-5 gap-2 w-full" @mouseleave="hoverVal = 0">
                                                                    @for($i = 1; $i <= 5; $i++)
                                                                        <label
                                                                            @click="setSelected('{{ $i }}')"
                                                                            @mouseenter="hoverVal = {{ $i }}"
                                                                            class="selectable-likert-card flex flex-col items-center justify-center h-14 sm:h-16 rounded-xl border cursor-pointer transition-all bg-white/50 border-blue-200 hover:ring-2 hover:ring-blue-300 focus-within:ring-2 focus-within:ring-blue-500 dark:focus-within:ring-sky-400"
                                                                            :class="Number(hoverVal || selected || 0) >= {{ $i }} ? 'bg-blue-100/80 ring-2 ring-blue-400/50 text-blue-800 font-bold' : 'text-slate-700 font-normal'">
                                                                            <input type="radio" class="sr-only" name="cau_tra_loi[{{ $cauHoi->id }}]" value="{{ $i }}" x-model="selected" {{ $isRequired ? 'required' : '' }}>
                                                                            <span class="text-sm sm:text-base leading-none font-extrabold tabular-nums">{{ $i }}</span>
                                                                            <i class="bi mt-1 text-xs transition-transform" :class="Number(hoverVal || selected || 0) >= {{ $i }} ? 'bi-star-fill text-amber-500 scale-110' : 'bi-star text-slate-400'" aria-hidden="true"></i>
                                                                        </label>
                                                                    @endfor
                                                                </div>
                                                                <div class="flex items-center justify-between text-[11px] font-medium text-slate-500 dark:text-slate-400 px-0.5">
                                                                    <span>1 · Chưa hài lòng</span>
                                                                    <span>5 · Rất hài lòng</span>
                                                                </div>
                                                            </div>
                                                            @break
                
                                                        @case('date')
                                                            <input type="date" class="form-input mt-2 w-full rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                                name="cau_tra_loi[{{ $cauHoi->id }}]"
                                                                {{ $isRequired ? 'required' : '' }}>
                                                            @break
                
                                                        @case('number')
                                                            <input inputmode="decimal" pattern="[0-9]*" type="text" 
                                                                class="form-input mt-2 w-full rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                                name="cau_tra_loi[{{ $cauHoi->id }}]"
                                                                placeholder="Nhập số..."
                                                                {{ $isRequired ? 'required' : '' }}
                                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                            @break
                
                                                        @case('custom_select')
                                                            <div class="flex justify-center">
                                                                <select class="form-input mt-2 w-full max-w-2xl rounded-xl bg-white/80 dark:bg-slate-900/70 border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-sm sm:text-base text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                                        name="cau_tra_loi[{{ $cauHoi->id }}]" {{ $isRequired ? 'required' : '' }}>
                                                                    <option value="">-- {{ $cauHoi->noidung_cauhoi }} --</option>
                                                                    @if($cauHoi->dataSource)
                                                                        @foreach($cauHoi->dataSource->values as $value)
                                                                            <option value="{{ $value->value }}">{{ $value->label }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            </div>
                                                            @break

                                                    @endswitch
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="glass-effect p-6 text-center text-slate-600">
                                    Trang khảo sát này chưa có câu hỏi nào.
                                </div>
                            @endforelse
                        </div>

                        <!-- Captcha, nút Submit và điều hướng -->
                        <div id="survey-nav-card" class="glass-effect lens-reveal p-4 sm:p-6" style="--lens-delay: 170ms;">
                            {{-- Captcha --}}
                            <!-- <div id="captcha-container" class="mb-4 flex justify-center" style="display: none;">
                                <div class="g-recaptcha transform scale-90 sm:scale-100" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div> 
                            </div> -->
                            <div id="captcha-container" class="mb-4 flex justify-center" style="display: none;">
                                <div id="html_element"></div> 
                            </div>

                            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" async defer></script>
                            
                            {{-- Nút điều hướng --}}
                            <div class="flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-3">
                                <button type="button" class="btn-nav btn-prev inline-flex items-center justify-center px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm sm:text-base" id="prevBtn" style="display: none;">
                                    <i class="bi bi-arrow-left mr-2"></i> <span class="hidden xs:inline">Quay lại</span><span class="xs:hidden">Trước</span>
                                </button>
                                
                                {{-- Placeholder để giữ layout cân bằng --}}
                                <div id="prev-placeholder" class="hidden sm:block"></div>

                                <button type="button" class="btn-nav btn-next inline-flex items-center justify-center px-4 sm:px-6 py-2.5 sm:py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm sm:text-base font-medium" id="nextBtn">
                                    <span class="hidden xs:inline">Tiếp theo</span><span class="xs:hidden">Tiếp</span> <i class="bi bi-arrow-right ml-2"></i>
                                </button>
                                
                                <button type="submit" class="inline-flex items-center justify-center px-6 sm:px-8 py-2.5 sm:py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition shadow-lg font-semibold text-sm sm:text-base" id="submitBtn" style="display: none;">
                                    <i class="bi bi-send mr-2"></i> <span class="hidden xs:inline">Gửi khảo sát</span><span class="xs:hidden">Gửi</span>
                                </button>
                            </div>
                            <div class="hidden lg:flex items-center justify-center gap-4 mt-3 pt-3 border-t border-slate-200/50 dark:border-white/10 text-[11px] text-slate-500 dark:text-slate-400">
                                <span><kbd class="px-1.5 py-0.5 rounded bg-slate-200/80 dark:bg-slate-700 font-mono text-[10px]">1–5</kbd> chọn nhanh đáp án</span>
                                <span><kbd class="px-1.5 py-0.5 rounded bg-slate-200/80 dark:bg-slate-700 font-mono text-[10px]">Alt</kbd> + <kbd class="px-1.5 py-0.5 rounded bg-slate-200/80 dark:bg-slate-700 font-mono text-[10px]">←/→</kbd> chuyển phần</span>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Sidebar Progress -->
                <div class="w-full lg:w-1/3 order-first lg:order-last">
                    <div class="progress-section space-y-4">
                        <!-- Thời gian & Tiến độ -->
                        <div id="progress-container" class="glass-effect lens-reveal p-4 sm:p-5 transition-all duration-300 ease-in-out origin-top z-50" style="--lens-delay: 90ms;">
    
                            <div id="progress-content" class="transition-opacity duration-200">
                                <div class="flex items-center justify-between gap-3 pb-3 mb-3.5 border-b border-slate-200/60 dark:border-white/10">
                                    <span class="font-semibold text-slate-700 dark:text-slate-200 text-xs sm:text-sm inline-flex items-center gap-1.5">
                                        <i class="bi bi-clock text-blue-600 dark:text-sky-400" aria-hidden="true"></i>
                                        Đã làm trong
                                    </span>
                                    <div class="text-xl sm:text-2xl font-extrabold text-blue-600 dark:text-sky-400 leading-none" id="survey-timer">00:00</div>
                                </div>

                                <div id="btn-collapse-view" class="flex justify-between items-center mb-2.5 sm:mb-3 group cursor-pointer lg:cursor-default">
                                    <h6 class="font-bold text-slate-800 text-sm sm:text-base group-hover:text-blue-600 dark:group-hover:text-sky-300 transition-colors">
                                        Tiến độ hoàn thành
                                    </h6>
                                    <i class="bi bi-chevron-up text-slate-500 bg-slate-100 hover:bg-slate-200 p-1 rounded-full text-xs transition-colors hidden" id="icon-collapse"></i>
                                </div>

                                <div class="w-full bg-slate-200/70 dark:bg-slate-700/80 rounded-full h-5 sm:h-6 mb-2.5 overflow-hidden border border-slate-300/60 dark:border-white/15">
                                    <div class="progress-bar-dynamic h-5 sm:h-6 rounded-full flex items-center justify-center text-white text-xs sm:text-sm font-semibold transition-all duration-300"
                                        id="progressBar" style="width: 0%; background-color: #f59e42;">
                                    </div>
                                </div>
                                
                                <div class="space-y-1.5 text-xs sm:text-sm">
                                    <p class="text-slate-600 mb-1">
                                        <strong>Đã trả lời:</strong> <span id="answeredCount">0</span>/<span id="totalCount">0</span> câu
                                    </p>
                                    <div class="flex flex-col xs:flex-row justify-between gap-1 xs:gap-0 text-[11px] sm:text-xs">
                                        <span class="text-red-600 dark:text-rose-400"><i class="bi bi-asterisk" aria-hidden="true"></i> Bắt buộc: <span id="requiredCount">0</span></span>
                                        <span class="text-slate-500"><i class="bi bi-circle" aria-hidden="true"></i> Không bắt buộc: <span id="optionalCount">0</span></span>
                                    </div>
                                </div>

                                {{-- Trạng thái Auto-save & Xóa nháp --}}
                                <div class="mt-3 pt-3 border-t border-slate-200/60 dark:border-white/10 flex items-center justify-between gap-2 text-[11px]">
                                    <span id="autosave-status-badge" class="inline-flex items-center gap-1.5 text-slate-500 dark:text-slate-400 font-medium">
                                        <i class="bi bi-cloud-check text-emerald-500" aria-hidden="true"></i>
                                        <span>Tự động lưu trên máy</span>
                                    </span>
                                    <button type="button" id="btn-clear-draft"
                                        class="hidden text-rose-600 dark:text-rose-400 hover:underline font-semibold cursor-pointer">
                                        Xóa nháp
                                    </button>
                                </div>

                                {{-- Bản đồ câu hỏi --}}
                                <div class="mt-3.5 pt-3 border-t border-slate-200/60 dark:border-white/10">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                            Bản đồ câu hỏi
                                        </span>
                                        <span class="text-[10px] text-slate-400 dark:text-slate-500">Bấm số để tới</span>
                                    </div>
                                    <div id="question-navigator-grid" class="grid grid-cols-6 sm:grid-cols-8 lg:grid-cols-6 gap-1.5"></div>
                                </div>
                            </div>

                            <div id="progress-collapsed" 
                                class="hidden flex items-center justify-between gap-2 cursor-pointer select-none animate-fade-in
                                        backdrop-blur-md shadow-lg rounded-full px-4 py-2 border">
                                <div class="flex items-center gap-3 flex-1">
                                    <div class="progress-collapsed-timer flex items-center gap-1 text-xs font-bold border-r pr-3">
                                        <i class="bi bi-clock"></i>
                                        <span id="survey-timer-collapsed" class="min-w-[35px]">00:00</span>
                                    </div>
                                    <div class="progress-collapsed-track w-24 rounded-full h-5 overflow-hidden border flex-shrink-0">
                                        <div class="progress-bar-dynamic h-5 rounded-full flex items-center justify-center text-white text-xs font-semibold transition-all duration-300"
                                            id="progressBarCollapsed" style="width: 0%; background-color: #f59e42;">
                                        </div>
                                    </div>
                                    <span class="progress-collapsed-count text-xs font-bold whitespace-nowrap">
                                        <span id="answeredCountCollapsed">0</span>/<span id="totalCountCollapsed">0</span> câu
                                    </span>
                                </div>
                                <i class="progress-collapsed-icon bi bi-chevron-down"></i>
                            </div>
                        </div>

                        <div id="progress-placeholder" class="hidden"></div>

                        <style>
                            @keyframes fadeInDown {
                                from { opacity: 0; transform: translateY(-10px); }
                                to { opacity: 1; transform: translateY(0); }
                            }
                            .animate-fade-in {
                                animation: fadeInDown 0.3s ease-out forwards;
                            }
                             #progressBar, #progressBarCollapsed {
                                background-color: #f59e42; /* Orange */
                            }

                            #progressBar.progress-almost, #progressBarCollapsed.progress-almost {
                                background-color: #2563eb !important; /* blue-600 */
                            }

                            #progressBar.progress-done, #progressBarCollapsed.progress-done {
                                background-color: #16a34a !important; /* Green */
                            }

                            #progress-collapsed {
                                background-color: rgba(255, 255, 255, 0.75);
                                border-color: rgba(15, 23, 42, 0.15);
                            }

                            #progress-collapsed .progress-collapsed-timer {
                                color: #1e40af;
                                border-color: rgba(100, 116, 139, 0.7);
                            }

                            #progress-collapsed .progress-collapsed-track {
                                background-color: rgba(203, 213, 225, 0.8);
                                border-color: rgba(148, 163, 184, 0.6);
                            }

                            #progress-collapsed .progress-collapsed-count {
                                color: #0f172a;
                            }

                            #progress-collapsed .progress-collapsed-icon {
                                color: #475569;
                            }

                            html.dark #progress-collapsed {
                                background-color: rgba(2, 6, 23, 0.75);
                                border-color: rgba(255, 255, 255, 0.15);
                            }

                            html.dark #progress-collapsed .progress-collapsed-timer {
                                color: #bae6fd;
                                border-color: rgba(255, 255, 255, 0.2);
                            }

                            html.dark #progress-collapsed .progress-collapsed-track {
                                background-color: rgba(255, 255, 255, 0.2);
                                border-color: rgba(255, 255, 255, 0.25);
                            }

                            html.dark #progress-collapsed .progress-collapsed-count {
                                color: #fff;
                            }

                            html.dark #progress-collapsed .progress-collapsed-icon {
                                color: #e2e8f0;
                            }
                        </style>
                        <script>
                           document.addEventListener('DOMContentLoaded', function() {
                                // Lấy các element
                                const container = document.getElementById('progress-container');
                                const placeholder = document.getElementById('progress-placeholder');
                                const content = document.getElementById('progress-content');
                                const collapsed = document.getElementById('progress-collapsed');
                                const btnCollapseView = document.getElementById('btn-collapse-view');
                                const iconCollapse = document.getElementById('icon-collapse');
                                
                                let initialHeight = container.offsetHeight;
                                let isSticky = false;
                                let isExpanded = false;

                                window.addEventListener('resize', () => {
                                    if (!isSticky) initialHeight = container.offsetHeight;
                                    if (isSticky) updateStickyTop();
                                });

                                function updateStickyTop() {
                                    const header = document.querySelector('header.sticky-header');
                                    const top = header && !header.classList.contains('header-hidden')
                                        ? header.offsetHeight + 8
                                        : 8;

                                    container.style.top = top + 'px';
                                }

                                function syncData() {
                                    const fullBar = document.getElementById('progressBar');
                                    const collapsedBar = document.getElementById('progressBarCollapsed');
                                    if (fullBar && collapsedBar) {
                                        collapsedBar.style.width = fullBar.style.width;
                                        
                                        // Sync color classes
                                        collapsedBar.classList.toggle('progress-almost', fullBar.classList.contains('progress-almost'));
                                        collapsedBar.classList.toggle('progress-done', fullBar.classList.contains('progress-done'));
                                        
                                        collapsedBar.innerHTML = ""; 
                                    }
                                    const ans = document.getElementById('answeredCount');
                                    const total = document.getElementById('totalCount');
                                    if(ans && total) {
                                        // Lấy text thuần từ các số (bỏ qua các span con)
                                        const ansText = ans.textContent;
                                        const totalText = total.textContent;
                                        
                                        // Sử dụng animation cho collapsed counters
                                        if (window.updateNumberWithAnimation) {
                                            updateNumberWithAnimation($('#answeredCountCollapsed'), ansText);
                                            updateNumberWithAnimation($('#totalCountCollapsed'), totalText);
                                        }
                                    }
                                }
                                const observer = new MutationObserver(syncData);
                                const targets = [document.getElementById('progressBar'), document.getElementById('answeredCount')];
                                targets.forEach(el => { if(el) observer.observe(el, { attributes: true, childList: true, subtree: true }); });


                                function clearContainerStyles() {
                                    container.classList.remove(
                                        'glass-effect', 'p-4', 'sm:p-6', // Style gốc
                                         'backdrop-blur-xl', 'shadow-2xl', 'border-blue-200', 'rounded-2xl', // Style Popup
                                        'bg-transparent', 'py-2', 'px-4' // Style Wrapper rỗng
                                    );
                                }

                                function expandPopup() {
                                    isExpanded = true;
                                    collapsed.classList.add('hidden');
                                    content.classList.remove('hidden');
                                    iconCollapse.classList.remove('hidden');

                                    clearContainerStyles();
                                    container.classList.add('backdrop-blur-xl', 'shadow-2xl', 'border-blue-200', 'p-4', 'sm:p-6', 'rounded-2xl');
                                }

                                function collapsePopup() {
                                    isExpanded = false;
                                    content.classList.add('hidden');
                                    collapsed.classList.remove('hidden');
                                    iconCollapse.classList.add('hidden');

                                    clearContainerStyles();
                                    container.classList.add('bg-transparent', 'py-2', 'px-4');
                                }

                                collapsed.addEventListener('click', expandPopup);
                                btnCollapseView.addEventListener('click', function() {
                                    if (isSticky && window.innerWidth < 1024) collapsePopup();
                                });

                                window.addEventListener('scroll', function() {
                                    if (window.innerWidth >= 1024) {
                                        if (isSticky) deactivateSticky();
                                        return;
                                    }

                                    const threshold = 120;

                                    if (window.scrollY > threshold) {
                                        if (!isSticky) activateSticky();
                                        requestAnimationFrame(updateStickyTop);
                                    } else {
                                        if (isSticky) deactivateSticky();
                                    }
                                });

                                function activateSticky() {
                                    isSticky = true;
                                    container.classList.remove('lens-reveal', 'is-visible');
                                    container.classList.add('lens-done');
                                    placeholder.style.height = initialHeight + 'px';
                                    placeholder.classList.remove('hidden');

                                    container.classList.add('fixed', 'left-4', 'right-4', 'z-50');
                                    updateStickyTop();
                                    
                                    collapsePopup();
                                }

                                function deactivateSticky() {
                                    isSticky = false;
                                    isExpanded = false;
                                    placeholder.classList.add('hidden');
                                    container.style.top = '';

                                    container.classList.remove('fixed', 'left-4', 'right-4', 'z-50');

                                    clearContainerStyles();
                                    container.classList.add('glass-effect', 'p-4', 'sm:p-6');

                                    content.classList.remove('hidden');
                                    collapsed.classList.add('hidden');
                                    iconCollapse.classList.add('hidden');
                                }
                            });
                        </script>

                        <!-- Lưu ý -->
                        <div class="glass-effect lens-reveal p-4 sm:p-6" style="--lens-delay: 160ms;">
                            <h6 class="font-bold text-slate-800 mb-2 text-sm sm:text-base">Lưu ý</h6>
                            <ul class="text-xs sm:text-sm text-slate-700 list-disc pl-4 sm:pl-5 space-y-1 mb-0">
                                <li>Câu hỏi có dấu <span class="text-red-600">*</span> là bắt buộc.</li>
                                <li>Tiến trình của bạn được tự động lưu.</li>
                                <li>Vui lòng kiểm tra kỹ trước khi gửi.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-20 lg:hidden" aria-hidden="true"></div>
        <div id="mobile-sticky-nav"
            class="lg:hidden fixed inset-x-3 bottom-3 z-40 rounded-2xl glass-effect border border-slate-200/80 dark:border-white/15 shadow-2xl px-3 py-2.5 flex items-center justify-between gap-2 transition-all duration-300">
            <button type="button" id="mobilePrevBtn"
                class="min-h-[42px] px-3.5 py-2 rounded-xl bg-slate-200/90 dark:bg-slate-700 text-slate-800 dark:text-slate-100 text-xs font-bold inline-flex items-center gap-1.5 transition cursor-pointer"
                style="display: none;">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Trước</span>
            </button>

            <span id="mobile-bar-status" class="text-xs font-bold text-slate-700 dark:text-slate-200 tabular-nums px-1">
                Phần 1
            </span>

            <div class="flex items-center gap-2 ml-auto">
                <button type="button" id="mobileNextBtn"
                    class="min-h-[42px] px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition cursor-pointer">
                    <span>Tiếp theo</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </button>
                <button type="button" id="mobileSubmitBtn"
                    class="min-h-[42px] px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-sm transition cursor-pointer"
                    style="display: none;">
                    <i class="bi bi-send-fill" aria-hidden="true"></i>
                    <span>Gửi khảo sát</span>
                </button>
            </div>
        </div>
    </div>

<script src="https://unpkg.com/alpinejs" defer></script>
@push('scripts')
@php
    $siteKey = env('RECAPTCHA_SITE_KEY');
    if (in_array(request()->ip(), ['127.0.0.1', '::1']) || in_array(request()->getHost(), ['localhost', '127.0.0.1'])) {
        if (empty($siteKey) || (!str_starts_with($siteKey, '1x') && !str_starts_with($siteKey, '2x') && !str_starts_with($siteKey, '3x'))) {
            $siteKey = '1x00000000000000000000AA';
        }
    }
@endphp
<script>
     function getCurrentLocalDateTime() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    }
    
    document.getElementById('thoigian_batdau').value = getCurrentLocalDateTime();
    const surveyConditionalMap = @json($conditionalMap);

     $(document).ready(function() {
        const surveyForm = $('#formKhaoSat');
        const submitBtn = $('#submitBtn');
        const storageKey = `survey_progress_{{ $dotKhaoSat->id }}`;
        let debounceTimer;

        function updateUI() {
            saveProgress();
            updateProgress();
            checkAllConditions();
        }

        // --- CÁC HÀM CHỨC NĂNG ---
        function saveProgress() {
        const formData = surveyForm.serializeArray();
        let data = {};
        
        $.each(formData, function(i, field) {
            if (field.name === '_token' || field.name === '_submission_token' || field.name === 'metadata[thoigian_batdau]' || field.name === 'metadata[thoigian_hoanthanh]') {
                return; // Bỏ qua token, thời gian bắt đầu và kết thúc (để tính thời gian làm tiếp chính xác)
            }

            if (field.name.endsWith('[]')) {
                const cleanName = field.name.slice(0, -2);
                if (!data[cleanName]) {
                    data[cleanName] = [];
                }
                data[cleanName].push(field.value);
            } else {
                data[field.name] = field.value;
            }
        });

        if (Object.keys(data).length > 0) {
            localStorage.setItem(storageKey, JSON.stringify(data));
            const now = new Date();
            const hh = String(now.getHours()).padStart(2, '0');
            const mm = String(now.getMinutes()).padStart(2, '0');
            $('#autosave-status-badge').html(`<i class="bi bi-cloud-check-fill text-emerald-500" aria-hidden="true"></i><span>Đã lưu nháp lúc ${hh}:${mm}</span>`);
            $('#btn-clear-draft').removeClass('hidden');
        }
    }

        function loadProgress() {
            const savedData = localStorage.getItem(storageKey);
            
            if (savedData) {
                fillFormWithData(savedData);
                $('#btn-clear-draft').removeClass('hidden');
                if (typeof alert === 'function') {
                    alert('success', 'Khôi phục tiến trình', 'Đã tự động khôi phục các câu trả lời từ phiên làm việc trước của bạn.');
                }
            }
        }
        
        function fillFormWithData(jsonData) {
            try {
                const data = JSON.parse(jsonData);
                
                // 1. Khôi phục các input thông thường trước (textarea, text, select, date...)
                for (const name in data) {
                    if (name === 'metadata[thoigian_batdau]' || name === 'metadata[thoigian_hoanthanh]') {
                        continue; // Bỏ qua không ghi đè thời gian bắt đầu/kết thúc của phiên làm việc mới
                    }
                    const value = data[name];
                    const element = surveyForm.find(`[name="${name}"]`);
                    if (element.length && !element.is(':radio') && !element.is(':checkbox')) {
                        element.val(value).trigger('change');
                    }
                }

                // 2. Thăm dò và khôi phục trực tiếp vào state selected của các AlpineJS components
                let checkAlpineInterval = setInterval(function() {
                    let allRestored = true;
                    
                    $('[x-data*="selected"]').each(function() {
                        const el = this;
                        let alpineData = null;
                        
                        // Hỗ trợ cả AlpineJS v3 và v2
                        if (typeof Alpine !== 'undefined' && Alpine.$data) {
                            alpineData = Alpine.$data(el);
                        } else if (el.__x) {
                            alpineData = el.__x.$data;
                        }

                        if (alpineData) {
                            const $inputs = $(el).find('input[name^="cau_tra_loi"]');
                            if ($inputs.length) {
                                const rawName = $inputs.first().attr('name');
                                const cleanName = rawName.endsWith('[]') ? rawName.slice(0, -2) : rawName;
                                
                                if (data[cleanName] !== undefined) {
                                    const savedValue = data[cleanName];
                                    if (Array.isArray(savedValue)) {
                                        alpineData.selected = [...savedValue];
                                    } else {
                                        alpineData.selected = savedValue;
                                    }
                                    if ('dirty' in alpineData) {
                                        alpineData.dirty = true;
                                    }
                                }
                            }
                        } else {
                            allRestored = false;
                        }
                    });

                    if (allRestored) {
                        clearInterval(checkAlpineInterval);
                        if (typeof updateUI === 'function') {
                            updateUI();
                        }
                        console.log("AlpineJS state restored successfully");
                    }
                }, 50);

                // Tự động hủy interval sau 3 giây để tránh rò rỉ bộ nhớ
                setTimeout(function() {
                    clearInterval(checkAlpineInterval);
                }, 3000);

            } catch (e) {
                console.error('Lỗi khi tải dữ liệu từ LocalStorage:', e);
                clearProgress();
            }
        }

        function clearProgress() {
            localStorage.removeItem(storageKey);
            $('#autosave-status-badge').html('<i class="bi bi-cloud-check text-emerald-500" aria-hidden="true"></i><span>Tự động lưu trên máy</span>');
            $('#btn-clear-draft').addClass('hidden');
        }
        
        window.updateProgress = function() {
            let answeredQuestions = 0;
            let totalVisibleQuestions = 0;
            let totalRequiredQuestions = 0;
            let totalOptionalQuestions = 0;
            const navItems = [];

            $('.question-card').each(function() {
                const $card = $(this);
                if ($card.is('[data-conditional-parent-id]') && $card.attr('data-condition-met') !== 'true') {
                    return;
                }
                totalVisibleQuestions++;

                const isRequiredOriginally =
                    $card.data('originally-required') === true ||
                    $card.data('originally-required') === 'true';

                if (isRequiredOriginally) {
                    totalRequiredQuestions++;
                } else {
                    totalOptionalQuestions++;
                }

                const $inputs = $card.find(
                    'input[name^="cau_tra_loi"], textarea[name^="cau_tra_loi"], select[name^="cau_tra_loi"]'
                );

                let isAnswered = false;

                $inputs.each(function() {
                    const $input = $(this);

                    if ($input.is(':radio') || $input.is(':checkbox'))  {
                        if ($input.is(':checked')) {
                            isAnswered = true;
                            return false;
                        }
                    } else if ($input.is('select')) {
                        if ($input.val() && $input.val().toString().trim() !== '') {
                            isAnswered = true;
                            return false;
                        }
                    } else {
                        if ($input.val().trim() !== '') {
                            isAnswered = true;
                            return false;
                        }
                    }
                });

                const isTouched = $card.data('touched') === true;
                const isInvalid = !isAnswered && isRequiredOriginally && isTouched;

                if (isAnswered) {
                    answeredQuestions++;
                    $card.removeClass('unanswered-question');
                } else if (isInvalid) {
                    $card.addClass('unanswered-question');
                } else {
                    $card.removeClass('unanswered-question');
                }

                navItems.push({
                    id: $card.attr('id'),
                    num: $card.attr('data-question-num') || String(totalVisibleQuestions),
                    pageIndex: parseInt($card.attr('data-page-index') ?? '-1', 10),
                    answered: isAnswered,
                    invalid: isInvalid
                });
            });

            const progress =
                totalVisibleQuestions > 0
                    ? Math.round((answeredQuestions / totalVisibleQuestions) * 100)
                    : 0;

            ['progressBar', 'progressBarCollapsed'].forEach(barId => {
                const barEl = document.getElementById(barId);
                if (!barEl) return;
                barEl.classList.remove('progress-almost', 'progress-done');
                if (progress >= 80) {
                    barEl.classList.add('progress-done');
                } else if (progress >= 45) {
                    barEl.classList.add('progress-almost');
                }
                barEl.style.width = progress + '%';
            });

            updateNumberWithAnimation($('#progressBar'), progress.toString() + "%");
            updateNumberWithAnimation($('#progressBarCollapsed'), progress.toString() + "%");
            updateNumberWithAnimation($('#answeredCount'), answeredQuestions.toString());
            updateNumberWithAnimation($('#totalCount'), totalVisibleQuestions.toString());
            updateNumberWithAnimation($('#answeredCountCollapsed'), answeredQuestions.toString());
            updateNumberWithAnimation($('#totalCountCollapsed'), totalVisibleQuestions.toString());
            updateNumberWithAnimation($('#requiredCount'), totalRequiredQuestions.toString());
            updateNumberWithAnimation($('#optionalCount'), totalOptionalQuestions.toString());

            const navGrid = document.getElementById('question-navigator-grid');
            if (navGrid) {
                navGrid.innerHTML = navItems.map(item => {
                    const cls = item.answered
                        ? 'bg-emerald-500/15 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border-emerald-400/50 hover:bg-emerald-500/25'
                        : item.invalid
                            ? 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-500/60 hover:bg-rose-500/25'
                            : 'bg-white/60 dark:bg-slate-800/70 text-slate-600 dark:text-slate-300 border-slate-200/80 dark:border-slate-700 hover:border-blue-400';
                    return `<button type="button" class="qnav-btn h-8 rounded-lg border text-xs font-bold tabular-nums transition cursor-pointer ${cls}" data-jump-id="${item.id}" data-jump-page="${item.pageIndex}" title="Tới câu ${item.num}">${item.num}</button>`;
                }).join('');
            }
        };

        function checkAllConditions() {
            $('.question-card[data-conditional-parent-id]').each(function() {
                const $childCard = $(this);
                const childId = $childCard.data('question-id');

                const condCfg = surveyConditionalMap[childId];
                if (!condCfg) return;

                const parentId = condCfg.parentId;
                const parentType = condCfg.parentType;
                const requiredValue = String(condCfg.requiredValue ?? '');
                const isOriginallyRequired = !!condCfg.isOriginallyRequired;

                let shouldShow = false;

                if (parentType === 'multiple_choice') {
                    const $checked = $(`#question-${parentId} input[type="checkbox"]:checked`);
                    const selectedVals = $checked.map(function(){ return $(this).val(); }).get();
                    if (selectedVals.includes(requiredValue)) {
                        shouldShow = true;
                    }
                } else {
                    const $checked = $(`#question-${parentId} input:checked`);
                    const val = $checked.length ? $checked.val() : null;
                    if (val !== null && String(val) === requiredValue) {
                        shouldShow = true;
                    }
                }

                const $childInputs = $childCard.find('input[name^="cau_tra_loi"], textarea[name^="cau_tra_loi"], select[name^="cau_tra_loi"]');
                $childCard.attr('data-condition-met', shouldShow ? 'true' : 'false');

                if (shouldShow) {
                    if (!$childCard.is(':visible')) {
                        $childCard.slideDown(200);
                    }
                    if (isOriginallyRequired) {
                        $childInputs.prop('required', true);
                    }
                } else {
                    if ($childCard.is(':visible')) {
                        $childCard.slideUp(200, function() {
                            clearQuestionValues($childCard);
                            if (typeof updateProgress === 'function') {
                                updateProgress();
                            }
                        });
                    } else {
                        clearQuestionValues($childCard);
                    }
                    $childInputs.prop('required', false);
                }
            });

            // Sau khi ẩn/hiện thì cập nhật tiến độ
            if (typeof updateProgress === 'function') {
                updateProgress();
            }
        }
        
        /**
         * Helper: Xóa câu trả lời của một card câu hỏi.
         * @param {jQuery} questionCard - Đối tượng jQuery của .question-card
         */
        function clearQuestionValues($questionCard) {
            $questionCard.data('touched', false).removeClass('unanswered-question shake-effect');
            $questionCard.find('input[type="radio"], input[type="checkbox"]').prop('checked', false);
            $questionCard.find('input[type="text"], input[type="number"], input[type="date"], textarea').val('');
            $questionCard.find('select').val('');
            $questionCard.find('[x-data*="selected"]').each(function() {
                let alpineData = null;
                if (typeof Alpine !== 'undefined' && Alpine.$data) {
                    alpineData = Alpine.$data(this);
                } else if (this.__x) {
                    alpineData = this.__x.$data;
                }
                if (alpineData && 'selected' in alpineData) {
                    alpineData.selected = Array.isArray(alpineData.selected) ? [] : '';
                }
            });
        }

        // Check trạng thái đã hoàn thành
        function checkCompletionStatus() {
            const completedKey = 'survey_completed_{{ $dotKhaoSat->id }}';
            const completedData = localStorage.getItem(completedKey);

            if (completedData) {
                try {
                    const data = JSON.parse(completedData);
                    // Ẩn form chính
                    $('#survey-main-container').hide();
                    // Hiện màn hình hoàn thành
                    $('#survey-completed-screen').removeClass('hidden');
                    if (typeof window.revealLensIn === 'function') {
                        window.revealLensIn(document.getElementById('survey-completed-screen'));
                    }
                    
                    // Cập nhật link xem lại
                    if (data.id) {
                        let reviewUrl = '{{ route('khao-sat.index') }}/review-history/' + data.id;
                        if (data.token) {
                            reviewUrl += '?token=' + data.token;
                        }
                        $('#btn-review-answers').attr('href', reviewUrl);
                        $('#completed-submission-id').text('#' + data.id);
                    } else {
                         $('#btn-review-answers').hide(); // Fallback nếu không có ID
                    }

                    // Xử lý nút làm lại
                    $('#btn-redo-survey').on('click', function() {
                        Swal.fire({
                            title: 'Làm lại khảo sát?',
                            text: "Bạn có chắc chắn muốn xóa trạng thái hoàn thành và làm lại khảo sát này không?",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Đồng ý, làm lại!',
                            cancelButtonText: 'Hủy'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                localStorage.removeItem(completedKey);
                                location.reload();
                            }
                        });
                    });

                    return true; // Đã hoàn thành
                } catch(e) {
                    console.error("Lỗi parse completion data", e);
                    localStorage.removeItem(completedKey);
                }
            }
            return false; // Chưa hoàn thành
        }

        if (!checkCompletionStatus()) {
            // Ẩn các câu điều kiện trước khi khôi phục dữ liệu & đánh giá điều kiện
            $('.question-card[data-conditional-parent-id]').attr('data-condition-met', 'false').hide();
            loadProgress();
            checkAllConditions();
            updateProgress();
        }
        
        surveyForm.on('input change', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(updateUI, 250);
        });

        // Tự động lưu tiến trình khi người dùng click lựa chọn (khắc phục AlpineJS change event)
        $(document).on('click', '.selectable-likert-card', function() {
            setTimeout(function() {
                updateUI();
            }, 50);
        });

        // Đánh dấu câu hỏi đã tương tác sau khi rời focus khỏi card
        $('.question-card').on('focusout', function() {
            const cardEl = this;
            setTimeout(function() {
                if (!cardEl.contains(document.activeElement)) {
                    $(cardEl).data('touched', true);
                    updateProgress();
                }
            }, 50);
        });


        // Thời gian làm bài
        let secondsElapsed = 0;
        function pad(n) { return n < 10 ? '0' + n : n; }
        setInterval(function() {
            secondsElapsed++;
            const minutes = Math.floor(secondsElapsed / 60);
            const seconds = secondsElapsed % 60;
            const timeStr = pad(minutes) + ':' + pad(seconds);
            
            updateNumberWithAnimation($('#survey-timer'), timeStr);
            updateNumberWithAnimation($('#survey-timer-collapsed'), timeStr);
        }, 1000);

        // Hàm validate một section câu hỏi (áp dụng shake-effect và highlight đỏ)
        function validateFormSection(selector, isSubmit = false) {
            let isValid = true;
            let firstInvalidCard = null;

            // Xóa các lỗi cũ trước khi kiểm tra
            $(selector).find('.question-card').removeClass('unanswered-question shake-effect');

            const checkedRadioNames = new Set();

            $(selector).find('.question-card:visible').each(function() {
                const $card = $(this);
                let isCardValid = true;

                // 1. Kiểm tra radio/checkbox bắt buộc (chúng bị hidden nên cần tìm theo group name)
                const $radioGroups = {};
                $card.find('input[type="radio"][required], input[type="checkbox"][required]').each(function() {
                    const name = $(this).attr('name');
                    if (!$radioGroups[name]) $radioGroups[name] = [];
                    $radioGroups[name].push(this);
                });

                for (const name in $radioGroups) {
                    if (!checkedRadioNames.has(name)) {
                        checkedRadioNames.add(name);
                        const isChecked = $card.find(`input[name="${name}"]:checked`).length > 0;
                        if (!isChecked) {
                            isCardValid = false;
                        }
                    }
                }

                // 2. Kiểm tra các input visible còn lại (text, select, textarea, date, number)
                $card.find('input:not([type="radio"]):not([type="checkbox"])[required]:visible, textarea[required]:visible, select[required]:visible').each(function() {
                    if (!this.checkValidity()) {
                        isCardValid = false;
                    }
                });

                if (!isCardValid) {
                    isValid = false;
                    $card.addClass('unanswered-question shake-effect');
                    setTimeout(() => {
                        $card.removeClass('shake-effect');
                    }, 600);

                    if (!firstInvalidCard) {
                        firstInvalidCard = $card;
                    }
                }
            });

            return { isValid, firstInvalidCard };
        }

        // ===========================================================
        // ==     XỬ LÝ SUBMIT FORM BẰNG AJAX                       ==
        // ===========================================================
        surveyForm.on('submit', function(e) {
            e.preventDefault(); 
            
            const thoigianHoanThanhEl = document.getElementById('thoigian_hoanthanh');
            if (thoigianHoanThanhEl) {
                thoigianHoanThanhEl.value = getCurrentLocalDateTime();
            }
            
            if (submitBtn.prop('disabled')) return;

            const currentPageKey = pageKeys[currentPageIndex];
            
            // Validate cả phần thông tin cá nhân và trang hiện tại trước khi submit
            const personalValidation = validateFormSection('#personal-info-section', true);
            const pageValidation = validateFormSection(`#survey-page-${currentPageKey}`, true);

            if (!personalValidation.isValid || !pageValidation.isValid) {
                alert('Vui lòng hoàn thành tất cả các câu hỏi bắt buộc trước khi gửi khảo sát.');
                const firstInvalidCard = personalValidation.firstInvalidCard || pageValidation.firstInvalidCard;
                if (firstInvalidCard) {
                    firstInvalidCard[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalidCard.find('input, textarea, select').first().focus();
                }
                return;
            }

            // Kiểm tra xem đã hoàn thành xác thực Turnstile chưa (nếu widget đang hiển thị)
            const captchaResponse = $('[name="g-recaptcha-response"]').val();
            if ($('#captcha-container').is(':visible') && (!captchaResponse || captchaResponse.trim() === '')) {
                alert('Vui lòng hoàn thành xác thực bảo mật trước khi gửi khảo sát.');
                submitBtn.prop('disabled', false).html('<i class="bi bi-send mr-2"></i> Gửi khảo sát');
                return;
            }
            
            submitBtn.prop('disabled', true);
            submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Đang gửi...');
            
            // Ajax submit
            $.ajax({
                url: $(this).attr('action'),
                method: $(this).attr('method'),
                data: $(this).serialize(),
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                success: function(response) {
                    if (response.success) {
                        clearProgress();
                        
                        // Lưu trạng thái hoàn thành vào localStorage
                        const completionData = {
                            id: response.submission_id,
                            token: response.token,
                            timestamp: new Date().getTime()
                        };
                        localStorage.setItem('survey_completed_{{ $dotKhaoSat->id }}', JSON.stringify(completionData));

                        window.location.href = response.redirect;
                    } else {
                        alert(response.message || 'Có lỗi xảy ra, vui lòng thử lại.');
                        submitBtn.prop('disabled', false).html('<i class="bi bi-send mr-2"></i> Gửi khảo sát');
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Đã có lỗi không mong muốn xảy ra.';
                    if (xhr.status === 422 && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        const firstErrorKey = Object.keys(errors)[0];
                        errorMessage = errors[firstErrorKey][0];
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    alert(errorMessage);

                    // Làm mới Turnstile
                    if (xhr.responseJSON.errors && xhr.responseJSON.errors['g-recaptcha-response']) {
                        if (typeof turnstile !== 'undefined') turnstile.reset();
                    }
                    
                    submitBtn.prop('disabled', false).html('<i class="bi bi-send mr-2"></i> Gửi khảo sát');
                }
            });
        });

    // Hàm điều khiển trang khảo sát
    // Lấy danh sách các page key thực tế từ DOM (để khớp với id="survey-page-X")
    const pageKeys = $('.survey-page').map(function() {
        return $(this).attr('id').replace('survey-page-', '');
    }).get(); // e.g. ['1','2'] hoặc ['2','3'] tuỳ DB
    const totalPages = pageKeys.length;
    let currentPageIndex = 0; // index trong mảng pageKeys

// Biến kiểm tra trạng thái
var isCaptchaRendered = false;

function renderTurnstileIfReady(retriesLeft = 10) {
    if (isCaptchaRendered) return;
    if (typeof turnstile !== 'undefined') {
        turnstile.render('#html_element', {
            'sitekey': "{{ $siteKey }}",
            'response-field-name': 'g-recaptcha-response'
        });
        isCaptchaRendered = true;
    } else if (retriesLeft > 0) {
        setTimeout(() => renderTurnstileIfReady(retriesLeft - 1), 300);
    }
}

function updateNavigationButtons() {
    // Ẩn/hiện nút Quay lại
    $('#prevBtn').toggle(currentPageIndex > 0);
    $('#prev-placeholder').toggle(currentPageIndex <= 0);

    // Đồng bộ Stepper & Mobile Sticky Bar
    $('#stepper-page-label').text(`Phần ${currentPageIndex + 1} / ${totalPages}`);
    $('#mobile-bar-status').text(totalPages > 1 ? `Phần ${currentPageIndex + 1}/${totalPages}` : 'Khảo sát');
    $('#mobilePrevBtn').toggle(currentPageIndex > 0);
    $('.survey-step-btn').each(function() {
        const stepIdx = parseInt($(this).attr('data-step-index'), 10);
        const isCurrent = stepIdx === currentPageIndex;
        const isPast = stepIdx < currentPageIndex;
        $(this).attr('class', 'survey-step-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer ' + (
            isCurrent
                ? 'bg-blue-600 text-white shadow-sm'
                : isPast
                    ? 'bg-emerald-100/80 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-300/70 dark:border-emerald-400/30'
                    : 'bg-white/70 dark:bg-slate-800/80 text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-slate-700 hover:border-blue-400'
        ));
    });

    if (currentPageIndex >= totalPages - 1) {
        $('#nextBtn').hide();
        $('#submitBtn').show();
        $('#mobileNextBtn').hide();
        $('#mobileSubmitBtn').show();
        
        // Hiện container trước
        $('#captcha-container').show(); 
        renderTurnstileIfReady();

    } else {
        $('#nextBtn').show();
        $('#captcha-container').hide();
        $('#submitBtn').hide();
        $('#mobileNextBtn').show();
        $('#mobileSubmitBtn').hide();
    }
}

    function goToPage(newIndex) {
        if (newIndex < 0 || newIndex >= totalPages) return false;

        const currentPageKey = pageKeys[currentPageIndex];

        if (newIndex > currentPageIndex) {
            // Validate cả phần thông tin cá nhân và trang hiện tại khi đi tiếp
            const personalValidation = validateFormSection('#personal-info-section');
            const pageValidation = validateFormSection(`#survey-page-${currentPageKey}`);

            if (!personalValidation.isValid || !pageValidation.isValid) {
                alert('Vui lòng hoàn thành tất cả các câu hỏi bắt buộc trước khi tiếp tục.');
                const firstInvalidCard = personalValidation.firstInvalidCard || pageValidation.firstInvalidCard;
                if (firstInvalidCard) {
                    firstInvalidCard[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstInvalidCard.find('input, textarea, select').first().focus();
                }
                return false;
            }
        } else {
            // Xóa báo lỗi cũ khi quay lại
            $(`#survey-page-${currentPageKey} .question-card`).removeClass('unanswered-question shake-effect');
            $('#personal-info-section .question-card').removeClass('unanswered-question shake-effect');
        }

        const newPageKey = pageKeys[newIndex];
        const $currentPage = $(`#survey-page-${currentPageKey}`);
        const $newPage = $(`#survey-page-${newPageKey}`);
        const $container = $('#survey-pages-container');
        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReducedMotion) {
            $currentPage.hide().removeClass('slide-out-left slide-out-right active-slide');
            $newPage.show().removeClass('slide-in-left slide-in-right');
            currentPageIndex = newIndex;
            updateNavigationButtons();
            const containerEl = document.getElementById('survey-pages-container');
            if (containerEl) {
                containerEl.scrollIntoView({ behavior: 'auto' });
            }
            return true;
        }
        
        const isNext = newIndex > currentPageIndex;
        
        // 1. Khóa chiều cao container tạm thời để tránh giật giao diện
        const currentHeight = $container.height();
        $container.css('height', currentHeight + 'px');
        $container.addClass('animating');

        // 2. Clear các class animation cũ
        $currentPage.removeClass('slide-out-left slide-out-right slide-in-left slide-in-right active-slide');
        $newPage.removeClass('slide-out-left slide-out-right slide-in-left slide-in-right active-slide');

        // 3. Hiện trang mới để tính toán chiều cao thật
        $newPage.show();
        const newHeight = $newPage.outerHeight();

        // 4. Bắt đầu co giãn chiều cao container và chạy animation trượt
        $container.css('height', newHeight + 'px');

        if (isNext) {
            $currentPage.addClass('slide-out-left');
            $newPage.addClass('slide-in-right active-slide');
        } else {
            $currentPage.addClass('slide-out-right');
            $newPage.addClass('slide-in-left active-slide');
        }

        // 5. Kết thúc animation sau 400ms
        setTimeout(function() {
            $currentPage.hide().removeClass('slide-out-left slide-out-right active-slide');
            $newPage.removeClass('slide-in-left slide-in-right');
            
            $container.removeClass('animating');
            $container.css('height', ''); // Trả lại chiều cao tự động

            currentPageIndex = newIndex;
            updateNavigationButtons();

            const containerEl = document.getElementById('survey-pages-container');
            if (containerEl) {
                containerEl.scrollIntoView({ behavior: 'smooth' });
            }
        }, 400);
        return true;
    }

    // Gắn sự kiện
    $('#nextBtn').on('click', () => goToPage(currentPageIndex + 1));
    $('#prevBtn').on('click', () => goToPage(currentPageIndex - 1));

    // Stepper jump
    $(document).on('click', '.survey-step-btn', function() {
        const targetIdx = parseInt($(this).attr('data-step-index'), 10);
        if (!Number.isNaN(targetIdx) && targetIdx !== currentPageIndex) {
            goToPage(targetIdx);
        }
    });

    // Bản đồ câu hỏi nhảy nhanh
    function focusAndFlashCard(el) {
        if (!el) return;
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        el.classList.add('ring-2', 'ring-blue-500', 'dark:ring-sky-400');
        setTimeout(() => el.classList.remove('ring-2', 'ring-blue-500', 'dark:ring-sky-400'), 1400);
    }

    $(document).on('click', '.qnav-btn', function() {
        const jumpId = $(this).attr('data-jump-id');
        const jumpPage = parseInt($(this).attr('data-jump-page') ?? '-1', 10);
        const cardEl = jumpId ? document.getElementById(jumpId) : null;
        if (!cardEl) return;

        if (jumpPage >= 0 && jumpPage !== currentPageIndex) {
            const switched = goToPage(jumpPage);
            if (switched !== false) {
                const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                setTimeout(() => focusAndFlashCard(cardEl), reduced ? 40 : 440);
            }
        } else {
            focusAndFlashCard(cardEl);
        }
    });

    // Xóa bản nháp làm lại
    $('#btn-clear-draft').on('click', function() {
        Swal.fire({
            title: 'Xóa bản nháp đã lưu?',
            text: 'Toàn bộ câu trả lời tạm trên trình duyệt cho đợt này sẽ được đặt lại về mặc định.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            confirmButtonText: 'Xóa nháp',
            cancelButtonText: 'Giữ lại'
        }).then((res) => {
            if (res.isConfirmed) {
                clearProgress();
                location.reload();
            }
        });
    });

    // Phím tắt 1-9 chọn nhanh & Alt + mũi tên chuyển phần
    let lastActiveQuestionCard = null;
    $(document).on('mouseenter focusin click', '.question-card', function() {
        lastActiveQuestionCard = this;
    });

    document.addEventListener('keydown', function(e) {
        if (e.altKey && (e.key === 'ArrowRight' || e.key === 'ArrowLeft')) {
            e.preventDefault();
            if (e.key === 'ArrowRight' && currentPageIndex < totalPages - 1) {
                goToPage(currentPageIndex + 1);
            } else if (e.key === 'ArrowLeft' && currentPageIndex > 0) {
                goToPage(currentPageIndex - 1);
            }
            return;
        }

        if (e.ctrlKey || e.metaKey || e.altKey) return;
        const tag = (e.target && e.target.tagName) ? e.target.tagName.toUpperCase() : '';
        const type = (e.target && e.target.type) ? String(e.target.type).toLowerCase() : '';
        if (tag === 'TEXTAREA' || tag === 'SELECT' || (tag === 'INPUT' && !['radio', 'checkbox'].includes(type))) {
            return;
        }

        if (/^[1-9]$/.test(e.key)) {
            const cardEl = (e.target && e.target.closest) ? (e.target.closest('.question-card') || lastActiveQuestionCard) : lastActiveQuestionCard;
            if (!cardEl || !$(cardEl).is(':visible')) return;
            const choices = cardEl.querySelectorAll('.selectable-likert-card');
            const idx = parseInt(e.key, 10) - 1;
            if (choices[idx]) {
                e.preventDefault();
                choices[idx].click();
            }
        }
    });

    // Mobile sticky action bar & IntersectionObserver auto-hide at form bottom
    $('#mobilePrevBtn').on('click', () => goToPage(currentPageIndex - 1));
    $('#mobileNextBtn').on('click', () => goToPage(currentPageIndex + 1));
    $('#mobileSubmitBtn').on('click', () => {
        const captchaEl = document.getElementById('captcha-container');
        const tokenInput = document.querySelector('input[name="g-recaptcha-response"]');
        if (captchaEl && captchaEl.style.display !== 'none' && (!tokenInput || !tokenInput.value)) {
            captchaEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            alert('Vui lòng hoàn thành xác thực bảo mật trước khi gửi khảo sát.');
            return;
        }
        $('#submitBtn').trigger('click');
    });

    const mobileStickyBar = document.getElementById('mobile-sticky-nav');
    const bottomNavCard = document.getElementById('survey-nav-card');
    if (mobileStickyBar && bottomNavCard && 'IntersectionObserver' in window) {
        const navObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                mobileStickyBar.classList.toggle('is-at-bottom', entry.isIntersecting);
            });
        }, { threshold: 0.15 });
        navObserver.observe(bottomNavCard);
    }

    updateNavigationButtons();
    });
</script>
@endpush
@endsection
