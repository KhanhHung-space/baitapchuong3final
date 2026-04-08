@extends('layouts.master')

@section('title','Cập nhật Khóa học')

@section('content')
<div class="card">
    <div class="card-header">Cập nhật Khóa học</div>
    <div class="card-body">
        <form action="{{ route('courses.update',$course) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Tên khóa học *</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name',$course->name) }}" placeholder="Nhập tên khóa học..." required>
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid-cols-2">
                <div class="form-group">
                    <label class="form-label" for="price">Giá *</label>
                    <div class="input-group">
                        <span class="input-addon">$</span>
                        <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price',$course->price) }}" placeholder="0" min="0" step="0.01" required>
                    </div>
                    @error('price')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Trạng thái</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Nháp</option>
                        <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Công khai</option>
                    </select>
                    @error('status')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quay lại</a>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection
