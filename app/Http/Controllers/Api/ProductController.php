<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::with('category')->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);

        // Calculate amount automatically
        $validatedData['amount'] =
            $validatedData['price'] * $validatedData['quantity'];

        $product = Product::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $product->load('category'),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $products = Product::with('category')->where('productid', $id)->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $products = Product::where('productid', $id)->firstOrFail();

        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname,'.$products->productid.',productid',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid',
        ]);

        $validatedData['amount'] =
            $validatedData['price'] * $validatedData['quantity'];

        $products->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'data' => $products->load('category'),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
