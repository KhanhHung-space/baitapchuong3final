@extends('layouts.master')

@section('title','Thêm Khóa học')

@section('content')
<div class="card">
    <div class="card-header">Thêm Khóa học Mới</div>
    <div class="card-body">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Tên khóa học *</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nhập tên khóa học..." required>
                @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid-cols-2">
                <div class="form-group">
                    <label class="form-label" for="price">Giá *</label>
                    <div class="input-group">
                        <span class="input-addon">$</span>
                        <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" placeholder="0" min="0" step="0.01" required>
                    </div>
                    @error('price')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">Trạng thái</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Nháp</option>
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Công khai</option>
                    </select>
                    @error('status')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">Quay lại</a>
                <button type="submit" class="btn btn-success">Lưu khóa học</button>
            </div>
        </form>
    </div>
</div>
@endsection