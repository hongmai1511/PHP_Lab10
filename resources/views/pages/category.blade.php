@extends('layouts.layout')

@section('title', $category->category_name . ' | E-Shopper')

@section('content')
    <h1 class="title text-center">{{ $category->category_name }}</h1>
    @if ($category->category_desc)
        <p>{{ $category->category_desc }}</p>
    @endif
@endsection
