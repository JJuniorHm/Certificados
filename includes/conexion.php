<?php

define('BASE_URL', 'http://localhost/CERTIFICADOS_CON_QR/'); 

class Conexion {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "certificados_qr";

    public function conectar() {
        // Conexión inicial (sin BD para poder crearla si no existe)
        $conn = new mysqli($this->host, $this->user, $this->pass);

        if ($conn->connect_error) {
            die("Error de conexión: " . $conn->connect_error);
        }

        // Aseguramos el charset correcto para eñes y tildes
        $sql = "CREATE DATABASE IF NOT EXISTS {$this->db} CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
        $conn->query($sql);

        $conn->select_db($this->db);
        $conn->set_charset("utf8mb4");

        $this->crearTablas($conn);

        
        return $conn;
    }

    private function crearTablas($conn) {
        // Estructura de tablas para el sistema de la UNHEVAL
        
        // USUARIOS (Para el dashboard)
        $conn->query("CREATE TABLE IF NOT EXISTS usuarios (
            id_users INT AUTO_INCREMENT PRIMARY KEY,
            usuario VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            nombre VARCHAR(100),
            rol VARCHAR(20) DEFAULT 'admin',
            estado TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;");

        // CERTIFICADOS (Con ID único para el QR)
        $conn->query("CREATE TABLE IF NOT EXISTS certificados (
            id_cert VARCHAR(50) PRIMARY KEY,
            nombre VARCHAR(150) NOT NULL,
            dni VARCHAR(20),
            evento VARCHAR(200) NOT NULL,
            tipo VARCHAR(50),
            fecha DATE,
            codigo_qr TEXT,
            estado VARCHAR(20) DEFAULT 'activo',
            usuario_id INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id_users)
        ) ENGINE=InnoDB;");

        // VERIFICACIONES (Para el log de escaneos)
        $conn->query("CREATE TABLE IF NOT EXISTS verificaciones (
            id_verify INT AUTO_INCREMENT PRIMARY KEY,
            certificado_id VARCHAR(50),
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ip VARCHAR(45),
            FOREIGN KEY (certificado_id) REFERENCES certificados(id_cert)
        ) ENGINE=InnoDB;");

        // Insertar admin por defecto si no existe
        $passHash = password_hash("123456", PASSWORD_DEFAULT);
        $conn->query("INSERT IGNORE INTO usuarios (usuario, password, nombre) VALUES ('admin', '$passHash', 'Administrador')");
    }
}