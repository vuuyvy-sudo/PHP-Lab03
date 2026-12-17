<?php

$envFile = __DIR__ . '/.env';
$fileVars = is_file($envFile)
    ? (parse_ini_file($envFile, false, INI_SCANNER_RAW) ?: [])
    : [];

/** Lấy 1 giá trị cấu hình: biến môi trường trước, rồi tới .env, cuối cùng là giá trị mặc định. */
$env = static function (string $key, string $default = '') use ($fileVars): string {
    $value = getenv($key);
    if ($value !== false) {
        return $value;
    }
    return array_key_exists($key, $fileVars) ? (string)$fileVars[$key] : $default;
};

return [
    'db' => [
        'host' => $env('DB_HOST', '127.0.0.1'),
        'port' => (int)$env('DB_PORT', '3306'),
        'name' => $env('DB_NAME', 'foundit'),
        'user' => $env('DB_USER', 'root'),
        'pass' => $env('DB_PASS'),            
    ],
    'upload_max_bytes' => 2 * 1024 * 1024,   
    'per_page'         => 8,                 
];
