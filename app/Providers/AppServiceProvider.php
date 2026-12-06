<?php

namespace App\Providers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('view-all-tasks', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('manage-task', function (User $user, Task $task): Response {
            return $user->isAdmin() || $user->id === $task->user_id
                ? Response::allow()
                : Response::deny('You are not allowed to manage this task.');
        });
    }
}
