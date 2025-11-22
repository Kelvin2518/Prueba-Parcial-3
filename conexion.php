<?php
// Conexion.php
class Conexion {
    private $host = "localhost";
    private $db = "prueba_parcial";
    private $user = "root"; 
    private $pass = "";     // ¡Ajusta si tienes contraseña!
    public $conn;

    public function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8";
            // 
            $this->conn = new PDO($dsn, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Error de conexión a la Base de Datos: " . $e->getMessage());
        }
    }

    public function obtenerConexion() {
        return $this->conn;
    }
}