<?php

namespace App\Services;

use App\Models\SmtpSetting;
use Illuminate\Mail\MailManager;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SmtpConfigService
{
    public function current(): ?SmtpSetting
    {
        try {
            if (! Schema::hasTable('smtp_settings')) {
                return null;
            }

            return SmtpSetting::query()->first();
        } catch (Throwable $exception) {
            return null;
        }
    }

    public function apply(?SmtpSetting $setting = null): bool
    {
        try {
            $setting ??= $this->current();

            if (! $setting || ! $setting->enabled) {
                return false;
            }

            if (
                blank($setting->host)
                || blank($setting->port)
                || blank($setting->from_address)
            ) {
                return false;
            }

            $scheme = $setting->encryption === 'ssl'
                ? 'smtps'
                : 'smtp';

            $autoTls = $setting->encryption !== 'none';

            $requireTls = $setting->encryption === 'tls';

            config([
                'mail.default' => 'smtp',

                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.scheme' => $scheme,
                'mail.mailers.smtp.url' => null,
                'mail.mailers.smtp.host' => $setting->host,
                'mail.mailers.smtp.port' => (int) $setting->port,
                'mail.mailers.smtp.username' => filled($setting->username)
                    ? $setting->username
                    : null,
                'mail.mailers.smtp.password' => filled($setting->password)
                    ? $setting->password
                    : null,
                'mail.mailers.smtp.timeout' => 30,
                'mail.mailers.smtp.auto_tls' => $autoTls,
                'mail.mailers.smtp.require_tls' => $requireTls,

                'mail.from.address' => $setting->from_address,
                'mail.from.name' => $setting->from_name ?: config(
                    'app.name',
                    'AQDesk'
                ),
            ]);

            /*
             * MailManager caches resolved mailers.
             * Purging ensures newly saved SMTP settings
             * are used immediately.
             */
            app(MailManager::class)->purge('smtp');

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}