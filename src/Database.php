<?php
/**
 * Clase Database para manejar la conexión con SQL Server
 */
class Database {
    private $connection = null;
    private $host;
    private $database;
    private $username;
    private $password;

    /**
     * Constructor de la clase
     */
    public function __construct() {
        $this->host = DB_SERVER;
        $this->database = DB_NAME;
        $this->username = DB_USERNAME;
        $this->password = DB_PASSWORD;
    }

    /**
     * Establecer conexión con SQL Server usando PDO
     */
    public function connect() {
        try {
            // Construir el DSN para SQL Server
            $dsn = "sqlsrv:Server={$this->host};Database={$this->database};TrustServerCertificate=yes";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
            
            return $this->connection;
        } catch (PDOException $e) {
            throw new Exception("Error de conexión: " . $e->getMessage());
        }
    }

    /**
     * Obtener la conexión actual
     */
    public function getConnection() {
        if ($this->connection === null) {
            $this->connect();
        }
        return $this->connection;
    }

    /**
     * Cerrar la conexión
     */
    public function disconnect() {
        $this->connection = null;
    }

    /**
     * Ejecutar una consulta SELECT
     */
    public function query($sql, $params = []) {
        try {
            $connection = $this->getConnection();
            $stmt = $connection->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error en la consulta: " . $e->getMessage());
        }
    }

    /**
     * Ejecutar una consulta INSERT, UPDATE o DELETE
     */
    public function execute($sql, $params = []) {
        try {
            $connection = $this->getConnection();
            $stmt = $connection->prepare($sql);
            $result = $stmt->execute($params);
            return $result;
        } catch (PDOException $e) {
            throw new Exception("Error al ejecutar: " . $e->getMessage());
        }
    }

    /**
     * Obtener el ID del último registro insertado
     */
    public function lastInsertId() {
        try {
            $connection = $this->getConnection();
            $stmt = $connection->query("SELECT SCOPE_IDENTITY() as id");
            $row = $stmt->fetch();
            return $row['id'];
        } catch (PDOException $e) {
            throw new Exception("Error al obtener el último ID: " . $e->getMessage());
        }
    }
}
