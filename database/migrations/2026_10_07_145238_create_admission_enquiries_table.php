<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_enquiries', function (Blueprint $table): void {
            $table->id();
            $table->uuid('reference')->unique();
            $table->string('guardian_name', 120);
            $table->string('email');
            $table->string('phone', 30);
            $table->string('grade', 20);
            $table->unsignedSmallInteger('entry_year');
            $table->unsignedTinyInteger('term');
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new');
            $table->text('staff_notes')->nullable();
            $table->timestamp('consented_at');
            $table->string('privacy_version', 20);
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_enquiries');
    }
};
