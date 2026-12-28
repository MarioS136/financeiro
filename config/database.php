<?php

declare(strict_types=1);

$databasePath = dirname(__DIR__) . '/database/financeiro.sqlite';

try {
    $pdo = new PDO(
        'sqlite:' . $databasePath,
        null,
        null,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // Ativar chaves estrangeiras nesta ligação.
    $pdo->exec('PRAGMA foreign_keys = ON');

    // Aguardar até 5 segundos se a base estiver ocupada.
    $pdo->exec('PRAGMA busy_timeout = 5000');

} catch (PDOException $e) {
    error_log('Erro na ligação SQLite: ' . $e->getMessage());

    http_response_code(500);
    exit('Erro interno do servidor.');
}
