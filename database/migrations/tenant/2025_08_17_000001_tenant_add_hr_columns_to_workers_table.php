<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TenantAddHrColumnsToWorkersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('workers', function (Blueprint $table) {
            // Agregar columnas requeridas por el módulo HR si no existen
            if (!Schema::hasColumn('workers', 'document_type_id')) {
                $table->unsignedInteger('document_type_id')->nullable()->after('identity_document_type_id');
                $table->foreign('document_type_id')->references('id')->on('cat_identity_document_types');
            }
            
            if (!Schema::hasColumn('workers', 'document_number')) {
                $table->string('document_number')->nullable()->after('number');
                $table->unique('document_number');
            }
            
            if (!Schema::hasColumn('workers', 'position')) {
                $table->string('position')->nullable()->after('occupation');
            }
            
            if (!Schema::hasColumn('workers', 'establishment_id')) {
                $table->unsignedInteger('establishment_id')->nullable()->after('position');
                $table->foreign('establishment_id')->references('id')->on('establishments');
            }
            
            if (!Schema::hasColumn('workers', 'active')) {
                $table->boolean('active')->default(true)->after('establishment_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workers', function (Blueprint $table) {
            if (Schema::hasColumn('workers', 'document_type_id')) {
                $table->dropForeign(['document_type_id']);
                $table->dropColumn('document_type_id');
            }
            
            if (Schema::hasColumn('workers', 'document_number')) {
                $table->dropUnique(['document_number']);
                $table->dropColumn('document_number');
            }
            
            if (Schema::hasColumn('workers', 'position')) {
                $table->dropColumn('position');
            }
            
            if (Schema::hasColumn('workers', 'establishment_id')) {
                $table->dropForeign(['establishment_id']);
                $table->dropColumn('establishment_id');
            }
            
            if (Schema::hasColumn('workers', 'active')) {
                $table->dropColumn('active');
            }
        });
    }
}
