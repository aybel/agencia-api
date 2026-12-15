<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_brands', function (Blueprint $table) {
            $table->comment('Catálogo de submarcas o líneas de cada marca. Por ejemplo Versa es submarca de Nissan');
            $table->id()->comment('Identificador único de la submarca');
            $table->foreignId('brand_id')->comment('Marca a la que pertenece (brands.id)')->constrained()->restrictOnDelete();
            $table->string('name', 50)->comment('Nombre de la submarca o línea para mostrar. Por ejemplo Versa');
            $table->timestamp('created_at')->nullable()->comment('Fecha y hora de creación del registro');
            $table->timestamp('updated_at')->nullable()->comment('Fecha y hora de la última modificación del registro');

            $table->unique(['brand_id', 'name'], 'sub_brands_brand_name_unique');
            // Llave única compuesta: la usan las llaves foráneas de cars para garantizar que
            // la marca del auto sea la dueña de su submarca (ver la migración de cars).
            $table->unique(['id', 'brand_id'], 'sub_brands_id_brand_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_brands');
    }
};
