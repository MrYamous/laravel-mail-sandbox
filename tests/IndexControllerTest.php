<?php

use Yamous\MailSandbox\Models\SandboxMail;

it('shows index page without mails', function () {
    $response = $this->get('/sandbox-mails');

    $response->assertOk();
    $response->assertSee('No mail found');
});

it('shows a list in the index', function () {
    SandboxMail::create([
        'from' => 'alice@sandbox.com',
        'to' => ['bob@sandbox.com'],
        'subject' => 'First mail',
    ]);

    SandboxMail::create([
        'from' => 'alice@sandbox.com',
        'to' => ['carol@sandbox.com'],
        'subject' => 'Second mail',
    ]);

    $response = $this->get('/sandbox-mails');

    $response->assertOk();
    $response->assertSee('First mail');
    $response->assertSee('Second mail');
    $response->assertSee('bob@sandbox.com');
    $response->assertSee('carol@sandbox.com');
});
