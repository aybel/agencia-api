<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    /**
     * Marcas y sus submarcas (líneas) que usan los seeds de autos.
     *
     * Los nombres de submarca son los que se usan en cars.sub_brand_id. Agrega aquí las marcas nuevas.
     *
     * @var array<string, list<string>>
     */
    private const CATALOG = [
        'Nissan' => ['Versa', 'Sentra', 'Kicks', 'Frontier'],
        'Chevrolet' => ['Aveo', 'Onix', 'Tracker'],
        'Toyota' => ['Corolla', 'RAV4', 'Hilux'],
        'Volkswagen' => ['Virtus', 'Jetta', 'Tiguan'],
        'Kia' => ['Rio', 'Seltos'],
        'Mazda' => ['Mazda 3', 'CX-5', 'CX-30'],
        'Honda' => ['Civic', 'CR-V', 'HR-V'],
        'Hyundai' => ['Elantra', 'Tucson'],
        'Renault' => ['Kwid', 'Duster'],
        'Ford' => ['Mustang', 'Ranger'],
        'Suzuki' => ['Swift'],
        'Peugeot' => ['208'],
        'SEAT' => ['Ibiza'],
    ];

    /**
     * Carga las marcas y submarcas. Se puede ejecutar varias veces: no duplica filas
     * (cada marca es única por nombre y cada submarca, por marca y nombre).
     */
    public function run(): void
    {
        $now = now();

        DB::table('brands')->insertOrIgnore(
            array_map(
                fn (string $name) => ['name' => $name, 'created_at' => $now, 'updated_at' => $now],
                array_keys(self::CATALOG),
            ),
        );

        $brandIds = DB::table('brands')->pluck('id', 'name');
        $rows = [];

        foreach (self::CATALOG as $brand => $subBrands) {
            foreach ($subBrands as $subBrand) {
                $rows[] = [
                    'brand_id' => $brandIds[$brand],
                    'name' => $subBrand,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('sub_brands')->insertOrIgnore($rows);
    }
}
