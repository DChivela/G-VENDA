<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$configFile = $root . '/config/database.php';
$exampleFile = $root . '/config/database.example.php';

if (!is_file($configFile)) {
    copy($exampleFile, $configFile);
    echo "Configuração criada em config/database.php.\n";
}

$config = require $configFile;

try {
    $server = new PDO(
        sprintf('mysql:host=%s;port=%s;charset=%s', $config['host'], $config['port'], $config['charset']),
        $config['username'],
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $sql = file_get_contents(__DIR__ . '/base_dados.sql');
    $sql = preg_replace('/CREATE DATABASE IF NOT EXISTS g_venda/', 'CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', $config['database']) . '`', $sql, 1);
    $sql = preg_replace('/USE g_venda;/', 'USE `' . str_replace('`', '', $config['database']) . '`;', $sql, 1);
    $server->exec($sql);

    $db = new PDO(
        sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $config['host'], $config['port'], $config['database'], $config['charset']),
        $config['username'],
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $email = 'armando.sico@gvenda.ao';
    $check = $db->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if (!$check->fetch()) {
        $insert = $db->prepare('INSERT INTO users (name, email, password, role, active) VALUES (?, ?, ?, ?, 1)');
        $insert->execute(['Administrador', $email, password_hash('Admin@123', PASSWORD_DEFAULT), 'admin']);
    }

    echo "G-Venda instalado com sucesso.\n";
    echo "Login: armando.sico@gvenda.ao | Palavra-passe: Admin@123\n";
    echo "Por segurança, altere a palavra-passe após o primeiro acesso.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "Falha na instalação: {$exception->getMessage()}\n");
    exit(1);
}
