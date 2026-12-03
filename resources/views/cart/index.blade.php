<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Корзина') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 mb-4 rounded-md">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-4 mb-4 rounded-md">{{ session('error') }}</div>
            @endif

            @if($items->isEmpty())
                <div class="bg-white p-6 shadow-sm sm:rounded-lg text-center text-gray-600">
                    Ваша корзина пуста. <a href="{{ route('catalog') }}" class="text-blue-600 hover:underline">Перейти в каталог</a>.
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Товар</th>
                                <th class="py-2">Размер</th>
                                <th class="py-2">Количество</th>
                                <th class="py-2">Цена</th>
                                <th class="py-2">Сумма</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                @php $qty = $cart[$item->id] ?? 0; @endphp
                                <tr class="border-b">
                                    <td class="py-4">{{ $item->product->title }}</td>
                                    <td class="py-4">{{ $item->size->value }}</td>
                                    <td class="py-4">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $qty }}" min="0" max="{{ $item->quantity }}" class="w-16 border-gray-300 rounded-md shadow-sm">
                                            <button type="submit" class="text-sm text-blue-600 hover:underline">Обновить</button>
                                        </form>
                                    </td>
                                    <td class="py-4">{{ number_format($item->product->price, 2, ',', ' ') }} ₽</td>
                                    <td class="py-4">{{ number_format($item->product->price * $qty, 2, ',', ' ') }} ₽</td>
                                    <td class="py-4 text-right">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="py-4 text-right font-bold">Итого:</td>
                                <td colspan="2" class="py-4 font-bold">{{ number_format($total, 2, ',', ' ') }} ₽</td>
                            </tr>
                        </tfoot>
                    </table>

                    <form action="{{ route('cart.checkout') }}" method="POST" class="mt-6 text-right">
                        @csrf
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                            Оформить заказ
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>