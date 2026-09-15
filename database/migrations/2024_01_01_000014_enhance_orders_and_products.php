<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 12, 2)->nullable()->after('amount');
            }
            if (!Schema::hasColumn('orders', 'discount')) {
                $table->decimal('discount', 12, 2)->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('orders', 'coupon_code')) {
                $table->string('coupon_code')->nullable()->after('discount');
            }
            if (!Schema::hasColumn('orders', 'admin_note')) {
                $table->text('admin_note')->nullable()->after('notes');
            }
            // product_id can stay for backward compat but multi uses order_items
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'demo_url')) {
                $table->string('demo_url')->nullable()->after('file_path');
            }
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['subtotal', 'discount', 'coupon_code', 'admin_note'] as $c) {
                if (Schema::hasColumn('orders', $c)) $table->dropColumn($c);
            }
        });
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'demo_url')) $table->dropColumn('demo_url');
        });
    }
};
