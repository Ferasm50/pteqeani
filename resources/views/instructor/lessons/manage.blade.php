@extends('instructor.layouts.dashboard')

@section('title', 'إدارة محتوى الكورس')
@section('page-title', 'إدارة محتوى الكورس')

@section('content')

{{-- ================= Session Alerts ================= --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-times-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ================= Header ================= --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1">إدارة محتوى الكورس</h4>
    <p class="text-muted mb-0">
        اختر الكورس، أنشئ المجلدات، ثم أضف الدروس. يمكنك التعديل والحذف مباشرة.
    </p>
</div>

<div class="container-fluid">

    {{-- ================= Rich Course Selector ================= --}}
    <div class="row justify-content-center mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-2">
                    <div class="dropdown">
                        <button class="btn btn-light w-100 text-start d-flex align-items-center justify-content-between p-3 border-0 bg-white" 
                                type="button" 
                                id="courseSelectorBtn"
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                            <span id="selectedCourseLabel" class="fw-bold text-muted">
                                <i class="fas fa-book-open me-2"></i> اختر الكورس للبدء...
                            </span>
                            <i class="fas fa-chevron-down text-muted"></i>
                        </button>
                        
                        <ul class="dropdown-menu w-100 p-2 shadow-lg border-0" aria-labelledby="courseSelectorBtn" style="max-height: 400px; overflow-y: auto;">
                            @foreach($courses as $course)
                                @php $cv = $course->currentVersion; @endphp
                                @if($cv)
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-3 p-2 rounded mb-1 border-bottom" 
                                       href="#" 
                                       onclick="event.preventDefault(); selectCourse({{ $course->id }}, '{{ addslashes($cv->title) }}', '{{ $cv->thumbnail ? asset('storage/' . $cv->thumbnail) : '' }}')">
                                        
                                        <div class="flex-shrink-0">
                                            @if($cv->thumbnail)
                                                <img src="{{ asset('storage/' . $cv->thumbnail) }}" 
                                                     class="rounded object-fit-cover" 
                                                     style="width: 50px; height: 50px;"
                                                     onerror="this.src='https://via.placeholder.com/50?text=Course'">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fw-bold text-dark">{{ $cv->title }}</h6>
                                            <small class="text-muted d-block text-truncate" style="max-width: 300px;">
                                                {{ Str::limit($cv->description, 60) }}
                                            </small>
                                        </div>
                                        
                                        <div class="text-end">
                                            <i class="fas fa-chevron-left text-light"></i>
                                        </div>
                                    </a>
                                </li>
                                @endif
                            @endforeach
                            @if($courses->isEmpty())
                                <li class="p-3 text-center text-muted">لا توجد كورسات متاحة.</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= Statistics Section (Dynamic) ================= --}}
    <div id="courseStats" class="row g-3 mb-4 d-none">
        <!-- Stats will be injected via JS -->
    </div>

    {{-- ================= Publish Button Area (Dynamic) ================= --}}
    <div id="publishArea" class="mb-3 d-none"></div>

    {{-- ================= Dynamic Content ================= --}}
    <div id="courseContent">
        <div class="text-center text-muted mt-5">
            <i class="fas fa-layer-group fa-4x mb-3 text-light"></i>
            <p class="lead">اختر كورس من القائمة أعلاه لعرض المحتوى</p>
        </div>
    </div>

</div>

{{-- ================= Add/Edit Folder Modal ================= --}}
<div class="modal fade" id="folderModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="folderForm" class="modal-content">
            @csrf
            <input type="hidden" name="_method" id="folder_method" value="POST">
            <input type="hidden" name="course_version_id" id="folder_course_version_id">
            <input type="hidden" id="folder_id"> {{-- For Edit URL --}}

            <div class="modal-header">
                <h5 class="modal-title" id="folderModalTitle">إضافة مجلد جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">اسم المجلد</label>
                    <input type="text" name="title" id="folder_title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف المجلد</label>
                    <textarea name="description" id="folder_description" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">ترتيب المجلد</label>
                    <input type="number" name="folder_order" id="folder_order" class="form-control" min="1" required>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                <button class="btn btn-primary" type="submit">حفظ</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= Add/Edit Lesson Modal ================= --}}
