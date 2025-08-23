<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TenantFixWorkerPaymentsPaymentMethodTypeId extends Migration
{
    /**
     * Run the migrations.
     * @return void
     */
    public function up()
    {
        // Ensure the column type matches the referenced table (char(2)) and add the foreign key
        if (Schema::hasTable('worker_payments')) {
            Schema::table('worker_payments', function (Blueprint $table) {
                // Change column to char(2) to be compatible with payment_method_types.id
                $table->char('payment_method_type_id', 2)->nullable(false)->change();
            });

            // Add the foreign key constraint (if it wasn't added previously)
            Schema::table('worker_payments', function (Blueprint $table) {
                $table->foreign('payment_method_type_id')
                      ->references('id')
                      ->on('payment_method_types');
            });
        }
    }

    /**
     * Reverse the migrations.
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('worker_payments')) {
            Schema::table('worker_payments', function (Blueprint $table) {
                // Drop FK if exists and revert type to unsignedInteger for rollback
                try {
                    $table->dropForeign(['payment_method_type_id']);
                } catch (\Throwable $e) {
                    // ignore if not exists
                }
                $table->unsignedInteger('payment_method_type_id')->change();
            });
        }
    }
}

