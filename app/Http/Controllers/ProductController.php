<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $products = $query->latest()->paginate(15);
        $types    = Product::TYPES;

        return view('products.index', compact('products', 'types'));
    }

    public function create()
    {
        $types = Product::TYPES;
        return view('products.create', compact('types'));
    }

    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());
        return redirect()->route('products.index')
                         ->with('success', 'Product created successfully!');
    }

    public function show(Product $product)
    {
        $product->load('licences.client');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $types = Product::TYPES;
        return view('products.edit', compact('product', 'types'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return redirect()->route('products.index')
                         ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
                         ->with('success', 'Product deleted successfully!');
    }
}
