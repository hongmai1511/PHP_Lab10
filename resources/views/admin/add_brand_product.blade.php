@extends('admin_layout')

@php
    $title = $brand->exists ? 'Sửa thương hiệu sản phẩm' : 'Thêm thương hiệu sản phẩm';
@endphp

@section('title', $title)

@section('content')
    <section class="admin-card">
        <h1>{{ $title }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">
            @csrf
            @if ($brand->exists)
                @method('PATCH')
            @endif
            <div class="form-group">
                <label for="brand_name">Tên thương hiệu</label>
                <input id="brand_name" class="form-control" name="brand_name"
                    value="{{ old('brand_name', $brand->brand_name) }}" maxlength="255" required>
            </div>
            <div class="form-group">
                <label for="brand_slug">Slug</label>
                <input id="brand_slug" class="form-control" name="brand_slug"
                    value="{{ old('brand_slug', $brand->brand_slug) }}" placeholder="local-brand" maxlength="255" required>
            </div>
            <div class="form-group">
                <label for="brand_desc">Mô tả thương hiệu</label>
                <textarea id="brand_desc" class="form-control" name="brand_desc"
                    rows="4" maxlength="10000">{{ old('brand_desc', $brand->brand_desc) }}</textarea>
            </div>
            <div class="form-group">
                <label for="brand_status">Trạng thái hiển thị</label>
                @php($status = (int) old('brand_status', $brand->brand_status))
                <select id="brand_status" class="form-control" name="brand_status">
                    <option value="0" @selected($status === 0)>Ẩn</option>
                    <option value="1" @selected($status === 1)>Hiển thị</option>
                </select>
            </div>
            <button class="btn admin-submit" type="submit">{{ $brand->exists ? 'Cập nhật thương hiệu' : 'Thêm thương hiệu' }}</button>
            <a class="btn btn-default" href="{{ route('admin.brands.index') }}">Về danh sách</a>
        </form>
    </section>
@endsection
