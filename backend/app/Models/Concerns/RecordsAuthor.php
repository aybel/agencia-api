<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Llena created_by_user_id y updated_by_user_id con el usuario autenticado. Sin usuario
 * autenticado (seeds, comandos) usa el usuario del sistema de config/audit.php.
 *
 * Solo aplica a los cambios que pasan por Eloquent. Las inserciones con DB::table o SQL
 * directo deben pasar el usuario de forma explícita.
 */
trait RecordsAuthor
{
    public static function bootRecordsAuthor(): void
    {
        static::creating(function (Model $model) {
            $userId = static::auditUserId();

            $model->created_by_user_id ??= $userId;
            $model->updated_by_user_id ??= $userId;
        });

        static::updating(function (Model $model) {
            $model->updated_by_user_id = static::auditUserId();
        });
    }

    /**
     * Usuario autenticado o, sin él, el usuario del sistema si ya existe (en una base vacía,
     * el seed de catálogos corre antes que el administrador). Si no hay ninguno, NULL.
     */
    protected static function auditUserId(): ?int
    {
        if ($userId = auth()->id()) {
            return $userId;
        }

        $systemUser = (int) config('audit.system_user_id');

        return DB::table('users')->where('id', $systemUser)->exists() ? $systemUser : null;
    }
}
