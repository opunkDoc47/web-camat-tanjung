<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\CompanyProfile;
use App\Models\Profile;
use App\Http\View\Composers\AdminViewComposer;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        View::composer(['frontend.includes.navbar', 'frontend.includes.footer'], function ($view) {
            $companyProfile = CompanyProfile::first();
            $profiles = Profile::all();
            $view->with(compact('companyProfile', 'profiles'));
        });
        
        // Admin view composers
        View::composer('admin.*', AdminViewComposer::class);
    }
}