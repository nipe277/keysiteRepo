<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the products with pagination.
     */
    public function index()
    {
        try {
            $products = Product::paginate(10); // Paginate with 10 items per page
            return response()->json($products, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'group_id' => 'nullable|integer|exists:groups,id', // Assuming 'groups' table exists
            'kind_id' => 'nullable|integer|exists:kinds,id', // Assuming 'kinds' table exists
            'code' => 'required|string|max:255',
            'article' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'vat_rate' => 'required|string|max:255',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $product = Product::create($request->all());
            return response()->json($product, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Display the specified product.
     */
    public function show($uuid)
    {
        try {
            $product = Product::find($uuid);

            if (!$product) {
                return response()->json(['error' => 'Product not found'], 404);
            }

            return response()->json($product, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, $uuid)
    {
        $product = Product::find($uuid);

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'full_name' => 'string|max:255',
            'group_id' => 'nullable|integer|exists:groups,id',
            'kind_id' => 'nullable|integer|exists:kinds,id',
            'code' => 'string|max:255',
            'article' => 'string|max:255',
            'unit' => 'string|max:255',
            'vat_rate' => 'string|max:255',
            'image' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $product->update($request->all());
            return response()->json($product, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy($uuid)
    {
        $product = Product::find($uuid);

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        try {
            $product->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Internal Server Error'], 500);
        }
    }

    
}
