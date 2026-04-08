@extends('layouts.master')

@section('title','Cập nhật Bài học')

@section('content')
<div class="card">
    <div class="card-header">Cập nhật Bài học</div>
    <div class="card-body">
        <form action="{{ route('courses.lessons.update',[$course,$lesson]) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="title">Tiêu đề *</label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title',$lesson->title) }}" required>
                @error('title')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="content">Nội dung *</label>
                <textarea id="content" name="content" class="form-textarea @error('content') is-invalid @enderror" required>{{ old('content',$lesson->content) }}</textarea>
                @error('content')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid-cols-2">
                <div class="form-group">
                    <label class="form-label" for="video_url">Đường dẫn video (URL)</label>
                    <input type="url" id="video_url" name="video_url" class="form-control @error('video_url') is-invalid @enderror" value="{{ old('video_url',$lesson->video_url) }}">
                    @error('video_url')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="order">Thứ tự hiển thị</label>
                    <input type="number" id="order" name="order" class="form-control @error('order') is-invalid @enderror" min="0" value="{{ old('order',$lesson->order) }}">
                    @error('order')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('courses.lessons.index',$course) }}" class="btn btn-secondary">Quay lại</a>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
