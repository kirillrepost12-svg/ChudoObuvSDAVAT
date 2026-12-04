<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Создание нового заказа') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('orders.store') }}">
                    @csrf

                    <!-- Данные клиента -->
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Данные клиента</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Фамилия *</label>
                            <input type="text" name="client_surname" value="{{ old('client_surname') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('client_surname') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Имя *</label>
                            <input type="text" name="client_name" value="{{ old('client_name') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('client_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Отчество</label>
                            <input type="text" name="client_patronymic" value="{{ old('client_patronymic') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                    </div>

                    <!-- Товары -->
                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Состав заказа</h3>
                    
                    <div id="items-container" class="space-y-4">
                        <!-- Первая строка -->
                        <div class="flex flex-wrap gap-4 items-end item-row bg-gray-50 p-4 rounded-md border">
                            <div class="flex-grow">
                                <label class="block text-sm font-medium text-gray-700">Товар и размер</label>
                                <select name="items[0][product_size_id]" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">Выберите позицию</option>
                                    @foreach($products as $product)
                                        @foreach($product->sizes as $size)
                                            <option value="{{ $size->pivot->id }}">
                                                {{ $product->title }} (Размер: {{ $size->value }}) - {{ $product->price }} ₽
                                            </option>
                                        @endforeach
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-32">
                                <label class="block text-sm font-medium text-gray-700">Кол-во</label>
                                <input type="number" name="items[0][quantity]" value="1" min="1" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                            <button type="button" class="remove-btn text-red-500 font-bold px-2 py-2 hidden" onclick="this.closest('.item-row').remove()">✕</button>
                        </div>
                    </div>

                    <!-- Кнопка добавления строки -->
                    <div class="mt-4">
                        <button type="button" id="add-item-btn" class="text-blue-600 hover:underline font-medium text-sm">+ Добавить еще товар</button>
                    </div>

                    <!-- Кнопка отправки формы -->
                    <div class="mt-6 flex justify-end gap-4 border-t pt-4">
                        <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                            Отмена
                        </a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Создать заказ
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Скрипт для клонирования строк -->
    <script>
        document.getElementById('add-item-btn').addEventListener('click', function() {
            const container = document.getElementById('items-container');
            const row = container.querySelector('.item-row');
            const newRow = row.cloneNode(true);
            
            // Меняем индексы в name="items[X][...]"
            const index = container.querySelectorAll('.item-row').length;
            newRow.querySelectorAll('select, input').forEach(el => {
                el.name = el.name.replace(/items\[\d+\]/, `items[${index}]`);
                if(el.tagName === 'INPUT') el.value = 1; // сбрасываем количество
                if(el.tagName === 'SELECT') el.selectedIndex = 0; // сбрасываем выбор
            });

            // Показываем кнопку удаления у новой строки
            newRow.querySelector('.remove-btn').classList.remove('hidden');
            
            container.appendChild(newRow);
        });
    </script>
</x-app-layout>
