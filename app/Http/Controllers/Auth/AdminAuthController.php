<?php

namespace App\Http\Controllers\Auth;

use App\Application\Auth\DTOs\LoginDTO;
use App\Application\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Show the admin login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Handle authentication attempt for admin.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $dto = LoginDTO::fromArray($request->validated());

        if ($this->authService->login($dto)) {
            $request->session()->regenerate();
            // Admins should always go to the dashboard
            return redirect('/dashboard')->with('success', 'Admin logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}
