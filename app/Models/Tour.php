<?php

namespace App\Models;

class Tour
{
    /**
     * Початкові дані (використовуються, якщо сесія порожня)
     */
    private static function initialData()
    {
        return [
            1 => [
                'name' => 'Відпустка в Єгипті', 
                'price' => 25000, 
                'country' => 'Єгипет', 
                'desc' => '7 ночей у готелі 5*, All Inclusive.',
                'long_description' => 'Неймовірна подорож до Шарм-ель-Шейху...'
            ],
            2 => [
                'name' => 'Weekend у Празі', 
                'price' => 12000, 
                'country' => 'Чехія', 
                'desc' => 'Екскурсійний тур на 3 дні.',
                'long_description' => 'Відкрийте для себе магію Праги...'
            ],
            3 => [
                'name' => 'Морський круїз', 
                'price' => 45000, 
                'country' => 'Італія', 
                'desc' => 'Подорож на лайнері преміум-класу.',
                'long_description' => 'Розкішний круїз Середземним морем...'
            ],
            4 => [
                'name' => 'Гірськолижна Туреччина', 
                'price' => 18000, 
                'country' => 'Туреччина', 
                'desc' => 'Активний відпочинок на схилах Ерзурума.',
                'long_description' => 'Зимовий відпочинок на курорті Паландокен...'
            ],
        ];
    }

    /**
     * Отримати всі тури (з сесії або початкові)
     */
    public static function all()
    {
        // Якщо в сесії ще немає турів, завантажуємо початкові
        if (!session()->has('tours')) {
            session(['tours' => self::initialData()]);
        }
        
        return session('tours');
    }
}