<?php
declare(strict_types=1);

namespace App\Library\Config;

use RuntimeException;

/**
 * Handles database connection for the Library System.
 *
 * This class manages the MySQL database connection and provides
 * a single connection instance to be used across the application.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class DatabaseConfig
{
    /** @var string The database host address */
    private string $host;

    /** @var string The database username */
    private string $username;

    /** @var string The database password */
    private string $password;

    /** @var string The database name */
    private string $database;

    /** @var mysqli The active database connection instance */
    private mysqli $connection;

    /**
     * Initializes the database configuration with connection credentials.
     *
     * @param string $host The database host address
     * @param string $username The database username
     * @param string $password The database password
     * @param string $database The database name
     */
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

    /**
     * Establishes a connection to the MySQL database.
     *
     * @return void
     * @throws RuntimeException If the connection fails
     */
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

    /**
     * Returns the active database connection instance.
     *
     * @return mysqli The active connection
     */
    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}