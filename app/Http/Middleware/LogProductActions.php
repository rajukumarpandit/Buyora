<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class LogProductActions
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if ($request->is('products*')) {
            $user = $request->user();
            Log::channel('product')->info('Product route accessed', [
                'method'   => $request->method(),
                'path'     => $request->path(),
                'user_id'  => $user?->id,
                'ip'       => $request->ip(),
                'payload'  => $request->except(['password', 'password_confirmation']),
            ]);
        }

        return $response;
    }
}
