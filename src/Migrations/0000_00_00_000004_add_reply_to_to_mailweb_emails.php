<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mailweb_emails', function (Blueprint $table) {
            $table->json('reply_to')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('mailweb_emails', function (Blueprint $table) {
            $table->dropColumn('reply_to');
        });
    }
};
