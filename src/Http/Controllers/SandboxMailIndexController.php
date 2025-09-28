<?php

namespace Yamous\MailSandbox\Http\Controllers;

use Yamous\MailSandbox\Models\SandboxMail;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;
use Illuminate\Routing\Controller;

final class SandboxMailIndexController extends Controller
{
    public function __invoke(): ViewContract
    {
        $mails = SandboxMail::orderByDesc('sent_at')->paginate(20);
        $selected = null;

        return View::make('sandbox-mails::index', compact('mails', 'selected'));
    }
}
