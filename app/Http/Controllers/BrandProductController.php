<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandProductController extends Controller
{
    public function index(): View
    {
        return view('admin.all_brand_product', [
            'brands' => Brand::query()->latest('brand_id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.add_brand_product', ['brand' => new Brand]);
    }

    public function store(Request $request): RedirectResponse
    {
        Brand::create($this->validatedBrand($request, new Brand));

        return to_route('admin.brands.index')->with('message', 'Thêm thương hiệu sản phẩm thành công.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.add_brand_product', ['brand' => $brand]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->validatedBrand($request, $brand));

        return to_route('admin.brands.index')->with('message', 'Đã cập nhật thương hiệu.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $brand->delete();

        return to_route('admin.brands.index')->with('message', 'Đã xóa thương hiệu.');
    }

    public function updateStatus(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($request->validate(['brand_status' => ['required', 'boolean']]));

        return to_route('admin.brands.index')->with('message', 'Đã cập nhật trạng thái hiển thị.');
    }

    private function validatedBrand(Request $request, Brand $brand): array
    {
        return $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'brand_slug' => [
                'required', 'string', 'max:255', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/',
                Rule::unique('tbl_brand')->ignore($brand),
            ],
            'brand_desc' => ['nullable', 'string', 'max:10000'],
            'brand_status' => ['required', 'boolean'],
        ], [
            'brand_name.required' => 'Vui lòng nhập tên thương hiệu.',
            'brand_slug.required' => 'Vui lòng nhập slug.',
            'brand_slug.regex' => 'Slug chỉ dùng chữ thường không dấu, số và dấu gạch ngang giữa các từ.',
            'brand_slug.unique' => 'Slug này đã được dùng cho một thương hiệu khác.',
        ]);
    }
}
