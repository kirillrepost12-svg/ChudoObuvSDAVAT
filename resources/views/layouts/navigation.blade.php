<nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex items-center">
                <!-- Логотип -->
                <a href="{{ route('catalog') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Чудо Обувь" class="h-12 w-auto object-contain">
                    <span class="font-bold text-2xl tracking-tight text-gray-900">Чудо Обувь</span>
                </a>
            </div>

            <!-- Меню (Desktop) -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('catalog') }}"
                   class="font-medium transition {{ request()->routeIs('catalog') ? 'text-primary' : 'text-gray-600 hover:text-primary' }}">
                    Каталог
                </a>

                @auth
                    @if(in_array(auth()->user()->role ?? null, ['manager', 'admin'], true))
                        <a href="{{ route('orders.index') }}"
                           class="font-medium transition {{ request()->routeIs('orders.*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }}">
                            Заказы
                        </a>
                    @endif

                    @if((auth()->user()->role ?? null) === 'admin')
                        <a href="{{ route('admin.products.index') }}"
                           class="font-medium transition {{ request()->routeIs('admin.*') ? 'text-primary' : 'text-gray-600 hover:text-primary' }}">
                            Товары (Админ)
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Правая часть (Корзина, Профиль) -->
            <div class="hidden md:flex items-center space-x-6">
                @auth
                    <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-primary transition p-2" aria-label="Корзина">
                        <i class="fa-solid fa-cart-shopping text-xl"></i>
                    </a>

                    <!-- Профиль Dropdown -->
                    <div class="relative group">
                        <button type="button" class="flex items-center gap-2 text-gray-700 hover:text-primary font-medium focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fa-regular fa-user text-sm"></i>
                            </div>
                            <span>{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </button>

                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 border border-gray-100">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Мой профиль</a>
                            <a href="{{ route('profile.orders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Мои заказы</a>
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Выйти</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-primary font-medium transition">Вход</a>
                    <a href="{{ route('register') }}" class="bg-primary text-white px-5 py-2.5 rounded-lg font-medium hover:bg-blue-700 transition shadow-md shadow-blue-500/30">Регистрация</a>
                @endauth
            </div>

            <!-- Мобильный гамбургер -->
            <div class="flex items-center md:hidden">
                <button id="mobile-menu-btn" type="button" aria-label="Открыть меню"
                        class="text-gray-600 hover:text-primary focus:outline-none p-2">
                    <i class="fa-solid fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Мобильное меню -->
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
        <div class="px-4 pt-2 pb-4 space-y-1">
            <a href="{{ route('catalog') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50">Каталог</a>
            @auth
                <a href="{{ route('cart.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50">Корзина</a>
                <a href="{{ route('profile.orders') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50">Мои заказы</a>
                @if(in_array(auth()->user()->role ?? null, ['manager', 'admin'], true))
                    <a href="{{ route('orders.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50">Заказы (Менеджер)</a>
                @endif
                @if((auth()->user()->role ?? null) === 'admin')
                    <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50">Товары (Админ)</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-red-600 hover:bg-red-50">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50">Вход</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-base font-medium text-primary hover:bg-gray-50">Регистрация</a>
            @endauth
        </div>
    </div>
</nav>

@push('scripts')
<script>
    (function () {
        var btn = document.getElementById('mobile-menu-btn');
        var menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', function () {
                menu.classList.toggle('hidden');
            });
        }
    })();
</script>
@endpush