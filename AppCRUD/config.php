<?php
// Configurazione database AlterVista
const DB_HOST = 'localhost';
const DB_NAME = 'my_portmerelli';
const DB_USER = 'portmerelli';
const DB_PASS = '';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    $db = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Connessione al database non riuscita. Controlla config.php.');
}