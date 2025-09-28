<?php

namespace Yamous\MailSandbox;

use Illuminate\Mail\MailManager;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Yamous\MailSandbox\SandboxMailTransport;

class MailSandboxServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app['config']->set('mail.mailers.sandbox-mail', [
            'transport' => 'sandbox-mail',
        ]);

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations/');
        $this->loadRoutesFrom(__DIR__. '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views/', 'sandbox-mails');

        $this->app->make(MailManager::class)->extend('sandbox-mail', function (): TransportInterface {
            return new SandboxMailTransport();
        });
    }
}
