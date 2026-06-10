<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\PlatformController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\AiAssistantController;
use App\Http\Controllers\Student\StudentTransactionController;
use App\Http\Controllers\Student\ReviewController;
use App\Http\Controllers\Student\StudentCoursesController;
use App\Http\Controllers\Student\StudentLearningController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminTransactionController;
use App\Http\Controllers\Admin\AdminEarningsController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;

/*
|--------------------------------------------------------------------------
| Instructor Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Instructor\InstructorHomeController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\Instructor\InstructorWalletController;
use App\Http\Controllers\Instructor\ReviewController as InstructorReviewController;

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
            default      => app(PlatformController::class)->home(), // طالب
        };
    }

    return app(PlatformController::class)->home();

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
Route::get('/courses', [PlatformController::class, 'courses'])->name('courses.index');
Route::get('/courses/{course}', [PlatformController::class, 'showCourse'])->name('courses.show');
Route::get('/categories', [PlatformController::class, 'categories'])->name('categories.index');
Route::get('/instructors', [PlatformController::class, 'instructors'])->name('instructors.index');
Route::get('/instructors/{instructor}', [PlatformController::class, 'showInstructor'])->name('instructors.show');

use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| Profile (مشترك)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Checkout System
    Route::get('/checkout/{course}', [CheckoutController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout/{course}', [CheckoutController::class, 'storeTransaction'])->name('checkout.store');
    Route::get('/payment/{transaction}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::post('/payment/{transaction}', [CheckoutController::class, 'submitPayment'])->name('checkout.payment.submit');
    Route::get('/orders/{transaction}/confirmation', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/profile/delete', [ProfileController::class, 'confirmDelete'])->name('profile.delete');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |-------------------------
    | معاملات الطالب المالية
    |-------------------------
    */
    Route::get('/student/transactions', [StudentTransactionController::class, 'index'])
        ->name('student.transactions.index');
    Route::get('/student/transactions/{transaction}', [StudentTransactionController::class, 'show'])
        ->name('student.transactions.show');
    Route::get('/student/transactions/{transaction}/edit', [StudentTransactionController::class, 'edit'])
        ->name('student.transactions.edit');
    Route::put('/student/transactions/{transaction}', [StudentTransactionController::class, 'update'])
        ->name('student.transactions.update');
    Route::delete('/student/transactions/{transaction}', [StudentTransactionController::class, 'destroy'])
        ->name('student.transactions.destroy');

    /*
    |-------------------------
    | كورسات الطالب المشتراة
    |-------------------------
    */
    Route::get('/student/courses', [StudentCoursesController::class, 'index'])
        ->name('student.courses.index');

    /*
    |-------------------------
    | تجربة التعلم (Learning Experience)
    |-------------------------
    */
    // ===== الصفحة الجديدة الموحدة =====
    Route::get('/course/{course}/learn', [StudentLearningController::class, 'learnPage'])
        ->name('student.course.learn');
    
    // AJAX: بيانات الدرس (تُستخدم عند التبديل بين الدروس)
    Route::get('/lesson/{lesson}/data', [StudentLearningController::class, 'lessonData'])
        ->name('student.lesson.data');

    // ===== الصفحات القديمة (تبقى للتوافق) =====
    Route::get('/course/{course}/content', [StudentLearningController::class, 'courseContent'])
        ->name('student.course.content');
        
    Route::get('/lesson/{lesson}', [StudentLearningController::class, 'watchLesson'])
        ->name('student.lesson.watch');
        
    Route::get('/lesson/{lesson}/exercises', [StudentLearningController::class, 'exercises'])
        ->name('student.lesson.exercises');

    /*
    |-------------------------
    | نظام التقييمات (Reviews)
    |-------------------------
    */
    Route::post('/course/{course}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])
        ->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy');
    Route::get('/student/reviews', [ReviewController::class, 'myReviews'])
        ->name('student.reviews.index');
        
    Route::post('/exercise/{exercise}/check', [StudentLearningController::class, 'checkAnswer'])
        ->name('student.exercise.check');

    /*
    |-------------------------
    | AI Learning Assistant
    |-------------------------
    */
    Route::get('/student/ai-assistant', [AiAssistantController::class, 'index'])
        ->name('student.ai-assistant');
    Route::post('/api/ai/chat', [AiAssistantController::class, 'chat'])
        ->name('api.ai.chat');

    // Conversation history management
    Route::get('/student/ai-assistant/conversations', [AiAssistantController::class, 'conversations'])
        ->name('ai.conversations');
    Route::get('/student/ai-assistant/conversation/{threadId}', [AiAssistantController::class, 'loadConversation'])
        ->name('ai.conversation.load');
    Route::post('/student/ai-assistant/new', [AiAssistantController::class, 'newConversation'])
        ->name('ai.conversation.new');
    Route::delete('/student/ai-assistant/conversation/{threadId}', [AiAssistantController::class, 'deleteConversation'])
        ->name('ai.conversation.delete');

    /*
    |-------------------------
    | محرر الأكواد (Code Editor)
    |-------------------------
    */
    Route::get('/editor', [PlatformController::class, 'editor'])
        ->name('editor');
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

            $user = auth()->user();
            if ($user->role === 'instructor' && $user->instructor?->is_completed) {
                if ($user->status === 'active') {
                    return redirect()->route('instructor.home');
                } else {
                    return redirect()->route('instructor.pending-approval');
                }
            }

            return view('instructor.complete-profile');

        })->name('complete-profile');

        Route::get('/pending-approval', function () {
            $user = auth()->user();
            if ($user->role === 'instructor' && $user->status === 'active') {
                return redirect()->route('instructor.home');
            }
            return view('instructor.pending-approval');
        })->name('pending-approval');

        Route::post('/complete-profile', function (Request $request) {

            $user = auth()->user();
            $hasCv = $user->instructor && $user->instructor->cv;

            $request->validate([
                'bio'          => ['required', 'string'],
                'cv'           => [$hasCv ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png'],
                'certificates' => ['required', 'string', 'max:255'],
                'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            ]);

            $user = auth()->user();
            $instructor = $user->instructor; // Relies on HasOne relationship

            // In case the admin created the user as 'instructor' but didn't create the record (legacy or bug), create it now.
            // Though we fixed the admin creation flow, this is a safety net.
            if (!$instructor) {
                 $instructor = $user->instructor()->create([]);
            }

            $dataToUpdate = [
                'bio'          => $request->bio,
                'certificates' => $request->certificates,
                'is_completed' => true,
            ];

            if ($request->hasFile('cv')) {
                 $dataToUpdate['cv'] = $request->file('cv')->store('instructors/cv', 'public');
            }

            $instructor->update($dataToUpdate);

            // Update user profile picture if provided
            if ($request->hasFile('profile_picture')) {
                if ($user->profile_picture && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_picture);
                }
                $user->update([
                    'profile_picture' => $request->file('profile_picture')->store('profile_pictures', 'public')
                ]);
            }

            if ($user->status === 'active') {
                return redirect()->route('instructor.home');
            } else {
                return redirect()->route('instructor.pending-approval');
            }

        })->name('complete-profile.store');
    });

