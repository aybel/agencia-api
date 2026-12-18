<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Usuario del sistema
    |--------------------------------------------------------------------------
    | Se registra como autor de los cambios que no hace un usuario autenticado (seeds, comandos).
    | Es el administrador, que es el primer usuario del sistema (id 1).
    */
    'system_user_id' => (int) env('AUDIT_SYSTEM_USER_ID', 1),
];
