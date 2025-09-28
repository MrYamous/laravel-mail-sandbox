<?php

namespace Yamous\SandboxMail;

use Illuminate\Support\Carbon;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\MessageConverter;
use Yamous\MailSandbox\Models\SandboxMail;

final class SandboxMailTransport extends AbstractTransport
{
    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $to  = $email->getTo() ? array_map(fn($addr) => $addr->getAddress(), $email->getTo()) : [];
        $cc  = $email->getCc() ? array_map(fn($addr) => $addr->getAddress(), $email->getCc()) : [];
        $bcc = $email->getBcc() ? array_map(fn($addr) => $addr->getAddress(), $email->getBcc()) : [];

        SandboxMail::create([
            'from'      => $email->getFrom()[0]->getAddress() ?? null,
            'to'        => $to,
            'cc'        => $cc,
            'bcc'       => $bcc,
            'subject'   => $email->getSubject(),
            'body_html' => $email->getHtmlBody(),
            'body_text' => $email->getTextBody(),
            'sent_at'   => Carbon::now(),
        ]);
    }

    public function __toString(): string
    {
        return 'sandbox-mail';
    }
}
