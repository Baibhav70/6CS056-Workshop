<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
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
        // One central rule for courses:
        // admin can manage any course, a user only their own
        Gate::define('manage-course', function (User $user, Course $course) {
            return $user->role === 'admin'
                || $user->id === $course->user_id;
        });
    }
}
