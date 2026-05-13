<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserAccessLog;

class LogUserActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Track Login Activity specifically
        if ($request->is('login') && $request->isMethod('post') && Auth::check()) {
            $this->logActivity($request, 'Login');
        }
        // Track Logout
        elseif ($request->is('logout') && $request->isMethod('post')) {
            $this->logActivity($request, 'Logout');
        }
        // Track POST, PUT, PATCH, DELETE requests
        elseif (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE']) && Auth::check()) {
            if (!$request->is('login') && !$request->is('logout') && !str_contains($request->path(), 'list')) {
                $this->logActivity($request, 'Data Modification');
            }
        }

        return $response;
    }

    protected function logActivity(Request $request, $action)
    {
        if (Auth::check()) {
            UserAccessLog::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'method' => $request->method(),
                'path' => $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
        }
    }
}
