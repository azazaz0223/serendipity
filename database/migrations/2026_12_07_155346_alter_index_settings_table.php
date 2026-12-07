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
        Schema::table('index_settings', function (Blueprint $table) {
            $table->string("plan_4_name", 40)->comment("哪一種隱形牙套矯正方案比較適合方案4名稱")->after('plan_3_description');
            $table->string("plan_4_price", 40)->comment("哪一種隱形牙套矯正方案比較適合方案4金額 (新台幣)")->after('plan_4_name');
            $table->string("plan_4_severity", 40)->comment("哪一種隱形牙套矯正方案比較適合方案4程度")->after('plan_4_price');
            $table->string("plan_4_region", 40)->comment("哪一種隱形牙套矯正方案比較適合方案4區域")->after('plan_4_severity');
            $table->string("plan_4_treatment", 40)->comment("哪一種隱形牙套矯正方案比較適合方案4療程")->after('plan_4_region');
            $table->string("plan_4_description", 40)->comment("哪一種隱形牙套矯正方案比較適合方案4說明")->after('plan_4_treatment');
            $table->string("payment_4_name", 12)->comment("付款方式4方案名稱")->after('payment_3_description');
            $table->string("payment_4_price", 16)->comment("付款方式4金額 (新台幣)")->after('payment_4_name');
            $table->string("payment_4_description", 12)->comment("付款方式4說明")->after('payment_4_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('index_settings', function (Blueprint $table) {
            $table->dropColumn([
                'plan_4_name',
                'plan_4_price',
                'plan_4_severity',
                'plan_4_region',
                'plan_4_treatment',
                'plan_4_description',
                'payment_4_name',
                'payment_4_price',
                'payment_4_description'
            ]);
        });
    }
};
