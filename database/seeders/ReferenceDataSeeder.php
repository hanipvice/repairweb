<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data acuan yang harus ada sebelum aplikasi bisa dipakai: daftar status,
 * kategori, merek dan tipe unit. Tanpa ini semua dropdown kosong dan
 * penyimpanan Check Book maupun Work Order tidak punya status yang valid.
 *
 * Id ditulis eksplisit dan wajib dipertahankan. Beberapa id dirujuk langsung
 * oleh kode dan oleh stored procedure get_availabletool, misalnya
 * repair_status_id 5 dan 6 pada WorkorderController serta nama_item_id 1 dan 2
 * pada tabel sendun.
 *
 * Memakai upsert sehingga aman dijalankan berulang kali: baris yang sudah ada
 * diperbarui, bukan diduplikasi.
 *
 * Diambil dari data acuan yang berjalan. Baris yang sudah dihapus lunak tidak
 * ikut, begitu juga tabel yang memuat data orang atau pelanggan.
 */
class ReferenceDataSeeder extends Seeder
{
    public function run()
    {
        foreach ($this->data() as $tabel => $baris) {
            DB::table($tabel)->upsert($baris, ['id']);

            $this->command->info(sprintf('%-22s %d baris', $tabel, count($baris)));
        }
    }

    private function data()
    {
        return [
            'positions' => [
                ['id' => 1, 'nama_jabatan' => 'Reciever, Preparer'],
                ['id' => 2, 'nama_jabatan' => 'Sales'],
                ['id' => 3, 'nama_jabatan' => 'Approval'],
            ],
            'brands' => [
                ['id' => 1, 'brand_name' => 'Viavi'],
                ['id' => 2, 'brand_name' => 'Sumitomo'],
                ['id' => 3, 'brand_name' => 'JetFiber'],
                ['id' => 4, 'brand_name' => 'Fitel'],
                ['id' => 5, 'brand_name' => 'JW Fiber Ranger'],
            ],
            'types' => [
                ['id' => 1, 'type_unit' => 'OTDR'],
                ['id' => 2, 'type_unit' => 'Splicer'],
                ['id' => 3, 'type_unit' => 'Fiber Microscope'],
                ['id' => 4, 'type_unit' => 'ONX-630'],
                ['id' => 5, 'type_unit' => 'JDSU HST-3000'],
                ['id' => 6, 'type_unit' => 'Smart Class Ethernet'],
                ['id' => 7, 'type_unit' => 'Fiber Cleaver'],
                ['id' => 8, 'type_unit' => 'JW3305A'],
                ['id' => 9, 'type_unit' => 'MTS-5800'],
                ['id' => 10, 'type_unit' => 'DSP-360'],
                ['id' => 11, 'type_unit' => 'MPOLS'],
            ],
            'repair_categories' => [
                ['id' => 1, 'category' => 'Light'],
                ['id' => 2, 'category' => 'Moderate'],
                ['id' => 3, 'category' => 'Heavy'],
            ],
            'repair_statuses' => [
                ['id' => 1, 'status' => 'Wait Approval', 'background_color' => '#ea9999', 'color' => '#000', 'repair_statusescol' => null],
                ['id' => 2, 'status' => 'On Progress by TME', 'background_color' => '#ffd966', 'color' => '#000', 'repair_statusescol' => null],
                ['id' => 3, 'status' => 'On Progress by Principal', 'background_color' => '#fff2cc', 'color' => '#000', 'repair_statusescol' => null],
                ['id' => 4, 'status' => 'Repair completed, not returned yet', 'background_color' => '#6aa84f', 'color' => '#000', 'repair_statusescol' => null],
                ['id' => 5, 'status' => 'Repair completed and returned', 'background_color' => '#b6d7a8', 'color' => '#000', 'repair_statusescol' => null],
                ['id' => 6, 'status' => 'Repair cancel', 'background_color' => '#ffffff', 'color' => '#000', 'repair_statusescol' => null],
                ['id' => 7, 'status' => 'Repair cancel and not returned yet', 'background_color' => '#ffffff', 'color' => '#ff005d', 'repair_statusescol' => null],
                ['id' => 8, 'status' => 'Repair cancel and returned', 'background_color' => '#ffffff', 'color' => '#6aa84f', 'repair_statusescol' => null],
                ['id' => 9, 'status' => 'Customer Request', 'background_color' => '#7e84f7', 'color' => '#000', 'repair_statusescol' => null],
            ],
            'work_order_statuses' => [
                ['id' => 1, 'status' => 'WO not created'],
                ['id' => 2, 'status' => 'WO created - wait approval'],
                ['id' => 3, 'status' => 'WO approved'],
                ['id' => 4, 'status' => 'WO approved - PO Already'],
                ['id' => 5, 'status' => 'No WO - FOC'],
                ['id' => 6, 'status' => 'No WO- Have PO already'],
                ['id' => 7, 'status' => 'Repair cancel'],
            ],
            'warranty_statuses' => [
                ['id' => 1, 'status' => 'Parts and Services'],
                ['id' => 2, 'status' => 'Parts Only'],
                ['id' => 3, 'status' => 'Service Only'],
                ['id' => 4, 'status' => 'Warranty Void'],
                ['id' => 5, 'status' => 'No Warranty'],
                ['id' => 6, 'status' => 'Under Warranty'],
            ],
            'payment_statuses' => [
                ['id' => 1, 'status' => 'Payment Completed'],
                ['id' => 2, 'status' => 'Wait Payment'],
                ['id' => 3, 'status' => 'Free of Charge'],
            ],
            'loan_statuses' => [
                ['id' => 1, 'status' => 'Belum Dikembalikan', 'background_color' => '#ea9999', 'color' => '#000'],
                ['id' => 2, 'status' => 'Sudah Dikembalikan', 'background_color' => '#6aa84f', 'color' => '#000'],
            ],
            'sendun_nama_item' => [
                ['id' => 1, 'nama_item' => 'SD-400S'],
                ['id' => 2, 'nama_item' => 'SD-600S'],
            ],
            'tumtec_nama_item' => [
                ['id' => 1, 'nama_item' => 'FST-16S'],
            ],
        ];
    }
}
