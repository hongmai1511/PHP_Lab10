@extends('admin_layout')

@section('title', 'Bảng điều khiển')

@section('content')
    <section class="admin-card">
        <h1>Bảng điều khiển</h1>
        <p>Xin chào, {{ auth('admin')->user()->admin_name }}.</p>
    </section>
@endsection
