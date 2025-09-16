<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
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
            if (Auth::guard($guard)->check()) {
                $user = Auth::user();
                
                // Redirect admin users to admin dashboard
                if ($user->user_type === 'admin') {
                    return redirect()->route('admin.dashboard');
                }
                
                // Map public routes to corresponding user pages
                $currentPath = $request->path();
                $routeMapping = [
                    '/' => 'user.homepage',
                    'aboutus' => 'user.aboutus',
                    'service' => 'user.services',
                    'branches' => 'user.branches',
                    'whyus' => 'user.whyus',
                    'privacy-policy' => 'user.privacy-policy',
                    'terms-conditions' => 'user.terms-conditions',
                    // List page mappings
                    'pampanga' => '/user-pampanga',
                    'sanrafael-baliuag' => '/user-sanrafael',
                    'baguio' => '/user-baguio',
                    'tagaytay' => '/user-tagaytay',
                    'bataan' => '/user-bataan',
                    'tarlac' => '/user-tarlac',
                    'launion' => '/user-launion',
                    'vigan' => '/user-vigan',
                    'dagupan' => '/user-dagupan',
                    'makati-mandaluyong' => '/user-makati',
                    'batangas' => '/user-batangas',
                    'laoag' => '/user-laoag',
                    'olongapo' => '/user-olongapo',
                    'malolos' => '/user-malolos',
                ];
                
                // Check if current path has a corresponding user page
                if (isset($routeMapping[$currentPath])) {
                    // For named routes, use route() method
                    if (strpos($routeMapping[$currentPath], '/') !== 0) {
                        return redirect()->route($routeMapping[$currentPath]);
                    }
                    // For direct URLs, use redirect() method
                    return redirect($routeMapping[$currentPath]);
                }
                
                // Default fallback to user homepage
                return redirect()->route('user.homepage');
            }
        }

        return $next($request);
    }
}
