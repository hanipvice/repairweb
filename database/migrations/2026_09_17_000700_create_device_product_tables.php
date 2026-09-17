<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Dua puluh tabel katalog per tipe alat, masing-masing dipetakan oleh model
 * Product1 sampai Product20. Strukturnya hampir sama: inti berupa Incoming
 * Date, MERK, NAMA ITEM dan Serial Number, lalu kolom aksesori yang berbeda
 * per alat, ditutup PID, Delivery Date, Warranty Date dan MITRA.
 *
 * Nama tabel dan kolom memakai spasi serta huruf besar karena mengikuti
 * berkas Excel sumbernya; dipertahankan apa adanya supaya cocok dengan
 * $table dan $fillable pada model yang sudah ada.
 *
 * Spesifikasi di bawah dibangkitkan dari skema yang berjalan. Akhiran '?'
 * berarti nullable, awalan 'int:' berarti unsignedBigInteger. Kolom integer
 * yang tidak nullable memakai default 0, sesuai skema aslinya.
 */
class CreateDeviceProductTables extends Migration
{
    public function up()
    {
        foreach ($this->tabel() as $nama => $kolom) {
            Schema::create($nama, function (Blueprint $table) use ($kolom) {
                $table->id();

                foreach ($kolom as $spec) {
                    $nullable = substr($spec, -1) === '?';

                    if ($nullable) {
                        $spec = substr($spec, 0, -1);
                    }

                    if (strpos($spec, 'int:') === 0) {
                        $kol = $table->unsignedBigInteger(substr($spec, 4));

                        if (! $nullable) {
                            $kol->default(0);
                        }
                    } else {
                        $kol = $table->text($spec);
                    }

                    if ($nullable) {
                        $kol->nullable();
                    }
                }

                $table->timestamp('created_at')->nullable()->useCurrent();
                $table->timestamp('updated_at')->nullable()->useCurrent();
                $table->softDeletes();
            });
        }
    }

    public function down()
    {
        foreach (array_reverse(array_keys($this->tabel())) as $nama) {
            Schema::dropIfExists($nama);
        }
    }

    private function tabel()
    {
        return [
            'jw fiber ranger' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'jetfiber' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery', 'Fiber Cleaver FC-10', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            't-400s' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-15', 'Fiber Cleaver FC-5S', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            't-402s' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-17', 'Fiber Cleaver FC-7LS', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'z2c' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-16', 'Fiber Cleaver FC-6S', 'QR Code', 'SOC Holder?', 'FHS-SOC?', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'z1c' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-11', 'Fiber Cleaver FC-6S', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            't-82c' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-16', 'Fiber Cleaver FC-6RS', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            't-81c' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'AC Adapter', 'Battery BU-11', 'Fiber Cleaver FC-6S', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'smartotdr' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Dynamic Range', 'Serial Number', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'mts-series' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Module', 'Serial Number', 'SN Module', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'mts-5800' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Module', 'Serial Number', 'Adapter', 'Battery', 'Module TEM', 'Antena GPS TAOGLAS', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'onx-630' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Module', 'Adapter', 'Battery', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'otu-8k & 5k' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Module', 'SN Module / Switch (OSU)', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'lgx_box' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'dsp-360' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'olp-ls dkk' => ['Incoming Date', 'MERK', 'NAMA ITEM', 'Serial Number', 'Module Cap', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'sendun' => ['Incoming Date', 'MERK', 'int:nama_item_id?', 'Serial Number', 'AC Adapter', 'Battery', 'Fiber Cleaver', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'tumtec' => ['int:warranty_status_id', 'int:status_id', 'Incoming Date', 'MERK', 'int:nama_item_id?', 'Serial Number', 'AC Adapter', 'Battery', 'Fiber Cleaver', 'QR Code', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?'],
            'sfp' => ['Type', 'Rate', 'Wavelenght', 'Vendor', 'SN', 'PID?', 'Delivery Date?', 'Warranty Date?', 'MITRA?', 'Box'],
            'product_others' => ['MERK', 'NAMA ITEM', 'Serial Number', 'Warranty Date?', 'MITRA?'],
        ];
    }
}
