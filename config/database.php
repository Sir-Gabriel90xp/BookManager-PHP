<?php
declare(strict_types=1);
final class Database {
    private ?PDO $connection = null;
    public function connect(): PDO {
        if ($this->connection) return $this->connection;
        $remote = getenv('DB_HOST') !== false;
        $c = is_file(__DIR__.'/local.php') ? require __DIR__.'/local.php' : [];
        $host = getenv('DB_HOST') ?: ($c['host'] ?? '127.0.0.1');
        $port = getenv('DB_PORT') ?: ($c['port'] ?? '3306');
        $name = getenv('DB_NAME') ?: ($c['dbname'] ?? 'dblibreria');
        $user = getenv('DB_USER') ?: ($c['user'] ?? 'root');
        $pass = getenv('DB_PASSWORD') ?: ($c['pass'] ?? '');
        $options = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false,PDO::ATTR_TIMEOUT=>8];
        if ($remote) {
            $ca = getenv('DB_SSL_CA') ?: '/etc/ssl/certs/ca-certificates.crt';
            if (!is_readable($ca)) { $ca = '/etc/pki/tls/certs/ca-bundle.crt'; }
            if (!is_readable($ca)) throw new RuntimeException('CA trust store missing');
            $sslCa = defined('Pdo\\Mysql::ATTR_SSL_CA') ? constant('Pdo\\Mysql::ATTR_SSL_CA') : constant('PDO::MYSQL_ATTR_SSL_CA');
            $options[$sslCa] = $ca;
            $sslVerify = defined('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') ? constant('Pdo\\Mysql::ATTR_SSL_VERIFY_SERVER_CERT') : constant('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT');
            $options[$sslVerify] = true;
        }
        return $this->connection = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4",$user,$pass,$options);
    }
}
