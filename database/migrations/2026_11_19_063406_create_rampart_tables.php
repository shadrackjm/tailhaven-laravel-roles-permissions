<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $roles = config('permission.table_names.roles', 'roles');

        if (! Schema::hasTable('rampart_role_details')) {
            Schema::create('rampart_role_details', function (Blueprint $table) use ($roles) {
                $table->id();
                $table->foreignId('role_id')->unique()->constrained($roles)->cascadeOnDelete();
                $table->string('description', 500)->nullable();
                $table->string('color', 20)->default('zinc');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('rampart_audit_logs')) {
            Schema::create('rampart_audit_logs', function (Blueprint $table) {
                $table->id();
                // Strings, not integers, so UUID and ULID user keys work.
                $table->string('actor_type')->nullable();
                $table->string('actor_id', 64)->nullable();
                $table->string('actor_name')->nullable();
                $table->string('event', 64)->index();
                $table->string('subject_type', 32);
                $table->string('subject_id', 64)->nullable();
                $table->string('subject_label')->nullable();
                $table->json('changes')->nullable();
                $table->timestamp('created_at')->nullable()->index();

                $table->index(['subject_type', 'subject_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rampart_audit_logs');
        Schema::dropIfExists('rampart_role_details');
    }
};
