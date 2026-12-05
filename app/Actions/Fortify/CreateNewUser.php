<?php

namespace App\Actions\Fortify;

use App\Enums\Role;
use App\Http\Requests\RegisterClientRequest;
use App\Models\User;
use App\Services\ClientOnboarding;
use App\Support\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    public function __construct(private ClientOnboarding $onboarding) {}

    /**
     * Registra una clienta: usuario + perfil Club Benya + código de referido + cupón BENYA10.
     *
     * @param  array<string, string>  $input
     *
     * @throws ValidationException
     */
    public function create(array $input): User
    {
        $input['phone'] = Phone::digits($input['phone'] ?? '');
        $input['referral_code'] = isset($input['referral_code']) && trim($input['referral_code']) !== ''
            ? Str::upper(trim($input['referral_code']))
            : null;

        $request = new RegisterClientRequest;

        Validator::make($input, $request->rules(), $request->messages(), $request->attributes())->validate();

        return DB::transaction(function () use ($input): User {
            $user = User::query()->create([
                'name' => trim($input['name']),
                'email' => Str::lower(trim($input['email'])),
                'phone' => Phone::normalize($input['phone']),
                'password' => $input['password'],
                'role' => Role::Client,
            ]);

            $this->onboarding->onboard($user, $input['referral_code']);

            return $user;
        });
    }
}
