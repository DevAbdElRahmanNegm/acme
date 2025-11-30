<?php

namespace App\Providers;

use App\Models\Skill;
use App\Observers\SkillObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Skill::observe(SkillObserver::class);
    }
}
