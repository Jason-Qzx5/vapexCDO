<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedTinyInteger('menthol_rating')->default(0)->after('stock');
            $table->unsignedTinyInteger('flavor_rating')->default(0)->after('menthol_rating');
            $table->unsignedTinyInteger('sweetness_rating')->default(0)->after('flavor_rating');
            $table->unsignedTinyInteger('sensation_rating')->default(0)->after('sweetness_rating');
            $table->string('recommendation', 500)->nullable()->after('sensation_rating');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'menthol_rating',
                'flavor_rating',
                'sweetness_rating',
                'sensation_rating',
                'recommendation',
            ]);
        });
    }
};
