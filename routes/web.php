<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/products",[App\Http\Controllers\ProductController::class,'index'])->name('product.index');

Route::get("/products/create",[App\Http\Controllers\ProductController::class,'create'])->name('product.create');
Route::post("/store",[App\Http\Controllers\ProductController::class,'store'])->name('product.store');
Route::get("product/{id}/edit",[App\Http\Controllers\ProductController::class,'edit'])->name('product.edit');
Route::post("product/{id}/update",[App\Http\Controllers\ProductController::class,'update'])->name('product.update');
Route::post("product/{id}/delete",[App\Http\Controllers\ProductController::class,'destroy'])->name('product.delete');