<div class="modal fade" id="lessonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="lessonForm" class="modal-content" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="lesson_method" value="POST">
            <input type="hidden" name="folder_id" id="lesson_folder_id">
            <input type="hidden" id="lesson_id"> {{-- For Edit URL --}}

            <div class="modal-header">
                <h5 class="modal-title" id="lessonModalTitle">إضافة درس جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">عنوان الدرس</label>
                    <input type="text" name="title" id="lesson_title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">نوع الدرس</label>
                    <select name="is_free" id="lesson_is_free" class="form-select">
                        <option value="0">🔒 مدفوع (يتطلب اشتراك)</option>
                        <option value="1">👁️ مجاني للمعاينة (Preview)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف الدرس</label>
                    <textarea name="description" id="lesson_description" class="form-control" rows="3"></textarea>
                </div>

                {{-- محتوى نصي (اختياري) --}}
                <div class="mb-3">
                    <label class="form-label">محتوى الدرس (اختياري)</label>
                    <textarea name="content" id="lesson_content" class="form-control" rows="3"
                              placeholder="شرح مختصر أو ملاحظات"></textarea>
                </div>

                {{-- فيديو --}}
                <div class="mb-3">
                    <label class="form-label">فيديو الدرس</label>
                    <input type="file" name="video" id="lesson_video" class="form-control" accept="video/*">
                    <div id="current_video_hint" class="form-text text-success d-none">
                        <i class="fas fa-check-circle"></i> يوجد فيديو حالياً. ارفع ملف جديد فقط إذا أردت استبداله.
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">المدة (بالدقائق)</label>
                        <input type="number" name="duration" id="lesson_duration" class="form-control" min="1" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ترتيب الدرس</label>
                        <input type="number" name="lesson_order" id="lesson_order" class="form-control" min="1" required>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                <button class="btn btn-success" type="submit">حفظ الدرس</button>
            </div>
        </form>
    </div>
</div>

@endsection

{{-- ================= Scripts ================= --}}
@push('scripts')
<script>
let selectedCourseId = null;
let currentCourseData = null; // Store course data globally
const courseContent = document.getElementById('courseContent');
const courseStats = document.getElementById('courseStats');

// Modals
const folderModal = new bootstrap.Modal(document.getElementById('folderModal'));
const lessonModal = new bootstrap.Modal(document.getElementById('lessonModal'));

/* ===== Select Course (Rich Dropdown) ===== */
function selectCourse(id, title, thumbnail) {
    selectedCourseId = id;
    const label = document.getElementById('selectedCourseLabel');
    // Update Button UI
    if (thumbnail) {
        label.innerHTML = `
            <div class="d-flex align-items-center text-dark">
                <img src="${thumbnail}" class="rounded me-2 border" style="width: 30px; height: 30px; object-fit: cover;">
                <span class="fw-bold">${title}</span>
            </div>
        `;
    } else {
        label.innerHTML = `
            <div class="d-flex align-items-center text-dark">
                <span class="fw-bold">${title}</span>
            </div>
        `;
    }
    loadCourse(id);
}

/* ===== Load Course Data ===== */
function loadCourse(courseId) {
    // Show loading state
    courseContent.innerHTML = `
        <div class="text-center mt-5 py-5">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <p class="text-muted">جاري تحميل المحتوى...</p>
        </div>
    `;
    courseStats.classList.add('d-none');

    fetch(`/instructor/lessons/by-course/${courseId}`)
        .then(res => res.json())
        .then(course => {
            currentCourseData = course; // Store data
            renderCourse(course);
        })
        .catch(err => {
            console.error(err);
            courseContent.innerHTML = `
                <div class="text-center text-danger mt-5">
                    <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                    <p>حدث خطأ في تحميل المحتوى. يرجى المحاولة مرة أخرى.</p>
                </div>
            `;
        });
}

