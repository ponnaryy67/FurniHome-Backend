<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->string('product_name')->nullable()->after('product_id');
        });

        // បញ្ចូលឈ្មោះឱ្យទិន្នន័យចាស់
        DB::statement('UPDATE wishlists JOIN products ON products.id = wishlists.product_id SET wishlists.product_name = products.name');
    }

    public function down(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropColumn('product_name');
        });
    }
};


