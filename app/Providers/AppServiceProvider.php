<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Gate;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
        Event::listen(
            'portfolio.user.registered',
            function (User $user) {

                try {
                    app(EmailVerificationService::class)
                        ->send($user);

                    session()->flash(
                        'status',
                        'Verification code has been sent.'
                    );
                } catch (ValidationException $e) {

                    session()->flash(
                        'status',
                        $e->errors()['code'][0]
                    );
                }
            }
        );
        Gate::define(
            'manage-users',
            fn(User $user) =>
            $user->role === 'admin'
                && $user->is_active
                && $user->hasVerifiedEmail()
        );
        Gate::define(
            'moderate-students',
            fn(User $user) =>
            $user->role === 'admin'
                && $user->is_active
                && $user->hasVerifiedEmail()
        );

        RateLimiter::for('contact-form', function (Request $request) {
            return Limit::perMinutes(10, 2)
                ->by($request->ip());
        });

        RateLimiter::for('evaluation-form', function (Request $request) {
            return Limit::perMinutes(10, 2)
                ->by($request->ip());
        });
    }
}
