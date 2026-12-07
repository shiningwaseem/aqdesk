<?php

namespace App\Providers;

use App\Models\BrandingSetting;
use App\Models\SeoPage;
use App\Models\SeoSetting;
use App\Services\SmtpConfigService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(
        SmtpConfigService $smtpConfigService
    ): void {
        Paginator::useBootstrapFive();


        /*
        |--------------------------------------------------------------------------
        | Admin SMTP Configuration
        |--------------------------------------------------------------------------
        */

        $smtpConfigService->apply();


        /*
        |--------------------------------------------------------------------------
        | Global Branding Configuration
        |--------------------------------------------------------------------------
        */

        $brandingSetting = null;

        try {

            if (Schema::hasTable('branding_settings')) {

                $brandingSetting = BrandingSetting::query()
                    ->first();

            }

        } catch (Throwable $exception) {

            $brandingSetting = null;

        }


        /*
        |--------------------------------------------------------------------------
        | Global SEO Configuration
        |--------------------------------------------------------------------------
        */

        $seoSetting = null;

        $seoPages = collect();

        try {

            if (Schema::hasTable('seo_settings')) {

                $seoSetting = SeoSetting::query()
                    ->first();

            }


            if (Schema::hasTable('seo_pages')) {

                $seoPages = SeoPage::query()
                    ->get()
                    ->keyBy('page_key');

            }

        } catch (Throwable $exception) {

            $seoSetting = null;
            $seoPages = collect();

        }


        /*
        |--------------------------------------------------------------------------
        | Shared View Data
        |--------------------------------------------------------------------------
        */

        View::share([
            'brandingSetting' => $brandingSetting,
            'seoSetting' => $seoSetting,
            'seoPages' => $seoPages,
        ]);
    }
}