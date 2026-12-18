<?php

namespace App\Http\Middleware;

use App\Services\AdministratorClientAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdministratorClient
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, 401);

        $company = app(AdministratorClientAccess::class)->companyFor($user);
        abort_unless($company, 403, 'Akses hanya untuk administrator perusahaan dengan layanan aktif.');

        $request->attributes->set('client_company', $company);

        if ($company->status_operasional !== 'berjalan' && ! $request->routeIs('administrator_client.home')) {
            return redirect()->route('administrator_client.home');
        }

        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
