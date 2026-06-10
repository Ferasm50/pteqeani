@extends('platform.layouts.app')

@section('title', $lesson->title . ' | ' . $course->currentVersion->title)

@push('styles')
<link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
<style>
/* ===== Core Premium Variables ===== */
:root {
    --sidebar-w: 360px;
    --accent: #3b82f6; /* Premium Blue */
    --accent-dark: #2563eb;
    --success: #10b981;
    --surface: #f8fafc;
    --border: #e2e8f0;
}
html, body { height: 100%; }
.learn-layout {
    display: flex;
    height: calc(100vh - 65px);
    overflow: hidden;
    background: var(--surface);
}

/* ===== Alerts ===== */
.learn-alerts {
    position: absolute;
    top: 1rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1050;
    width: 90%;
    max-width: 600px;
}

/* ===== Sidebar ===== */
.learn-sidebar {
    width: var(--sidebar-w);
    min-width: var(--sidebar-w);
    background: #ffffff;
    border-left: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: width 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    box-shadow: -5px 0 25px rgba(0,0,0,0.02);
}
.learn-sidebar.collapsed { width: 0; min-width: 0; overflow: hidden; }

/* Sidebar Header */
.sidebar-header {
    padding: 1.5rem 1.25rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: white;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
}
.sidebar-header::before {
    content: ''; position: absolute; top: -50px; left: -50px; width: 100px; height: 100px;
    background: var(--accent); border-radius: 50%; filter: blur(40px); opacity: 0.3;
}

