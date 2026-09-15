<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            return Cache::remember("setting.{$key}", 3600, function () use ($key, $default) {
                return static::query()->where('key', $key)->value('value') ?? $default;
            });
        } catch (\Throwable $e) {
            return static::query()->where('key', $key)->value('value') ?? $default;
        }
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        try { Cache::forget("setting.{$key}"); } catch (\Throwable $e) {}
    }

    public static function getBankDetails(): array
    {
        return [
            'bank_name' => static::get('bank_name', 'HBL — Habib Bank Limited'),
            'account_title' => static::get('account_title', 'DigiVault Digital Products'),
            'account_number' => static::get('account_number', '1234-5678901-23'),
            'iban' => static::get('iban', 'PK36HABB0012345678901234'),
            'branch_code' => static::get('branch_code', '1234'),
            'whatsapp' => static::get('whatsapp', '+92 300 1234567'),
            'support_email' => static::get('support_email', 'support@digivault.com'),
        ];
    }

    public static function siteName(): string
    {
        return (string) static::get('site_name', 'SourceWrap');
    }

    public static function siteLogo(): ?string
    {
        $logo = static::get('site_logo');
        return $logo ? asset('storage/'.$logo) : null;
    }

    public static function applyMailConfig(): void
    {
        $host = static::get('mail_host');
        if (!$host) return;

        Config::set('mail.default', static::get('mail_mailer', 'smtp'));
        Config::set('mail.mailers.smtp.host', $host);
        Config::set('mail.mailers.smtp.port', (int) static::get('mail_port', 587));
        Config::set('mail.mailers.smtp.username', static::get('mail_username'));
        Config::set('mail.mailers.smtp.password', static::get('mail_password'));
        Config::set('mail.mailers.smtp.encryption', static::get('mail_encryption', 'tls') ?: null);
        Config::set('mail.from.address', static::get('mail_from_address', 'noreply@example.com'));
        Config::set('mail.from.name', static::get('mail_from_name', static::siteName()));
    }
}
