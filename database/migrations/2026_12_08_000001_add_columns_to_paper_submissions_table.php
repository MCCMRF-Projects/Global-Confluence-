<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paper_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('paper_submissions', 'title')) {
                $table->string('title')->nullable()->after('id');
            }
            if (!Schema::hasColumn('paper_submissions', 'name')) {
                $table->string('name')->nullable()->after('title');
            }
            if (!Schema::hasColumn('paper_submissions', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
            if (!Schema::hasColumn('paper_submissions', 'contact_number')) {
                $table->string('contact_number')->nullable()->after('email');
            }
            if (!Schema::hasColumn('paper_submissions', 'organization')) {
                $table->string('organization')->nullable()->after('contact_number');
            }
            if (!Schema::hasColumn('paper_submissions', 'country')) {
                $table->string('country')->nullable()->after('organization');
            }
            if (!Schema::hasColumn('paper_submissions', 'interested_in')) {
                $table->string('interested_in')->nullable()->after('country');
            }
            if (!Schema::hasColumn('paper_submissions', 'track')) {
                $table->string('track')->nullable()->after('interested_in');
            }
            if (!Schema::hasColumn('paper_submissions', 'abstract_file_path')) {
                $table->string('abstract_file_path')->nullable()->after('track');
            }
            if (!Schema::hasColumn('paper_submissions', 'form_data')) {
                $table->json('form_data')->nullable()->after('abstract_file_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('paper_submissions', function (Blueprint $table) {
            $cols = array_filter([
                'title', 'name', 'email', 'contact_number', 'organization',
                'country', 'interested_in', 'track', 'abstract_file_path', 'form_data'
            ], fn($c) => Schema::hasColumn('paper_submissions', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