/* ===== Render Course Content (The Core Logic) ===== */
function renderCourse(course) {
    
    // الوصول إلى النسخة النشطة (المسودة إن وجدت، وإلا المعتمدة)
    const version = course.active_version || course.current_version;
    if (!version) {
        courseContent.innerHTML = `
            <div class="text-center text-muted mt-5">
                <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                <p>لا توجد نسخة حالية لهذا الكورس.</p>
            </div>
        `;
        return;
    }

    // المجلدات من النسخة
    const folders = version.sections || [];

    // 1. Sort Data (Frontend Ordering)
    folders.sort((a, b) => a.folder_order - b.folder_order);
    folders.forEach(f => {
        f.lessons.sort((a, b) => a.lesson_order - b.lesson_order);
    });

    // القفل فقط أثناء المراجعة — approved يسمح بالتعديل (إنشاء نسخة جديدة تلقائياً)
    const isLocked = (version.status === 'pending_review');

    // 2. Calculate Stats
    const totalFolders = folders.length;
    let totalLessons = 0;
    folders.forEach(f => totalLessons += f.lessons.length);

    // 3. Render Stats Bar
    courseStats.classList.remove('d-none');
    courseStats.innerHTML = `
        <div class="col-md-6">
            <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-primary">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">المجلدات</h6>
                        <h3 class="fw-bold mb-0 text-primary">${totalFolders}</h3>
                    </div>
                    <i class="fas fa-folder fa-2x text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-success">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">الدروس</h6>
                        <h3 class="fw-bold mb-0 text-success">${totalLessons}</h3>
                    </div>
                    <i class="fas fa-play-circle fa-2x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    `;

    // 4. Build Content HTML
    let html = `
    <div class="d-flex justify-content-end mb-3">
        ${isLocked
            ? `<span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="fas fa-lock me-2"></i>الكورس مقفل - لا يمكن تعديل المحتوى</span>`
            : `<button class="btn btn-primary shadow-sm" onclick="openAddFolder(${version.id})">
                    <i class="fas fa-folder-plus me-1"></i> إنشاء مجلد جديد
               </button>`
        }
    </div>

    <div class="accordion" id="courseAccordion">
    `;

    // 5. Render Publish Button Area
    const publishArea = document.getElementById('publishArea');
    publishArea.classList.remove('d-none');

    if (version.status === 'draft') {
        publishArea.innerHTML = `
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm border border-warning border-opacity-50">
                <div class="flex-grow-1">
                    <span class="badge bg-secondary me-2">مسودة</span>
                    <span class="text-muted small">الكورس جاهز للإرسال للمراجعة.</span>
                </div>
                <a href="/instructor/courses/${course.id}/publish-review"
                   class="btn btn-warning fw-bold px-4 shadow-sm">
                    <i class="fas fa-paper-plane me-2"></i>طلب نشر الكورس
                </a>
            </div>
        `;
    } else if (version.status === 'pending_review') {
        publishArea.innerHTML = `
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm border border-info border-opacity-50">
                <span class="badge bg-info fs-6 px-3 py-2">
                    <i class="fas fa-clock me-2"></i>قيد المراجعة
                </span>
                <span class="text-muted small">تم إرسال الكورس للمراجعة. سيتم إخطارك عند اتخاذ القرار.</span>
            </div>
        `;
    } else if (version.status === 'approved') {
        publishArea.innerHTML = `
            <div class="d-flex align-items-center gap-3 p-3 bg-white rounded shadow-sm border border-success border-opacity-50">
                <span class="badge bg-success fs-6 px-3 py-2">
                    <i class="fas fa-check-circle me-2"></i>منشور
                </span>
                <span class="text-muted small">هذا الكورس منشور. أي تعديل على المحتوى سيُنشئ نسخة جديدة تلقائياً.</span>
            </div>
        `;
    } else if (version.status === 'rejected') {
        publishArea.innerHTML = `
            <div class="p-3 bg-white rounded shadow-sm border border-danger border-opacity-50">
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-danger fs-6 px-3 py-2">
                        <i class="fas fa-times-circle me-2"></i>مرفوض
                    </span>
                    <span class="text-muted small">تم رفض الكورس. عدّل المحتوى وأعد الإرسال.</span>
                    <a href="/instructor/courses/${course.id}/publish-review"
                       class="btn btn-outline-danger btn-sm ms-auto">
                        <i class="fas fa-redo me-1"></i>إعادة الإرسال
                    </a>
                </div>
                ${version.rejection_reason ? `
                <div class="mt-2 p-2 bg-danger bg-opacity-10 rounded small text-danger">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    <strong>سبب الرفض:</strong> ${version.rejection_reason}
                </div>` : ''}
            </div>
        `;
    } else {
        publishArea.innerHTML = '';
    }

    if (folders.length === 0) {
        html += `
            <div class="text-center p-5 bg-white rounded shadow-sm border">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/folder-is-empty-4064360-3363921.png" style="width: 150px; opacity: 0.7;">
                <p class="text-muted mt-3">الكورس فارغ! ابدأ بإنشاء أول مجلد.</p>
                <button class="btn btn-outline-primary btn-sm mt-2" onclick="openAddFolder(${version.id})">إنشاء مجلد</button>
            </div>
        `;
    }

    folders.forEach((folder, folderIndex) => {
        const folderNumber = folderIndex + 1;
        
        html += `
        <div class="accordion-item mb-3 border bg-white shadow-sm rounded overflow-hidden">
            <h2 class="accordion-header position-relative" id="heading${folder.id}">
                <button class="accordion-button collapsed fw-bold py-3"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse${folder.id}">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-circle p-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">${folderNumber}</span>
                        <i class="fas fa-folder text-warning fa-lg"></i>
                        <span class="text-muted small">مجلد:</span>
                        <span class="fs-5 text-dark">${folder.title}</span>
                    </div>
                </button>
                
                <!-- Folder Actions -->
                <div class="position-absolute top-50 end-0 translate-middle-y me-5 d-flex gap-2" style="z-index: 5;">
                    ${isLocked ? `
                        <span class="text-warning" title="الكورس مقفل">
                            <i class="fas fa-lock"></i>
                        </span>
                    ` : `
                        <button class="btn btn-sm btn-outline-secondary border-0" 
                                title="تعديل المجلد"
                                onclick="editFolder(${folder.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger border-0" 
                                title="حذف المجلد"
                                onclick="deleteFolder(${folder.id})">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    `}
                </div>
            </h2>

            <!-- NOTE: Removed 'show' class logic to keep all closed by default -->
            <div id="collapse${folder.id}" 
                 class="accordion-collapse collapse" 
                 data-bs-parent="#courseAccordion">
                <div class="accordion-body bg-light p-3">
                    
                    <!-- Lessons Grid -->
                    <div class="row g-3">
        `;

        if (folder.lessons.length === 0) {
            html += `
                <div class="col-12 text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-2x mb-2 text-secondary opacity-50"></i>
                    <p class="mb-0 small">المجلد فارغ. أضف دروساً.</p>
                </div>
            `;
        }

        folder.lessons.forEach((lesson, lessonIndex) => {
            const lessonNumber = lessonIndex + 1; // Simple Numbering (1, 2, 3...)
            const isFreeBadge = lesson.is_free 
                ? '<span class="badge bg-success bg-opacity-10 text-success border border-success"><i class="fas fa-eye me-1"></i> معاينة</span>' 
                : '<span class="badge bg-secondary bg-opacity-10 text-secondary border"><i class="fas fa-lock me-1"></i> مدفوع</span>';
            
            html += `
            <div class="col-md-6 col-lg-6">
                <div class="card h-100 ${lesson.exercises_count > 0 ? 'border-primary shadow-sm' : 'border'} hover-shadow transition bg-white position-relative lesson-card">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-dark rounded-circle" style="width: 25px; height: 25px; display: flex; align-items: center; justify-content: center;">${lessonNumber}</span>
                                <span class="badge bg-light text-dark border">درس</span>
                            </div>
                            
                            ${isLocked
                                ? `<span class="text-warning" title="الكورس مقفل"><i class="fas fa-lock"></i></span>`
                                : `<div class="dropdown">
                                    <button class="btn btn-sm btn-light btn-sm px-2 text-muted" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li><h6 class="dropdown-header">إجراءات الدرس</h6></li>
                                        <li><a href="/instructor/lessons/${lesson.lesson_uuid}/exercises" class="dropdown-item small border-bottom pb-2 mb-2"><i class="fas fa-tasks text-info me-2"></i> تمارين الدرس</a></li>
                                        <li><button class="dropdown-item small" onclick="editLesson(${lesson.id}, ${folder.id})"><i class="fas fa-pen text-primary me-2"></i> تعديل</button></li>
                                        <li><button class="dropdown-item small text-danger" onclick="deleteLesson(${lesson.id})"><i class="fas fa-trash me-2"></i> حذف</button></li>
                                    </ul>
                                </div>`
                            }
                        </div>

                        <h6 class="fw-bold text-dark text-truncate mb-1" title="${lesson.title}">
                           <i class="far fa-play-circle text-primary me-1"></i> ${lesson.title}
                        </h6>
                        
                        <p class="small text-muted mb-2 text-truncate">
                            ${lesson.description || 'لا يوجد وصف'}
                        </p>

                        <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top">
                            <div class="d-flex gap-2 align-items-center">
                                ${isFreeBadge}
                                ${lesson.exercises_count > 0 ? `<span class="badge bg-primary bg-opacity-10 text-primary border border-primary" title="يحتوي على تمارين"><i class="fas fa-tasks me-1"></i> ${lesson.exercises_count}</span>` : ''}
                            </div>
                            <small class="text-muted fw-bold"><i class="far fa-clock me-1"></i> ${lesson.duration} د</small>
                        </div>
                    </div>
                </div>
            </div>
            `;
        });

        html += `
                    </div> <!-- End Row -->

                    ${isLocked ? '' : `
                    <div class="d-flex justify-content-end mt-3 pt-3">
                        <button class="btn btn-sm btn-outline-success border-2 fw-bold" onclick="openAddLesson(${folder.id})">
                            <i class="fas fa-plus me-1"></i> إضافة درس
                        </button>
                    </div>
                    `}

                </div>
            </div>
        </div>
        `;
    });

    html += `</div>`; // End Accordion
    courseContent.innerHTML = html;
}

