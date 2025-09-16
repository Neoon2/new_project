<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfGuest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (!Auth::guard($guard)->check()) {
                // Map user routes to corresponding public pages
                $currentPath = $request->path();
                $routeMapping = [
                    'user-homepage' => '/',
                    'user-aboutus' => '/aboutus',
                    'user-services' => '/service',
                    'user-branches' => '/branches',
                    'user-whyus' => '/whyus',
                    'user.privacy-policy' => '/privacy-policy',
                    'user.terms-conditions' => '/terms-conditions',
                    // List1 page mappings (user pages to public pages)
                    'user-pampanga' => '/pampanga',
                    'user-sanrafael' => '/sanrafael-baliuag',
                    'user-baguio' => '/baguio',
                    'user-tagaytay' => '/tagaytay',
                    'user-bataan' => '/bataan',
                    'user-tarlac' => '/tarlac',
                    'user-launion' => '/launion',
                    'user-vigan' => '/vigan',
                    'user-dagupan' => '/dagupan',
                    'user-makati' => '/makati-mandaluyong',
                    'user-batangas' => '/batangas',
                    'user-laoag' => '/laoag',
                    'user-olongapo' => '/olongapo',
                    'user-malolos' => '/malolos',
                ];
                
                // Check if current path has a corresponding public page
                if (isset($routeMapping[$currentPath])) {
                    return redirect($routeMapping[$currentPath]);
                }
                
                // Default fallback to homepage
                return redirect('/');
            }
        }

        return $next($request);
    }
}
