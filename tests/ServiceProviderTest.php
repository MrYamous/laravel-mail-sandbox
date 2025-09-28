<?php

it('registers mailer in the config', function () {
    $mailerConfig = $this->app['config']->get('mail.mailers.sandbox-mail');

    expect($mailerConfig)->not()->toBeNull()
        ->and($mailerConfig['transport'])->toBe('sandbox-mail');
});

it('resolves the mailer', function () {
    $mailer = $this->app->make(Illuminate\Mail\MailManager::class)->mailer('sandbox-mail');

    expect($mailer)->not()->toBeNull();
});
