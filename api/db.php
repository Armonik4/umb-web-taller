<?php
header("Content-Type: application/json; charset=utf-8");

$databaseUrl = getenv('DATABASE_URL');

if (!$databaseUrl) {
  // Opción B: variables separadas
  $host = getenv('PGHOST');
  $port = getenv('PGPORT') ?: 5432;
  $db   = getenv('PGDATABASE');
  $user = getenv('PGUSER');
  $pass = getenv('PGPASSWORD');
  $ssl  = getenv('PGSSLMODE') ?: 'require'; // 'require' recomendado en Neon
  $chb  = getenv('PGCHANNEL_BINDING');      // opcional: 'disable' si da error

  if (!$host || !$db || !$user) {
    http_response_code(500);
    echo json_encode(["error" => "Faltan variables de entorno de conexión a PostgreSQL"]);
    exit();
  }

  $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode={$ssl}";
  if ($chb) { $dsn .= ";channel_binding={$chb}"; }
  try {
    $pdo = new PDO($dsn, $user, $pass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error al conectar a PostgreSQL: ".$e->getMessage()]);
    exit();
  }
} else {
  // Parseo de DATABASE_URL
  $parts = parse_url($databaseUrl);
  parse_str($parts['query'] ?? '', $q);

  $host = $parts['host'];
  $port = $parts['port'] ?? 5432;
  $db   = ltrim($parts['path'], '/');
  $user = $parts['user'];
  $pass = $parts['pass'] ?? '';
  $ssl  = $q['sslmode'] ?? 'require';
  $chan = $q['channel_binding'] ?? null; // opcional

  $dsn = "pgsql:host={$host};port={$port};dbname={$db};sslmode={$ssl}";
  if ($chan) { $dsn .= ";channel_binding={$chan}"; }

  try {
    $pdo = new PDO($dsn, $user, $pass, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
  } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Error al conectar a PostgreSQL: ".$e->getMessage()]);
    exit();
  }
}
