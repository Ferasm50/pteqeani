<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>محرر الأكواد — تقني</title>
    <meta name="description" content="محرر أكواد احترافي داخل منصة تقني التعليمية">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Favicon --}}
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">

    {{-- Editor CSS --}}
    <link href="{{ asset('assets/css/editor.css') }}" rel="stylesheet">
</head>
<body class="editor-page">

    {{-- ════════════ Top Bar ════════════ --}}
    <header class="ed-topbar">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="ed-brand" title="العودة للمنصة">
            <div class="ed-brand-icon">
                <i class="bi bi-code-slash"></i>
            </div>
            <span>تقني</span>
        </a>

        {{-- Project Name --}}
        <input type="text" id="projectName" class="ed-project-name" value="مشروع جديد" spellcheck="false">

        {{-- Spacer --}}
        <div style="flex:1"></div>

        {{-- Actions --}}
        <div class="ed-topbar-actions">
            {{-- Run --}}
            <button class="ed-btn ed-btn-success" onclick="runPreview()" title="تشغيل (Ctrl+Enter)">
                <i class="bi bi-play-fill"></i>
                <span>تشغيل</span>
            </button>

            {{-- Download --}}
            <button class="ed-btn ed-btn-icon" onclick="downloadZip()" title="تحميل المشروع ZIP">
                <i class="bi bi-download"></i>
            </button>

            {{-- Toggle Console --}}
            <button class="ed-btn ed-btn-icon" onclick="toggleConsole()" title="وحدة التحكم">
                <i class="bi bi-terminal"></i>
            </button>
        </div>

        {{-- Home Link --}}
        <a href="{{ route('home') }}" class="ed-home-link">
            <span>الرئيسية</span>
            <i class="bi bi-arrow-left"></i>
        </a>
    </header>

    {{-- ════════════ Tabs Bar ════════════ --}}
    <div class="ed-tabs-bar">
        <div id="tabs-container" style="display:flex;align-items:stretch;flex:1;overflow-x:auto;">
            {{-- Rendered by JS --}}
        </div>
        <button class="ed-tab-add" onclick="showNewFileModal()" title="ملف جديد">
            <i class="bi bi-plus-lg"></i>
        </button>
    </div>

    {{-- ════════════ Workspace ════════════ --}}
    <div class="ed-workspace">
        {{-- Editor Pane --}}
        <div class="ed-editor-pane">
            <div id="editor-container" dir="ltr" style="direction:ltr;text-align:left;"></div>
        </div>

        {{-- Resize Handle --}}
        <div class="ed-resize-handle" id="resizeHandle"></div>

        {{-- Preview Pane --}}
        <div class="ed-preview-pane">
            <div class="ed-preview-header">
                <div class="ed-preview-dots">
                    <i class="dot-red"></i>
                    <i class="dot-yellow"></i>
                    <i class="dot-green"></i>
                </div>
                <span><i class="bi bi-globe2 me-1"></i> معاينة مباشرة</span>
                <div style="flex:1"></div>
                <button class="ed-btn ed-btn-icon" onclick="runPreview()" style="padding:2px 6px;font-size:11px;" title="تحديث">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
            <iframe id="preview-frame" class="ed-preview-frame" sandbox="allow-scripts allow-modals"></iframe>
        </div>
    </div>

    {{-- ════════════ Console Panel ════════════ --}}
    <div class="ed-console-wrapper collapsed" id="consoleWrapper">
        <div class="ed-console-header" onclick="toggleConsole()">
            <i class="bi bi-terminal-fill" style="color:var(--ed-accent-light);font-size:13px;"></i>
            <span>وحدة التحكم</span>
            <span class="ed-console-badge" id="consoleBadge" style="display:none;">0</span>
            <button class="ed-console-clear" onclick="event.stopPropagation();clearConsole()">
                <i class="bi bi-trash3"></i> مسح
            </button>
        </div>
        <div class="ed-console-body" id="console-body"></div>
    </div>

    {{-- ════════════ Status Bar ════════════ --}}
    <div class="ed-statusbar">
        <span><i class="bi bi-braces"></i> <span id="statusLang">HTML</span></span>
        <span><i class="bi bi-cursor-text"></i> <span id="statusPos">سطر 1, عمود 1</span></span>
        <div style="flex:1"></div>
        <span><i class="bi bi-keyboard"></i> Ctrl+S حفظ | Ctrl+Enter تشغيل</span>
        <span>UTF-8</span>
    </div>

    {{-- ════════════ New File Modal ════════════ --}}
    <div class="ed-modal-overlay" id="newFileModal">
        <div class="ed-modal">
            <h3><i class="bi bi-file-earmark-plus"></i> ملف جديد</h3>
            <input type="text" id="newFileName" placeholder="اسم الملف (مثل: about.html)" dir="ltr"
                   onkeydown="if(event.key==='Enter')createNewFile();if(event.key==='Escape')hideNewFileModal();">
            <div class="ed-modal-btns">
                <button class="ed-btn" onclick="hideNewFileModal()">إلغاء</button>
                <button class="ed-btn ed-btn-primary" onclick="createNewFile()">إنشاء</button>
            </div>
        </div>
    </div>

    {{-- ════════════ Scripts ════════════ --}}
    {{-- Monaco Editor Loader --}}
    <script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs/loader.js"></script>

    {{-- JSZip + FileSaver --}}
    <script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/file-saver@2.0.5/dist/FileSaver.min.js"></script>
 
    {{-- Editor Logic --}}
    <script src="{{ asset('assets/js/editor.js') }}"></script>
</body>
</html>
