<?php

namespace App\Http\Responses;

use App\Http\Responses\Concerns\RedirectsToCurrentTeam;
use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

class LoginResponse implements LoginResponseContract
{
    use RedirectsToCurrentTeam;

    public function toResponse($request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false], 200);
        }

        $destination = match ($request->input('role')) {
            'admin' => route('admin.dashboard'),
            'author' => route('author.dashboard'),
            default => $this->redirectPathForCurrentTeam($request, Fortify::redirects('login')),
        };

        return redirect()->intended($destination);
    }
}
