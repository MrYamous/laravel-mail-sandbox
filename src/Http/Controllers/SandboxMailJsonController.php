<?php

namespace Yamous\MailSandbox\Http\Controllers;

use Yamous\MailSandbox\Models\SandboxMail;
use Illuminate\Support\Facades\Response;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\JsonResponse;

final class SandboxMailJsonController extends Controller
{
    public function __invoke(int $id): JsonResponse
    {
        $mail = SandboxMail::findOrFail($id)->markAsRead();
        return Response::json([
            'id'        => $mail->id,
            'subject'   => $mail->subject,
            'from'      => $mail->from,
            'to'        => $mail->to,
            'cc'        => $mail->cc,
            'bcc'       => $mail->bcc,
            'body_html' => $mail->body_html,
            'body_text' => $mail->body_text,
            'sent_at'   => $mail->sent_at,
            'is_read'   => $mail->is_read,
        ]);
    }
}
