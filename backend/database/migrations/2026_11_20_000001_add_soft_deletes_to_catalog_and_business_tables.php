<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Tablas que se borran con borrado lógico (deleted_at). Ver docs/er.md, sección "Borrado lógico". */
    private const TABLES = ['customers', 'cars', 'branches', 'brands', 'sub_brands', 'service_types', 'parts'];

    /**
     * Unicidades que deben ignorar los registros borrados: así se puede volver a crear una marca
     * o un cliente que se dio de baja. Nombre del índice => [tabla, columnas].
     *
     * @var array<string, array{0: string, 1: list<string>}>
     */
    private const UNIQUE_INDEXES = [
        'customers_email_unique' => ['customers', ['email']],
        'cars_vin_unique' => ['cars', ['vin']],
        'brands_name_unique' => ['brands', ['name']],
        'sub_brands_brand_name_unique' => ['sub_brands', ['brand_id', 'name']],
        'parts_sku_unique' => ['parts', ['sku']],
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->softDeletes()->comment('Fecha y hora en que se dio de baja (borrado lógico). NULL: registro activo');
            });
        }

        foreach (self::UNIQUE_INDEXES as $name => [$table, $columns]) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropUnique($name));

            $list = implode(', ', $columns);
            DB::statement("CREATE UNIQUE INDEX {$name} ON {$table} ({$list}) WHERE deleted_at IS NULL");
        }
    }

    public function down(): void
    {
        foreach (self::UNIQUE_INDEXES as $name => [$table, $columns]) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            DB::statement("DROP INDEX IF EXISTS {$name}");
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->unique($columns, $name));
        }

        foreach (self::TABLES as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropSoftDeletes());
        }
    }
};
