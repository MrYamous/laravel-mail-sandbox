<?php

use Yamous\MailSandbox\Models\SandboxMail;

it('returns all fields', function () {
    $mail = SandboxMail::create([
        'from' => 'alice@sandbox.com',
        'to' => ['bob@sandbox.com'],
        'cc' => ['carol@sandbox.com'],
        'bcc' => ['dave@sandbox.com'],
        'subject' => 'Test JSON',
        'body_html' => '<p>Hello</p>',
        'body_text' => 'Hello',
        'sent_at' => now(),
        'is_read' => false,
    ]);

    $response = $this->get("/sandbox-mails/{$mail->id}/json");

    $response->assertOk()
        ->assertJson([
            'id' => $mail->id,
            'from' => 'alice@sandbox.com',
            'to' => ['bob@sandbox.com'],
            'cc' => ['carol@sandbox.com'],
            'bcc' => ['dave@sandbox.com'],
            'subject' => 'Test JSON',
            'body_html' => '<p>Hello</p>',
            'body_text' => 'Hello',
            'is_read' => true,
        ]);
});

it('returns 404 when mail does not exist', function () {
    $this->get('/sandbox-mails/9999/json')->assertNotFound();
});

it('handles multiple recipients', function () {
    $mail = SandboxMail::create([
        'from' => 'alice@sandbox.com',
        'to' => ['bob@sandbox.com', 'carol@sandbox.com'],
        'subject' => 'Multiple To',
        'body_text' => 'Hello everyone',
    ]);

    $response = $this->get("/sandbox-mails/{$mail->id}/json");

    $response->assertOk()
        ->assertJson([
            'to' => ['bob@sandbox.com', 'carol@sandbox.com'],
        ]);
});
