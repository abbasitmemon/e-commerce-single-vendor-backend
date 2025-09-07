<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tracking_details', function (Blueprint $table) {
            $table->date('shipping_date')->nullable()->after('link');
            $table->date('delivered_date')->nullable()->after('link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tracking_details', function (Blueprint $table) {
            $table->dropColumn('shipping_date');
            $table->dropColumn('delivered_date');
        });
    }
};
