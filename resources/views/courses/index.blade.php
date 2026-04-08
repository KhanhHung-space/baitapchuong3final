@extends('layouts.master')

@section('title','Danh sách Khóa học')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('courses.create') }}" class="btn btn-success">➕ Thêm Khóa học</a>
        <form method="GET" action="{{ route('courses.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="text" name="name" class="form-control me-2" placeholder="Tên khóa học" value="{{ request('name') }}">
            <input type="number" name="price" class="form-control me-2" placeholder="Giá" value="{{ request('price') }}">
            <input type="number" name="student_count" class="form-control me-2" placeholder="Số học viên" value="{{ request('student_count') }}">
            <input type="date" name="created_at" class="form-control me-2" value="{{ request('created_at') }}">
            <select name="status" class="form-select me-2">
                <option value="">-- Trạng thái --</option>
                <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Nháp</option>
                <option value="published" {{ request('status')=='published'?'selected':'' }}>Công khai</option>
            </select>
            <button type="submit" class="btn btn-primary">🔍 Tìm kiếm</button>
        </form>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Giá</th>
                <th>Trạng thái</th>
                <th>Bài học</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->name }}</td>
                    <td>{{ number_format($course->price,0,',','.') }} VNĐ</td>
                    <td>{{ $course->status }}</td>
                    <td>{{ $course->lessons()->count() }}</td>
                    <td>
                        <a href="{{ route('courses.edit',$course) }}" class="btn btn-primary btn-sm">✏️ Sửa</a>
                        <form action="{{ route('courses.destroy',$course) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">🗑️ Xóa</button>
                        </form>
                        <form action="{{ route('courses.restore',$course->id) }}" method="POST" style="display:inline">
                            @csrf
                            <button class="btn btn-warning btn-sm">♻️ Khôi phục</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Chưa có khóa học nào.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $courses->links() }}
    </div>
</div>
@endsection
