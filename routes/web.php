<?php
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', function () {
    return redirect()->route('courses.index');
});

// Courses CRUD + Restore
Route::resource('courses', CourseController::class);
Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');

// Lessons CRUD theo Course
Route::resource('courses.lessons', LessonController::class);

// Enrollments CRUD theo Course
Route::resource('courses.enrollments', EnrollmentController::class)->only(['index','store','destroy']);

Route::get('courses/search', [CourseController::class,'search'])->name('courses.search');

// Dashboard
Route::get('/dashboard', function () {
    $courses = \App\Models\Course::count();
    $students = \App\Models\Student::count();
    $revenue = \App\Models\Course::withCount('enrollments')
                ->get()
                ->sum(fn($c) => $c->price * $c->enrollments_count);
    $topCourse = \App\Models\Course::withCount('enrollments')
                ->orderBy('enrollments_count','desc')
                ->first();
    $latestCourses = \App\Models\Course::latest()->take(5)->get();

    return view('dashboard', compact('courses','students','revenue','topCourse','latestCourses'));
})->name('dashboard');
