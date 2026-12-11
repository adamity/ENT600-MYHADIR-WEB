<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // A deactivated user's existing app tokens stop working too, not just new logins.
        Sanctum::authenticateAccessTokensUsing(fn($token, bool $isValid) => $isValid && $token->tokenable->is_active);

        View::composer(
            ['components.layouts.base', 'components.layouts.app', 'auth.login', 'cards.print'],
            fn($view) => $view->with([
                'school' => Setting::valueOf('school_name', 'MyHadir'),
                'logo' => Setting::logoUrl(),
            ]),
        );
    }
}
