<?php

namespace Database\Factories;

use App\Models\SparepartType;
use App\Support\Sparepart\StatusUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

class SparepartUnitFactory extends Factory
{
    /**
     * Unit yang ada di lemari, tanpa nomor seri.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'sparepart_type_id' => SparepartType::factory(),
            'serial' => null,
            'status' => StatusUnit::DI_LEMARI,
        ];
    }
}
