<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tablas que llevan autoría: quién creó y quién modificó cada registro.
     * Se fija aquí (y no en config) para que la migración no cambie si la lista cambia después.
     *
     * @var list<string>
     */
    private const TABLES = [
        'users', 'states', 'cities', 'branches', 'customers', 'job_titles', 'employees', 'vehicle_types',
        'brands', 'sub_brands', 'cars', 'sales', 'service_types', 'service_order_statuses', 'parts',
        'service_orders', 'service_order_items', 'invoices', 'payments', 'sale_addons', 'sale_trade_ins',
        'sale_financings', 'commission_rules', 'sale_commissions', 'employee_specializations',
        'job_title_role', 'menu_items',
    ];

    /** Tablas de solo inserción: no tienen updated_at ni se modifican, así que solo llevan creador. */
    private const APPEND_ONLY = ['service_order_histories', 'sale_transfers'];

    public function up(): void
    {
        foreach (array_merge(self::TABLES, self::APPEND_ONLY) as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $hasUpdatedBy = ! in_array($table, self::APPEND_ONLY, true) && Schema::hasColumn($table, 'updated_at');

            Schema::table($table, function (Blueprint $blueprint) use ($hasUpdatedBy) {
                $blueprint->foreignId('created_by_user_id')->nullable()->comment('Usuario que creó el registro (users.id). Sin usuario autenticado, el usuario del sistema (AUDIT_SYSTEM_USER_ID, 1)')->constrained('users')->nullOnDelete();

                if ($hasUpdatedBy) {
                    $blueprint->foreignId('updated_by_user_id')->nullable()->comment('Último usuario que modificó el registro (users.id). Sin usuario autenticado, el usuario del sistema (AUDIT_SYSTEM_USER_ID, 1)')->constrained('users')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (array_merge(self::TABLES, self::APPEND_ONLY) as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->dropConstrainedForeignId('created_by_user_id');

                if (Schema::hasColumn($table, 'updated_by_user_id')) {
                    $blueprint->dropConstrainedForeignId('updated_by_user_id');
                }
            });
        }
    }
};
