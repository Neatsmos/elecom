<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next,$role): Response
    {
       if (!Auth::check())
        {
            return redirect('login');

        }
        $authUserRole = Auth::user()->role;
        // return $next($request);
        switch ($role) {
            case 'admin':
                if ($authUserRole == 0) {
                    return $next($request);
                }
                break;
            case 'vendor':
                if ($authUserRole == 1) {
                    return $next($request);
                }
                break;
            case 'user':// customer
                if ($authUserRole == 2) {
                    return $next($request);
                }
                break;
            // default:
            //     return redirect('login');
        }
        switch ($authUserRole) {
            case 0:
                return redirect('admin');
                break;
            case 1:
                return redirect('vendor');
                break;
            case 2:
                return redirect('dashboard');
                break;
            // default:
            //     return redirect('login');
        }
        return redirect('login'); //i want this instead of above Defaults
    }
}
