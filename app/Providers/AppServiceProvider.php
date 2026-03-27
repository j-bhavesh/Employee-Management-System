<?php

namespace App\Providers;

use App\Models\Experience;
use App\Models\LeaveRequest;
use App\Models\Qualification;
use App\Models\User;
use App\Policies\ExperiencePolicy;
use App\Policies\LeaveRequestPolicy;
use App\Policies\QualificationPolicy;
use App\Policies\UserPolicy;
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
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(LeaveRequest::class, LeaveRequestPolicy::class);
        Gate::policy(Qualification::class, QualificationPolicy::class);
        Gate::policy(Experience::class, ExperiencePolicy::class);
    }
}
