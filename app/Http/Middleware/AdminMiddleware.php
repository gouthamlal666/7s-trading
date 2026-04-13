<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\RedirectResponse;
use Throwable;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        try {
            $adminUser = Auth::guard('admin')->user();

            // Backward compatibility: if admin is logged in via "web" guard, sync it to "admin" guard.
            if (! $adminUser && Auth::guard('web')->check()) {
                $webUser = Auth::guard('web')->user();
                if ($webUser && $webUser->is_admin) {
                    Auth::guard('admin')->loginUsingId($webUser->id);
                    $adminUser = User::find($webUser->id);
                }
            }

            if (! $adminUser) {
                return redirect()->route('admin.login');
            }

            if (! $adminUser->is_admin) {
                return redirect()->route('admin.login')
                    ->withErrors(['auth' => 'Access denied. Admin only area.']);
            }
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.login')
                ->withErrors(['auth' => 'Admin authentication service is temporarily unavailable.']);
        }

        return $next($request);
    }
}
