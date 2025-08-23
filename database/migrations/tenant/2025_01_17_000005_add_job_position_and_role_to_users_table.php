<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddJobPositionAndRoleToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('job_position_id')->nullable();
            $table->unsignedInteger('role_id')->nullable();

            // Índices
            $table->index('job_position_id');
            $table->index('role_id');

            // Claves foráneas
            $table->foreign('job_position_id')->references('id')->on('job_positions')->onDelete('set null');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminar claves foráneas primero
            $table->dropForeign(['job_position_id']);
            $table->dropForeign(['role_id']);
            
            // Eliminar índices
            $table->dropIndex(['job_position_id']);
            $table->dropIndex(['role_id']);
            
            // Eliminar columnas
            $table->dropColumn(['job_position_id', 'role_id']);
        });
    }
}
