<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Stored procedure yang dipanggil DashboardController lewat
 * DB::select('call get_availabletool()') untuk kartu ketersediaan alat.
 *
 * Diambil dari definisi yang berjalan, tanpa klausa DEFINER supaya tidak
 * terikat pada user root@localhost dan bisa dipasang di environment lain.
 */
class CreateGetAvailabletoolProcedure extends Migration
{
    public function up()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS get_availabletool');
        DB::unprepared(<<<'SQL'
CREATE PROCEDURE `get_availabletool`()
BEGIN
select 1 as id, 'Sumitomo (Fushion Splicer T-82C)' as product, 
(select count(*) from `t-82c` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `t-82c` where MITRA not like '%demo%') as total
union all
select 2 as id, 'Sumitomo (Fushion Splicer Z-2C)' as product, 
(select count(*) from `z2c` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `z2c` where MITRA not like '%demo%') as total
union all
select 3 as id, 'Sumitomo (Fushion Splicer T-400S)' as product, 
(select count(*) from `t-400s` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `t-400s` where MITRA not like '%demo%') as total
union all
select 4 as id, 'Jetfiber (Fushion Splicer H5)' as product, 
(select count(*) from `jetfiber` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `jetfiber` where MITRA not like '%demo%') as total
union all
select 5 as id, 'Viavi (SmartOTDR E100AS 30dB)' as product, 
(select count(*) from `smartotdr` where `NAMA ITEM` = 'E100AS' and `Dynamic Range` = '30 dB'and (MITRA = '\r' or MITRA = '' or MITRA is null)) as available,
(select count(*) from `smartotdr` where `NAMA ITEM` = 'E100AS' and `Dynamic Range` = '30 dB'and MITRA not like '%demo%') as total
union all
select 8 as id, 'JW Fiber Ranger' as product, 
(select count(*) from `jw fiber ranger` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `jw fiber ranger` where MITRA not like '%demo%') as total
union all
select 9 as id, 'MTS Series' as product, 
(select count(*) from `mts-series` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `mts-series` where MITRA not like '%demo%') as total
union all
select 10 as id, 'ONX Series' as product, 
(select count(*) from `onx-630` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `onx-630` where MITRA not like '%demo%') as total
union all
select 11 as id, 'MTS 5800' as product, 
(select count(*) from `mts-5800` where MITRA = '\r' or MITRA = '' or MITRA is null) as available,
(select count(*) from `mts-5800` where MITRA not like '%demo%') as total
union all
select 12 as id, 'Sendun (SD-400S)' as product, 
(select count(*) from `sendun` where nama_item_id = 1 and (MITRA = '\r' or MITRA = '' or MITRA is null)) as available,
(select count(*) from `sendun` where nama_item_id = 1 and (MITRA not like '%demo%')) as total
union all
select 13 as id, 'Sendun (SD-600S)' as product, 
(select count(*) from `sendun` where nama_item_id = 2 and (MITRA = '\r' or MITRA = '' or MITRA is null)) as available,
(select count(*) from `sendun` where nama_item_id = 2 and (MITRA not like '%demo%')) as total
union all
select 14 as id, 'Tumtec (FST-16S)' as product, 
(select count(*) from `tumtec` where nama_item_id = 1 and (MITRA = '\r' or MITRA = '' or MITRA is null)) as available,
(select count(*) from `tumtec` where nama_item_id = 1 and (MITRA not like '%demo%')) as total;
END
SQL
        );
    }

    public function down()
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS get_availabletool');
    }
}
