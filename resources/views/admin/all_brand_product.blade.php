@extends('admin_layout')

@section('title', 'Liệt kê thương hiệu sản phẩm')

@section('content')
    <section class="admin-card">
        <div class="admin-card-heading">
            <h1>Liệt kê thương hiệu sản phẩm</h1>
            <a class="btn admin-submit" href="{{ route('admin.brands.create') }}">Thêm thương hiệu</a>
        </div>

        @if (session('message'))
            <div class="alert alert-success" role="status">{{ session('message') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Tên thương hiệu</th>
                        <th scope="col">Slug</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brands as $brand)
                        <tr>
                            <td>{{ $brand->brand_name }}</td>
                            <td>{{ $brand->brand_slug }}</td>
                            <td>{{ $brand->brand_status ? 'Hiển thị' : 'Ẩn' }}</td>
                            <td>
                                <div class="admin-category-actions">
                                    <form method="POST" action="{{ route('admin.brands.status', $brand) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="brand_status" value="{{ $brand->brand_status ? 0 : 1 }}">
                                        <button class="btn btn-default btn-xs" type="submit">
                                            <i class="fa {{ $brand->brand_status ? 'fa-thumbs-down' : 'fa-thumbs-up' }}" aria-hidden="true"></i>
                                            {{ $brand->brand_status ? 'Ẩn thương hiệu' : 'Hiện thương hiệu' }}
                                        </button>
                                    </form>
                                    <a class="btn btn-default btn-xs" href="{{ route('admin.brands.edit', $brand) }}">Sửa</a>
                                    <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}"
                                        onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-xs" type="submit">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Chưa có thương hiệu sản phẩm.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
