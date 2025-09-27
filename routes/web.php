<?php

use Illuminate\Support\Facades\Route;
use Yamous\MailSandbox\Http\Controllers\SandboxMailIndexController;
use Yamous\MailSandbox\Http\Controllers\SandboxMailJsonController;

Route::prefix('sandbox-mails')->group(function () {
    Route::get('/', SandboxMailIndexController::class)->name('sandbox-mails.index');
    Route::get('/{mail}/json', SandboxMailJsonController::class)->name('sandbox-mails.json');
});