<?php

namespace App\Services;

use App\Models\ClientProfile;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Alta de clientas en Club Benya: perfil, código de referido, cupón de bienvenida y referidos.
 */
class ClientOnboarding
{
    public function onboard(User $user, ?string $referralCode = null): ClientProfile
    {
        return DB::transaction(function () use ($user, $referralCode): ClientProfile {
            $referrer = $referralCode
                ? ClientProfile::query()->where('referral_code', Str::upper(trim($referralCode)))->lockForUpdate()->first()
                : null;

            $profile = ClientProfile::query()->create([
                'user_id' => $user->id,
                'stamps' => 0,
                'referral_code' => $this->generateReferralCode($user->name),
                'referred_by' => $referrer?->user_id,
                'reminders_enabled' => true,
            ]);

            $welcome = config('benya.welcome_coupon');

            Coupon::query()->create([
                'user_id' => $user->id,
                'code' => $welcome['code'],
                'description' => $welcome['description'],
                'discount_type' => 'percent',
                'value' => $welcome['value'],
            ]);

            if ($referrer) {
                $referrer->increment('referrals_count');

                $referrerUser = $referrer->user;

                Coupon::query()->create([
                    'user_id' => $referrer->user_id,
                    'code' => 'AMIGA-'.$this->slugName($user->name),
                    'description' => '1 sesión extra por referir a '.$user->firstName(),
                    'discount_type' => 'session',
                    'value' => 1,
                ]);

                Coupon::query()->create([
                    'user_id' => $user->id,
                    'code' => 'AMIGA-'.$this->slugName($referrerUser->name),
                    'description' => '1 sesión extra por unirte con el código de '.$referrerUser->firstName(),
                    'discount_type' => 'session',
                    'value' => 1,
                ]);
            }

            return $profile;
        });
    }

    /**
     * {NOMBRE}-{3 caracteres}, único.
     */
    public function generateReferralCode(string $name): string
    {
        $base = $this->slugName($name) ?: 'BENYA';

        do {
            $code = $base.'-'.Str::upper(Str::random(3));
        } while (ClientProfile::query()->where('referral_code', $code)->exists());

        return $code;
    }

    private function slugName(string $name): string
    {
        $first = Str::before(trim($name), ' ') ?: $name;

        return Str::upper(preg_replace('/[^A-Za-z]/', '', Str::ascii($first)) ?? '');
    }
}
