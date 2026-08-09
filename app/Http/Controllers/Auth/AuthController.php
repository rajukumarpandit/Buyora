<?php

namespace App\Http\Controllers\Auth;

use App\Application\Auth\DTOs\LoginDTO;
use App\Application\Auth\DTOs\RegisterDTO;
use App\Application\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Show the login form.
     */
    public function showLogin(): View
    {
        return view('frontend.auth.login');
    }

    /**
     * Handle authentication attempt.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $dto = LoginDTO::fromArray($request->validated());
        $oldSessionId = $request->session()->getId();

        if ($this->authService->login($dto)) {
            app(\App\Application\Cart\Services\CartService::class)->mergeGuestCartIntoUserCart(auth()->user(), $oldSessionId);
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister(): View
    {
        return view('frontend.auth.register');
    }

    /**
     * Handle user registration.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $dto = RegisterDTO::fromArray($request->validated());
        $oldSessionId = $request->session()->getId();

        $this->authService->register($dto);

        app(\App\Application\Cart\Services\CartService::class)->mergeGuestCartIntoUserCart(auth()->user(), $oldSessionId);

        $request->session()->regenerate();

        return redirect('/')->with('success', 'Account created and logged in successfully!');
    }

    /**
     * Handle logout.
     */
    public function logout(): RedirectResponse
    {
        $this->authService->logout();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
