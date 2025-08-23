<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TenantCreateWorkerSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('worker_schedules', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('worker_id');
            $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
            $table->time('entry_time');
            $table->time('departure_time');
            $table->time('lunch_entry_time')->nullable();
            $table->time('lunch_departure_time')->nullable();
            $table->timestamps();

            // Índices
            $table->index('worker_id');
            $table->index(['worker_id', 'day_of_week']);

            // Clave foránea
            $table->foreign('worker_id')->references('id')->on('workers')->onDelete('cascade');
            
            // Evitar duplicados de horario por trabajador y día
            $table->unique(['worker_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('worker_schedules');
    }
}
