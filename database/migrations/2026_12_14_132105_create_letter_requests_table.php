<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('letter_type', 30);
            $table->text('purpose');
            $table->string('status', 10)->default('pending')->index();
            $table->text('admin_note')->nullable();
            $table->string('letter_number', 50)->nullable()->unique();
            $table->foreignId('processed_by')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_requests');
    }
};