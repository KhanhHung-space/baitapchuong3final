<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Support\Str; // ✅ THÊM DÒNG NÀY

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::withCount(['lessons','enrollments']);

        if ($request->filled('name')) {
            $query->where('name','like','%'.$request->name.'%');
        }

        if ($request->filled('price')) {
            $query->where('price',$request->price);
        }

        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }

        if ($request->filled('student_count')) {
            $query->where('enrollments_count', $request->student_count);
        }

        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        $courses = $query->paginate(5)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();

        // tạo slug
        $data['slug'] = Str::slug($data['name']);

        // upload ảnh
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses','public');
        }

        Course::create($data);

        return redirect()->route('courses.index')
                         ->with('success','Thêm khóa học thành công!');
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses','public');
        }

        $course->update($data);

        return redirect()->route('courses.index')
                         ->with('success','Cập nhật thành công!');
    }

    public function search(Request $request)
    {
        $query = Course::withCount(['lessons','enrollments']);

        if ($request->filled('name')) {
            $query->where('name','like','%'.$request->name.'%');
        }

        if ($request->filled('price')) {
            $query->where('price',$request->price);
        }

        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }

        if ($request->filled('student_count')) {
            $query->where('enrollments_count', $request->student_count);
        }

        if ($request->filled('created_at')) {
            $query->whereDate('created_at', $request->created_at);
        }

        $courses = $query->paginate(5)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')
                         ->with('success','Đã xóa (soft delete)');
    }

    public function restore($id)
    {
        Course::withTrashed()->findOrFail($id)->restore();

        return redirect()->route('courses.index')
                         ->with('success','Khôi phục thành công');
    }
}