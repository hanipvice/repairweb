<?php

namespace Tests\Feature;

use App\Http\Middleware\DenyViewerWrites;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

/**
 * Menguji kelas middleware secara langsung, bukan lewat routing, supaya tidak
 * ada satu pun baris data yang tersentuh. User dibuat di memori (tidak disimpan).
 */
class DenyViewerWritesTest extends TestCase
{
    /** Jalankan middleware dan kembalikan status HTTP-nya. */
    private function status($method, $uri, $role = null)
    {
        if ($role !== null) {
            $user = new User(['name' => 'uji', 'email' => 'uji@contoh.test', 'role' => $role]);
            $user->role = $role;
            $this->actingAs($user);
        }

        $lanjut = function () {
            return new Response('lolos', 200);
        };

        // abort() melempar HttpException; di aplikasi nyata exception handler
        // yang mengubahnya jadi respons 403. Di sini ditangkap manual.
        try {
            return (new DenyViewerWrites)->handle(Request::create($uri, $method), $lanjut)->getStatusCode();
        } catch (HttpException $e) {
            return $e->getStatusCode();
        }
    }

    /** @test */
    public function viewer_ditolak_saat_mengubah_data()
    {
        $jalurTulis = [
            ['POST', '/checkbook'], ['PUT', '/checkbook/1'], ['DELETE', '/checkbook/1'],
            ['POST', '/workorder'], ['PUT', '/workorder/1'],
            ['POST', '/product'], ['POST', '/importproduct'],
            ['POST', '/product1'], ['DELETE', '/product20/3'],
            ['POST', '/brand'], ['DELETE', '/officer/1'], ['PUT', '/part/2'],
            ['POST', '/loanbook'], ['DELETE', '/loandata/4'],
            ['POST', '/updatecheckbookwostatus'], ['POST', '/updateloanbookstatus'],
            ['POST', '/sendemail'], ['POST', '/sendloanstatusemail'],
        ];

        foreach ($jalurTulis as list($method, $uri)) {
            $this->assertSame(403, $this->status($method, $uri, 'viewer'), "$method $uri seharusnya ditolak");
        }
    }

    /** @test */
    public function viewer_tetap_bisa_memuat_tabel_dan_logout()
    {
        $jalurBaca = [
            '/checkbooklist', '/workorderlist', '/productlist', '/loanbooklist',
            '/loandatalist', '/repairstatusreportlist', '/loanstatusreportlist',
            '/product1list', '/product20list',
            '/user-access-log/data', '/user-management/data',
            '/getproductinformation', '/getproductinformationdetail',
            '/logout',
        ];

        foreach ($jalurBaca as $uri) {
            $this->assertSame(200, $this->status('POST', $uri, 'viewer'), "POST $uri seharusnya lolos");
        }
    }

    /** @test */
    public function administrator_tidak_terhalang()
    {
        $this->assertSame(200, $this->status('POST', '/checkbook', 'administrator'));
        $this->assertSame(200, $this->status('DELETE', '/checkbook/1', 'administrator'));
        $this->assertSame(200, $this->status('POST', '/importproduct', 'administrator'));
    }

    /** @test */
    public function staff_diizinkan_mengubah_data_operasional_dan_master()
    {
        $jalurTulis = [
            ['POST', '/checkbook'], ['PUT', '/checkbook/1'], ['DELETE', '/checkbook/1'],
            ['POST', '/workorder'], ['PUT', '/workorder/1'],
            ['POST', '/product'], ['POST', '/importproduct'],
            ['POST', '/product1'], ['DELETE', '/product20/3'],
            ['POST', '/brand'], ['DELETE', '/officer/1'], ['PUT', '/part/2'],
            ['POST', '/loanbook'], ['DELETE', '/loandata/4'],
            ['POST', '/updatecheckbookwostatus'], ['POST', '/updateloanbookstatus'],
            ['POST', '/sendemail'], ['POST', '/sendloanstatusemail'],
        ];

        foreach ($jalurTulis as list($method, $uri)) {
            $this->assertSame(200, $this->status($method, $uri, 'staff'), "$method $uri seharusnya diizinkan untuk staff");
        }
    }

    /** @test */
    public function jalur_publik_dan_permintaan_baca_tidak_tersentuh()
    {
        $this->assertSame(200, $this->status('POST', '/helpdesk', null));
        $this->assertSame(200, $this->status('POST', '/helpdesk2gcaptcha', null));
        $this->assertSame(200, $this->status('POST', '/login', null));
        $this->assertSame(200, $this->status('GET', '/checkbook', 'viewer'));
        $this->assertSame(200, $this->status('GET', '/home', 'viewer'));
    }

    /** @test */
    public function penolakan_lewat_ajax_dibalas_json_bukan_html()
    {
        $user = new User(['name' => 'uji', 'email' => 'uji@contoh.test']);
        $user->role = 'viewer';
        $this->actingAs($user);

        $request = Request::create('/checkbook', 'POST');
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        $respons = (new DenyViewerWrites)->handle($request, function () {
            return new Response('lolos', 200);
        });

        $this->assertSame(403, $respons->getStatusCode());
        $this->assertSame('application/json', $respons->headers->get('Content-Type'));
        $this->assertArrayHasKey('message', json_decode($respons->getContent(), true));
    }

    /** @test */
    public function role_tak_dikenal_ditolak_bukan_diloloskan()
    {
        $this->assertSame(403, $this->status('POST', '/checkbook', 'kurir'));
        $this->assertSame(403, $this->status('POST', '/sparepart/ambil', 'kurir'));
    }

    /** @test */
    public function teknisi_boleh_menulis_hanya_di_jalur_ambil_sparepart()
    {
        $this->assertSame(200, $this->status('POST', '/sparepart/ambil', 'teknisi'));
        $this->assertSame(200, $this->status('DELETE', '/sparepart/ambil/7', 'teknisi'));
    }

    /** @test */
    public function teknisi_ditolak_di_seluruh_jalur_tulis_lain()
    {
        $jalurTerlarang = [
            ['POST', '/checkbook'], ['PUT', '/checkbook/1'], ['DELETE', '/checkbook/1'],
            ['PUT', '/workorder/1'], ['POST', '/product'], ['POST', '/importproduct'],
            ['POST', '/brand'], ['DELETE', '/officer/1'],
            ['POST', '/sparepart/terima'], ['POST', '/sparepart/pesan'],
            ['POST', '/sparepart/keluar'], ['POST', '/sparepart/kembali'], ['PUT', '/sparepart/jenis/3/batas'],
            ['POST', '/sparepart/jenis'], ['PUT', '/sparepart/jenis/3'],
        ];

        foreach ($jalurTerlarang as list($method, $uri)) {
            $this->assertSame(403, $this->status($method, $uri, 'teknisi'), "$method $uri seharusnya ditolak");
        }
    }

    /** @test */
    public function viewer_tetap_ditolak_di_jalur_ambil_sparepart()
    {
        $this->assertSame(403, $this->status('POST', '/sparepart/ambil', 'viewer'));
    }
}
