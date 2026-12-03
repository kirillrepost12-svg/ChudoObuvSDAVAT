<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Size;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Создаем пользователей (Админ, Менеджер, Обычный юзер)
        User::create([
            'surname' => 'Иванов',
            'name' => 'Админ',
            'patronymic' => 'Иванович',
            'email' => 'admin@example.com',
            'phone' => '+79991112233',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'surname' => 'Петров',
            'name' => 'Менеджер',
            'patronymic' => 'Петрович',
            'email' => 'manager@example.com',
            'phone' => '+79994445566',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        User::create([
            'surname' => 'Сидоров',
            'name' => 'Клиент',
            'patronymic' => 'Сидорович',
            'email' => 'user@example.com',
            'phone' => '+79997778899',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Каталог из пяти моделей по исходным материалам задания.
        $sizes = collect(range(18, 53))->mapWithKeys(function ($value) {
            return [$value => Size::firstOrCreate(['value' => $value])];
        });

        $category = Category::firstOrCreate(['name' => 'Детская обувь'], ['subcategory' => 'Обувь']);

        $product = Product::create([
            'category_id' => $category->id,
            'manufacturer' => 'Малыш-Спорт',
            'title' => 'Кроссовки детские «Звёздочка» экокожа',
            'image' => 'images/products/IMG_KS_195217.png',
            'composition' => 'Верх — экокожа (полиуретан на хлопковой основе), подкладка — хлопок 100%, подошва — ПВХ',
            'description' => 'Кроссовки детские «Звёздочка» экокожа. Производитель: ООО «Малыш-Спорт», г. Смоленск',
            'price' => 2190.0,
        ]);
        $product->sizes()->attach($sizes[20]->id, ['quantity' => 20]);
        $product->sizes()->attach($sizes[21]->id, ['quantity' => 20]);
        $product->sizes()->attach($sizes[22]->id, ['quantity' => 20]);
        $product->sizes()->attach($sizes[23]->id, ['quantity' => 20]);
        $product->sizes()->attach($sizes[24]->id, ['quantity' => 20]);
        $product->sizes()->attach($sizes[25]->id, ['quantity' => 20]);

        $product = Product::create([
            'category_id' => $category->id,
            'manufacturer' => 'Топ-Топ',
            'title' => 'Кроссовки детские «Гонщик» экокожа',
            'image' => 'images/products/IMG_KS_195213.png',
            'composition' => 'Верх — экокожа (микрофибра), подкладка — текстиль сетчатый (полиэстер), подошва — термопластичная резина (ТЭП)',
            'description' => 'Кроссовки детские «Гонщик» экокожа. Производитель: Фабрика «Топ-Топ», г. Киров',
            'price' => 2490.0,
        ]);
        $product->sizes()->attach($sizes[33]->id, ['quantity' => 2]);
        $product->sizes()->attach($sizes[34]->id, ['quantity' => 2]);

        $product = Product::create([
            'category_id' => $category->id,
            'manufacturer' => 'Лапушка',
            'title' => 'Кроссовки детские «Радуга» экокожа перфорированная',
            'image' => 'images/products/IMG_KS_195222.png',
            'composition' => 'Верх — экокожа перфорированная, вставки — нейлон, стелька — ортопедическая с латексной подушкой, подошва — ЭВА',
            'description' => 'Кроссовки детские «Радуга» экокожа перфорированная. Производитель: ИП Смирнова Л.В. (бренд «Лапушка»), г. Вологда',
            'price' => 1990.0,
        ]);
        $product->sizes()->attach($sizes[19]->id, ['quantity' => 30]);
        $product->sizes()->attach($sizes[20]->id, ['quantity' => 30]);

        $product = Product::create([
            'category_id' => $category->id,
            'manufacturer' => 'Тёплые ножки',
            'title' => 'Сапожки детские «Снежинка» зимние на меху',
            'image' => 'images/products/IMG_KB_185501.png',
            'composition' => 'Верх — экокожа морозостойкая, утеплитель — искусственный мех (акрил 70%, полиэстер 30%), подкладка — флис, подошва — термоэластопласт (ТЭП)',
            'description' => 'Сапожки детские «Снежинка» зимние на меху. Производитель: ООО «Тёплые ножки», г. Новосибирск',
            'price' => 3490.0,
        ]);
        $product->sizes()->attach($sizes[19]->id, ['quantity' => 15]);
        $product->sizes()->attach($sizes[20]->id, ['quantity' => 15]);

        $product = Product::create([
            'category_id' => $category->id,
            'manufacturer' => 'Северята',
            'title' => 'Сапожки детские «Медвежонок» демисезонные непромокаемые',
            'image' => 'images/products/IMG_KB_164816.png',
            'composition' => 'Верх — плащёвая ткань с водоотталкивающей пропиткой (полиэстер 100%), отделка — экокожа, подкладка — микрофибра, мембрана — AirTex, подошва — резина',
            'description' => 'Сапожки детские «Медвежонок» демисезонные непромокаемые. Производитель: Компания «Северята», г. Архангельск',
            'price' => 3190.0,
        ]);
        $product->sizes()->attach($sizes[21]->id, ['quantity' => 5]);
        $product->sizes()->attach($sizes[22]->id, ['quantity' => 5]);
        $product->sizes()->attach($sizes[23]->id, ['quantity' => 5]);

        }
}
