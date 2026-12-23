<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyIntegrationToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.adhijasa_integration.token');
        $provided = (string) $request->bearerToken();

        if ($expected === '') {
            return response()->json(['message' => 'Integrasi belum dikonfigurasi pada server.'], 503);
        }

        if ($provided === '' || ! hash_equals($expected, $provided)) {
            return response()->json(['message' => 'Token integrasi tidak valid.'], 401);
        }

        return $next($request);
    }
}
