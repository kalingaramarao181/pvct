<?php
declare(strict_types=1);
final class Database {
  private static ?PDO $pdo = null;
  public static function connection(): PDO {
    if (self::$pdo) return self::$pdo;
    $env = static function(string $key, string $fallback=''): string { $value=getenv($key); return $value===false ? $fallback : $value; };
    $dsn = 'mysql:host='.$env('PVCT_DB_HOST','127.0.0.1').';port='.$env('PVCT_DB_PORT','3306').';dbname='.$env('PVCT_DB_NAME','pvct').';charset=utf8mb4';
    self::$pdo = new PDO($dsn, $env('PVCT_DB_USER','root'), $env('PVCT_DB_PASSWORD',''), [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
    return self::$pdo;
  }
}
