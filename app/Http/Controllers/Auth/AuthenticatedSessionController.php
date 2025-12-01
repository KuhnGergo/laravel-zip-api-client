<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     * This calls the separate API for authentication instead of using Laravel's built-in auth.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Call the external API login endpoint
        // Http::api() is a custom macro that likely adds the base API URL
        $response = Http::api()->post('/users/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $responseBody = json_decode($response->body());
            
            // Debug: Log the API response structure
            \Log::info('API Login Response:', ['body' => $responseBody]);
            
            // Check if we have user data in the response
            if (empty($responseBody->data) && empty($responseBody->user)) {
                return back()->withErrors([
                    'email' => $responseBody->message ?? 'Nincs felhasználói adat a válaszban.',
                ])->withInput($request->only('email'));
            }

            // Handle both possible response structures (data or user)
            $userData = $responseBody->data ?? $responseBody->user;
            
            // Store the API token and user data in the session
            // This token is used for subsequent API calls
            session([
                'api_token' => $userData->token ?? null,
                'user_name' => $userData->name ?? null,
                'user_email' => $userData->email ?? null,
            ]);

            return redirect()->intended('/');

        }
        
        // Log failed response for debugging
        \Log::error('API Login Failed:', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);
        
        return back()->withErrors([
            'email' => 'Hibás bejelentkezési adatok vagy az API nem elérhető.',
        ])->withInput($request->only('email'));
    }

    /**
     * Destroy an authenticated session (logout).
     * Clears the API token and user data from the session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Remove API authentication data from session
        session()->forget('api_token');
		session()->forget('user_name');
		session()->forget('user_email');
		
        return redirect('/');
    }

    
}
