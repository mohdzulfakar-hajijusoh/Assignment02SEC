<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductsController extends Controller
{
   public function index()

    {
        $products = Product::all();
    return response()->json($products);
}

public function store(Request $request)
{
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'string',
            'price' => 'required|numeric',
            'stock' => 'integer',
        ]);

        $products = Product::create($request->all());
        return response()->json($products , 201);
    }
}