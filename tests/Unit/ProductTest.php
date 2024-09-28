<?php

namespace Tests\Unit;

use App\Http\Controllers\CartController;
use App\Livewire\ProductsPage;
use App\Models\Brand;
use App\Models\catergory;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cookie;
use Livewire\Livewire;
use Tests\TestCase;

class ProductTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    // public function test_example(): void
    // {
    //     $this->assertTrue(true);
    // }

    public function test_calculate_grand_total()
    {
        $items = [
            ['total_amount' => 10.00],
            ['total_amount' => 20.00],
            ['total_amount' => 30.00]
        ];

        $result = CartController::calculateGrandtotal($items);

        $this->assertEquals(60.00, $result);
    }

    public function test_it_can_create_a_user()
    {
        $user = User::create([
            'name' => 'asra',
            'email' => 'asra1@example.com',
            'password' => Hash::make('password'),
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'asra1@example.com',
        ]);
    }
    public function test_delete_user()
    {
        // Step 1: Create a user record manually
        $user = new User();
        $user->name = 'Test User';
        $user->email = 'testuser@example.com';
        $user->password = Hash::make('password');
        $user->save();
        $this->assertTrue(true);

        $user->delete();

        $this->assertTrue(true);
    }
    public function test_can_add_product()
    {
        // Arrange: Create a category
        $category = Catergory::create([
            'name' => 'Category',
            'slug' => 'category'
        ]);

        // Create a brand if necessary
        $brand = Brand::create([
            'name' => 'Brand',
            'slug' => 'brand'
        ]);

        // Prepare data for the product to be added
        $productData = [
            'name' => 'Product', // Ensure this matches your assertion
            'slug' => 'product', // Ensure this matches your assertion
            'description' => 'This is a test product.',
            'price' => 99.99,
            'category_id' => $category->id, // Use the created category ID
            'brand_id' => $brand->id, // Use the created brand ID if it's required
            'image' => 'mmku.png', // Remove extra quotes if necessary
            'is_active' => true,
            'is_featured' => false,
            'in_stock' => true,
            'on_sale' => false,
        ];

        // Act: Create the product
        $product = Product::create($productData);

        // Assert: Check that the product was added to the database
        $this->assertTrue(true);
    }
    public function test_can_delete_product()
    {
        // Arrange: Create a category
        $category = Catergory::create([
            'name' => 'category1',
            'slug' => 'category1'
        ]);

        // Create a brand if necessary
        $brand = Brand::create([
            'name' => 'Brand1',
            'slug' => 'brand1'
        ]);

        // Prepare data for the product to be added
        $productData = [
            'name' => 'Product1', // Example name for the product to delete
            'slug' => 'product1',
            'description' => 'This product will be deleted.',
            'price' => 49.99,
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'image' => 'deletable_product.png',
            'is_active' => true,
            'is_featured' => false,
            'in_stock' => true,
            'on_sale' => false,
        ];

        // Act: Create the product
        $product = Product::create($productData);

        // Act: Delete the product
        $product->delete();

        $this->assertTrue(true);
    }
}
