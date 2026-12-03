<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session('cart', []);
        $items = ProductSize::with('product', 'size')
            ->whereIn('id', array_keys($cart))
            ->get();

        $total = $items->sum(function ($item) use ($cart) {
            return $item->product->price * ($cart[$item->id] ?? 0);
        });

        return view('cart.index', compact('items', 'cart', 'total'));
    }

    public function add(ProductSize $productSize)
    {
        if ($productSize->quantity < 1) {
            return back()->with('error', 'Нет в наличии');
        }

        $cart = session('cart', []);
        $current = $cart[$productSize->id] ?? 0;
        $cart[$productSize->id] = min($current + 1, $productSize->quantity);
        session(['cart' => $cart]);

        return back()->with('success', 'Добавлено в корзину');
    }

    public function remove(ProductSize $productSize)
    {
        $cart = session('cart', []);
        unset($cart[$productSize->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Удалено из корзины');
    }

    public function update(Request $request, ProductSize $productSize)
    {
        $qty = max(0, (int) $request->input('quantity', 0));

        $cart = session('cart', []);
        if ($qty === 0) {
            unset($cart[$productSize->id]);
        } else {
            $cart[$productSize->id] = min($qty, $productSize->quantity);
        }
        session(['cart' => $cart]);

        return back();
    }

    public function checkout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Корзина пуста');
        }

        $user = $request->user();

        DB::transaction(function () use ($cart, $user) {
            $order = Order::create([
                'user_id'           => $user->id,
                'client_surname'    => $user->surname ?? $user->name,
                'client_name'       => $user->name,
                'client_patronymic' => $user->patronymic,
                'total'             => 0,
            ]);

            foreach ($cart as $psId => $qty) {
                $ps = ProductSize::lockForUpdate()->find($psId);
                if (! $ps || $ps->quantity < $qty) {
                    abort(422, 'Недостаточно товара на складе');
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

        session()->forget('cart');

        return redirect()
            ->route('profile.orders')
            ->with('success', 'Заказ оформлен');
    }
}