<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switchLang($locale)
    {
        // Validate locale
        if (!in_array($locale, ['bn', 'en'])) {
            // Invalid locale
            if (request()->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid locale'
                ], 400);
            }
            
            return redirect()->back()->withErrors(['locale' => 'Invalid language selected']);
        }
        
        // Set session and app locale
        session()->put('locale', $locale);
        app()->setLocale($locale);
        
        // For AJAX requests, return JSON response
        if (request()->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'locale' => $locale,
                'message' => 'Language switched successfully'
            ]);
        }
        
        // For normal requests, redirect back
        return redirect()->back();
    }
    
    /**
     * Get current locale via AJAX
     */
    public function getCurrentLocale()
    {
        $locale = session()->get('locale', config('app.locale', 'bn'));
        
        return response()->json([
            'locale' => $locale
        ]);
    }
}