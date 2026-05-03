<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Вказуємо поля, які можна заповнювати (масове заповнення)
    protected $fillable = ['name'];

    /**
     * Зв'язок "Один до багатьох"
     * Одна категорія має багато турів
     */
    public function tours()
    {
        return $this->hasMany(Tour::class);
    }
}