/* Sidebar Progress */
.sidebar-progress { padding: 1rem 1.25rem; border-bottom: 1px solid var(--border); background: #f8fafc; flex-shrink: 0; }
.sidebar-scroll { flex: 1; overflow-y: auto; }
.sidebar-scroll::-webkit-scrollbar { width: 5px; }
.sidebar-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

/* Folder accordion */
.folder-btn {
    width: 100%; text-align: right; border: none; background: #ffffff;
    padding: 1rem 1.25rem; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 0.75rem; cursor: pointer;
    transition: all 0.2s;
}
.folder-btn:hover { background: #f1f5f9; }
.folder-btn.open { background: #eff6ff; border-right: 3px solid #bfdbfe; }
.folder-icon { color: var(--accent); font-size: 1.2rem; flex-shrink: 0; }
.folder-meta { flex: 1; text-align: right; }
.folder-title { font-weight: 800; font-size: 0.95rem; color: #0f172a; line-height: 1.3; }
.folder-sub { font-size: 0.75rem; color: #64748b; margin-top: 4px; font-weight: 500; }
.folder-chevron { color: #94a3b8; font-size: 0.85rem; transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.folder-btn.open .folder-chevron { transform: rotate(-90deg); color: var(--accent); }
.folder-lessons { display: none; background: #f8fafc; }
.folder-lessons.show { display: block; }

/* Lesson item */
.lesson-item {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.85rem 1.25rem 0.85rem 1rem;
    border-bottom: 1px solid #f1f5f9; cursor: pointer;
    transition: all 0.2s; text-decoration: none;
    border-right: 3px solid transparent;
}
.lesson-item:hover { background: #ffffff; box-shadow: inset 0 0 0 1px #e2e8f0; }
.lesson-item.active {
    background: #ffffff; border-right-color: var(--accent);
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.05);
}
.lesson-item.completed { background: #f0fdf4; }
.lesson-status-icon { font-size: 1.1rem; flex-shrink: 0; width: 22px; text-align: center; }
.lesson-status-icon.done { color: var(--success); }
.lesson-status-icon.current { color: var(--accent); filter: drop-shadow(0 2px 4px rgba(59,130,246,0.3)); }
.lesson-status-icon.pending { color: #cbd5e1; }
.lesson-info { flex: 1; min-width: 0; }
.lesson-name {
    font-size: 0.875rem; font-weight: 700; color: #334155;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    line-height: 1.3; transition: color 0.2s;
}
.lesson-item.active .lesson-name { color: var(--accent); font-weight: 800; }
.lesson-item.completed .lesson-name { color: #059669; }
.lesson-badges { display: flex; gap: 0.4rem; margin-top: 5px; flex-wrap: wrap; }
.lesson-badge {
    font-size: 0.7rem; padding: 2px 8px; border-radius: 20px;
    background: #e2e8f0; color: #475569; display: inline-flex; align-items: center; gap: 3px; font-weight: 600;
}
.lesson-item.active .lesson-badge { background: #dbeafe; color: #1e40af; }

/* ===== Main content area ===== */
.learn-main {
    flex: 1; overflow-y: auto; display: flex; flex-direction: column; background: #ffffff;
}
.learn-main::-webkit-scrollbar { width: 8px; }
.learn-main::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; border: 2px solid #ffffff; }

/* Toggle sidebar btn */
.sidebar-toggle {
    position: fixed; bottom: 2rem; left: 2rem; z-index: 50;
    width: 50px; height: 50px; border-radius: 50%; border: none;
    background: var(--accent); color: white; font-size: 1.2rem;
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: transform 0.3s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.3s;
}
.sidebar-toggle:hover { transform: scale(1.1) translateY(-2px); box-shadow: 0 15px 30px rgba(59, 130, 246, 0.5); }

/* ===== Premium UI Components ===== */
.premium-card {
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 10px 40px rgba(0,0,0,0.04);
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    border: 1px solid rgba(0,0,0,0.02);
}
.premium-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.08);
}
.btn-premium {
    background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 0.8rem 2rem;
    font-weight: 700;
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.btn-premium:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(37, 99, 235, 0.35);
    color: white;
}
.btn-premium:active {
    transform: translateY(0);
}

/* ===== Video player ===== */
.video-wrap { background: #0f172a; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.05); z-index: 10; }
.plyr { --plyr-color-main: var(--accent); border-radius: 0; }
.video-skeleton {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); height: 500px; display: flex;
    align-items: center; justify-content: center; color: #94a3b8;
    flex-direction: column; gap: 1.5rem;
}

/* Navigation bar */
.lesson-nav {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 2rem; background: #ffffff; border-bottom: 1px solid var(--border);
    gap: 1rem; position: relative; z-index: 5; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
}
.btn-nav {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.6rem 1.5rem; border-radius: 50px; font-size: 0.9rem; font-weight: 700;
    cursor: pointer; border: 1.5px solid var(--border); background: white;
    color: #475569; transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); text-decoration: none;
    white-space: nowrap; box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
.btn-nav:hover:not(:disabled) { border-color: var(--accent); color: var(--accent); background: #eff6ff; transform: translateY(-3px); box-shadow: 0 8px 15px rgba(59,130,246,0.15); }
.btn-nav:disabled, .btn-nav.disabled { opacity: 0.4; cursor: not-allowed; pointer-events: none; background: #f8fafc; border-color: #e2e8f0; }
.btn-nav-next { background: var(--accent); color: white; border-color: var(--accent); box-shadow: 0 4px 12px rgba(59,130,246,0.2); }
.btn-nav-next:hover:not(:disabled) { background: var(--accent-dark); border-color: var(--accent-dark); color: white; }
.folder-pill {
    background: #f8fafc; border: 1px solid var(--border); border-radius: 50px; padding: 0.5rem 1.25rem;
    font-size: 0.85rem; font-weight: 600; color: #475569; display: flex; align-items: center; gap: 0.5rem;
    max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}

/* Content area */
.lesson-content-area { padding: 2.5rem 2rem; max-width: 960px; margin: 0 auto; width: 100%; }
.lesson-title-row { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem; }
.lesson-main-title { font-size: 1.8rem; font-weight: 900; color: #0f172a; line-height: 1.3; letter-spacing: -0.5px; }
.lesson-description { color: #334155; line-height: 1.8; font-size: 1.05rem; font-weight: 500; }
.info-pill {
    display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.4rem 1rem;
    background: #f1f5f9; border-radius: 50px; font-size: 0.85rem; color: #475569; font-weight: 600;
}

/* ===== Continue Learning Banner ===== */
.continue-banner {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    color: white; padding: 1rem 2rem; display: flex; align-items: center; gap: 1rem;
    font-size: 0.95rem; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.1);
}
.continue-banner-badge { background: rgba(255,255,255,0.2); backdrop-filter: blur(4px); color: white; padding: 4px 12px; border-radius: 50px; font-size: 0.8rem; }

/* ===== Skeleton loader ===== */
.skeleton { animation: shimmer 1.5s infinite; background: linear-gradient(90deg, #f8fafc 25%, #ffffff 50%, #f8fafc 75%); background-size: 200% 100%; border-radius: 8px; }
@keyframes shimmer { to { background-position: -200% 0; } }
.sk-line { height: 16px; margin-bottom: 16px; border-radius: 8px; }

/* ===== Exercises ===== */
.exercises-section { margin-top: 3rem; }
.ex-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.5rem; background: #eff6ff; border-radius: 20px 20px 0 0;
    border: 1px solid #bfdbfe; border-bottom: none;
}
.exercise-card {
    border: 1px solid var(--border); border-radius: 0 0 20px 20px;
    border-top: none; background: white; margin-bottom: 2rem;
    overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.04);
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.exercise-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.08);
}
.exercise-card + .exercise-card { border-radius: 20px; border-top: 1px solid var(--border); }
.exercise-card:first-of-type { border-top: none; }
.ex-body { padding: 2rem; }
.option-label {
    display: flex; align-items: center; gap: 1rem; padding: 1.2rem 1.5rem;
    border: 2px solid var(--border); border-radius: 16px; cursor: pointer;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); font-weight: 600; color: #334155; margin-bottom: 1rem;
    background: #ffffff;
}
.option-label:hover { border-color: #93c5fd; background: #f8fafc; transform: translateY(-2px) scale(1.01); box-shadow: 0 8px 20px rgba(0,0,0,0.04); }
.option-input:checked + .option-label { border-color: var(--accent); background: #eff6ff; color: var(--accent-dark); box-shadow: 0 8px 25px rgba(59,130,246,0.15); transform: scale(1.02); }
.option-input:disabled + .option-label { cursor: not-allowed; transform: none; box-shadow: none; }
.option-label.correct { border-color: var(--success) !important; background: #f0fdf4 !important; color: #059669 !important; box-shadow: 0 8px 25px rgba(16,185,129,0.15) !important; transform: scale(1.02); }
.option-label.incorrect { border-color: #ef4444 !important; background: #fef2f2 !important; color: #b91c1c !important; box-shadow: 0 8px 25px rgba(239,68,68,0.15) !important; }
.option-input { display: none; }
.radio-dot {
    width: 24px; height: 24px; border-radius: 50%; border: 2.5px solid currentColor;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all 0.3s;
}
.option-input:checked + .option-label .radio-dot { background: currentColor; box-shadow: inset 0 0 0 4px #eff6ff; }

/* Animated Feedback */
@keyframes slideFadeUp {
    from { opacity: 0; transform: translateY(10px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.feedback-area {
    animation: slideFadeUp 0.4s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
}

/* ===== Progress bar (sidebar) ===== */
.prog-bar-wrap { height: 8px; background: #e2e8f0; border-radius: 10px; overflow: hidden; margin-top: 8px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); }
.prog-bar-fill { height: 100%; border-radius: 10px; background: linear-gradient(90deg, #3b82f6, #10b981); transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1); }

/* ===== Review Form ===== */
.premium-glass-card { background: #ffffff; border: 1px solid var(--border); box-shadow: 0 10px 40px rgba(0,0,0,0.04); border-radius: 24px; transition: all 0.3s ease; }
.premium-glass-card:hover { box-shadow: 0 20px 60px rgba(0,0,0,0.08); transform: translateY(-5px); }

/* ===== Loading overlay ===== */
.content-loading { pointer-events: none; opacity: 0.5; transition: opacity 0.3s; filter: blur(2px); }

@media (max-width: 768px) {
    .learn-sidebar { position: fixed; top: 65px; right: 0; bottom: 0; z-index: 100; box-shadow: -10px 0 30px rgba(0,0,0,0.2); }
    .learn-layout { flex-direction: column; height: auto; overflow: visible; }
    .learn-main { overflow: visible; }
    .lesson-nav { padding: 0.75rem 1rem; }
    .lesson-content-area { padding: 1.5rem 1rem; }
}

/* ===== Interactive Star Rating ===== */
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: center;
}
.star-rating input { display: none; }
.star-rating label {
    color: #e2e8f0;
    font-size: 3rem;
    padding: 0 0.2rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    filter: drop-shadow(0 0 0 rgba(255, 193, 7, 0));
}
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #ffc107;
    transform: scale(1.15);
    filter: drop-shadow(0 4px 15px rgba(255, 193, 7, 0.4));
}
</style>
@endpush

@section('content')
@php
    $csrfToken = csrf_token();
    $firstLesson = $folders->first()?->lessons->first();
    $learnUrl = route('student.course.learn', $course->id);
    $userReview = \App\Models\Review::where('course_id', $course->id)->where('student_id', auth()->id())->first();
@endphp

{{-- Flash Messages --}}
<div class="learn-alerts">
    @if (session('success'))
        <div class="alert alert-success bg-success bg-opacity-10 border border-success border-opacity-25 alert-dismissible fade show shadow-lg rounded-4 p-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
            <span class="fw-bold text-dark">{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger bg-danger bg-opacity-10 border border-danger border-opacity-25 alert-dismissible fade show shadow-lg rounded-4 p-4 d-flex align-items-center" role="alert">
            <i class="bi bi-x-circle-fill text-danger me-3 fs-4"></i>
            <span class="fw-bold text-dark">{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>

{{-- Continue Learning Banner (shown only on first load, not when ?lesson_id passed) --}}
@if(!request()->has('lesson_id') && session("last_lesson_{$course->id}") && session("last_lesson_{$course->id}") != $firstLesson?->id)
<div class="continue-banner">
    <i class="bi bi-play-circle-fill fs-4"></i>
    <span>متابعة التعلم من حيث توقفت — <strong class="ms-1">{{ $lesson->title }}</strong></span>
    <span class="ms-auto continue-banner-badge"><i class="bi bi-bookmark-fill me-1"></i>آخر درس وصلته</span>
</div>
@endif

<div class="learn-layout">

    {{-- ============ SIDEBAR ============ --}}
    <aside class="learn-sidebar" id="learnSidebar">
        {{-- Header --}}
        <div class="sidebar-header">
            <div class="d-flex align-items-center gap-3 mb-2 position-relative z-1">
                <div class="bg-white bg-opacity-20 p-2 rounded-3 backdrop-blur d-flex align-items-center justify-content-center">
                    <i class="bi bi-collection-play-fill fs-5 text-white"></i>
                </div>
                <span class="fw-black lh-sm" style="font-size:1rem;">{{ Str::limit($course->currentVersion->title, 30) }}</span>
            </div>
            <div class="position-relative z-1" style="font-size:0.8rem;opacity:0.9;font-weight:500;">
                <i class="bi bi-person-circle me-1"></i>المدرب: {{ $course->instructor->full_name ?? '' }}
            </div>
        </div>

        {{-- Progress --}}
        <div class="sidebar-progress">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.85rem;color:#475569;font-weight:700;">
                    <i class="bi bi-trophy-fill text-warning me-2"></i>تقدمك في التمارين
                </span>
                <span class="badge rounded-pill px-3 py-1 shadow-sm" style="background:var(--accent);font-size:0.75rem;font-weight:800;" id="sidebarProgressBadge">{{ $progressPercentage }}%</span>
            </div>
            <div class="prog-bar-wrap">
                <div class="prog-bar-fill" id="sidebarProgressBar" style="width:{{ $progressPercentage }}%"></div>
            </div>
            <div style="font-size:0.75rem;color:#64748b;margin-top:8px;font-weight:600;" id="sidebarProgressText">
                أكملت <span class="text-dark">{{ $solvedExercises }}</span> من أصل <span class="text-dark">{{ $totalExercises }}</span> تمرين
            </div>
        </div>

        {{-- Folders accordion --}}
        <div class="sidebar-scroll">
            @foreach($folders as $folderIdx => $folder)
                @php
                    $isCurrentFolder = $folder->id === $lesson->folder_id;
                    $fExercises = $folder->lessons->sum(fn($l) => collect($l->exercises)->where('is_active', true)->count());
                @endphp
                <div class="folder-item">
                    <button class="folder-btn {{ $isCurrentFolder ? 'open' : '' }}"
                            onclick="toggleFolder(this)">
                        <i class="bi bi-folder2-open folder-icon"></i>
                        <div class="folder-meta">
                            <div class="folder-title">{{ $folder->title }}</div>
                            <div class="folder-sub">
                                <i class="bi bi-play-btn me-1"></i>{{ $folder->lessons->count() }} دروس
                                @if($fExercises > 0)
                                    <span class="mx-1 text-light">|</span><i class="bi bi-patch-question me-1"></i>{{ $fExercises }} تمارين
                                @endif
                            </div>
                        </div>
                        <i class="bi bi-chevron-left folder-chevron"></i>
                    </button>
                    <div class="folder-lessons {{ $isCurrentFolder ? 'show' : '' }}">
                        @foreach($folder->lessons as $folLesson)
                            @php
                                $isActive = $folLesson->id === $lesson->id;
                                $lessonExIds = collect($folLesson->exercises)->where('is_active', true)->pluck('id')->toArray();
                                $exCount = count($lessonExIds);
                                $solvedCount = collect($lessonExIds)->intersect($studentAnswers->keys())->count();
                                $isCompleted = $exCount > 0 && $solvedCount === $exCount;
                                $mins = $folLesson->duration ? floor($folLesson->duration / 60) : 0;
                            @endphp
                            <div class="lesson-item {{ $isActive ? 'active' : ($isCompleted ? 'completed' : '') }}"
                                 data-lesson-id="{{ $folLesson->id }}"
                                 onclick="loadLesson({{ $folLesson->id }}, this)"
                                 id="sidebar-lesson-{{ $folLesson->id }}">
                                <div class="lesson-status-icon {{ $isCompleted ? 'done' : ($isActive ? 'current' : 'pending') }}">
                                    @if($isCompleted)
                                        <i class="bi bi-check-circle-fill"></i>
                                    @elseif($isActive)
                                        <i class="bi bi-play-circle-fill"></i>
                                    @else
                                        <i class="bi bi-circle"></i>
                                    @endif
                                </div>
                                <div class="lesson-info">
                                    <div class="lesson-name">{{ $folLesson->title }}</div>
                                    <div class="lesson-badges">
                                        @if($mins > 0)
                                            <span class="lesson-badge"><i class="bi bi-clock-history"></i>{{ $mins }}د</span>
                                        @endif
                                        @if($exCount > 0)
                                            <span class="lesson-badge"><i class="bi bi-patch-question-fill text-warning"></i>{{ $exCount }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </aside>

    {{-- ============ MAIN ============ --}}
    <main class="learn-main" id="learnMain">

        {{-- Video --}}
        <div class="video-wrap" id="videoWrap">
            <div id="videoSkeleton" class="video-skeleton" style="display:none;">
                <div class="spinner-border text-primary" style="width:4rem;height:4rem;border-width:0.3em;" role="status"></div>
                <span class="fw-bold text-white fs-5 mt-2">جاري تجهيز الدرس لك...</span>
            </div>
            @if($lesson->video_path)
                <video id="player" playsinline controls
                    data-poster="{{ $course->currentVersion->thumbnail ? asset('storage/'.$course->currentVersion->thumbnail) : '' }}">
                    <source src="{{ asset('storage/' . $lesson->video_path) }}" type="video/mp4" />
                </video>
            @else
                <div class="video-skeleton" id="noVideoMsg">
                    <div class="bg-white bg-opacity-10 p-4 rounded-circle mb-3 border border-white border-opacity-25 backdrop-blur">
                        <i class="bi bi-camera-video-off-fill text-white opacity-75" style="font-size:4rem;"></i>
                    </div>
                    <span class="fw-bold text-white fs-4">لا يوجد فيديو مرفق في هذا الدرس</span>
                    <span class="text-white-50 small">يمكنك قراءة المحتوى أو حل التمارين في الأسفل</span>
                </div>
            @endif
        </div>

        {{-- Navigation bar --}}
        <div class="lesson-nav" id="lessonNav">
            <button class="btn-nav" id="btnPrev"
                onclick="{{ $prevLesson ? 'loadLesson('.$prevLesson->id.', null)' : '' }}"
                {{ !$prevLesson ? 'disabled' : '' }}>
                <i class="bi bi-arrow-right-circle-fill text-primary"></i>
                <span class="d-none d-sm-inline">{{ $prevLesson ? Str::limit($prevLesson->title, 20) : 'الدرس السابق' }}</span>
            </button>

            <div class="folder-pill" id="folderPill">
                <i class="bi bi-folder2-open fs-5" style="color:var(--accent)"></i>
                <span id="folderPillText" class="text-truncate">{{ $lesson->folder->title ?? 'مجلد الكورس' }}</span>
            </div>

            <button class="btn-nav btn-nav-next" id="btnNext"
                onclick="{{ $nextLesson ? 'loadLesson('.$nextLesson->id.', null)' : '' }}"
                {{ !$nextLesson ? 'disabled' : '' }}>
                <span class="d-none d-sm-inline">{{ $nextLesson ? Str::limit($nextLesson->title, 20) : 'الدرس التالي' }}</span>
                <i class="bi bi-arrow-left-circle-fill text-white"></i>
            </button>
        </div>

        {{-- Lesson content --}}
        <div class="lesson-content-area" id="lessonContentArea">

            {{-- Skeleton (hidden) --}}
            <div id="contentSkeleton" style="display:none;" class="py-4">
                <div class="skeleton sk-line" style="width:70%; height:36px; margin-bottom:24px;"></div>
                <div class="skeleton sk-line" style="width:40%; height:20px; margin-bottom:30px;"></div>
                <div class="skeleton sk-line" style="width:100%;"></div>
                <div class="skeleton sk-line" style="width:95%;"></div>
                <div class="skeleton sk-line" style="width:90%;"></div>
                <div class="skeleton sk-line" style="width:85%;"></div>
                <div class="skeleton sk-line" style="width:60%;"></div>
            </div>

            {{-- Lesson info --}}
            <div id="lessonInfo" class="mb-5">
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="info-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                        <i class="bi bi-journal-bookmark-fill"></i> مادة علمية
                    </span>
                    <span class="info-pill bg-light border border-gray-200" id="durationPill">
                        <i class="bi bi-clock-history text-secondary"></i>
                        {{ $lesson->duration > 0 ? floor($lesson->duration/60).' دقيقة' : 'وقت غير محدد' }}
                    </span>
                </div>
                <h1 class="lesson-main-title mb-4" id="lessonTitle">{{ $lesson->title }}</h1>
                <div class="lesson-description premium-card p-4 p-md-5" id="lessonDescription">
                    {!! nl2br(e($lesson->description ?? 'لا يوجد وصف مضاف لهذا الدرس.')) !!}
                </div>
            </div>

            {{-- Exercises --}}
            <div class="exercises-section" id="exercisesSection">
                @if($currentExercises->isNotEmpty())
                    <div class="ex-header shadow-sm">
                        <div>
                            <h4 class="mb-1 fw-black text-dark d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                                    <i class="bi bi-patch-question-fill text-primary"></i>
                                </div>
                                اختبر معلوماتك
                            </h4>
                            <p class="text-muted fw-medium mb-0 ms-5" id="exCountText">يحتوي هذا الدرس على {{ $currentExercises->count() }} أسئلة تفاعلية</p>
                        </div>
                        @php
                            $lessonExIds = $currentExercises->pluck('id')->toArray();
                            $lSolved = collect($lessonExIds)->intersect($studentAnswers->keys())->count();
                        @endphp
                        <span class="badge rounded-pill px-4 py-2 fs-6 shadow-sm border {{ $lSolved === $currentExercises->count() && $currentExercises->isNotEmpty() ? 'bg-success border-success' : 'bg-warning text-dark border-warning' }}"
                              id="exProgressBadge">
                            {{ $lSolved }} من {{ $currentExercises->count() }} مجاب
                        </span>
                    </div>
                    <div id="exercisesList">
                        @foreach($currentExercises as $exIdx => $exercise)
                            @php
                                $ans = $studentAnswers->get($exercise->id);
                                $hasAnswered = (bool) $ans;
                            @endphp
                            <div class="exercise-card premium-card" id="ex-{{ $exercise->id }}">
                                <div class="ex-body">
                                    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-light pb-3">
                                        <span class="text-primary fw-bold bg-primary bg-opacity-10 px-3 py-1 rounded-pill small">
                                            السؤال رقم {{ $exIdx + 1 }}
                                        </span>
                                        @if($hasAnswered)
                                            <span class="badge {{ $ans->earned_points > 0 ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill fs-6 shadow-sm">
                                                <i class="bi bi-star-fill me-1"></i>{{ $ans->earned_points }} / {{ $exercise->points }} نقطة
                                            </span>
                                        @else
                                            <span class="badge bg-light text-dark border border-gray-300 px-3 py-2 rounded-pill fs-6">
                                                <i class="bi bi-star-fill text-warning me-1"></i>{{ $exercise->points }} نقطة
                                            </span>
                                        @endif
                                    </div>
                                    <h5 class="fw-bold text-dark mb-4 lh-base">{{ $exercise->question_text }}</h5>
                                    <form class="exercise-form" data-exercise-id="{{ $exercise->id }}">
                                        @csrf
                                        <div class="mb-4">
                                            @foreach($exercise->options as $opt)
                                                @php
                                                    $isUserChoice = $hasAnswered && $ans->selected_option_id === $opt->id;
                                                    $isCorrectOpt = $hasAnswered && $opt->is_correct;
                                                    $lblClass = '';
                                                    if ($hasAnswered) {
                                                        if ($isCorrectOpt) $lblClass = 'correct';
                                                        elseif ($isUserChoice && !$isCorrectOpt) $lblClass = 'incorrect';
                                                    }
                                                @endphp
                                                <div>
                                                    <input class="option-input" type="radio"
                                                           name="option_id"
                                                           id="opt_{{ $opt->id }}"
                                                           value="{{ $opt->id }}"
                                                           {{ $isUserChoice ? 'checked' : '' }}
                                                           {{ $hasAnswered ? 'disabled' : 'required' }}>
                                                    <label class="option-label {{ $lblClass }}" for="opt_{{ $opt->id }}">
                                                        <span class="radio-dot"></span>
                                                        <span class="flex-grow-1">{{ $opt->option_text }}</span>
                                                        @if($hasAnswered && $isCorrectOpt)
                                                            <span class="badge bg-success shadow-sm px-2 py-1 rounded">الإجابة الصحيحة <i class="bi bi-check me-1"></i></span>
                                                        @endif
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="feedback-area {{ $hasAnswered ? '' : 'd-none' }} alert {{ $hasAnswered ? ($ans->earned_points > 0 ? 'alert-success border-success' : 'alert-danger border-danger') : '' }} border rounded-3 p-3 mb-4 fw-bold shadow-sm d-flex align-items-center">
                                            @if($hasAnswered)
                                                @if($ans->earned_points > 0)
                                                    <i class="bi bi-check-circle-fill me-3 fs-4 text-success"></i> ممتاز! إجابة صحيحة وموفقة ✅
                                                @else
                                                    <i class="bi bi-x-circle-fill me-3 fs-4 text-danger"></i> للأسف، إجابة غير صحيحة ❌
                                                @endif
                                            @endif
                                        </div>
                                        <div class="d-flex gap-3 border-top border-light pt-3">
                                            @if(!$hasAnswered)
                                                <button type="submit" class="btn btn-premium btn-lg w-100 fw-bold px-5 submit-btn shadow-sm transition-300">
                                                    تأكيد الإجابة وإرسال
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-light border border-gray-300 rounded-pill px-4 py-2 fw-bold text-dark retry-btn shadow-sm transition-300 hover-bg-white"
                                                        data-exercise-id="{{ $exercise->id }}">
                                                    <i class="bi bi-arrow-repeat me-2 text-secondary"></i> أعد المحاولة للتدريب
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 bg-light bg-opacity-50 rounded-4 border border-light" id="noExMsg">
                        <div class="bg-primary bg-opacity-10 d-inline-block p-4 rounded-circle mb-3">
                            <i class="bi bi-stars display-5 text-primary"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">استمر في التعلم!</h5>
                        <p class="text-muted fw-medium mb-0">لا توجد تمارين تفاعلية مخصصة لهذا الدرس حالياً.</p>
                    </div>
                @endif
            </div>

            {{-- Course Review Form --}}
            <div class="mt-5 pt-5 mb-4">
                <div class="premium-glass-card p-4 p-md-5 text-center position-relative overflow-hidden">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-primary bg-opacity-5 z-0"></div>
                    <div class="position-relative z-1">
                        @if($userReview)
                            <div class="d-inline-block bg-success bg-opacity-10 p-3 rounded-circle mb-3">
                                <i class="bi bi-chat-square-quote-fill text-success fs-1"></i>
                            </div>
                            <h3 class="fw-black text-dark mb-3">شكراً لتقييمك الرائع!</h3>
                            <div class="fs-2 text-warning mb-4 d-flex justify-content-center gap-2">
                                @for($i=1; $i<=5; $i++)
                                    <i class="bi bi-star-fill {{ $i <= $userReview->rating ? 'text-warning drop-shadow' : 'text-light' }}" style="filter: drop-shadow(0 2px 4px rgba(245,158,11,0.2));"></i>
                                @endfor
                            </div>
                            <p class="text-muted mb-5 fs-5 fw-medium px-md-5 mx-md-5 lh-lg">
                                @if($userReview->is_hidden)
                                    <span class="fst-italic text-danger bg-danger bg-opacity-10 px-3 py-2 rounded-pill"><i class="bi bi-eye-slash me-2"></i>تم إخفاء التعليق بواسطة الإدارة لمخالفته الشروط.</span>
                                @else
                                    "{{ $userReview->comment }}"
                                @endif
                            </p>
                            <a href="{{ route('student.reviews.index') }}" class="btn btn-outline-primary border-2 rounded-pill px-5 py-2 fw-bold shadow-sm hover-bg-primary hover-text-white transition-300">
                                إدارة وتقييم دوراتي الأخرى <i class="bi bi-arrow-left ms-2"></i>
                            </a>
                        @else
                            <div class="d-inline-block bg-warning bg-opacity-10 p-3 rounded-circle mb-3">
                                <i class="bi bi-star-fill text-warning fs-1"></i>
                            </div>
                            <h3 class="fw-black text-dark mb-2">ما هو تقييمك لهذه الدورة؟</h3>
                            <p class="text-muted fw-medium mb-4 fs-6">رأيك يهمنا جداً ويساعد آلاف الطلاب في اكتشاف الكورسات المفيدة واختيار الأفضل.</p>
                            
                            <form action="{{ route('reviews.store', $course->id) }}" method="POST" class="mx-auto" style="max-width: 550px;">
                                @csrf
                                <div class="bg-white rounded-4 shadow-sm border border-light p-4 mb-4">
                                    <p class="fw-bold text-dark mb-3 small text-uppercase tracking-wide">التقييم بالنجوم</p>
                                    <div class="mb-2 d-flex justify-content-center">
                                        <div class="star-rating">
                                            <input type="radio" id="st5" name="rating" value="5" required />
                                            <label for="st5" title="5 نجوم - ممتاز"><i class="bi bi-star-fill"></i></label>
                                            
                                            <input type="radio" id="st4" name="rating" value="4" />
                                            <label for="st4" title="4 نجوم - جيد جداً"><i class="bi bi-star-fill"></i></label>
                                            
                                            <input type="radio" id="st3" name="rating" value="3" />
                                            <label for="st3" title="3 نجوم - جيد"><i class="bi bi-star-fill"></i></label>
                                            
                                            <input type="radio" id="st2" name="rating" value="2" />
                                            <label for="st2" title="نجمتين - مقبول"><i class="bi bi-star-fill"></i></label>
                                            
                                            <input type="radio" id="st1" name="rating" value="1" />
                                            <label for="st1" title="نجمة واحدة - ضعيف"><i class="bi bi-star-fill"></i></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <textarea name="comment" rows="4" class="form-control form-control-lg rounded-4 shadow-sm border-light" placeholder="أخبرنا عن تجربتك وماذا تعلمت، وكيف يمكننا التحسين... (اختياري)"></textarea>
                                </div>
                                <button type="submit" class="btn btn-premium btn-lg w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-send-fill"></i> نشر تقييمي للكورس
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

{{-- Toggle sidebar button --}}
<button class="sidebar-toggle" id="sidebarToggleBtn" onclick="toggleSidebar()" title="إظهار/إخفاء القائمة">
    <i class="bi bi-layout-sidebar-reverse" id="sidebarToggleIcon"></i>
</button>
@endsection

@push('scripts')
<script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>
<script>
const CSRF = '{{ $csrfToken }}';
const LEARN_URL = '{{ $learnUrl }}';
const COURSE_ID = {{ $course->id }};
let plyrInstance = null;
let currentLessonId = {{ $lesson->id }};
let sidebarOpen = true;

/* ===== Plyr init ===== */
function initPlyr() {
    if (plyrInstance) { try { plyrInstance.destroy(); } catch(e){} }
    const el = document.getElementById('player');
    if (!el) return;
    plyrInstance = new Plyr(el, {
        controls: ['play-large','play','progress','current-time','duration','mute','volume','settings','pip','fullscreen'],
        settings: ['speed'],
        speed: { selected: 1, options: [0.5, 0.75, 1, 1.25, 1.5, 2] }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initPlyr();
    attachExerciseForms();

    // Keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        if (['INPUT','TEXTAREA','SELECT'].includes(e.target.tagName)) return;
        if (e.key === 'ArrowLeft') {
            const btn = document.getElementById('btnNext');
            if (btn && !btn.disabled) btn.click();
        }
        if (e.key === 'ArrowRight') {
            const btn = document.getElementById('btnPrev');
            if (btn && !btn.disabled) btn.click();
        }
        if (e.key === ' ' && plyrInstance) {
            e.preventDefault();
            plyrInstance.togglePlay();
        }
    });

    // popstate (browser back/forward)
    window.addEventListener('popstate', (e) => {
        const lid = e.state?.lesson_id;
        if (lid && lid !== currentLessonId) loadLesson(lid, null, false);
    });
});

/* ===== Toggle sidebar ===== */
function toggleSidebar() {
    sidebarOpen = !sidebarOpen;
    document.getElementById('learnSidebar').classList.toggle('collapsed', !sidebarOpen);
    document.getElementById('sidebarToggleIcon').className = sidebarOpen
        ? 'bi bi-layout-sidebar-reverse'
        : 'bi bi-layout-sidebar';
}

/* ===== Toggle folder ===== */
function toggleFolder(btn) {
    const isOpen = btn.classList.contains('open');
    document.querySelectorAll('.folder-btn').forEach(b => {
        b.classList.remove('open');
        b.nextElementSibling.classList.remove('show');
    });
    if (!isOpen) {
        btn.classList.add('open');
        btn.nextElementSibling.classList.add('show');
    }
}

/* ===== Load lesson via AJAX ===== */
async function loadLesson(lessonId, clickedEl, pushState = true) {
    if (lessonId === currentLessonId) return;
    showLoading(true);
    scrollToTop();

    try {
        const res = await fetch(`/lesson/${lessonId}/data`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) throw new Error('failed');
        const data = await res.json();

        updateVideo(data.video_url);
        updateLessonInfo(data);
        updateNavBar(data);
        updateExercises(data.exercises);
        updateSidebarActive(lessonId);
        currentLessonId = lessonId;

        if (pushState) {
            history.pushState({ lesson_id: lessonId }, '', `${LEARN_URL}?lesson_id=${lessonId}`);
        }
    } catch(err) {
        console.error(err);
    } finally {
        showLoading(false);
    }
}

function showLoading(on) {
    document.getElementById('contentSkeleton').style.display = on ? 'block' : 'none';
    document.getElementById('lessonInfo').style.display = on ? 'none' : 'block';
    document.getElementById('videoSkeleton') && (document.getElementById('videoSkeleton').style.display = on ? 'flex' : 'none');
}

function scrollToTop() {
    document.getElementById('learnMain').scrollTo({ top: 0, behavior: 'smooth' });
}

/* ===== Update video ===== */
function updateVideo(url) {
    const wrap = document.getElementById('videoWrap');
    if (url) {
        wrap.innerHTML = `<video id="player" playsinline controls><source src="${url}" type="video/mp4"/></video>`;
        setTimeout(initPlyr, 100);
    } else {
        wrap.innerHTML = `<div class="video-skeleton"><i class="bi bi-camera-video-off" style="font-size:3rem;"></i><span style="color:#94a3b8">لا يوجد فيديو لهذا الدرس</span></div>`;
    }
}

/* ===== Update lesson info ===== */
function updateLessonInfo(data) {
    document.getElementById('lessonTitle').textContent = data.title;
    document.getElementById('lessonDescription').innerHTML = (data.description || 'لا يوجد وصف مضاف لهذا الدرس.').replace(/\n/g, '<br>');
    const mins = data.duration ? Math.floor(data.duration / 60) : 0;
    document.getElementById('durationPill').innerHTML = `<i class="bi bi-clock"></i> ${mins > 0 ? mins + ' دقيقة' : 'غير محدد'}`;
    document.getElementById('folderPillText').textContent = data.folder_title || 'مجلد الكورس';
    document.title = `${data.title} | ${document.title.split('|').pop().trim()}`;
}

/* ===== Update nav bar ===== */
function updateNavBar(data) {
    const prev = document.getElementById('btnPrev');
    const next = document.getElementById('btnNext');
    if (data.prev_lesson_id) {
        prev.disabled = false;
        prev.onclick = () => loadLesson(data.prev_lesson_id, null);
        prev.querySelector('span') && (prev.querySelector('span').textContent = (data.prev_lesson_title || 'السابق').substring(0,18));
    } else {
        prev.disabled = true;
    }
    if (data.next_lesson_id) {
        next.disabled = false;
        next.onclick = () => loadLesson(data.next_lesson_id, null);
        next.querySelector('span') && (next.querySelector('span').textContent = (data.next_lesson_title || 'التالي').substring(0,18));
    } else {
        next.disabled = true;
    }
}

/* ===== Update sidebar active lesson ===== */
function updateSidebarActive(lessonId) {
    document.querySelectorAll('.lesson-item').forEach(el => {
        const isThis = parseInt(el.dataset.lessonId) === lessonId;
        el.classList.toggle('active', isThis);
        if (isThis) {
            const icon = el.querySelector('.lesson-status-icon');
            if (icon && !icon.classList.contains('done')) {
                icon.className = 'lesson-status-icon current';
                icon.innerHTML = '<i class="bi bi-play-circle-fill"></i>';
            }
            // auto-open parent folder
            const folder = el.closest('.folder-item');
            if (folder) {
                const btn = folder.querySelector('.folder-btn');
                const lessons = folder.querySelector('.folder-lessons');
                document.querySelectorAll('.folder-btn').forEach(b => { b.classList.remove('open'); b.nextElementSibling.classList.remove('show'); });
                btn.classList.add('open');
                lessons.classList.add('show');
            }
        } else if (!el.classList.contains('completed')) {
            const icon = el.querySelector('.lesson-status-icon');
            if (icon && !icon.classList.contains('done')) {
                icon.className = 'lesson-status-icon pending';
                icon.innerHTML = '<i class="bi bi-circle"></i>';
            }
        }
    });
}

/* ===== Update exercises area ===== */
function updateExercises(exercises) {
    const section = document.getElementById('exercisesSection');
    if (!exercises || exercises.length === 0) {
        section.innerHTML = `<div class="text-center py-4 text-muted"><i class="bi bi-emoji-smile display-6 d-block mb-2"></i><small>لا توجد تمارين في هذا الدرس</small></div>`;
        return;
    }

    const solvedCount = exercises.filter(e => e.has_answered).length;
    let html = `
        <div class="ex-header">
            <div>
                <h5 class="mb-0 fw-bold" style="color:var(--accent);"><i class="bi bi-patch-question-fill me-2"></i>تمارين الدرس</h5>
                <small class="text-muted">${exercises.length} تمرين</small>
            </div>
            <span class="badge rounded-pill px-3 py-2 ${solvedCount === exercises.length ? 'bg-success' : 'bg-warning text-dark'}" id="exProgressBadge">
                ${solvedCount} / ${exercises.length}
            </span>
        </div>
        <div id="exercisesList">`;

    exercises.forEach((ex, idx) => {
        const hasAns = ex.has_answered;
        const ptsBadge = hasAns
            ? `<span class="badge ${ex.earned_points > 0 ? 'bg-success' : 'bg-danger'} px-3 rounded-pill">${ex.earned_points} / ${ex.points} نقطة</span>`
            : `<span class="badge bg-light text-dark border px-3 rounded-pill"><i class="bi bi-star-fill text-warning me-1"></i>${ex.points} نقطة</span>`;

        let optHtml = ex.options.map(opt => {
            const isChosen = hasAns && ex.selected_option_id === opt.id;
            const isCorrect = hasAns && opt.is_correct;
            const lblClass = hasAns ? (isCorrect ? 'correct' : (isChosen && !isCorrect ? 'incorrect' : '')) : '';
            const badge = (hasAns && isCorrect) ? '<span class="badge bg-success ms-auto">الصحيحة</span>' : '';
            return `<div>
                <input class="option-input" type="radio" name="option_id" id="opt_${opt.id}" value="${opt.id}" ${isChosen ? 'checked' : ''} ${hasAns ? 'disabled' : 'required'}>
                <label class="option-label ${lblClass}" for="opt_${opt.id}">
                    <span class="radio-dot"></span><span>${opt.option_text}</span>${badge}
                </label></div>`;
        }).join('');

        const feedbackClass = hasAns ? `alert ${ex.earned_points > 0 ? 'alert-success' : 'alert-danger'}` : 'd-none';
        const feedbackMsg = hasAns
            ? (ex.earned_points > 0 ? '<i class="bi bi-check-circle-fill me-2"></i>أحسنت! إجابة صحيحة ✅' : '<i class="bi bi-x-circle-fill me-2"></i>للأسف، الإجابة خاطئة ❌')
            : '';
        const actionBtn = hasAns
            ? `<button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-4 retry-btn" data-exercise-id="${ex.id}"><i class="bi bi-arrow-repeat me-1"></i>تدرب مرة أخرى</button>`
            : `<button type="submit" class="btn btn-sm rounded-pill fw-bold px-4 submit-btn" style="background:var(--accent);color:white;border:none;">تأكيد الإجابة</button>`;

        html += `<div class="exercise-card" id="ex-${ex.id}">
            <div class="ex-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted fw-semibold" style="font-size:0.82rem;">سؤال ${idx+1} / ${exercises.length}</span>
                    ${ptsBadge}
                </div>
                <h6 class="fw-bold text-dark mb-3" style="font-size:1rem;line-height:1.5;">${ex.question_text}</h6>
                <form class="exercise-form" data-exercise-id="${ex.id}">
                    <input type="hidden" name="_token" value="${CSRF}">
                    <div class="mb-3">${optHtml}</div>
                    <div class="feedback-area ${feedbackClass} rounded-3 mb-3 small fw-semibold">${feedbackMsg}</div>
                    <div class="d-flex gap-2">${actionBtn}</div>
                </form>
            </div></div>`;
    });
    html += '</div>';
    section.innerHTML = html;
    attachExerciseForms();
}

/* ===== Exercise form handler ===== */
function attachExerciseForms() {
    document.querySelectorAll('.exercise-form').forEach(form => {
        if (form._attached) return;
        form._attached = true;
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const submitBtn = this.querySelector('.submit-btn');
            const exId = this.dataset.exerciseId;
            const isTraining = this.hasAttribute('data-is-training');
            const fd = new FormData(this);
            if (isTraining) fd.append('is_training', '1');
            const selId = fd.get('option_id');
            if (!selId) return;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>جاري...';
            this.querySelectorAll('.option-input').forEach(i => i.disabled = true);

            try {
                const res = await fetch(`/exercise/${exId}/check`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: fd
                });
                const data = await res.json();
                applyExerciseFeedback(this, data, selId, isTraining, exId);
                if (!isTraining && data.is_saved) updateSidebarExIcon(currentLessonId);
            } catch(err) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'تأكيد الإجابة';
                this.querySelectorAll('.option-input').forEach(i => i.disabled = false);
            }
        });
    });

    document.querySelectorAll('.retry-btn').forEach(btn => {
        if (btn._attached) return;
        btn._attached = true;
        attachRetry(btn);
    });
}

function applyExerciseFeedback(form, data, selId, isTraining, exId) {
    const fb = form.querySelector('.feedback-area');
    form.querySelectorAll('.option-label').forEach(l => l.classList.remove('correct','incorrect'));
    const selLabel = form.querySelector(`label[for="opt_${selId}"]`);
    if (data.correct) {
        selLabel?.classList.add('correct');
        fb.className = 'feedback-area alert alert-success rounded-3 mb-3 small fw-semibold';
        fb.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i>${data.explanation} (كسبت ${data.points} نقطة)`;
    } else {
        selLabel?.classList.add('incorrect');
        const corrLabel = form.querySelector(`label[for="opt_${data.correct_option}"]`);
        corrLabel?.classList.add('correct');
        if (corrLabel) corrLabel.innerHTML += '<span class="badge bg-success ms-auto">الصحيحة</span>';
        fb.className = 'feedback-area alert alert-danger rounded-3 mb-3 small fw-semibold';
        fb.innerHTML = `<i class="bi bi-x-circle-fill me-2"></i>${data.explanation}`;
    }
    fb.classList.remove('d-none');
    const actDiv = form.querySelector('.d-flex.gap-2');
    if (isTraining) {
        const retryBtn = document.createElement('button');
        retryBtn.type = 'button';
        retryBtn.className = 'btn btn-outline-secondary btn-sm rounded-pill px-4 retry-btn';
        retryBtn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i>تدرب مرة أخرى';
        retryBtn.dataset.exerciseId = exId;
        actDiv.innerHTML = '';
        actDiv.appendChild(retryBtn);
        attachRetry(retryBtn);
    } else {
        actDiv.innerHTML = '<span class="text-success fw-semibold small"><i class="bi bi-check-all me-1"></i>تم حفظ إجابتك</span>';
        updateExerciseBadge();
    }
}

function updateExerciseBadge() {
    const badge = document.getElementById('exProgressBadge');
    if (!badge) return;
    const parts = badge.textContent.trim().split('/');
    const solved = parseInt(parts[0]) + 1;
    const total = parseInt(parts[1]);
    badge.textContent = `${solved} / ${total}`;
    if (solved >= total) badge.className = 'badge rounded-pill px-3 py-2 bg-success';
}

function attachRetry(btn) {
    btn.addEventListener('click', function() {
        const form = this.closest('form');
        form.setAttribute('data-is-training', '1');
        form.querySelectorAll('.option-input').forEach(i => { i.disabled = false; i.checked = false; });
        form.querySelectorAll('.option-label').forEach(l => { l.classList.remove('correct','incorrect'); const b = l.querySelector('.badge'); if(b) b.remove(); });
        const fb = form.querySelector('.feedback-area');
        fb.className = 'feedback-area alert alert-info rounded-3 mb-3 small fw-semibold';
        fb.innerHTML = '<i class="bi bi-info-circle-fill me-2"></i>هذه محاولة تدريبية ولن يُحتسب تقييمك.';
        const actDiv = form.querySelector('.d-flex.gap-2');
        actDiv.innerHTML = `<button type="submit" class="btn btn-sm rounded-pill fw-bold px-4 submit-btn" style="background:var(--accent);color:white;border:none;">تحقق من الإجابة</button>`;
        attachExerciseForms();
    });
}

function updateSidebarExIcon(lessonId) {
    // If we wanted to mark a lesson as completed visually we could do it here
}
</script>
@endpush
