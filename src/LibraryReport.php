<?php
declare(strict_types=1);

namespace App\Library;

use App\Library\Config\DatabaseConfig;
use App\Library\Config\LibraryConfig;

class LibraryReport
{
    private DatabaseConfig $connection;

    public function __construct(DatabaseConfig $connection)
    {
        $this->connection = $connection;
    }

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