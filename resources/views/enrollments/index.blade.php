@extends('layouts.master')

@section('title','Đăng ký Học viên')

@section('content')
<div class="card">
    <div class="card-header">Đăng ký học viên cho khóa: {{ $course->name }}</div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('courses.enrollments.store',$course) }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="student_name">Tên học viên *</label>
                <input id="student_name" type="text" name="student_name" class="form-control @error('student_name') is-invalid @enderror" value="{{ old('student_name') }}" required>
                @error('student_name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="student_email">Email học viên *</label>
                <input id="student_email" type="email" name="student_email" class="form-control @error('student_email') is-invalid @enderror" value="{{ old('student_email') }}" required>
                @error('student_email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">Đăng ký học viên</button>
            </div>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header">Danh sách học viên</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tên học viên</th>
                        <th>Email</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->student_name }}</td>
                            <td>{{ $enrollment->student_email }}</td>
                            <td class="table-actions">
                                <form action="{{ route('courses.enrollments.destroy',[$course,$enrollment]) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="text-align:center; padding: 1.5rem 0;">Chưa có học viên nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
