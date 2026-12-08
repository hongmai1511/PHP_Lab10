@extends('layouts.layout')

@section('title', $brand->brand_name . ' | E-Shopper')

@section('content')
    <h1 class="title text-center">{{ $brand->brand_name }}</h1>
    @if ($brand->brand_desc)
        <p>{{ $brand->brand_desc }}</p>
    @endif
@endsection
