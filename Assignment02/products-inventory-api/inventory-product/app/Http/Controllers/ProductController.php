<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //GET /api/productsph
    //List all products
    public function index()
    {
        $Products = Product::all();
        return response()->json($Products, 200);
    }

    //GET /api/products/{id}
    //Show single product
    
    public function show($id)
    {
        $Products = Product::find($id);

        if (!$Products) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json($Products, 200);
    }

    //POST /api/products
    //Create new product
     
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'stock'       => 'nullable|integer'
        ]);

        $Products = Product::create($validated);

        return response()->json($Products, 201);
    }

    //PUT /api/products/{id}
    //Update product
     
    public function update(Request $request, $id)
    {
        $Products = Product::find($id);

        if (!$Products) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'stock'       => 'nullable|integer'
        ]);

        $Products->update($validated);

        return response()->json($Products, 200);
    }

    //DELETE /api/products/{id}
     
    public function destroy($id)
    {
        $Products = Product::find($id);

        if (!$Products) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $Products->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }
}
