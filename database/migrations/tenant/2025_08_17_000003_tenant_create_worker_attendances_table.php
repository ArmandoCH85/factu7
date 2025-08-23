<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TenantCreateWorkerAttendancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('worker_attendances', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('worker_id');
            $table->date('date');
            $table->datetime('entry_check')->nullable();
            $table->datetime('departure_check')->nullable();
            $table->datetime('lunch_entry_check')->nullable();
            $table->datetime('lunch_departure_check')->nullable();
            $table->enum('status', ['Puntual', 'Tardanza', 'Ausente'])->default('Ausente');
            $table->text('observations')->nullable();
            $table->timestamps();

            // Índices
            $table->index('worker_id');
            $table->index('date');
            $table->index(['worker_id', 'date']);
            $table->index('status');

            // Clave foránea
            $table->foreign('worker_id')->references('id')->on('workers')->onDelete('cascade');
            
            // Evitar duplicados de asistencia por trabajador y fecha
            $table->unique(['worker_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('worker_attendances');
    }
}
