<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $connection = config('admin.database.connection') ?: config('database.default');

        if (!Schema::connection($connection)->hasTable('web_forms')) {
            Schema::connection($connection)->create('web_forms', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->string('slug', 120)->unique();
                $table->text('fields')->nullable(); // JSON field definitions
                $table->string('success_message', 255)->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (!Schema::connection($connection)->hasTable('web_form_submissions')) {
            Schema::connection($connection)->create('web_form_submissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('form_id')->index();
                $table->longText('payload'); // JSON
                $table->string('status', 30)->default('new')->index();
                $table->string('ip', 45)->nullable()->index();
                $table->text('note')->nullable();
                $table->timestamps();
                $table->index('created_at');
            });
        }
    }

    public function down(): void
    {
        $connection = config('admin.database.connection') ?: config('database.default');
        Schema::connection($connection)->dropIfExists('web_form_submissions');
        Schema::connection($connection)->dropIfExists('web_forms');
    }
};
