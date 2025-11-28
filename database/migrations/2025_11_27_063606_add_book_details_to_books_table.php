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
        Schema::table('books', function (Blueprint $table) {
            $table->string('author')->nullable()->after('description');
            $table->string('publisher')->nullable()->after('author');
            $table->year('publication_year')->nullable()->after('publisher');
            $table->integer('pages')->nullable()->after('publication_year');
            $table->string('isbn', 20)->nullable()->after('pages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['author', 'publisher', 'publication_year', 'pages', 'isbn']);
        });
    }
};
