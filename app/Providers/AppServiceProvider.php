<?php

namespace App\Providers;

use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');

        foreach (array_keys(Role::PERMISSIONS) as $permission) {
            Gate::define($permission, fn ($user) => $user->hasPermission($permission));
        }

        Blade::if('permission', function (string $permission) {
            return auth()->check() && auth()->user()->hasPermission($permission);
        });

        Blade::if('admin', fn () => auth()->check() && auth()->user()->isAdmin());
        Blade::if('approver', fn () => auth()->check() && auth()->user()->isApprover());
        Blade::if('requester', fn () => auth()->check() && auth()->user()->isRequester());

        View::composer('layouts.app', function ($view) {
            if (! auth()->check()) {
                return;
            }

            $user = auth()->user();
            $headerNotifications = $user->appNotifications()->latest()->limit(6)->get();
            $headerUnread = $user->unreadNotifications()->count();

            $view->with(compact('headerNotifications', 'headerUnread'));
        });
    }
}
