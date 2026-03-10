<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{

public function index()
{
    $products = Product::latest()->get();

    return view('admin.products.index', compact('products'));
}


public function create()
{
    return view('admin.products.create');
}


public function store(Request $request)
{
    Product::create($request->all());

    return redirect('/admin/products');
}


public function edit(Product $product)
{
    return view('admin.products.edit', compact('product'));
}


public function update(Request $request, Product $product)
{
    $product->update($request->all());

    return redirect('/admin/products');
}


public function destroy(Product $product)
{
    $product->delete();

    return redirect('/admin/products');
}

}