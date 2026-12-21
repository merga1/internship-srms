<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Student Routes
    Route::get('/student/dashboard', [\App\Http\Controllers\StudentController::class, 'index'])->middleware('role:student')->name('student.dashboard');
    Route::get('/student/grades', [\App\Http\Controllers\StudentController::class, 'grades'])->middleware('role:student')->name('student.grades');
    Route::get('/student/exams', [\App\Http\Controllers\StudentController::class, 'exams'])->middleware('role:student')->name('student.exams');
    Route::get('/student/notifications', [\App\Http\Controllers\StudentController::class, 'notifications'])->middleware('role:student')->name('student.notifications');
    Route::get('/student/performance', [\App\Http\Controllers\StudentController::class, 'performance'])->middleware('role:student')->name('student.performance');

    // Teacher Routes
    Route::get('/teacher/dashboard', [\App\Http\Controllers\TeacherController::class, 'index'])->middleware('role:teacher')->name('teacher.dashboard');
    Route::get('/teacher/grades/create', [\App\Http\Controllers\TeacherController::class, 'createGrade'])->middleware('role:teacher')->name('teacher.grades.create');
    Route::post('/teacher/grades', [\App\Http\Controllers\TeacherController::class, 'storeGrade'])->middleware('role:teacher')->name('teacher.grades.store');

    // Parent Routes
    Route::get('/parent/dashboard', [\App\Http\Controllers\ParentController::class, 'index'])->middleware('role:parent')->name('parent.dashboard');

    // Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
        
        // Teacher Management
        Route::get('/admin/teachers', [\App\Http\Controllers\AdminController::class, 'indexTeachers'])->name('admin.teachers.index');
        Route::get('/admin/teachers/create', [\App\Http\Controllers\AdminController::class, 'createTeacher'])->name('admin.teachers.create');
        Route::post('/admin/teachers', [\App\Http\Controllers\AdminController::class, 'storeTeacher'])->name('admin.teachers.store');
        Route::get('/admin/teachers/{teacher}/edit', [\App\Http\Controllers\AdminController::class, 'editTeacher'])->name('admin.teachers.edit');
        Route::put('/admin/teachers/{teacher}', [\App\Http\Controllers\AdminController::class, 'updateTeacher'])->name('admin.teachers.update');
        Route::delete('/admin/teachers/{teacher}', [\App\Http\Controllers\AdminController::class, 'deleteTeacher'])->name('admin.teachers.destroy');

        // Student Management
        Route::get('/admin/students', [\App\Http\Controllers\AdminController::class, 'indexStudents'])->name('admin.students.index');
        Route::get('/admin/students/create', [\App\Http\Controllers\AdminController::class, 'createStudent'])->name('admin.students.create');
        Route::post('/admin/students', [\App\Http\Controllers\AdminController::class, 'storeStudent'])->name('admin.students.store');
        Route::get('/admin/students/{student}/edit', [\App\Http\Controllers\AdminController::class, 'editStudent'])->name('admin.students.edit');
        Route::put('/admin/students/{student}', [\App\Http\Controllers\AdminController::class, 'updateStudent'])->name('admin.students.update');
        Route::delete('/admin/students/{student}', [\App\Http\Controllers\AdminController::class, 'deleteStudent'])->name('admin.students.destroy');

        // Parent Management
        Route::get('/admin/parents', [\App\Http\Controllers\AdminController::class, 'indexParents'])->name('admin.parents.index');
        Route::get('/admin/parents/{parent}/edit', [\App\Http\Controllers\AdminController::class, 'editParent'])->name('admin.parents.edit');
        Route::put('/admin/parents/{parent}', [\App\Http\Controllers\AdminController::class, 'updateParent'])->name('admin.parents.update');
        Route::delete('/admin/parents/{parent}', [\App\Http\Controllers\AdminController::class, 'deleteParent'])->name('admin.parents.destroy');

        // Subject Management
        Route::get('/admin/subjects', [\App\Http\Controllers\AdminController::class, 'indexSubjects'])->name('admin.subjects.index');
        Route::get('/admin/subjects/create', [\App\Http\Controllers\AdminController::class, 'createSubject'])->name('admin.subjects.create');
        Route::post('/admin/subjects', [\App\Http\Controllers\AdminController::class, 'storeSubject'])->name('admin.subjects.store');
        Route::get('/admin/subjects/{subject}/edit', [\App\Http\Controllers\AdminController::class, 'editSubject'])->name('admin.subjects.edit');
        Route::put('/admin/subjects/{subject}', [\App\Http\Controllers\AdminController::class, 'updateSubject'])->name('admin.subjects.update');
        Route::delete('/admin/subjects/{subject}', [\App\Http\Controllers\AdminController::class, 'deleteSubject'])->name('admin.subjects.destroy');
    });
});

Route::middleware(['auth', 'role:student,teacher,parent,admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