/* ===== Folder CRUD ===== */
function openAddFolder(versionId) {
    document.getElementById('folderForm').reset();
    document.getElementById('folderModalTitle').innerText = 'إضافة مجلد جديد';
    document.getElementById('folder_course_version_id').value = versionId;
    document.getElementById('folder_method').value = 'POST';
    document.getElementById('folder_id').value = '';
    document.getElementById('folder_order').value = 1; // Default
    folderModal.show();
}

function editFolder(folderId) {
    event.stopPropagation();
    
    // Find folder data from global object (active_version = working version)
    const version = currentCourseData.active_version || currentCourseData.current_version;
    const folders = version ? (version.sections || []) : [];
    const folder = folders.find(f => f.id === folderId);
    if (!folder) return;

    document.getElementById('folderModalTitle').innerText = 'تعديل المجلد';
    document.getElementById('folder_id').value = folder.id;
    document.getElementById('folder_title').value = folder.title;
    document.getElementById('folder_description').value = folder.description || '';
    document.getElementById('folder_order').value = folder.folder_order;
    document.getElementById('folder_method').value = 'PUT';
    
    folderModal.show();
}

document.getElementById('folderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const method = document.getElementById('folder_method').value;
    const id = document.getElementById('folder_id').value;
    const url = method === 'POST' ? "{{ route('instructor.folders.store') }}" : `/instructor/folders/${id}`;

    fetch(url, {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || 'حدث خطأ');
            return;
        }
        folderModal.hide();
        loadCourse(selectedCourseId); // Refresh content
    })
    .catch(() => alert('فشل الاتصال بالسيرفر'));
});

