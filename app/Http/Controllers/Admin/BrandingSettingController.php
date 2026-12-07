<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BrandingSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BrandingSettingController extends Controller
{
    public function edit(): View
    {
        $setting = BrandingSetting::query()->first();

        return view(
            'admin.settings.branding',
            compact('setting')
        );
    }


    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'logo' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'favicon' => [
                'nullable',
                'file',
                'mimes:png,ico,webp',
                'max:1024',
            ],
        ]);


        $setting = BrandingSetting::query()->first()
            ?? new BrandingSetting();


        /*
        |--------------------------------------------------------------------------
        | Logo Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {

            if (
                filled($setting->logo_path)
                && Storage::disk('public')->exists(
                    $setting->logo_path
                )
            ) {
                Storage::disk('public')->delete(
                    $setting->logo_path
                );
            }


            $setting->logo_path = $request
                ->file('logo')
                ->store(
                    'branding',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Favicon Upload
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('favicon')) {

            if (
                filled($setting->favicon_path)
                && Storage::disk('public')->exists(
                    $setting->favicon_path
                )
            ) {
                Storage::disk('public')->delete(
                    $setting->favicon_path
                );
            }


            $setting->favicon_path = $request
                ->file('favicon')
                ->store(
                    'branding',
                    'public'
                );
        }


        $setting->save();


        return redirect()
            ->route('admin.settings.branding.edit')
            ->with(
                'success',
                'Branding settings updated successfully.'
            );
    }


    public function removeLogo(): RedirectResponse
    {
        $setting = BrandingSetting::query()->first();

        if (! $setting || blank($setting->logo_path)) {
            return back()->with(
                'success',
                'No custom logo is currently set.'
            );
        }


        if (
            Storage::disk('public')->exists(
                $setting->logo_path
            )
        ) {
            Storage::disk('public')->delete(
                $setting->logo_path
            );
        }


        $setting->logo_path = null;
        $setting->save();


        return back()->with(
            'success',
            'Custom logo removed successfully.'
        );
    }


    public function removeFavicon(): RedirectResponse
    {
        $setting = BrandingSetting::query()->first();

        if (! $setting || blank($setting->favicon_path)) {
            return back()->with(
                'success',
                'No custom favicon is currently set.'
            );
        }


        if (
            Storage::disk('public')->exists(
                $setting->favicon_path
            )
        ) {
            Storage::disk('public')->delete(
                $setting->favicon_path
            );
        }


        $setting->favicon_path = null;
        $setting->save();


        return back()->with(
            'success',
            'Custom favicon removed successfully.'
        );
    }
}