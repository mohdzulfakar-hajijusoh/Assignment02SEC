<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;


Route ::get('products',[ProductsController::class,'index']);
Route ::post('products',[ProductsController::class,'store']);
Route ::put('products/{id}',[ProductsController::class,'update']);
Route ::delete('products/{id}',[ProductsController::class,'destroy']);


