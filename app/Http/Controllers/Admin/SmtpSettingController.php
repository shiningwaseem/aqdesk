<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmtpSetting;
use App\Services\SmtpConfigService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class SmtpSettingController extends Controller
{
    public function edit(): View
    {
        $setting = SmtpSetting::query()->first();

        $hasPassword = false;

        if ($setting) {
            try {
                $hasPassword = filled($setting->password);
            } catch (Throwable $exception) {
                $hasPassword = false;
            }
        }

        return view(
            'admin.settings.smtp',
            compact(
                'setting',
                'hasPassword'
            )
        );
    }


    public function update(
        Request $request,
        SmtpConfigService $smtpConfigService
    ): RedirectResponse {
        $validated = $request->validate([
            'enabled' => [
                'required',
                'boolean',
            ],

            'host' => [
                'nullable',
                'required_if:enabled,1',
                'string',
                'max:255',
            ],

            'port' => [
                'nullable',
                'required_if:enabled,1',
                'integer',
                'min:1',
                'max:65535',
            ],

            'encryption' => [
                'nullable',
                'required_if:enabled,1',
                'in:tls,ssl,none',
            ],

            'username' => [
                'nullable',
                'string',
                'max:255',
            ],

            'password' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'from_address' => [
                'nullable',
                'required_if:enabled,1',
                'email',
                'max:255',
            ],

            'from_name' => [
                'nullable',
                'required_if:enabled,1',
                'string',
                'max:255',
            ],
        ]);


        $setting = SmtpSetting::query()->first()
            ?? new SmtpSetting();


        $setting->enabled = (bool) $validated['enabled'];

        $setting->host = $validated['host'] ?? null;

        $setting->port = isset($validated['port'])
            ? (int) $validated['port']
            : 587;

        $setting->encryption =
            $validated['encryption'] ?? 'tls';

        $setting->username =
            $validated['username'] ?? null;

        /*
         * Blank password means:
         * keep the currently saved password.
         */
        if ($request->filled('password')) {
            $setting->password =
                $validated['password'];
        }

        $setting->from_address =
            $validated['from_address'] ?? null;

        $setting->from_name =
            $validated['from_name'] ?? null;

        $setting->save();


        /*
         * Apply immediately for the current request.
         */
        $smtpConfigService->apply($setting);


        return redirect()
            ->route('admin.settings.smtp.edit')
            ->with(
                'success',
                $setting->enabled
                    ? 'SMTP settings saved and enabled successfully.'
                    : 'SMTP settings saved. Admin SMTP is currently disabled.'
            );
    }


    public function test(
        Request $request,
        SmtpConfigService $smtpConfigService
    ): RedirectResponse {
        $validated = $request->validate([
            'test_email' => [
                'required',
                'email',
                'max:255',
            ],
        ]);


        $setting = SmtpSetting::query()->first();


        if (! $setting || ! $setting->enabled) {
            return back()
                ->withErrors([
                    'test_email' =>
                        'Enable and save SMTP settings before sending a test email.',
                ]);
        }


        if (! $smtpConfigService->apply($setting)) {
            return back()
                ->withErrors([
                    'test_email' =>
                        'The saved SMTP configuration could not be loaded.',
                ]);
        }


        try {
            Mail::raw(
                implode(PHP_EOL, [
                    'AQDesk SMTP Test',
                    '',
                    'This is a test email sent from the AQDesk Admin SMTP Settings page.',
                    '',
                    'If you received this message, your SMTP configuration is working correctly.',
                ]),
                function ($message) use ($validated) {
                    $message
                        ->to($validated['test_email'])
                        ->subject('AQDesk SMTP Test');
                }
            );


            return back()->with(
                'success',
                'Test email sent successfully to '
                . $validated['test_email']
                . '.'
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withErrors([
                    'test_email' =>
                        'Test email failed: '
                        . $exception->getMessage(),
                ]);
        }
    }
}