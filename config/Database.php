<?php

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $host    = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
            $port    = getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ?? '3306');
            $db      = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'barberia_mvc');
            $user    = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? 'root');
            $pass    = getenv('DB_PASS') !== false ? getenv('DB_PASS') : ($_ENV['DB_PASS'] ?? '');
            $useSsl  = getenv('DB_SSL') ?: ($_ENV['DB_SSL'] ?? ($port === '4000' ? '1' : '0'));
            $charset = 'utf8mb4';

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            if ($useSsl === '1') {
                $caCandidates = [
                    openssl_get_cert_locations()['default_cert_file'] ?? '',
                    '/etc/ssl/certs/ca-certificates.crt',
                    '/etc/pki/tls/certs/ca-bundle.crt',
                    '/etc/ssl/cert.pem',
                ];
                foreach ($caCandidates as $caPath) {
                    if ($caPath !== '' && file_exists($caPath) && defined('PDO::MYSQL_ATTR_SSL_CA')) {
                        $options[PDO::MYSQL_ATTR_SSL_CA] = $caPath;
                        break;
                    }
                }
                if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
                }
            }

            $esLocal = ($host === 'localhost' || $host === '127.0.0.1');

            try {
                if ($esLocal) {
                    $pdo = new PDO("mysql:host=$host;port=$port;charset=$charset", $user, $pass, $options);
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    $pdo->exec("USE `$db`");
                } else {
                    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=$charset", $user, $pass, $options);
                }

                // Si las tablas aún no existen, inicializar automáticamente desde database.sql
                $check = $pdo->query("SHOW TABLES LIKE 'servicios'")->fetch();
                if (!$check) {
                    self::inicializarEsquema($pdo, $esLocal);
                }

                self::$instance = $pdo;
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
        return self::$instance;
    }

    private static function inicializarEsquema(PDO $pdo, bool $esLocal): void {
        $sqlPath = __DIR__ . '/../database.sql';
        if (!file_exists($sqlPath)) {
            return;
        }

        $sql = file_get_contents($sqlPath);
        $lineas = preg_split('/\r\n|\r|\n/', $sql);
        $limpio = [];
        foreach ($lineas as $linea) {
            $trim = trim($linea);
            if ($trim === '' || str_starts_with($trim, '--')) {
                continue;
            }
            if (!$esLocal && (stripos($trim, 'CREATE DATABASE') === 0 || stripos($trim, 'USE ') === 0)) {
                continue;
            }
            $limpio[] = $linea;
        }

        $sentencias = array_filter(array_map('trim', explode(';', implode("\n", $limpio))));
        foreach ($sentencias as $sentencia) {
            if ($sentencia !== '') {
                $pdo->exec($sentencia);
            }
        }
    }
}