<?php

namespace App\Http\Controllers;
use App\Models\Course;
use App\Models\Lesson;
use App\Http\Requests\LessonRequest;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();
        return view('lessons.index', compact('course','lessons'));
    }

    public function store(LessonRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['course_id'] = $request->input('course_id', $course->id);

        $selectedCourse = Course::findOrFail($data['course_id']);

        Lesson::create($data);

        return redirect()->route('courses.lessons.index', $selectedCourse)
                         ->with('success','Lesson created');
    }

    public function create(Course $course)
    {
        $courses = Course::all();
        return view('lessons.create', compact('course','courses'));
    }


    public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course','lesson'));
    }

    public function update(LessonRequest $request, Course $course, Lesson $lesson)
    {
        $lesson->update($request->validated());
        return redirect()->route('courses.lessons.index', $course)->with('success','Lesson updated');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('courses.lessons.index', $course)->with('success','Lesson deleted');
    }
}
