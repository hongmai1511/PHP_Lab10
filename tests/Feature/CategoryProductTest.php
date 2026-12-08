<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CategoryProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_management_requires_an_admin(): void
    {
        $this->get('/all-category-product')->assertRedirect('/admin');
        $this->post('/save-category-product')->assertRedirect('/admin');
    }

    public function test_admin_can_manage_categories_and_slugs_remain_unique(): void
    {
        $admin = new Admin;
        $admin->forceFill(['admin_id' => 1, 'admin_name' => 'Quản trị viên']);
        $this->actingAs($admin, 'admin');

        $data = [
            'category_name' => 'Áo thun',
            'slug_category_product' => 'ao-thun',
            'category_desc' => 'Áo thun mặc hằng ngày',
            'category_product_keywords' => 'áo thun, thời trang',
            'category_status' => '1',
        ];

        $this->get('/add-category-product')->assertOk()->assertSee('Tên danh mục');
        $this->post('/save-category-product', $data)
            ->assertRedirect('/all-category-product')
            ->assertSessionHasNoErrors();
        $category = CategoryProduct::query()->sole();
        $this->assertDatabaseHas('tbl_category_product', $data);
        $this->get('/')->assertOk()->assertSee('/danh-muc-san-pham/ao-thun')->assertSee('Áo thun');
        $this->get('/danh-muc-san-pham/ao-thun')->assertOk()->assertSee($data['category_desc']);
        $this->get('/all-category-product')->assertOk()->assertSee('Áo thun')->assertSee('ao-thun');

        $this->post('/save-category-product', $data)->assertSessionHasErrors('slug_category_product');
        $this->assertDatabaseCount('tbl_category_product', 1);

        $this->get(route('admin.categories.edit', $category))->assertOk()->assertSee('Áo thun');
        $this->patch(route('admin.categories.update', $category), array_replace($data, ['category_name' => 'Áo thun nam']))
            ->assertRedirect('/all-category-product')
            ->assertSessionHasNoErrors();
        $this->assertSame('Áo thun nam', $category->refresh()->category_name);

        $this->patch(route('admin.categories.status', $category), ['category_status' => '0'])
            ->assertRedirect('/all-category-product');
        $this->assertFalse($category->refresh()->category_status);
        $this->get('/')->assertOk()->assertDontSee('Áo thun nam');
        $this->get('/danh-muc-san-pham/ao-thun')->assertNotFound();
        $this->patch(route('admin.categories.status', $category), ['category_status' => '1'])
            ->assertRedirect('/all-category-product');
        $this->assertTrue($category->refresh()->category_status);
        $this->get('/trang-chu')->assertOk()->assertSee('Áo thun nam');

        $this->delete(route('admin.categories.destroy', $category))->assertRedirect('/all-category-product');
        $this->assertModelMissing($category);
    }
}
