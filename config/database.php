<?php

function conectarDB() : mysqli {
    
    $db = mysqli_connect("sql208.infinityfree.com", "if0_42005356", "AHLahl160", "if0_42005356_axisto_db");
    mysqli_set_charset($db, "utf8mb4");
    if(!$db) {
        echo "Error: No se pudo conectar a la base de datos.";
        exit;
    }
    return $db;
}