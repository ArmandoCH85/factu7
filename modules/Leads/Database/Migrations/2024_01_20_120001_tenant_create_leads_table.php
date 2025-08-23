<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TenantCreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->comment('Nombre del contacto');
            $table->string('email')->unique()->comment('Email del lead');
            $table->string('phone')->nullable()->comment('Teléfono del lead');
            $table->string('job_title')->nullable()->comment('Puesto del lead');
            $table->string('source')->comment('Origen del lead: Meta, Facebook, Orgánico, Recomendación, etc.');
            $table->string('brand_name')->nullable()->comment('Nombre de la marca/empresa del lead');
            $table->decimal('ticket_amount', 10, 2)->nullable()->comment('El costo de su producto o cotización');
            $table->string('status')->default('new')->comment('Estado: new, contacted, qualified, lost');
            $table->timestamps();
            
            // Índices para mejorar el rendimiento
            $table->index('email');
            $table->index('status');
            $table->index('source');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('leads');
    }
}