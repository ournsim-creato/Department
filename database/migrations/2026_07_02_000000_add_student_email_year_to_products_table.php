<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'email')) {
                $table->string('email')->after('name');
            }
            if (! Schema::hasColumn('products', 'year')) {
                $table->unsignedTinyInteger('year')->after('category_id')->default(1);
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['email', 'year']);
        });
    }
};