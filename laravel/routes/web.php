<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;

/*
|--------------------------------------------------------------------------
| Instructor Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Instructor\InstructorHomeController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\LessonController;

/*
|--------------------------------------------------------------------------
| Home (ذكي حسب الدور)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {

    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin'      => redirect()->route('admin.home'),
            'instructor' => redirect()->route('instructor.home'),
            default      => view('platform.home'), // طالب
        };
    }

    return view('platform.home');

})->name('home');

/*
|--------------------------------------------------------------------------
| Dashboard الافتراضي (لا تحذفه)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| صفحات عامة
|--------------------------------------------------------------------------
*/
Route::get('/courses', fn () => 'صفحة الكورسات')->name('courses.index');
Route::get('/instructors', fn () => 'صفحة المدربين')->name('platform.instructors');

/*
|--------------------------------------------------------------------------
| Profile (مشترك)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Instructor - استكمال البيانات
|--------------------------------------------------------------------------
*/
Route::middleware('auth')
    ->prefix('instructor')
    ->name('instructor.')
    ->group(function () {

        Route::get('/complete-profile', function () {

            if (
                auth()->user()->role === 'instructor' &&
                auth()->user()->instructor?->is_completed
            ) {
                return redirect()->route('instructor.home');
            }

            return view('instructor.complete-profile');

        })->name('complete-profile');

        Route::post('/complete-profile', function (Request $request) {

            $request->validate([
                'bio'          => ['required', 'string'],
                'cv'           => ['required', 'file', 'mimes:pdf,jpg,jpeg,png'],
                'certificates' => ['nullable', 'string', 'max:255'],
            ]);

            $instructor = auth()->user()->instructor;

            $cvPath = $request->file('cv')->store('instructors/cv', 'public');

            $instructor->update([
                'bio'          => $request->bio,
                'cv'           => $cvPath,
                'certificates' => $request->certificates,
                'is_completed' => true,
            ]);

            return redirect()->route('instructor.home');

        })->name('complete-profile.store');
    });

/*
|--------------------------------------------------------------------------
| Instructor Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'instructor.completed'])
    ->prefix('instructor')
    ->name('instructor.')
    ->group(function () {

        /*
        |-------------------------
        | الرئيسية
        |-------------------------
        */
        Route::get('/home', [InstructorHomeController::class, 'index'])
            ->name('home');

        /*
        |-------------------------
        | الكورسات
        |-------------------------
        */
        Route::resource('courses', CourseController::class);

        /*
        |-------------------------
        | إدارة محتوى الكورسات
        | (Folders + Lessons)
        |-------------------------
        */

        // صفحة الإدارة الرئيسية
        Route::get('/lessons/manage', [LessonController::class, 'manage'])
            ->name('lessons.manage');

        // AJAX: جلب محتوى كورس (مجلدات + دروس)
        Route::get('/lessons/by-course/{course}', [LessonController::class, 'byCourse'])
            ->name('lessons.byCourse');

        // الدروس
        Route::post('/lessons', [LessonController::class, 'store'])
            ->name('lessons.store');

        Route::put('/lessons/{lesson}', [LessonController::class, 'update'])
            ->name('lessons.update');

        Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])
            ->name('lessons.destroy');

        // المجلدات
        Route::post('/folders', [LessonController::class, 'storeFolder'])
            ->name('folders.store');

        Route::put('/folders/{folder}', [LessonController::class, 'updateFolder'])
            ->name('folders.update');

        Route::delete('/folders/{folder}', [LessonController::class, 'destroyFolder'])
            ->name('folders.destroy');

        /*
        |-------------------------
        | المعاملات المالية
        |-------------------------
        */
        Route::get('/transactions', fn () => 'المعاملات المالية')
            ->name('transactions.index');
    });

/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/home', [AdminHomeController::class, 'index'])
            ->name('home');

        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        Route::resource('categories', CategoryController::class)->except(['show']);

        Route::get('/courses', fn () => 'صفحة الكورسات')->name('courses.index');
        Route::get('/instructors', fn () => 'صفحة المدربين')->name('instructors.index');
        Route::get('/transactions', fn () => 'صفحة المعاملات المالية')->name('transactions.index');
        Route::get('/reports', fn () => 'صفحة التقارير')->name('reports.index');
    });

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
