<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редактирование заказа №') }} {{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('orders.update', $order) }}">
                    @csrf
                    @method('PATCH')

                    <!-- Данные клиента -->
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Данные клиента</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Фамилия *</label>
                            <input type="text" name="client_surname" value="{{ old('client_surname', $order->client_surname) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('client_surname') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Имя *</label>
                            <input type="text" name="client_name" value="{{ old('client_name', $order->client_name) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('client_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Отчество</label>
                            <input type="text" name="client_patronymic" value="{{ old('client_patronymic', $order->client_patronymic) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <!-- Состав заказа (только для чтения при редактировании) -->
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Состав заказа (не подлежит изменению)</h3>
                    <table class="w-full text-left mb-6">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Товар</th>
                                <th class="py-2">Размер</th>
                                <th class="py-2">Кол-во</th>
                                <th class="py-2">Цена</th>
                                <th class="py-2">Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr class="border-b">
                                    <td class="py-2">{{ $item->productSize->product->title }}</td>
                                    <td class="py-2">{{ $item->productSize->size->value }}</td>
                                    <td class="py-2">{{ $item->quantity }}</td>
                                    <td class="py-2">{{ number_format($item->price, 2, ',', ' ') }} ₽</td>
                                    <td class="py-2">{{ number_format($item->price * $item->quantity, 2, ',', ' ') }} ₽</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right font-bold py-2">Итого:</td>
                                <td class="font-bold py-2">{{ number_format($order->total, 2, ',', ' ') }} ₽</td>
                            </tr>
                        </tfoot>
                    </table>

                    <!-- Кнопки -->
                    <div class="mt-8 flex justify-between items-center">
                        <a href="{{ route('orders.index') }}" class="text-gray-600 hover:underline">Отмена</a>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                            Сохранить изменения
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>