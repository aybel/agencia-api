<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Catálogo geográfico, roles y usuario administrador. Los datos del negocio (sucursales,
     * autos, ventas...) se cargan con database/schema/02_seed_manual.sql y
     * database/seeds-python/seed.py.
     */
    public function run(): void
    {
        $this->call([
            // Catálogo de entidades y municipios: sucursales y clientes lo referencian (city_id).
            StateSeeder::class,
            CitySeeder::class,
            // Marcas y submarcas: los autos (cars.sub_brand_id) las referencian.
            BrandSeeder::class,
            RolesSeeder::class,
            MenuItemSeeder::class,
            // Después del menú: asigna a `admin` todos los permisos, incluidos los que crea el menú.
            PermissionsSeeder::class,
            AdminUserSeeder::class,
        ]);

        $this->stampSystemAuthor();
    }

    /**
     * Las filas insertadas sin usuario autenticado quedan con el usuario del sistema como autor
     * (config/audit.php). Si ese usuario no existe, se deja NULL.
     */
    private function stampSystemAuthor(): void
    {
        $systemUser = (int) config('audit.system_user_id');

        if (! DB::table('users')->where('id', $systemUser)->exists()) {
            return;
        }

        $tables = DB::select(
            "SELECT table_name FROM information_schema.columns
             WHERE column_name = 'created_by_user_id' AND table_schema = current_schema()"
        );

        foreach ($tables as $row) {
            DB::table($row->table_name)->whereNull('created_by_user_id')->update(['created_by_user_id' => $systemUser]);

            if (Schema::hasColumn($row->table_name, 'updated_by_user_id')) {
                DB::table($row->table_name)->whereNull('updated_by_user_id')->update(['updated_by_user_id' => $systemUser]);
            }
        }
    }
}
