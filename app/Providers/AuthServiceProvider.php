<?php

namespace App\Providers;

use App\Models\CourseAssignment;
use App\Models\Grade;
use App\Models\User;
use App\Policies\CourseAssignmentPolicy;
use App\Policies\GradePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        CourseAssignment::class => CourseAssignmentPolicy::class,
        Grade::class => GradePolicy::class,
    ];

    public function boot(): void
    {
        // Admins bypass every policy check.
        Gate::before(function (User $user) {
            return $user->isAdmin() ? true : null;
        });
    }
}
