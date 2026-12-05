<?php

namespace App\Providers;

use App\Contracts\WhatsAppSender;
use App\Models\User;
use App\Services\WhatsApp\LinkWhatsAppSender;
use App\Services\WhatsApp\MetaCloudWhatsAppSender;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Canal de WhatsApp intercambiable: "link" (wa.me, sin API) o "meta" (Cloud API).
        $this->app->bind(WhatsAppSender::class, function () {
            $config = config('benya.whatsapp');

            if ($config['driver'] === 'meta' && $config['meta']['token'] && $config['meta']['phone_number_id']) {
                return new MetaCloudWhatsAppSender(
                    $config['meta']['token'],
                    $config['meta']['phone_number_id'],
                    $config['meta']['version'],
                );
            }

            return new LinkWhatsAppSender;
        });
    }

    public function boot(): void
    {
        $this->configureDefaults();

        Gate::define('access-panel', fn (User $user) => $user->isStaff());
        Gate::define('manage-site', fn (User $user) => $user->isAdmin());
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);
        Carbon::setLocale('es');
        CarbonImmutable::setLocale('es');

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(8)->letters()->numbers()->uncompromised()
            : null,
        );
    }
}
