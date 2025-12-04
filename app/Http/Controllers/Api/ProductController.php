<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->with([
                'category:id,name,slug',
                'images' => fn ($q) => $q->orderBy('position')->orderByDesc('is_main'),
                'variants',
                'tags:id,name,slug',
            ])
            ->where('is_active', true);

        if ($categorySlug = $request->query('category')) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($tagSlug = $request->query('tag')) {
            $query->whereHas('tags', function ($q) use ($tagSlug) {
                $q->where('slug', $tagSlug);
            });
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($min = $request->query('min_price')) {
            $query->where('price', '>=', $min);
        }

        if ($max = $request->query('max_price')) {
            $query->where('price', '<=', $max);
        }

        $products = $query
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return response()->json($products);
    }

    public function show(string $slug)
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with([
                'category:id,name,slug',
                'images' => fn ($q) => $q->orderBy('position')->orderByDesc('is_main'),
                'variants',
                'attributes',
                'tags:id,name,slug',
            ])
            ->firstOrFail();

        return response()->json([
            'data' => $product,
        ]);
    }
}
