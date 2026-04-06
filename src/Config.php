<?php

namespace AuditLoggerAPI;

use Exception;

class Config
{
    public static function get(): array
    {
        try {
            return [
                'host' => getenv('AUDIT_DB_HOST') ?: 'localhost',
                'dbname' => getenv('AUDIT_DB_NAME') ?: 'audit_db',
                'user' => getenv('AUDIT_DB_USER') ?: 'root',
                'pass' => getenv('AUDIT_DB_PASS') ?: '',
            ];
        } catch (\Exception $e) {
            error_log("No se encontro la configuracion de la base de datos en .env. " . $e->getMessage());
            return [];
        }
    }
}
