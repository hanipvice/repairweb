<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AllProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'idbrand' => 1,
            'Brand' => 'Viavi',
            'idproduct' => 1,
            'MERK' => 'Viavi',
            'NAMA ITEM' => 'OTDR Uji',
            'Serial Number' => $this->faker->unique()->numerify('SN-########'),
            'Warranty Date' => '15-Jun-2024',
            'MITRA' => 'Mitra Umum',
        ];
    }
}
