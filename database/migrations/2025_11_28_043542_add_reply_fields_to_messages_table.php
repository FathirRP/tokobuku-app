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
        Schema::table('messages', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('id')->constrained('messages')->onDelete('cascade');
            $table->enum('sender_type', ['user', 'admin'])->default('user')->after('user_id');
            $table->text('admin_reply')->nullable()->after('content');
            $table->timestamp('replied_at')->nullable()->after('is_read');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['parent_id', 'sender_type', 'admin_reply', 'replied_at']);
        });
    }
};
