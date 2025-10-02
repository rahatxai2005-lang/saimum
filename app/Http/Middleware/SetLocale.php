<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if locale is set in session, otherwise use default
        $locale = Session::get('locale', config('app.locale', 'bn'));
        
        // Validate locale
        if (in_array($locale, ['bn', 'en'])) {
            App::setLocale($locale);
        } else {
            // Fallback to default locale if invalid
            $locale = config('app.locale', 'bn');
            App::setLocale($locale);
            // Also update session with valid locale
            Session::put('locale', $locale);
        }
        
        return $next($request);
    }
}