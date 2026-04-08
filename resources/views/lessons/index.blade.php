@extends('layouts.master')

@section('title','Danh sách bài học')

@section('content')
<div class="card mt-3">
    <div class="card-header">
        Danh sách bài học của khóa: {{ $course->name }}
    </div>
    <div class="card-body">
        <a href="{{ route('courses.lessons.create',$course) }}" class="btn btn-success mb-3">➕ Thêm bài học</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Thứ tự</th>
                    <th>Tiêu đề</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lessons as $lesson)
                    <tr>
                        <td>{{ $lesson->order }}</td>
                        <td>{{ $lesson->title }}</td>
                        <td>
                            <a href="{{ route('courses.lessons.edit',[$course,$lesson]) }}" class="btn btn-primary btn-sm">Sửa</a>
                            <form action="{{ route('courses.lessons.destroy',[$course,$lesson]) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Chưa có bài học nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
