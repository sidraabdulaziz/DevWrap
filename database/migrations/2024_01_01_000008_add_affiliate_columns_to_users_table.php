<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'referral_code')) {
                $table->string('referral_code', 32)->nullable()->unique()->after('is_blocked');
            }
            if (!Schema::hasColumn('users', 'referred_by')) {
                $table->unsignedBigInteger('referred_by')->nullable()->index()->after('referral_code');
            }
            if (!Schema::hasColumn('users', 'affiliate_balance')) {
                $table->decimal('affiliate_balance', 12, 2)->default(0)->after('referred_by');
            }
            if (!Schema::hasColumn('users', 'affiliate_enabled')) {
                $table->boolean('affiliate_enabled')->default(true)->after('affiliate_balance');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach (['referral_code', 'referred_by', 'affiliate_balance', 'affiliate_enabled'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
