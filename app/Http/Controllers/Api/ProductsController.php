<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index() {
        $data = Product::all();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ], 200);
    }

    public function show($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Product not found',
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data'   => $product,
    ], 200);
}


public function store(Request $request)
{
    // Validasi Data
    $validatedData = $request->validate([
        'name'  => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'sku' => 'required|string|max:100|unique:products,sku',
    ]);

    // Cek jika validasi gagal
    if (!$validatedData) {
        return response()->json([
            'status' => 'error',
            'message' => 'Invalid data provided'
        ],  422);
    }

    $product = Product::create($validatedData);

    return response()->json([
        'status' => 'success',
        'data'   => $product,
    ], 201);
    }

public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }
    $validatedData = $request->validate([
        'name'  => 'sometimes|required|string|max:255',
        'price' => 'sometimes|required|numeric|min:0',
        'stock' => 'sometimes|required|integer|min:0',
        'sku'   => 'sometimes|required|string|max:100|unique:products,sku,' . $id,
    ]);

    if (!$validatedData) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Invalid data provided'
        ], 422);
    }

    $product->update($validatedData);

    return response()->json([
        'status' => 'success',
        'data'   => $product
    ], 200);
}

public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'status'  => 'success',
        'message' => 'Product deleted successfully'
    ], 200);
}
}
