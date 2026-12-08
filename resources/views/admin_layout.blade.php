<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Quản trị E-Shopper</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
    <style>
        body { background: #f5f5f3; color: #242424; }
        .admin-header { background: #fff; border-bottom: 1px solid #e5e5e1; padding: 16px 0; }
        .admin-brand { color: #242424; font-size: 1.6rem; font-weight: 700; }
        .admin-brand span { color: #a54a00; }
        .admin-nav { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
        .admin-account { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        .admin-card { margin: 55px auto; padding: 28px; background: #fff; border: 1px solid #e5e5e1; border-radius: 8px; }
        .admin-card h1 { margin: 0 0 20px; font-size: 2.6rem; }
        .admin-card-heading { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 12px; }
        .admin-category-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .admin-card p:last-child { margin-bottom: 0; }
        .admin-login { max-width: 440px; }
        .admin-submit { background: #9c4600; color: #fff; font-weight: 600; }
        .admin-submit:hover, .admin-submit:focus { background: #743500; color: #fff; }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container admin-nav">
            <a class="admin-brand" href="{{ route('admin.login') }}">E-Shopper <span>Quản trị</span></a>
            @auth('admin')
                <nav class="admin-account" aria-label="Danh mục sản phẩm">
                    <a href="{{ route('admin.categories.create') }}">Thêm danh mục</a>
                    <a href="{{ route('admin.categories.index') }}">Liệt kê danh mục</a>
                </nav>
                <nav class="admin-account" aria-label="Thương hiệu sản phẩm">
                    <a href="{{ route('admin.brands.create') }}">Thêm thương hiệu</a>
                    <a href="{{ route('admin.brands.index') }}">Liệt kê thương hiệu</a>
                </nav>
                <div class="admin-account">
                    <span>{{ auth('admin')->user()->admin_name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn btn-default" type="submit">Đăng xuất</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>
    <main class="container">
        @yield('content')
    </main>
</body>
</html>
