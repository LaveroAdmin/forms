<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connection = config('admin.database.connection') ?: config('database.default');
        $schema = Schema::connection($connection);

        if (!$schema->hasTable('web_form_submissions')) {
            return;
        }

        $schema->table('web_form_submissions', function (Blueprint $table) {
            try {
                $table->index(['form_id', 'status', 'created_at'], 'web_form_submissions_form_status_created_idx');
            } catch (\Throwable) {
                // Index already exists.
            }
        });
    }

    public function down(): void
    {
        $connection = config('admin.database.connection') ?: config('database.default');
        $schema = Schema::connection($connection);

        if (!$schema->hasTable('web_form_submissions')) {
            return;
        }

        $schema->table('web_form_submissions', function (Blueprint $table) {
            try {
                $table->dropIndex('web_form_submissions_form_status_created_idx');
            } catch (\Throwable) {
            }
        });
    }
};
