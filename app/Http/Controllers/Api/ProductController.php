<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function createProduct(Request $request)
    {
        try {
            // Validating the request
            $validateProduct = Validator::make(
                $request->all(),
                [
                    'name' => 'required|string|max:255',
                    'price' => 'required|numeric',
                    'description' => 'required|string',
                    'slug' => 'required|string',
                    'category_id' => 'required|exists:categories,id',
                    'brand_id' => 'required|exists:brands,id'
                ]
            );

            if ($validateProduct->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validateProduct->errors()
                ], 401);
            }

            // Creating the product
            $product = Product::create([
                'name' => $request->name,
                'price' => $request->price,
                'description' => $request->description,
                'slug' => $request->slug,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Product Created Successfully',
                'data' => $product
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
    public function updateProduct(Request $request, $id)
    {
        try {
            // Validating the request
            $validateProduct = Validator::make(
                $request->all(),
                [
                    'name' => 'required|string|max:255',
                    'price' => 'required|numeric',
                    'description' => 'required|string',
                    'slug' => 'required|string',
                    'category_id' => 'required|exists:categories,id',
                    'brand_id' => 'required|exists:brands,id'
                ]
            );

            if ($validateProduct->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validateProduct->errors()
                ], 401);
            }

            // Finding the product and updating it
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $product->update([
                'name' => $request->name,
                'price' => $request->price,
                'description' => $request->description,
                'slug' => $request->slug,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id

            ]);

            return response()->json([
                'status' => true,
                'message' => 'Product Updated Successfully',
                'data' => $product
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
    public function deleteProduct($id)
    {
        try {
            // Finding the product and deleting it
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $product->delete();

            return response()->json([
                'status' => true,
                'message' => 'Product Deleted Successfully'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
    public function getAllProducts()
    {
        try {
            $products = Product::all();

            return response()->json([
                'status' => true,
                'message' => 'Products Retrieved Successfully',
                'data' => $products
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
