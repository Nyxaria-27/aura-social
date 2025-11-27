<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Who receives the notification
            $table->foreignId('actor_id')->constrained('users')->onDelete('cascade'); // Who triggered the notification
            $table->string('type'); // 'like', 'comment', 'follow', 'mention'
            $table->morphs('notifiable'); // Polymorphic relation (post, comment, etc)
            $table->text('data')->nullable(); // Additional data (e.g., comment text)
            $table->boolean('read')->default(false);
            $table->timestamps();

            // Indexes for performance
            $table->index(['user_id', 'read']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
