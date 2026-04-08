<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(
            Product::with('category')->paginate(10)
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'category_id' => 'required|exists:categories,id'
        ]);

        $product = Product::create($request->all());

        return response()->json($product, 201);
    }

    public function lowStock()
{
    $products = \App\Models\Product::where('stock', '<=', 2)->get();

    if ($products->isEmpty()) {
        return response()->json([
            'message' => 'No low stock products',
            'products' => []
        ]);
    }

    $data = [];

    foreach ($products as $product) {
        $data[] = [
            'id' => $product->id,
            'name' => $product->name,
            'stock' => $product->stock,
            'price' => $product->price
        ];
    }

    return response()->json([
        'message' => 'Low stock products retrieved',
        'products' => $data
    ]);
}
}