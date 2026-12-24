<?php

namespace Tests\Feature;

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\LogUserActivity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    private function makeUser(string $role): User
    {
        $user = new User([
            'name' => 'Test ' . $role,
            'email' => $role . '@contoh.test',
            'role' => $role,
        ]);
        $user->id = 999;
        $user->role = $role;

        return $user;
    }

    private function checkRoleStatus(string $userRole, array $allowedRoles): int
    {
        $this->actingAs($this->makeUser($userRole));
        $request = Request::create('/test-role', 'GET');

        try {
            return (new CheckRole)->handle($request, function () {
                return new Response('ok', 200);
            }, ...$allowedRoles)->getStatusCode();
        } catch (HttpException $e) {
            return $e->getStatusCode();
        }
    }

    /** @test */
    public function helper_role_pada_model_user_bekerja_sesuai_role()
    {
        $admin = $this->makeUser('administrator');
        $this->assertTrue($admin->isAdministrator());
        $this->assertFalse($admin->isStaff());
        $this->assertFalse($admin->isViewer());
        $this->assertTrue($admin->canModifyData());

        $staff = $this->makeUser('staff');
        $this->assertFalse($staff->isAdministrator());
        $this->assertTrue($staff->isStaff());
        $this->assertFalse($staff->isViewer());
        $this->assertTrue($staff->canModifyData());

        $viewer = $this->makeUser('viewer');
        $this->assertFalse($viewer->isAdministrator());
        $this->assertFalse($viewer->isStaff());
        $this->assertTrue($viewer->isViewer());
        $this->assertFalse($viewer->canModifyData());

        $unknown = $this->makeUser('kurir');
        $this->assertFalse($unknown->canModifyData());
    }

    /** @test */
    public function teknisi_tidak_boleh_mengubah_data_umum_tapi_boleh_menulis_stok()
    {
        $teknisi = $this->makeUser('teknisi');
        $this->assertFalse($teknisi->canModifyData());
        $this->assertTrue($teknisi->canWriteStock());

        $this->assertTrue($this->makeUser('administrator')->canWriteStock());
        $this->assertTrue($this->makeUser('staff')->canWriteStock());
        $this->assertFalse($this->makeUser('viewer')->canWriteStock());
        $this->assertFalse($this->makeUser('kurir')->canWriteStock());
    }

    /** @test */
    public function middleware_check_role_menegakkan_izin_administrator_dan_staff()
    {
        $this->assertSame(200, $this->checkRoleStatus('administrator', ['administrator']));
        $this->assertSame(403, $this->checkRoleStatus('staff', ['administrator']));
        $this->assertSame(403, $this->checkRoleStatus('viewer', ['administrator']));

        $this->assertSame(200, $this->checkRoleStatus('administrator', ['administrator', 'staff']));
        $this->assertSame(200, $this->checkRoleStatus('staff', ['administrator', 'staff']));
        $this->assertSame(403, $this->checkRoleStatus('viewer', ['administrator', 'staff']));
    }

    /** @test */
    public function staff_dan_viewer_ditolak_di_route_user_management_dan_access_log()
    {
        $routes = [
            ['GET', '/user-management'],
            ['GET', '/user-management/create'],
            ['POST', '/user-management'],
            ['POST', '/user-management/data'],
            ['GET', '/user-access-log'],
            ['POST', '/user-access-log/data'],
        ];

        foreach (['staff', 'viewer'] as $role) {
            foreach ($routes as list($method, $uri)) {
                $response = $this->withoutMiddleware(LogUserActivity::class)
                    ->actingAs($this->makeUser($role))
                    ->call($method, $uri);
                $response->assertStatus(403);
            }
        }
    }

    /** @test */
    public function viewer_ditolak_403_pada_route_create_dan_edit_yang_dikunci()
    {
        $viewerBlockedRoutes = [
            '/checkbook/create',
            '/checkbook/edit/1',
            '/loandata/create',
            '/loandata/edit/1',
            '/loanbook/create',
            '/loanbook/edit/1',
            '/product/create',
            '/product/edit/1',
            '/sendunnamaitem/create',
            '/sendunnamaitem/edit/1',
            '/tumtecnamaitem/create',
            '/tumtecnamaitem/edit/1',
            '/product1/create',
            '/product1/edit/1',
            '/product20/create',
            '/product20/edit/1',
        ];

        $viewer = $this->makeUser('viewer');
        foreach ($viewerBlockedRoutes as $uri) {
            $this->actingAs($viewer)->get($uri)->assertStatus(403);
        }
    }

    /** @test */
    public function semua_route_product1_sampai_20_create_dan_edit_memiliki_middleware_administrator_dan_staff()
    {
        $routesByName = Route::getRoutes();

        for ($i = 1; $i <= 20; $i++) {
            foreach (["product{$i}.create", "product{$i}.edit"] as $name) {
                $route = $routesByName->getByName($name);
                $this->assertNotNull($route, "Route {$name} tidak ditemukan");
                $this->assertContains('role:administrator,staff', $route->gatherMiddleware(), "Route {$name} harus punya middleware role:administrator,staff");
            }
        }
    }
}
