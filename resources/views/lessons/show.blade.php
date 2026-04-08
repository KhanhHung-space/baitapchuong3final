@extends('layouts.master')

@section('title','Chi tiết bài học')

@section('content')
<div class="card mt-3">
    <div class="card-header">
        Bài học: {{ $lesson->title }} (Khóa: {{ $course->name }})
    </div>
    <div class="card-body">
        <p><strong>Thứ tự hiển thị:</strong> {{ $lesson->order }}</p>

        <h5>Nội dung</h5>
        <p>{{ $lesson->content }}</p>

        @if($lesson->video_url)
            <h5>Video minh họa</h5>
            <div class="ratio ratio-16x9">
                <iframe src="{{ $lesson->video_url }}" frameborder="0" allowfullscreen></iframe>
            </div>
        @endif

        <div class="mt-3">
            <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-primary">✏️ Sửa</a>
            <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger">🗑️ Xóa</button>
            </form>
            <a href="{{ route('courses.lessons.index',$course) }}" class="btn btn-secondary">⬅ Quay lại danh sách</a>
        </div>
    </div>
</div>
@endsection
