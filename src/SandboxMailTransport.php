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

        SandboxMail::create([
            'from'      => $email->getFrom()[0]->getAddress() ?? null,
            'to'        => collect($email->getTo())->pluck('address'),
            'cc'        => collect($email->getCc())->pluck('address'),
            'bcc'       => collect($email->getBcc())->pluck('address'),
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
