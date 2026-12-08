<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryProductController extends Controller
{
    public function index(): View
    {
        return view('admin.all_category_product', [
            'categories' => CategoryProduct::query()->latest('category_id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.add_category_product', ['category' => new CategoryProduct]);
    }

    public function store(Request $request): RedirectResponse
    {
        CategoryProduct::create($this->validatedCategory($request, new CategoryProduct));

        return to_route('admin.categories.index')->with('message', 'Thêm danh mục sản phẩm thành công.');
    }

    public function edit(CategoryProduct $category): View
    {
        return view('admin.add_category_product', ['category' => $category]);
    }

    public function update(Request $request, CategoryProduct $category): RedirectResponse
    {
        $category->update($this->validatedCategory($request, $category));

        return to_route('admin.categories.index')->with('message', 'Đã cập nhật danh mục.');
    }

    public function updateStatus(Request $request, CategoryProduct $category): RedirectResponse
    {
        $category->update($request->validate(['category_status' => ['required', 'boolean']]));

        return to_route('admin.categories.index')->with('message', 'Đã cập nhật trạng thái hiển thị.');
    }

    public function destroy(CategoryProduct $category): RedirectResponse
    {
        $category->delete();

        return to_route('admin.categories.index')->with('message', 'Đã xóa danh mục.');
    }

    private function validatedCategory(Request $request, CategoryProduct $category): array
    {
        return $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'slug_category_product' => [
                'required', 'string', 'max:255', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/',
                Rule::unique('tbl_category_product')->ignore($category),
            ],
            'category_desc' => ['nullable', 'string', 'max:10000'],
            'category_product_keywords' => ['nullable', 'string', 'max:255'],
            'category_status' => ['required', 'boolean'],
        ], [
            'category_name.required' => 'Vui lòng nhập tên danh mục.',
            'slug_category_product.required' => 'Vui lòng nhập slug.',
            'slug_category_product.regex' => 'Slug chỉ dùng chữ thường không dấu, số và dấu gạch ngang giữa các từ.',
            'slug_category_product.unique' => 'Slug này đã được dùng cho một danh mục khác.',
        ]);
    }
}
