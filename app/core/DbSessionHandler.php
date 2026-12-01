<?php
namespace App\Core;

use PDO;
use SessionHandlerInterface;

/**
 * Lưu session vào DB (bảng `sessions`) để không bị mất khi Vercel đổi instance.
 */
class DbSessionHandler implements SessionHandlerInterface {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string|false {
        $stmt = $this->db->prepare('SELECT data FROM sessions WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? (string) $row['data'] : '';
    }

    public function write(string $id, string $data): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO sessions (id, data, last_activity) VALUES (:id, :data, :t)
             ON DUPLICATE KEY UPDATE data = VALUES(data), last_activity = VALUES(last_activity)'
        );
        return $stmt->execute(['id' => $id, 'data' => $data, 't' => time()]);
    }

    public function destroy(string $id): bool {
        $stmt = $this->db->prepare('DELETE FROM sessions WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function gc(int $max_lifetime): int|false {
        $stmt = $this->db->prepare('DELETE FROM sessions WHERE last_activity < :t');
        $stmt->execute(['t' => time() - $max_lifetime]);
        return $stmt->rowCount();
    }
}
