<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Редактирование товара: ') }} {{ $product->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Название *</label>
                            <input type="text" name="title" value="{{ old('title', $product->title) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Производитель *</label>
                            <input type="text" name="manufacturer" value="{{ old('manufacturer', $product->manufacturer) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('manufacturer') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Категория *</label>
                            <select name="category_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Цена (₽) *</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Изображение (оставь пустым, чтобы не менять)</label>
                            @if($product->image)
                                <img src="{{ str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/' . $product->image) }}" class="w-32 h-32 object-cover rounded mb-2">
                            @endif
                            <input type="file" name="image" class="mt-1 block w-full">
                            @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Состав</label>
                            <textarea name="composition" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('composition', $product->composition) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Описание</label>
                            <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    <h3 class="font-bold text-lg mb-4 border-b pb-2">Доступные размеры и остатки (шт.)</h3>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                        @foreach($sizes as $size)
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Размер {{ $size->value }}</label>
                                <input type="number" name="quantities[{{ $size->id }}]" value="{{ old('quantities.'.$size->id, $currentQuantities[$size->id] ?? 0) }}" min="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 flex justify-between items-center">
                        <a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:underline">Отмена</a>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                            Сохранить изменения
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>