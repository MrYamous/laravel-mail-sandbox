<?php

use Illuminate\Support\Facades\Mail;
use Yamous\MailSandbox\Models\SandboxMail;

it('stores mails with sandbox transport', function () {

    Mail::mailer('sandbox-mail')->raw('Hello world!', function ($msg) {
        $msg->from('alice@sandbox.com')
            ->to('bob@sandbox.com')
            ->subject('Test');
    });

    $mail = SandboxMail::first();

    expect($mail)->not()->toBeNull()
        ->and($mail->from)->toBe('alice@sandbox.com')
        ->and($mail->to)->toContain('bob@sandbox.com')
        ->and($mail->subject)->toBe('Test')
        ->and($mail->body_text)->toBe('Hello world!');
});

it('stores mails with multiple recipients', function () {

    Mail::mailer('sandbox-mail')->raw('Hello world!', function ($msg) {
        $msg->from('alice@sandbox.com')
            ->to(['bob@sandbox.com', 'carol@sandbox.com'])
            ->subject('Test multiple');
    });

    $mail = SandboxMail::first();

    expect($mail)->not()->toBeNull()
        ->and($mail->from)->toBe('alice@sandbox.com')
        ->and($mail->to)->toContain('bob@sandbox.com')
        ->and($mail->to)->toContain('carol@sandbox.com')
        ->and($mail->subject)->toBe('Test multiple')
        ->and($mail->body_text)->toBe('Hello world!');
});

it('stores mails with multiple cc recipients', function () {
    Mail::mailer('sandbox-mail')->raw('Hello world!', function ($msg) {
        $msg->from('alice@sandbox.com')
            ->to('bob@sandbox.com')
            ->cc(['carol@sandbox.com', 'dave@sandbox.com'])
            ->subject('Test CC');
    });

    $mail = SandboxMail::first();

    expect($mail)->not()->toBeNull()
        ->and($mail->cc)->toContain('carol@sandbox.com')
        ->and($mail->cc)->toContain('dave@sandbox.com');
});

it('stores mails with multiple bcc recipients', function () {
    Mail::mailer('sandbox-mail')->raw('Hello world!', function ($msg) {
        $msg->from('alice@sandbox.com')
            ->to('bob@sandbox.com')
            ->bcc(['carol@sandbox.com', 'dave@sandbox.com'])
            ->subject('Test BCC');
    });

    $mail = SandboxMail::first();

    expect($mail)->not()->toBeNull()
        ->and($mail->bcc)->toContain('carol@sandbox.com')
        ->and($mail->bcc)->toContain('dave@sandbox.com');
});

it('stores mails with both HTML and plain text bodies', function () {

    Mail::mailer('sandbox-mail')->html('<p>Hello HTML</p>', function ($msg) {
        $msg->from('alice@sandbox.com')
            ->to('bob@sandbox.com')
            ->subject('Test body');
    });

    $mail = SandboxMail::first();
    $mail->update(['body_text' => 'Hello Text']);

    $mail->refresh();

    expect($mail)->not()->toBeNull()
        ->and($mail->body_html)->toBe('<p>Hello HTML</p>')
        ->and($mail->body_text)->toBe('Hello Text');
});