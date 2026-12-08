@extends('admin_layout')

@section('title', 'Đăng nhập')

@section('content')
    <section class="admin-card admin-login">
        <h1>Đăng nhập quản trị</h1>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif
        <form method="POST" action="{{ route('admin.authenticate') }}">
            @csrf
            <div class="form-group">
                <label for="admin_email">Email</label>
                <input id="admin_email" class="form-control" type="email" name="admin_email"
                    value="{{ old('admin_email') }}" autocomplete="username" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input id="password" class="form-control" type="password" name="password"
                    autocomplete="current-password" required>
            </div>
            <div class="checkbox">
                <label><input type="checkbox" name="remember" value="1"> Nhớ đăng nhập</label>
            </div>
            <button class="btn admin-submit btn-block" type="submit">Đăng nhập</button>
        </form>
    </section>
@endsection
