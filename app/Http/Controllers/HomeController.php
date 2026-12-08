<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CategoryProduct;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home');
    }

    public function category(string $slug): View
    {
        return view('pages.category', [
            'category' => CategoryProduct::visible()->where('slug_category_product', $slug)->firstOrFail(),
        ]);
    }

    public function brand(string $slug): View
    {
        return view('pages.brand', [
            'brand' => Brand::visible()->where('brand_slug', $slug)->firstOrFail(),
        ]);
    }
}
