<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('countries', function (Blueprint $table) {

            $table->decimal('gdp', 20, 2)->nullable()->after('population');
            $table->decimal('inflation', 8, 2)->nullable()->after('gdp');
            $table->decimal('exports', 20, 2)->nullable()->after('inflation');
            $table->decimal('imports', 20, 2)->nullable()->after('exports');

        });
    }

    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {

            $table->dropColumn([
                'gdp',
                'inflation',
                'exports',
                'imports',
            ]);

        });
    }
};