@extends('admin_layout')

@php
    $title = $category->exists ? 'Sửa danh mục sản phẩm' : 'Thêm danh mục sản phẩm';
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

        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category->exists)
                @method('PATCH')
            @endif

            <div class="form-group">
                <label for="category_name">Tên danh mục</label>
                <input id="category_name" class="form-control" name="category_name"
                    value="{{ old('category_name', $category->category_name) }}" maxlength="255" required>
            </div>
            <div class="form-group">
                <label for="slug_category_product">Slug</label>
                <input id="slug_category_product" class="form-control" name="slug_category_product"
                    value="{{ old('slug_category_product', $category->slug_category_product) }}"
                    placeholder="ao-thun" maxlength="255" required>
            </div>
            <div class="form-group">
                <label for="category_desc">Mô tả danh mục</label>
                <textarea id="category_desc" class="form-control" name="category_desc"
                    rows="4" maxlength="10000">{{ old('category_desc', $category->category_desc) }}</textarea>
            </div>
            <div class="form-group">
                <label for="category_product_keywords">Từ khóa danh mục</label>
                <input id="category_product_keywords" class="form-control" name="category_product_keywords"
                    value="{{ old('category_product_keywords', $category->category_product_keywords) }}" maxlength="255">
            </div>
            <div class="form-group">
                <label for="category_status">Trạng thái hiển thị</label>
                @php($status = (int) old('category_status', $category->category_status))
                <select id="category_status" class="form-control" name="category_status">
                    <option value="0" @selected($status === 0)>Ẩn</option>
                    <option value="1" @selected($status === 1)>Hiển thị</option>
                </select>
            </div>
            <button class="btn admin-submit" type="submit">{{ $category->exists ? 'Lưu thay đổi' : 'Thêm danh mục' }}</button>
            <a class="btn btn-default" href="{{ route('admin.categories.index') }}">Về danh sách</a>
        </form>
    </section>
@endsection
