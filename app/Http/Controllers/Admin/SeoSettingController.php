<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoPage;
use App\Models\SeoSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SeoSettingController extends Controller
{
    private function pageDefinitions(): array
    {
        return [
            'home' => 'Home',
            'about' => 'About AQDesk',
            'how_it_works' => 'How It Works',
            'faqs' => 'FAQs',
            'contact' => 'Contact Us',
            'privacy' => 'Privacy Policy',
            'terms' => 'Terms & Conditions',
            'questions' => 'Questions',
            'events' => 'Events & Webinars',
            'podcasts' => 'Podcasts',
            'opportunities' => 'Opportunities',
            'announcements' => 'Announcements',
        ];
    }


    public function edit(): View
    {
        $setting = SeoSetting::query()->firstOrCreate(
            [],
            [
                'site_name' => 'AQDesk',
                'default_title' => 'AQDesk',
                'default_description' =>
                    'AQDesk is a community-driven platform for knowledge sharing, collaboration, educational content and professional opportunities.',
                'robots_index' => true,
                'robots_follow' => true,
                'twitter_card' => 'summary_large_image',
            ]
        );


        foreach ($this->pageDefinitions() as $key => $name) {

            SeoPage::query()->firstOrCreate(
                [
                    'page_key' => $key,
                ],
                [
                    'page_name' => $name,
                    'indexable' => true,
                ]
            );

        }


        $pages = SeoPage::query()
            ->whereIn(
                'page_key',
                array_keys($this->pageDefinitions())
            )
            ->get()
            ->keyBy('page_key');


        return view(
            'admin.settings.seo',
            [
                'setting' => $setting,
                'pages' => $pages,
                'pageDefinitions' => $this->pageDefinitions(),
            ]
        );
    }


    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Global SEO
            |--------------------------------------------------------------------------
            */

            'site_name' => [
                'required',
                'string',
                'max:100',
            ],

            'default_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'default_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'default_keywords' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'robots_index' => [
                'required',
                'boolean',
            ],

            'robots_follow' => [
                'required',
                'boolean',
            ],

            'twitter_card' => [
                'required',
                'in:summary,summary_large_image',
            ],

            'og_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],


            /*
            |--------------------------------------------------------------------------
            | Page SEO
            |--------------------------------------------------------------------------
            */

            'pages' => [
                'nullable',
                'array',
            ],

            'pages.*.meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'pages.*.meta_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'pages.*.meta_keywords' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'pages.*.indexable' => [
                'required',
                'boolean',
            ],
        ]);


        $setting = SeoSetting::query()->first()
            ?? new SeoSetting();


        $setting->site_name =
            $validated['site_name'];

        $setting->default_title =
            $validated['default_title'] ?? null;

        $setting->default_description =
            $validated['default_description'] ?? null;

        $setting->default_keywords =
            $validated['default_keywords'] ?? null;

        $setting->robots_index =
            (bool) $validated['robots_index'];

        $setting->robots_follow =
            (bool) $validated['robots_follow'];

        $setting->twitter_card =
            $validated['twitter_card'];


        /*
        |--------------------------------------------------------------------------
        | Open Graph Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('og_image')) {

            if (
                filled($setting->og_image_path)
                && Storage::disk('public')->exists(
                    $setting->og_image_path
                )
            ) {
                Storage::disk('public')->delete(
                    $setting->og_image_path
                );
            }


            $setting->og_image_path = $request
                ->file('og_image')
                ->store(
                    'seo',
                    'public'
                );
        }


        $setting->save();


        /*
        |--------------------------------------------------------------------------
        | Individual Page SEO
        |--------------------------------------------------------------------------
        */

        foreach ($this->pageDefinitions() as $key => $name) {

            $pageData =
                $validated['pages'][$key] ?? [];


            SeoPage::query()->updateOrCreate(
                [
                    'page_key' => $key,
                ],
                [
                    'page_name' => $name,

                    'meta_title' =>
                        $pageData['meta_title'] ?? null,

                    'meta_description' =>
                        $pageData['meta_description'] ?? null,

                    'meta_keywords' =>
                        $pageData['meta_keywords'] ?? null,

                    'indexable' =>
                        (bool) ($pageData['indexable'] ?? false),
                ]
            );

        }


        return redirect()
            ->route('admin.settings.seo.edit')
            ->with(
                'success',
                'SEO settings updated successfully.'
            );
    }


    public function removeOgImage(): RedirectResponse
    {
        $setting = SeoSetting::query()->first();


        if (
            ! $setting
            || blank($setting->og_image_path)
        ) {
            return back()->with(
                'success',
                'No custom Open Graph image is currently set.'
            );
        }


        if (
            Storage::disk('public')->exists(
                $setting->og_image_path
            )
        ) {
            Storage::disk('public')->delete(
                $setting->og_image_path
            );
        }


        $setting->og_image_path = null;
        $setting->save();


        return back()->with(
            'success',
            'Open Graph image removed successfully.'
        );
    }
}