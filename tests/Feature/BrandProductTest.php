<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Brand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_brand_management_requires_an_admin(): void
    {
        $this->get('/add-brand-product')->assertRedirect('/admin');
        $this->get('/all-brand-product')->assertRedirect('/admin');
        $this->post('/save-brand-product')->assertRedirect('/admin');
    }

    public function test_admin_can_add_list_and_change_visibility_of_a_brand(): void
    {
        $admin = new Admin;
        $admin->forceFill(['admin_id' => 1, 'admin_name' => 'Quản trị viên']);
        $this->actingAs($admin, 'admin');

        $data = [
            'brand_name' => 'An Mộc',
            'brand_slug' => 'an-moc',
            'brand_desc' => 'Thương hiệu thời trang',
            'brand_status' => '1',
        ];

        $this->get('/add-brand-product')->assertOk()->assertSee('Tên thương hiệu');
        $this->post('/save-brand-product', $data)
            ->assertRedirect('/all-brand-product')
            ->assertSessionHas('message', 'Thêm thương hiệu sản phẩm thành công.');
        $this->assertDatabaseHas('tbl_brand', $data);
        $this->get('/all-brand-product')->assertOk()->assertSee('An Mộc')->assertSee('an-moc');

        $this->post('/save-brand-product', $data)->assertSessionHasErrors('brand_slug');
        $brand = Brand::query()->sole();
        $statusRoute = route('admin.brands.status', $brand);

        $this->patch($statusRoute, ['brand_status' => '0'])->assertRedirect('/all-brand-product');
        $this->assertFalse($brand->refresh()->brand_status);
        $this->patch($statusRoute, ['brand_status' => '1'])->assertRedirect('/all-brand-product');
        $this->assertTrue($brand->refresh()->brand_status);
    }

    public function test_only_admins_can_edit_and_delete_existing_brands(): void
    {
        $brand = Brand::create([
            'brand_name' => 'An Mộc',
            'brand_slug' => 'an-moc',
            'brand_status' => true,
        ]);
        $edit = route('admin.brands.edit', $brand);
        $update = route('admin.brands.update', $brand);
        $delete = route('admin.brands.destroy', $brand);

        $this->get($edit)->assertRedirect('/admin');
        $this->patch($update)->assertRedirect('/admin');
        $this->delete($delete)->assertRedirect('/admin');

        $admin = new Admin;
        $admin->forceFill(['admin_id' => 1, 'admin_name' => 'Quản trị viên']);
        $this->actingAs($admin, 'admin');
        $this->get($edit)->assertOk()->assertSee('An Mộc')->assertSee('Cập nhật thương hiệu');

        $changes = [
            'brand_name' => 'An Mộc Studio',
            'brand_slug' => 'an-moc',
            'brand_desc' => 'Thời trang thường ngày',
            'brand_status' => '0',
        ];
        $this->patch($update, $changes)->assertRedirect('/all-brand-product')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tbl_brand', $changes);

        Brand::create(['brand_name' => 'Mộc Studio', 'brand_slug' => 'moc-studio']);
        $this->patch($update, array_replace($changes, ['brand_slug' => 'moc-studio']))
            ->assertSessionHasErrors('brand_slug');
        $this->assertDatabaseHas('tbl_brand', $changes);

        $this->get($delete)->assertStatus(405);
        $this->delete($delete)->assertRedirect('/all-brand-product');
        $this->assertModelMissing($brand);
        $this->get($edit)->assertNotFound();
        $this->assertDatabaseHas('tbl_brand', ['brand_slug' => 'moc-studio']);
    }

    public function test_storefront_lists_only_visible_brands_and_enforces_visibility_on_brand_pages(): void
    {
        Brand::create(['brand_name' => 'An Mộc', 'brand_slug' => 'an-moc', 'brand_status' => true]);
        Brand::create(['brand_name' => 'Bình Minh', 'brand_slug' => 'binh-minh', 'brand_status' => false]);
        $newer = Brand::create([
            'brand_name' => 'Cánh Diều',
            'brand_slug' => 'canh-dieu',
            'brand_desc' => 'Thương hiệu thời trang',
            'brand_status' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Cánh Diều', 'An Mộc'])
            ->assertSee('/thuong-hieu-san-pham/canh-dieu')
            ->assertDontSee('Bình Minh');

        $this->get('/thuong-hieu-san-pham/canh-dieu')->assertOk()->assertSee($newer->brand_desc);
        $this->get('/thuong-hieu-san-pham/binh-minh')->assertNotFound();

        $newer->update(['brand_status' => false]);
        $this->get('/trang-chu')->assertOk()->assertDontSee('Cánh Diều');
        $this->get('/thuong-hieu-san-pham/canh-dieu')->assertNotFound();
    }
}
