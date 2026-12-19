<?php

namespace App\Http\Middleware;

use App\Services\AdministratorServeAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdministratorServe
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        abort_unless(
            app(AdministratorServeAccess::class)->allows($user->getAuthIdentifier()),
            403,
            'Akses hanya untuk administrator layanan.'
        );

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}