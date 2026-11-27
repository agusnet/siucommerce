<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = $request->query('category');

        $featuredProducts = collect();
        if ($search === '' && ! $categorySlug) {
            $featuredProducts = Product::with('category')
                ->where('is_active', true)
                ->where('is_featured', true)
                ->latest('id')
                ->take(4)
                ->get();
        }

        $query = Product::with('category')
            ->where('is_active', true);

        if ($categorySlug) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->latest('id')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('store.index', compact(
            'products',
            'featuredProducts',
            'categories',
            'search',
            'categorySlug'
        ));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        return view('store.product', compact('product'));
    }
}
