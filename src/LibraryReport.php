<?php
declare(strict_types=1);

namespace App\Library;

use App\Library\Config\DatabaseConfig;
use App\Library\Config\LibraryConfig;

/**
 * Generates summary reports for the Library System.
 *
 * This class collects statistical data from the database
 * and returns it as a structured array for rendering in views.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class LibraryReport
{
    /** @var DatabaseConfig The active database connection instance */
    private DatabaseConfig $connection;

    /**
     * Initializes the LibraryReport with a database connection.
     *
     * @param DatabaseConfig $connection The database connection instance
     */
    public function __construct(DatabaseConfig $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Generates a summary report of the library system.
     *
     * Collects total books, borrowed, returned, and fine amounts
     * from the database and returns them as an associative array.
     *
     * @return array The report data
     */
    public function generateReport(): array
    {
        $conn = $this->connection->getConnection();

        $totalBooks = $conn->query(
            'SELECT COUNT(*) as count FROM books'
        )->fetch_assoc()['count'];

        $totalBorrowed = $conn->query(
            'SELECT COUNT(*) as count FROM borrow_records WHERE status = \'' . LibraryConfig::STATUS_BORROWED . '\''
        )->fetch_assoc()['count'];

        $totalReturned = $conn->query(
            'SELECT COUNT(*) as count FROM borrow_records WHERE status = \'' . LibraryConfig::STATUS_RETURNED . '\''
        )->fetch_assoc()['count'];

        $totalFines = $conn->query(
            'SELECT SUM(fine_amount) as total FROM borrow_records WHERE fine_amount > 0'
        )->fetch_assoc()['total'];

        return [
            'total_books'    => (int)$totalBooks,
            'total_borrowed' => (int)$totalBorrowed,
            'total_returned' => (int)$totalReturned,
            'total_fines'    => (float)($totalFines ?? 0.0)
        ];
    }
}