<?php

namespace Yamous\MailSandbox\Models;

use Illuminate\Database\Eloquent\Model;

class SandboxMail extends Model
{
    protected $table = 'sandbox_mails';

    public $timestamps = false;

    protected $fillable = [
        'from',
        'to',
        'cc',
        'bcc',
        'subject',
        'body_html',
        'body_text',
        'sent_at',
        'is_read',
    ];

    protected $casts = [
        'to'       => 'array',
        'cc'       => 'array',
        'bcc'      => 'array',
        'sent_at'  => 'datetime',
        'is_read'  => 'boolean',
    ];
}
