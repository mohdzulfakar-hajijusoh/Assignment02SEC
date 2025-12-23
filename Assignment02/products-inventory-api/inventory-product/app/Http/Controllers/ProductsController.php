<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductsController extends Controller
{
    //GET /api/products
    //List all products

   public function index()

    {
        $products = Product::all();
    return response()->json($products,200);
}
    //GET /api/products/{id}
    //show single producr
public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }
        return response()->json($product, 200);
    
 }
    ///POST /api/products
     //Create new product
    
    public function store(Request $request)
{
        $validate = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'stock'       => 'nullable|integer'
        ]);

        $products = Product::create($validate);
        return response()->json([
            'sucess' => true,
            'data' => $products,201
        ]);
    }
    
    //PUT /api/products/{id}
    //Update product

    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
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

        $product->update($validated);

        return response()->json($product, 200);
    }

    //DELETE /api/products/{id}
     //Delete product
     
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }
}

 