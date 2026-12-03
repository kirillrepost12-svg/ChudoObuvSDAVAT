<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Управление товарами') }}
            </h2>
            <a href="{{ route('admin.products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-sm">
                Добавить товар
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 mb-4 rounded-md">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-5">
                <div class="overflow-x-auto"><table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Фото</th>
                            <th class="py-2">Название</th>
                            <th class="py-2">Категория</th>
                            <th class="py-2">Цена</th>
                            <th class="py-2 text-right">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr class="border-b">
                                <td class="py-2">
                                    @if($product->image)
                                        <img src="{{ str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/' . $product->image) }}" class="w-16 h-16 object-cover rounded-md bg-gray-50">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-xs">Нет фото</div>
                                    @endif
                                </td>
                                <td class="py-2">{{ $product->title }}</td>
                                <td class="py-2">{{ $product->category->name }}</td>
                                <td class="py-2">{{ number_format($product->price, 2, ',', ' ') }} ₽</td>
                                <td class="py-2 text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-yellow-600 hover:underline mr-2">Изменить</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block" onsubmit="return confirm('Удалить товар?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table></div>
                <div class="mt-4">{{ $products->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>