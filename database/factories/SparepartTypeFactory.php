<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SparepartTypeFactory extends Factory
{
    /**
     * Jenis part fiktif. batas_minimum sengaja kosong secara bawaan.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nama' => 'Part Uji ' . $this->faker->unique()->numerify('######'),
            'brand_id' => null,
            'model_cocok' => null,
            'berseri' => $this->faker->boolean(),
            'batas_minimum' => null,
        ];
    }
}
