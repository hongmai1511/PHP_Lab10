@extends('admin_layout')

@section('title', 'Liệt kê danh mục sản phẩm')

@section('content')
    <section class="admin-card">
        <div class="admin-card-heading">
            <h1>Liệt kê danh mục sản phẩm</h1>
            <a class="btn admin-submit" href="{{ route('admin.categories.create') }}">Thêm danh mục</a>
        </div>

        @if (session('message'))
            <div class="alert alert-success" role="status">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Tên danh mục</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->category_name }}</td>
                            <td>{{ $category->slug_category_product }}</td>
                            <td>{{ $category->category_status ? 'Hiển thị' : 'Ẩn' }}</td>
                            <td>
                                <div class="admin-category-actions">
                                    <form method="POST" action="{{ route('admin.categories.status', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="category_status" value="{{ $category->category_status ? 0 : 1 }}">
                                        <button class="btn btn-default btn-xs" type="submit">
                                            <i class="fa {{ $category->category_status ? 'fa-thumbs-down' : 'fa-thumbs-up' }}" aria-hidden="true"></i>
                                            {{ $category->category_status ? 'Ẩn danh mục' : 'Hiện danh mục' }}
                                        </button>
                                    </form>
                                    <a class="btn btn-default btn-xs" href="{{ route('admin.categories.edit', $category) }}">Sửa</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-xs" type="submit">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Chưa có danh mục sản phẩm.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
