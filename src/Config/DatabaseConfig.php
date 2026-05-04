<?php
declare(strict_types=1);

class DatabaseConfig
{
    private string $host;
    private string $username;
    private string $password;
    private string $database;
    private mysqli $connection;

    public function __construct(
        string $host,
        string $username,
        string $password,
        string $database
    ) {
        $this->host     = $host;
        $this->username = $username;
        $this->password = $password;
        $this->database = $database;
    }

    public function connect(): void
    {
        $this->connection = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->connection->connect_error) {
            throw new RuntimeException(
                'Database connection failed: ' . $this->connection->connect_error
            );
        }
    }

    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}