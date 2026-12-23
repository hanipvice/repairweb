<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OfficerFactory extends Factory
{
    /**
     * Officer fiktif. position_id wajib diisi pemanggil.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'staff_name' => $this->faker->unique()->name(),
            'staff_email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
