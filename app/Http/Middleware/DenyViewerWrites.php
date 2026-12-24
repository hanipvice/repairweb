<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Menolak setiap request yang mengubah data jika user bukan administrator atau
 * staff, kecuali teknisi di wilayah sempit miliknya (lihat $wilayahTeknisi).
 *
 * Middleware ini adalah penegak otorisasi yang sebenarnya. Atribut "disabled"
 * dan "pointer-events: none" yang dirakit di controller hanya mematikan tombol
 * di browser dan tidak menahan apa pun di sisi server.
 *
 * Sengaja memakai whitelist role yang diizinkan mengubah data (canModifyData),
 * bukan "adalah viewer": kalau suatu saat ada role baru, role itu ditolak
 * sampai ada yang sengaja memberi izin.
 */
class DenyViewerWrites
{
    /**
     * Endpoint POST yang sebenarnya operasi baca, bukan tulis.
     *
     * Aplikasi ini memakai DataTables server-side, sehingga pemuatan tabel dan
     * lookup dikirim lewat POST. Tanpa pengecualian ini seluruh grid akan kosong
     * untuk user viewer.
     */
    protected $bacaSaja = [
        '*list',
        '*/data',
        'getproductinformation',
        'getproductinformationdetail',
    ];

    /**
     * Endpoint yang tidak boleh ikut terkunci.
     *
     * 'logout' wajib ada di sini, kalau tidak viewer terkunci di dalam sesinya.
     * Jalur helpdesk bersifat publik dan tidak mengenal role sama sekali.
     */
    protected $dikecualikan = [
        'login',
        'logout',
        'helpdesk*',
        'reload-captcha*',
    ];

    /**
     * Satu-satunya jalur tulis yang boleh dipakai role di luar canModifyData.
     *
     * Sengaja sempit, hanya ambil dan batal ambil, dan bukan 'sparepart/*':
     * pesan, terima, keluar, dan batas minimum adalah urusan admin/staff. Route
     * role: di aplikasi ini cuma menjaga halaman form (GET), jadi daftar inilah
     * pagar yang sebenarnya. Route tulis baru tertutup untuk teknisi sampai ada
     * yang sengaja menambahkannya di sini.
     */
    protected $wilayahTeknisi = [
        'sparepart/ambil',
        'sparepart/ambil/*',
    ];

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $next($request);
        }

        if ($request->is(...$this->bacaSaja) || $request->is(...$this->dikecualikan)) {
            return $next($request);
        }

        // Tamu diurus oleh middleware 'auth' pada route masing-masing.
        if (Auth::check() && ! $this->bolehMenulis(Auth::user(), $request)) {
            return $this->tolak($request);
        }

        return $next($request);
    }

    /**
     * @param  \App\Models\User  $user
     * @param  \Illuminate\Http\Request  $request
     */
    protected function bolehMenulis(User $user, Request $request): bool
    {
        if ($user->canModifyData()) {
            return true;
        }

        return $request->is(...$this->wilayahTeknisi) && $user->canWriteStock();
    }

    /**
     * Sebagian besar aksi ubah data dikirim lewat AJAX, jadi balas JSON supaya
     * halaman tidak menerima HTML error di dalam handler success-nya.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    protected function tolak(Request $request)
    {
        $pesan = 'Akun Anda tidak memiliki izin untuk mengubah data.';

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json(['message' => $pesan], 403);
        }

        abort(403, $pesan);
    }
}
