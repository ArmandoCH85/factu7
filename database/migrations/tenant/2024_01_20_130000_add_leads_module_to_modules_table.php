<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddLeadsModuleToModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Verificar si el módulo ya existe
        $exists = DB::table('modules')->where('value', 'leads')->exists();
        
        if (!$exists) {
            DB::table('modules')->insert([
                'value' => 'leads',
                'description' => 'Gestión de Leads y Prospectos',
                'order_menu' => 27
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('modules')->where('value', 'leads')->delete();
    }
}