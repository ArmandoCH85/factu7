<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TenantCreateWorkerPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('worker_payments')) {
            Schema::create('worker_payments', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('worker_id');
                $table->date('payment_date');
                $table->string('payment_month', 2); // 01-12
                $table->string('payment_year', 4);  // YYYY
                $table->decimal('amount', 10, 2);
                $table->char('payment_method_type_id', 2);
                $table->string('reference')->nullable();
                $table->timestamps();

                // Índices
                $table->index('worker_id');
                $table->index('payment_date');
                $table->index(['worker_id', 'payment_month', 'payment_year']);
                $table->index('payment_method_type_id');

                // Claves foráneas
                $table->foreign('worker_id')->references('id')->on('workers')->onDelete('cascade');
                $table->foreign('payment_method_type_id')->references('id')->on('payment_method_types');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('worker_payments');
    }
}
