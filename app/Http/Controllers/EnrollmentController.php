<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Http\Requests\EnrollmentRequest;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Course $course)
    {
        $enrollments = $course->enrollments()->with('student')->get();
        return view('enrollments.index', compact('course','enrollments'));
    }

    public function store(Request $request, Course $course)
    {
        $data = $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => 'required|email|max:255',
        ]);

        $student = Student::firstOrCreate(
            ['email' => $data['student_email']],
            ['name' => $data['student_name']]
        );

        if ($student->name !== $data['student_name']) {
            $student->update(['name' => $data['student_name']]);
        }

        if ($course->enrollments()->where('student_id', $student->id)->exists()) {
            return redirect()->route('courses.enrollments.index', $course)
                             ->with('error', 'Học viên này đã đăng ký khóa học.');
        }

        $course->enrollments()->create([
            'student_id' => $student->id,
            'student_name' => $student->name,
            'student_email' => $student->email,
        ]);

        return redirect()->route('courses.enrollments.index', $course)
                         ->with('success', 'Đăng ký thành công');
    }

    public function destroy(Course $course, Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('courses.enrollments.index', $course)->with('success','Enrollment deleted');
    }
}
