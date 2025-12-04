<?php

define('DB_HOST', 'sql204.infinityfree.com');
define('DB_USER', 'if0_40475608');
define('DB_PASS', 'QOcscDgo6seh');
define('DB_NAME', 'if0_40475608_interactivo');
define('DB_TABLE', 'ola');


function conectarDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    
 
    $conn->set_charset("utf8mb4");
    
    return $conn;
}
?>


