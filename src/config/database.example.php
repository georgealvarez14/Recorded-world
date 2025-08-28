<?php
/**
 * Archivo de ejemplo para configuración de base de datos
 * 
 * INSTRUCCIONES:
 * 1. Copia este archivo y renómbralo a 'database.php'
 * 2. Modifica los valores según tu configuración local
 * 3. NO subas 'database.php' a GitHub (debe estar en .gitignore)
 */

class Database {
    private $host = 'localhost';        // Cambia si tu MySQL está en otro servidor
    private $dbname = 'registro';       // Nombre de tu base de datos
    private $username = 'root';         // Usuario de MySQL
    private $password = '';             // Contraseña de MySQL (vacía para XAMPP por defecto)
    private $pdo;
    
    public function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4", 
                $this->username, 
                $this->password
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $e) {
            error_log("Error en consulta: " . $e->getMessage());
            throw $e;
        }
    }
    
    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }
    
    public function fetch($sql, $params = []) {
        return $this->query($sql, $params)->fetch();
    }
    
    public function execute($sql, $params = []) {
        return $this->query($sql, $params);
    }
}

// Crear instancia global de la base de datos
$db = new Database();
$pdo = $db->getConnection();
?>
