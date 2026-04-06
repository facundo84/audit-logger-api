<?php

namespace AuditLoggerAPI;

use PDO;
use Exception;

class AuditLogger
{
    private PDO $db;
    private array $batch = [];
    private bool $autoFlush = true;

    public function __construct(bool $autoFlush = true)
    {
        $config = Config::get();

        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";

        $this->db = new PDO(
            $dsn,
            $config['user'],
            $config['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $this->autoFlush = $autoFlush;

        if ($autoFlush) {
            register_shutdown_function([$this, 'flush']);
        }
    }

    public function log(array $data, bool $immediate = false): void
    {
        $payload = json_encode($data, JSON_UNESCAPED_UNICODE);

        if ($immediate) {
            $this->insert($payload);
            return;
        }

        $this->batch[] = $payload;
    }

    public function flush(): void
    {
        if (empty($this->batch)) {
            return;
        }

        try {

            $stmt = $this->db->prepare(
                "INSERT INTO audit_queue (payload,status) VALUES (:payload,'pendiente')"
            );

            $this->db->beginTransaction();

            foreach ($this->batch as $payload) {
                $stmt->execute([
                    'payload' => $payload
                ]);
            }

            $this->db->commit();
            $this->batch = [];

        } catch (Exception $e) {

            $this->db->rollBack();
            error_log("AuditLogger error: " . $e->getMessage());
        }
    }

    private function insert(string $payload): void
    {
        try {

            $stmt = $this->db->prepare(
                "INSERT INTO audit_queue (payload,status) VALUES (:payload,'pendiente')"
            );

            $stmt->execute([
                'payload' => $payload
            ]);

        } catch (Exception $e) {

            error_log("AuditLogger insert error: " . $e->getMessage());
        }
    }
}