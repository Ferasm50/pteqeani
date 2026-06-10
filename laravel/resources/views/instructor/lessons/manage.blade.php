@extends('instructor.layouts.dashboard')

@section('title', 'إدارة محتوى الكورس')
@section('page-title', 'إدارة محتوى الكورس')

@section('content')

{{-- ================= Header ================= --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1">إدارة محتوى الكورس</h4>
    <p class="text-muted mb-0">
        اختر الكورس، أنشئ المجلدات، ثم أضف الدروس بدون إعادة تحميل الصفحة
    </p>
</div>

<div class="container-fluid">

    {{-- ================= Select Course ================= --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <label class="form-label fw-bold mb-2">اختر الكورس</label>
            <select id="courseSelect" class="form-select form-select-lg">
                <option value="">-- اختر كورس --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- ================= Dynamic Content ================= --}}
    <div id="courseContent">
        <div class="text-center text-muted mt-5">
            <i class="fas fa-layer-group fa-2x mb-3"></i>
            <p>اختر كورس لعرض محتواه</p>
        </div>
    </div>

</div>

{{-- ================= Add Folder Modal ================= --}}
<div class="modal fade" id="addFolderModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="addFolderForm" class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">إضافة مجلد جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="course_id" id="folder_course_id">

                <div class="mb-3">
                    <label class="form-label">اسم المجلد</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف المجلد</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">ترتيب المجلد</label>
                    <input type="number" name="folder_order" class="form-control" min="1" required>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-light" data-bs-dismiss="modal">إلغاء</button>
                <button class="btn btn-primary" type="submit">حفظ المجلد</button>
            </div>
        </form>
    </div>
</div>

{{-- ================= Add Lesson Modal ================= --}}
<div class="modal fade" id="addLessonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="addLessonForm" class="modal-content" enctype="multipart/form-data">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">إضافة درس جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="folder_id" id="lesson_folder_id">

                <div class="mb-3">
                    <label class="form-label">عنوان الدرس</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">وصف الدرس</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                {{-- محتوى نصي (اختياري) --}}
                <div class="mb-3">
                    <label class="form-label">محتوى الدرس (اختياري)</label>
                    <textarea name="content" class="form-control" rows="3"
                              placeholder="شرح مختصر أو ملاحظات"></textarea>
                </div>

                {{-- فيديو --}}
                <div class="mb-3">
                    <label class="form-label">فيديو الدرس</label>
                    <input type="file" name="video" class="form-control" accept="video/*" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">المدة (بالدقائق)</label>
                        <input type="number" name="duration" class="form-control" min="1" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ترتيب الدرس</label>
                        <input type="number" name="lesson_order" class="form-control" min="1" required>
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

const courseSelect  = document.getElementById('courseSelect');
const courseContent = document.getElementById('courseContent');

/* ===== Load Course ===== */
courseSelect.addEventListener('change', () => {
    selectedCourseId = courseSelect.value;
    if (!selectedCourseId) return;
    loadCourse(selectedCourseId);
});

function loadCourse(courseId) {
    fetch(`/instructor/lessons/by-course/${courseId}`)
        .then(res => res.json())
        .then(course => renderCourse(course));
}

/* ===== Render ===== */
function renderCourse(course) {

    let html = `
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-outline-primary"
                onclick="openAddFolder(${course.id})">
            <i class="fas fa-folder-plus ms-1"></i> إضافة مجلد
        </button>
    </div>

    <div class="accordion">
    `;

    if (course.folders.length === 0) {
        html += `<p class="text-muted text-center">لا توجد مجلدات بعد</p>`;
    }

    course.folders.forEach(folder => {

        html += `
        <div class="accordion-item mb-3 border-0 shadow-sm">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed fw-bold"
                        data-bs-toggle="collapse"
                        data-bs-target="#folder${folder.id}">
                    📁 ${folder.title}
                </button>
            </h2>

            <div id="folder${folder.id}" class="accordion-collapse collapse">
                <div class="accordion-body">

                    <div class="row g-3">
        `;

        if (folder.lessons.length === 0) {
            html += `<p class="text-muted text-center">لا توجد دروس بعد</p>`;
        }

        folder.lessons.forEach(lesson => {
            html += `
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="fw-bold mb-1">${lesson.title}</h6>
                        <p class="small text-muted mb-2">
                            ${lesson.description ?? 'لا يوجد وصف'}
                        </p>

                        <div class="d-flex justify-content-between small text-muted">
                            <span>⏱ ${lesson.duration} دقيقة</span>
                            <span class="badge bg-secondary">${lesson.status}</span>
                        </div>
                    </div>
                </div>
            </div>
            `;
        });

        html += `
                    </div>

                    <div class="text-end mt-3">
                        <button class="btn btn-sm btn-outline-success"
                                onclick="openAddLesson(${folder.id})">
                            <i class="fas fa-plus ms-1"></i> إضافة درس
                        </button>
                    </div>

                </div>
            </div>
        </div>
        `;
    });

    html += `</div>`;
    courseContent.innerHTML = html;
}

/* ===== Folder AJAX ===== */
document.getElementById('addFolderForm').addEventListener('submit', function(e) {
    e.preventDefault();

    fetch("{{ route('instructor.folders.store') }}", {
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

        bootstrap.Modal.getInstance(addFolderModal).hide();
        loadCourse(selectedCourseId);
        this.reset();
    })
    .catch(() => alert('فشل الاتصال بالسيرفر'));
});

/* ===== Lesson AJAX ===== */
document.getElementById('addLessonForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerText = 'جاري الحفظ...';

    fetch("{{ route('instructor.lessons.store') }}", {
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
        bootstrap.Modal.getInstance(addLessonModal).hide();
        loadCourse(selectedCourseId);
        this.reset();
        alert(data.message || 'تم حفظ الدرس بنجاح');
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

/* ===== Modals ===== */
function openAddFolder(courseId) {
    document.getElementById('folder_course_id').value = courseId;
    new bootstrap.Modal(addFolderModal).show();
}

function openAddLesson(folderId) {
    document.getElementById('lesson_folder_id').value = folderId;
    new bootstrap.Modal(addLessonModal).show();
}

/* ===== Auto-load first course ===== */
if (courseSelect.options.length > 1) {
    courseSelect.selectedIndex = 1;
    courseSelect.dispatchEvent(new Event('change'));
}
</script>
@endpush
