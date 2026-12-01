<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(1);

        return view('products', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('product_create', compact('categories'));
    }

    public function store(Request $request)
    {
        Product::create($request->all());

        return redirect()->route('product.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('product_edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        Product::findOrFail($id)->update($request->all());

        return redirect()->route('product.index');
    }

    public function destroy($id)
    {
        Product::destroy($id);

        return redirect()->route('product.index');
    }
}