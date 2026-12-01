<?php
namespace App\Core;

use PDO;
use PDOException;

class Database {
    private static $instance = null;

    private function __construct() {
        // Private to prevent from external instantiation.
    }

    private static function findCaBundle(): ?string {
        if (DB_SSL_CA !== '' && is_file(DB_SSL_CA)) {
            return DB_SSL_CA;
        }
        // Alpine (image FrankenPHP alpine), Debian/Ubuntu, RHEL
        foreach (['/etc/ssl/cert.pem', '/etc/ssl/certs/ca-certificates.crt', '/etc/pki/tls/certs/ca-bundle.crt'] as $path) {
            if (is_file($path)) {
                return $path;
            }
        }
        return null;
    }

    public static function getInstance() {
        if (!self::$instance) {
            try {
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];

                if (DB_SSL) {
                    $ca = self::findCaBundle();
                    if ($ca) {
                        $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
                    }
                    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
                }

                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                error_log('DB connection error: ' . $e->getMessage());
                http_response_code(500);
                die('Database connection error.');
            }
        }
        return self::$instance;
    }
}
