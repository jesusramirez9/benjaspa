<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tras iniciar sesión o registrarse: clienta → /mi-cuenta · staff/admin → /panel.
 */
class RoleRedirectResponse implements LoginResponse, RegisterResponse
{
    /**
     * @param  Request  $request
     */
    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false], 200);
        }

        $home = $request->user()->homePath();
        $intended = (string) $request->session()->pull('url.intended', '');

        // Solo respetamos la URL "intended" si pertenece al área del rol.
        $target = $intended !== '' && str_starts_with($intended, $home) ? $intended : $home;

        return redirect()->to($target);
    }
}
