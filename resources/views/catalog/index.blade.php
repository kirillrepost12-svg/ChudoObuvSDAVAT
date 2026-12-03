<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Каталог обуви') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm">{{ session('success') }}</div>
            @endif

            <div class="flex flex-col lg:flex-row gap-8">

                <!-- Боковая панель фильтров (только для авторизованных) -->
                @auth
                <div class="w-full lg:w-1/4">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Фильтры</h3>
                        <form method="GET" action="{{ route('catalog') }}" class="space-y-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Поиск</label>
                                <div class="relative">
                                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Название..."
                                           class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Категория</label>
                                <select name="category" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <option value="">Все категории</option>
                                    @foreach(($categories ?? collect()) as $c)
                                        <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Размер</label>
                                <select name="size" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <option value="">Любой</option>
                                    @foreach(($sizes ?? collect()) as $s)
                                        <option value="{{ $s->value }}" @selected(request('size') == $s->value)>{{ $s->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Сортировка</label>
                                <select name="sort" class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                                    <option value="title" @selected(request('sort') === 'title')>По названию</option>
                                    <option value="price" @selected(request('sort') === 'price')>По цене</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-primary text-white py-2.5 rounded-lg font-medium hover:bg-blue-700 transition">Применить</button>
                            <a href="{{ route('catalog') }}" class="block text-center text-sm text-gray-500 hover:text-gray-800 mt-2">Сбросить фильтры</a>
                        </form>
                    </div>
                </div>
                @endauth

                <!-- Сетка товаров -->
                <div class="w-full {{ auth()->check() ? 'lg:w-3/4' : 'lg:w-full' }}">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @forelse($products as $product)
                            @php
                                $availableSizes = $product->sizes
                                    ->filter(fn ($s) => ($s->pivot->quantity ?? 0) > 0)
                                    ->values();
                                $availableTotal = $availableSizes->sum(fn ($s) => (int) ($s->pivot->quantity ?? 0));
                            @endphp

                            <div class="product-card rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow duration-300 flex flex-col group {{ $availableTotal <= 3 ? 'product-low-stock' : '' }}">
                                <!-- Картинка -->
                                <div class="relative h-56 bg-gray-50 overflow-hidden">
                                    @if($product->image)
                                        <img src="{{ str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/' . $product->image) }}"
                                             alt="{{ $product->title }}"
                                             class="w-full h-full object-contain p-3 group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="flex items-center justify-center h-full text-gray-400">
                                            <i class="fa-regular fa-image text-4xl"></i>
                                        </div>
                                    @endif
                                    <div class="absolute top-2 left-2 bg-white/90 backdrop-blur px-2 py-1 rounded text-xs font-bold text-gray-800">
                                        {{ $product->manufacturer }}
                                    </div>
                                </div>

                                <div class="p-5 flex-grow flex flex-col justify-between">
                                    <div>
                                        <h3 class="font-bold text-lg text-gray-900 line-clamp-2 leading-tight">{{ $product->title }}</h3>
                                        <p class="text-xl font-extrabold text-primary mt-2">{{ number_format($product->price, 0, '', ' ') }} ₽</p>
                                        <p class="mt-2 text-xs text-gray-500">В наличии: {{ $availableTotal }} пар</p>
                                    </div>

                                    @auth
                                        @if($availableSizes->count() > 0)
                                            <form action="{{ url('/cart/add/' . $availableSizes->first()->pivot->id) }}"
                                                  method="POST"
                                                  class="mt-4">
                                                @csrf
                                                <div class="flex flex-col gap-2">
                                                    <select class="w-full py-2 px-2 border border-gray-300 rounded-lg text-sm focus:ring-accent focus:border-accent"
                                                            onchange="this.form.action = '{{ url('/cart/add') }}/' + this.value">
                                                        @foreach($availableSizes as $size)
                                                            <option value="{{ $size->pivot->id }}">
                                                                Размер: {{ $size->value }} (в наличии)
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <button type="submit"
                                                            class="w-full bg-accent text-white py-2 rounded-lg font-medium hover:bg-orange-600 transition flex items-center justify-center gap-2 shadow-md shadow-orange-500/30">
                                                        <i class="fa-solid fa-cart-plus"></i> В корзину
                                                    </button>
                                                </div>
                                            </form>
                                        @else
                                            <div class="mt-4 text-center py-2 bg-gray-100 text-gray-500 rounded-lg text-sm font-medium">
                                                Нет в наличии
                                            </div>
                                        @endif
                                    @else
                                        <div class="mt-4 pt-4 border-t border-gray-100 text-center">
                                            <a href="{{ route('login') }}" class="text-sm font-medium text-primary hover:underline">Войдите, чтобы купить</a>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-gray-100">
                                <i class="fa-solid fa-box-open text-5xl text-gray-300 mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900">Товары не найдены</h3>
                                <p class="text-gray-500 mt-1">Попробуйте изменить параметры поиска.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>