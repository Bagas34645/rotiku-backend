<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * List active products, optionally filtered by name.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $products = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->latest()
            ->paginate(20);

        return ProductResource::collection($products);
    }

    /**
     * Show a single active product.
     */
    public function show(string $id): ProductResource
    {
        $product = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->find($id);

        if (! $product) {
            abort(404, 'Produk tidak ditemukan.');
        }

        return new ProductResource($product);
    }
}