function deleteFolder(id) {
    event.stopPropagation();
    if(!confirm('هل أنت متأكد من حذف هذا المجلد؟ سيتم حذف جميع الدروس بداخله!')) return;

    fetch(`/instructor/folders/${id}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ _method: 'DELETE' })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            loadCourse(selectedCourseId); // Refresh
        } else {
            alert(data.message);
        }
    });
}

/* ===== Lesson CRUD ===== */
function openAddLesson(folderId) {
    document.getElementById('lessonForm').reset();
    document.getElementById('lessonModalTitle').innerText = 'إضافة درس جديد';
    document.getElementById('lesson_folder_id').value = folderId;
    document.getElementById('lesson_method').value = 'POST';
    document.getElementById('lesson_id').value = '';
    document.getElementById('current_video_hint').classList.add('d-none');
    document.getElementById('lesson_video').required = true;
    lessonModal.show();
}

function editLesson(lessonId, folderId) {
    // Find lesson in global object (active_version = working version)
    const version = currentCourseData.active_version || currentCourseData.current_version;
    const folders = version ? (version.sections || []) : [];
    let lesson = null;
    const folder = folders.find(f => f.id === folderId);
    if (folder) {
        lesson = folder.lessons.find(l => l.id === lessonId);
    }
    if (!lesson) return;

    document.getElementById('lessonModalTitle').innerText = 'تعديل الدرس';
    document.getElementById('lesson_id').value = lesson.id;
    document.getElementById('lesson_folder_id').value = folderId;
    document.getElementById('lesson_title').value = lesson.title;
    document.getElementById('lesson_description').value = lesson.description || '';
    document.getElementById('lesson_content').value = lesson.content || '';
    document.getElementById('lesson_duration').value = lesson.duration;
    document.getElementById('lesson_order').value = lesson.lesson_order;
    document.getElementById('lesson_is_free').value = lesson.is_free ? 1 : 0;
    
    document.getElementById('lesson_method').value = 'PUT';
    document.getElementById('current_video_hint').classList.remove('d-none');
    document.getElementById('lesson_video').required = false;
    lessonModal.show();
}

document.getElementById('lessonForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerText = 'جاري الحفظ...';

    const method = document.getElementById('lesson_method').value;
    const id = document.getElementById('lesson_id').value;
    const url = method === 'POST' ? "{{ route('instructor.lessons.store') }}" : `/instructor/lessons/${id}`;

    fetch(url, {
        method: 'POST',
        body: new FormData(this),
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(async res => {
        const data = await res.json();
        if (!res.ok) throw data;
        return data;
    })
    .then(data => {
        lessonModal.hide();
        loadCourse(selectedCourseId); // Refresh
    })
    .catch(err => {
        if (err.errors) {
            alert(Object.values(err.errors).join('\n'));
        } else {
            alert(err.message || 'حدث خطأ غير متوقع');
        }
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerText = 'حفظ الدرس';
    });
});

function deleteLesson(id) {
    if(!confirm('هل أنت متأكد من حذف هذا الدرس؟')) return;

    fetch(`/instructor/lessons/${id}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ _method: 'DELETE' })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            loadCourse(selectedCourseId); // Refresh
        } else {
            alert(data.message);
        }
    });
}

/* ===== Auto-load first course ===== */
document.addEventListener('DOMContentLoaded', () => {
   // Select first item if exists
   const firstCourseLink = document.querySelector('.dropdown-item');
   if(firstCourseLink) {
       firstCourseLink.click(); 
   }
});
</script>
@endpush
