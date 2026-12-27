<?php

namespace App\Providers;

use App\Core\ServiceRegistrar;
use App\Models\ContentArticle;
use App\Models\ExamPreset;
use App\Policies\ContentArticlePolicy;
use App\Policies\ExamPresetPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        ServiceRegistrar::registerCoreBindings($this->app);
    }

    public function boot(): void
    {
        Gate::policy(ExamPreset::class, ExamPresetPolicy::class);
        Gate::policy(ContentArticle::class, ContentArticlePolicy::class);

        RateLimiter::for('tool-processing', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('payment-checkout', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip());
        });
    }
}
