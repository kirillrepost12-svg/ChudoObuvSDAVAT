<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $sizes = Size::orderBy('value')->get();
        return view('admin.products.create', compact('categories', 'sizes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'manufacturer' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'composition' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quantities' => 'nullable|array', // Массив [size_id => quantity]
        ]);

        // Загрузка картинки
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        // Сохранение размеров и остатков
        if ($request->has('quantities')) {
            foreach ($request->quantities as $sizeId => $qty) {
                if ($qty > 0) {
                    $product->sizes()->attach($sizeId, ['quantity' => $qty]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Товар добавлен');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $sizes = Size::orderBy('value')->get();
        // Получаем текущие остатки товара: [size_id => quantity]
        $currentQuantities = $product->sizes->pluck('pivot.quantity', 'id')->toArray();
        
        return view('admin.products.edit', compact('product', 'categories', 'sizes', 'currentQuantities'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'manufacturer' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'composition' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quantities' => 'nullable|array',
        ]);

        // Обновление картинки
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Обновление остатков
        if ($request->has('quantities')) {
            $syncData = [];
            foreach ($request->quantities as $sizeId => $qty) {
                if ($qty > 0) {
                    $syncData[$sizeId] = ['quantity' => $qty];
                }
            }
            $product->sizes()->sync($syncData);
        } else {
            // Если все галочки сняты/количество 0 — отвязываем все размеры
            $product->sizes()->detach();
        }

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлен');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Товар удален');
    }

    // Метод show нам не нужен по ТЗ, но если Laravel ругается, оставь его пустым
    public function show(Product $product) { abort(404); }
}