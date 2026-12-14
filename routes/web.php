<?php

use App\Http\Controllers\ExamController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\StudentdbController;
use App\Http\Controllers\ExamMarksPdfController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Livewire\Contact;
use App\Http\Livewire\Home;
use App\Http\Livewire\About;
use App\Http\Livewire\AdminStudentIdCardComp;
use App\Http\Livewire\SubadminMarksEntryComponent;
use App\Http\Livewire\SubadminMarksEntryEntityComponent;
use App\Http\Livewire\UserDashboardContainerComp;
use Illuminate\Support\Facades\Artisan;






Route::get('/dashboard', function () {
    if (Auth::user() && Auth::user()->role_id == 5) {
        return redirect(route('supAdminDash'));
    }

    if (Auth::user() && Auth::user()->role_id == 4) {
        return redirect(route('adminDash'));
    }

    if (Auth::user() && Auth::user()->role_id == 3) {
        return redirect(route('officeDash'));
    }

    if (Auth::user() && Auth::user()->role_id == 2) {
        return redirect(route('subAdminDash'));
    }

    if (Auth::user() && Auth::user()->role_id == 1) {
        return redirect(route('userDash'));
    }

    if (Auth::user()) {
        // Any other authenticated users (including those with role_id = 0)
        return redirect(route('userDash'));
    }

    // return view('dashboard');
})->middleware(['auth'])
    //   ->middleware(['auth', 'verified'])
    ->name('dashboard');




Route::group(
    ['prefix' => 'sup-admin', 'middleware' => ['web', 'auth', 'isSuperAdmin']],
    function () {
        Route::get('/dashboard', [App\Http\Controllers\SuperAdminController::class, 'dashboard'])        
            ->name('supAdminDash');
    }
);

use App\Http\Livewire\AdminDashboardContainerComp;
use App\Http\Livewire\StudentCrComponent;

Route::group(
    ['prefix' => 'admin', 'middleware' => ['web', 'auth', 'isAdmin']],
    function () {
        Route::get('/dashboard', AdminDashboardContainerComp::class)
            ->name('adminDash');

        Route::get('/student-cr', StudentCrComponent::class)
            ->name('admin.student.cr');
    }
);


Route::group(
    ['prefix' => 'office', 'middleware' => ['web', 'isOffice']],
    function () {
        Route::get('/dashboard', [App\Http\Controllers\OfficeController::class, 'dashboard'])
            ->name('officeDash');
    }
);

Route::group(
    ['prefix' => 'sub-admin', 'middleware' => ['web', 'isSubAdmin']],
    function () {
        Route::get('/dashboard', [App\Http\Controllers\SubAdminController::class, 'dashboard'])
            ->name('subAdminDash');        
    }
);

Route::group(
    ['prefix' => 'user', 'middleware' => ['web', 'isUser']],
    function () {
        
        Route::get('/dashboard', UserDashboardContainerComp::class)
            ->name('userDash');

        Route::get('/profile', function () {
            return view('user-profile');
        })->name('user.profile');
    }
);




Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('exam/exam12-exam-marks-register-pdf/{classId}', [ExamMarksPdfController::class, 'downloadMarksPdf'])
        ->name('exam.exam12-exam-marks-register-pdf');
    Route::get('exam/exam20-student-mark-sheet-pdf/{studentId}', [ExamMarksPdfController::class, 'downloadStudentMarksheetPdf'])
        ->name('exam.exam20-student-mark-sheet-pdf');
    Route::get('exam/exam12-comp2-mark-register-pdf/{classId}/{examTypeId}/{subjectId?}', [ExamMarksPdfController::class, 'downloadExam12Comp2Pdf'])
        ->name('exam.exam12-comp2-mark-register-pdf');
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'php' => PHP_VERSION,
        'laravel' => app()->version(),
        'time' => now()->toIso8601String(),
    ]);
});
require __DIR__ . '/auth.php';
