<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Filament\Resources\Sellers\SellerResource;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as Responsable;
use Filament\Facades\Filament;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements Responsable
{
    public function toResponse($request): RedirectResponse|Redirector
    {
        $user = Filament::auth()->user();

        if ($user instanceof User && $user->hasRole('seller')) {
            return redirect()->to(SellerResource::getUrl());
        }

        return redirect()->intended(Filament::getUrl());
    }
}
