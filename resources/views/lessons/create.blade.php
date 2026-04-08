@extends('layouts.master')

@section('title','Thêm Bài học')

@section('content')
<div class="card">
    <div class="card-header">Thêm Bài học</div>
    <div class="card-body">
        <form action="{{ route('courses.lessons.store',$course) }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="course_id">Chọn môn học *</label>
                <select id="course_id" name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                    @foreach($courses as $courseOption)
                        <option value="{{ $courseOption->id }}" {{ old('course_id', $course->id) == $courseOption->id ? 'selected' : '' }}>
                            {{ $courseOption->name }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="title">Tiêu đề *</label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                @error('title')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="content">Nội dung *</label>
                <textarea id="content" name="content" class="form-textarea @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                @error('content')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid-cols-2">
                <div class="form-group">
                    <label class="form-label" for="video_url">Đường dẫn video (URL)</label>
                    <input type="url" id="video_url" name="video_url" class="form-control @error('video_url') is-invalid @enderror" value="{{ old('video_url') }}">
                    @error('video_url')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="order">Thứ tự hiển thị</label>
                    <input type="number" id="order" name="order" class="form-control @error('order') is-invalid @enderror" min="0" value="{{ old('order') }}">
                    @error('order')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('courses.lessons.index',$course) }}" class="btn btn-secondary">Quay lại</a>
                <button type="submit" class="btn btn-success">Lưu bài học</button>
            </div>
        </form>
    </div>
</div>
@endsection
