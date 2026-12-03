<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Size;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with([
            'sizes' => fn ($q) => $q->withPivot('quantity'),
        ]);

        // Поиск по названию
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }

        // Фильтр по категории
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Фильтр по размеру (товары, где есть этот размер в наличии)
        if ($request->filled('size')) {
            $query->whereHas('sizes', function ($q) use ($request) {
                $q->where('value', $request->input('size'))
                  ->where('product_size.quantity', '>', 0);
            });
        }

        // Сортировка
        $sort = $request->input('sort', 'title');
        if ($sort === 'price') {
            $query->orderBy('price', 'asc');
        } else {
            $query->orderBy('title', 'asc');
        }

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $sizes      = Size::orderBy('value')->get();

        return view('catalog.index', [
            'products'   => $products,
            'categories' => $categories,
            'sizes'      => $sizes,
        ]);
    }
}