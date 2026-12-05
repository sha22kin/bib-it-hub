<?php

namespace App\Providers;

use App\Models\BlogComment;
use App\Models\ContactMessage;
use App\Models\JobApplication;
use App\Support\PageContent;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteSettings::class);
        $this->app->singleton(PageContent::class);
    }

    public function boot(): void
    {
        // Site settings (name, logos, SEO, contact, socials) in every view.
        View::composer('*', fn ($view) => $view->with('site', app(SiteSettings::class)));
        // Editable page texts (Admin → Page content).
        View::composer('*', fn ($view) => $view->with('pc', app(PageContent::class)));

        // Badge counts for the admin sidebar and bell.
        View::composer('admin.layout', function ($view) {
            $view->with([
                'unreadMessages' => ContactMessage::whereNull('read_at')->count(),
                'unreadApplications' => JobApplication::whereNull('read_at')->count(),
                'pendingComments' => BlogComment::where('approved', false)->count(),
            ]);
        });
    }
}