/*
|--------------------------------------------------------------------------
| Instructor Dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'instructor.completed', 'instructor.approved'])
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
        | طلب نشر الكورس
        |-------------------------
        */
        // عرض صفحة المراجعة قبل الإرسال
        Route::get('/courses/{course}/publish-review', [CourseController::class, 'showPublishReview'])
            ->name('courses.publish-review');

        // صفحة إصدارات الكورس
        Route::get('/courses/{course}/versions', [CourseController::class, 'versions'])
            ->name('courses.versions');


        // إرسال طلب النشر (POST)
        Route::post('/courses/{course}/request-publish', [CourseController::class, 'requestPublish'])
            ->name('courses.request-publish');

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
        Route::get('/wallet', [InstructorWalletController::class, 'index'])
            ->name('wallet.index');

        /*
        |-------------------------
        | التقييمات
        |-------------------------
        */
        Route::get('/reviews', [InstructorReviewController::class, 'index'])
            ->name('reviews.index');
        /*
        |-------------------------
        | تمارين الدرس (Exercises)
        |-------------------------
        */
        Route::prefix('lessons/{lesson_uuid}/exercises')->name('exercises.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Instructor\InstructorExerciseController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Instructor\InstructorExerciseController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Instructor\InstructorExerciseController::class, 'store'])->name('store');
        });

        Route::prefix('exercises')->name('exercises.')->group(function () {
            Route::get('/{exercise}/edit', [\App\Http\Controllers\Instructor\InstructorExerciseController::class, 'edit'])->name('edit');
            Route::put('/{exercise}', [\App\Http\Controllers\Instructor\InstructorExerciseController::class, 'update'])->name('update');
            Route::delete('/{exercise}', [\App\Http\Controllers\Instructor\InstructorExerciseController::class, 'destroy'])->name('destroy');
            Route::post('/{exercise}/toggle', [\App\Http\Controllers\Instructor\InstructorExerciseController::class, 'toggleStatus'])->name('toggle');
        });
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

        // ===== الكورسات =====
        Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/pending', [AdminCourseController::class, 'pending'])->name('courses.pending');
        Route::get('/courses/{course}', [AdminCourseController::class, 'show'])->name('courses.show');
        Route::post('/courses/{course}/approve', [AdminCourseController::class, 'approve'])->name('courses.approve');
        Route::post('/courses/{course}/reject', [AdminCourseController::class, 'reject'])->name('courses.reject');
        Route::post('/courses/{course}/toggle-status', [AdminCourseController::class, 'toggleStatus'])->name('courses.toggle-status');

        // ===== المدربين =====
        Route::get('/instructors', [App\Http\Controllers\Admin\AdminInstructorController::class, 'index'])->name('instructors.index');
        Route::get('/instructors/pending', [App\Http\Controllers\Admin\AdminInstructorController::class, 'pending'])->name('instructors.pending');
        Route::get('/instructors/{instructor}', [App\Http\Controllers\Admin\AdminInstructorController::class, 'show'])->name('instructors.show');
        Route::post('/instructors/{instructor}/approve', [App\Http\Controllers\Admin\AdminInstructorController::class, 'approve'])->name('instructors.approve');
        Route::post('/instructors/{instructor}/reject', [App\Http\Controllers\Admin\AdminInstructorController::class, 'reject'])->name('instructors.reject');

        Route::get('/reports', fn () => 'صفحة التقارير')->name('reports.index');

        // ===== المعاملات المالية =====
        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions/{transaction}/approve', [AdminTransactionController::class, 'approve'])->name('transactions.approve');
        Route::post('/transactions/{transaction}/reject', [AdminTransactionController::class, 'reject'])->name('transactions.reject');

        // ===== التقييمات =====
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::patch('/reviews/{review}/toggle-visibility', [AdminReviewController::class, 'toggleVisibility'])->name('reviews.toggle_visibility');

        // ===== إدارة الأرباح =====
        Route::get('/earnings/platform', [AdminEarningsController::class, 'platform'])->name('earnings.platform');
        Route::get('/earnings/instructors', [AdminEarningsController::class, 'instructors'])->name('earnings.instructors');

        // ===== المحفظة =====
        Route::get('/instructors/{instructor}/wallet', [AdminWalletController::class, 'show'])->name('wallet.show');
        Route::get('/instructors/{instructor}/wallet/payout', [AdminWalletController::class, 'payoutForm'])->name('wallet.payout');
        Route::post('/instructors/{instructor}/wallet/payout', [AdminWalletController::class, 'storePayout'])->name('wallet.payout.store');
        Route::get('/wallet-transactions', [AdminWalletController::class, 'transactions'])->name('wallet.transactions');
    });

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';
