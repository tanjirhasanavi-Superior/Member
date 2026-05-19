<?php
class DBConnection {
    private $host = '127.0.0.1';
    private $username = 'root';
    private $password = '';
    private $database = 'client';
    private $port = 4306;
    private $connection;

    public function __construct() { $this->connect(); }

    private function connect() {
        $this->connection = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database,
            $this->port
        );
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
        $this->connection->set_charset("utf8mb4");
    }

    public function getConnection() { return $this->connection; }
}

function getDB() {
    $db = new DBConnection();
    return $db->getConnection();
}
?>
