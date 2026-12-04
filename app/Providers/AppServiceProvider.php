<?php

namespace App\Providers;

use App\Models\Smtp;
use App\Models\SslCommerc;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Pagination\Paginator;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Blade::if('anycan', function (...$permissions) {
            $user = Auth::guard('admin')->user();
            foreach ($permissions as $permission) {
                if ($user && $user->can($permission)) {
                    return true;
                }
            }
            return false;
        });


        // SSLCommerz config load from DB
        $ssl = SslCommerc::first();

        if ($ssl) {
            config([
                'sslcommerz.store_id'       => $ssl->sslcz_store_id,
                'sslcommerz.store_password' => $ssl->sslcz_store_password,
                'sslcommerz.is_live'        => $ssl->sslcommerz_sandbox === 'live' ? true : false,
            ]);
        }

        // ✅ SMTP config load from DB (Admin → SMTP settings)
        // আগে ভুল config key (mail.mail_host ইত্যাদি) সেট হতো, তাই Laravel এগুলো কখনো ব্যবহার করত না।
        // এখন আসল key তে বসানো হচ্ছে — তবে শুধু তখনই, যখন সেটিং গুলো সত্যিকারের পূর্ণ (placeholder না)।
        $smtp = rescue(fn() => Smtp::first(), null, false);

        if ($smtp && $this->smtpLooksValid($smtp)) {
            $encryption = strtolower(trim((string) $smtp->mail_encryption));

            config([
                'mail.default'                 => 'smtp',
                'mail.mailers.smtp.host'       => trim($smtp->mail_host),
                'mail.mailers.smtp.port'       => (int) $smtp->mail_port,
                'mail.mailers.smtp.username'   => trim($smtp->mail_username),
                'mail.mailers.smtp.password'   => $smtp->mail_password,
                // ssl (465) হলে smtps, tls (587) হলে smtp + STARTTLS (Symfony নিজে করে)
                'mail.mailers.smtp.scheme'     => $encryption === 'ssl' || (int) $smtp->mail_port === 465 ? 'smtps' : 'smtp',
                'mail.from.address'            => filter_var($smtp->mail_from_address, FILTER_VALIDATE_EMAIL) ? $smtp->mail_from_address : trim($smtp->mail_username),
                'mail.from.name'               => $smtp->mail_from_name ?: config('app.name'),
            ]);
        }
        
        
        Paginator::useBootstrapFive();




    }

    // host এ '@' থাকলে / username বা password খালি থাকলে ধরে নেওয়া হয় সেটিং এখনো ঠিকমতো দেওয়া হয়নি
    private function smtpLooksValid(Smtp $smtp): bool
    {
        $host = trim((string) $smtp->mail_host);

        return $host !== ''
            && !str_contains($host, '@')
            && str_contains($host, '.')
            && (int) $smtp->mail_port > 0
            && trim((string) $smtp->mail_username) !== ''
            && trim((string) $smtp->mail_password) !== '';
    }
}
