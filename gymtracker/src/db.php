<?php
    $config = require __DIR__ . "/../config/config.php";

    try{
        $pdo = new PDO (
            "pgsql:host={$config['db_host']};dbname={$config['db_name']}",
            $config['db_user'],
            $config['db_pass'],
            [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    } catch(PDOException $e){
        error_log($e->getMessage());
        die("Error con la conexión a la base de datos");
    };