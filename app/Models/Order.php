<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_surname',
        'client_name',
        'client_patronymic',
        'total',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Пересчитать итоговую сумму по заказу
    public function recalcTotal(): void
    {
        $this->total = $this->items()->sum(DB::raw('quantity * price'));
        $this->save();
    }
}