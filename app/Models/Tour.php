<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Це обов'язковий імпорт

class Tour extends Model
{
    use HasFactory;

    // Дозволяємо масове заповнення полів (відповідно до вашої БД)
    protected $fillable = ['title', 'description', 'price', 'image', 'category_id'];

    /**
     * Зв'язок з категорією
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}