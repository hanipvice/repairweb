<?php

namespace Database\Factories;

use App\Models\AllProduct;
use App\Models\Officer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CheckBookFactory extends Factory
{
    /**
     * Id acuan (status, kategori, tipe, posisi) berasal dari ReferenceDataSeeder,
     * jadi seeder itu harus sudah jalan.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'checkbook_id' => $this->faker->unique()->numberBetween(10000, 99999),
            'check_in_date' => '15-Jun-2023',
            'pic_name' => 'Andi',
            'pic_no' => '0800000000',
            'battery_sn' => 'BAT-001',
            'adaptors' => 'Adaptor',
            'others' => 'Tas',
            'problem_desc' => 'Tidak menyala',
            'action_plan' => 'Periksa daya',
            'arccountsplicer' => '50',
            'target_date_completion' => '15-Jun-2023',
            'date_departure' => '15-Jun-2023',
            'date_arrival' => '15-Jun-2023',
            'proggress_remark' => 'Diproses',
            'actual_date_completion' => '15-Jun-2023',
            'check_out_date' => '15-Jun-2023',
            'work_order_approved_date' => '15-Jun-2023',
            'received_by_id' => Officer::factory()->state(['position_id' => 1]),
            'officer_id' => Officer::factory()->state(['position_id' => 2]),
            'product_id' => null,
            'allproduct_id' => AllProduct::factory(),
            'type_id' => 1,
            'warranty_status_id' => 1,
            'repair_category_id' => 1,
            'repair_status_id' => 1,
            'payment_status_id' => 1,
            'work_order_status_id' => 1,
        ];
    }
}
