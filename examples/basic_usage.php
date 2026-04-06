<?php
use AuditLoggerAPI\AuditLogger;
use AuditLoggerAPI\LogLevel;

$logger = new AuditLogger();

$logger->log([
    "tenant_id" => 1,
    "user_id" => 10,
    "module" => "orders",
    "action" => "create",
    "description" => "Order created",
    "level" => LogLevel::INFO
]);