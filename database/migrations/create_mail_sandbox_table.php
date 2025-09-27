<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

final class CreateMailBaseTable extends Migration
{
    public function up(): void
    {
        Schema::create('sandbox_mails', function (Blueprint $table): void {

            $table->bigIncrements('id');

            $table->string('from');
            $table->json('to');
            $table->json('cc')->nullable();
            $table->json('bcc')->nullable();

            $table->string('subject');
            $table->longText('body_html')->nullable();
            $table->longText('body_text')->nullable();

            $table->timestamp('sent_at')->nullable();
            $table->boolean('is_read')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mailbase_emails');
    }
}