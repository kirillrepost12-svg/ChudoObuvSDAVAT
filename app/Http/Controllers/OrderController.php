<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->paginate(20);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
{
    // Обычный пользователь может смотреть только СВОИ заказы
    if (auth()->user()->role === 'user' && $order->user_id !== auth()->id()) {
        abort(403, 'Вы можете просматривать только свои заказы.');
    }

    $order->load('items.productSize.product', 'items.productSize.size');

    return view('orders.show', compact('order'));
}
    public function create()
    {
        $products = Product::with(['sizes' => function ($q) {
            $q->wherePivot('quantity', '>', 0);
        }])->get();

        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_surname'          => 'required|string|max:255',
            'client_name'             => 'required|string|max:255',
            'client_patronymic'       => 'nullable|string|max:255',
            'items'                   => 'required|array|min:1',
            'items.*.product_size_id' => 'required|exists:product_size,id',
            'items.*.quantity'        => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($data) {
            $order = Order::create([
                'user_id'           => auth()->id(),
                'client_surname'    => $data['client_surname'],
                'client_name'       => $data['client_name'],
                'client_patronymic' => $data['client_patronymic'] ?? null,
                'total'             => 0,
            ]);

            foreach ($data['items'] as $row) {
                $ps  = ProductSize::lockForUpdate()->findOrFail($row['product_size_id']);
                $qty = min((int) $row['quantity'], $ps->quantity);
                if ($qty < 1) {
                    continue;
                }

                $order->items()->create([
                    'product_size_id' => $ps->id,
                    'quantity'        => $qty,
                    'price'           => $ps->product->price,
                ]);

                $ps->decrement('quantity', $qty);
            }

            $order->recalcTotal();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Заказ создан');
    }

    public function edit(Order $order)
    {
        $order->load('items.productSize.product', 'items.productSize.size');
        $products = Product::with('sizes')->get();

        return view('orders.edit', compact('order', 'products'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'client_surname'    => 'required|string|max:255',
            'client_name'       => 'required|string|max:255',
            'client_patronymic' => 'nullable|string|max:255',
        ]);

        $order->update($data);
        $order->recalcTotal();

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Заказ обновлён');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            // Вернуть остатки на склад
            foreach ($order->items as $item) {
                $item->productSize()->increment('quantity', $item->quantity);
            }
            $order->delete();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Заказ удалён');
    }
}