<?php 
declare(strict_types=1);

namespace App\Library\Repository;

use App\Library\Config\DatabaseConfig;
use App\Library\Entity\BorrowRecord;

use App\Library\Config\LibraryConfig;
class BorrowRepository
{
    private DatabaseConfig $connection;

    public function __construct(DatabaseConfig $connection)
    {
        $this->connection = $connection;
    }

    public function borrowBook(int $studentId, int $bookId, string $borrowDate, string $dueDate): bool

    {
        $sql = 'INSERT INTO borrow_records (student_id, book_id, borrow_date, due_date, status) VALUES (?, ?, ?, ?, ?)';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $status = LibraryConfig::STATUS_BORROWED;
        $stmt->bind_param('iisss', $studentId, $bookId, $borrowDate, $dueDate, $status);
        $stmt->execute();
        return true;
    }


    public function returnBook(int $recordId, string $returnDate, float $fineAmount): bool
    {
        $sql = 'UPDATE borrow_records SET return_date = ?, fine_amount = ?, status = ? WHERE record_id = ?';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $status = LibraryConfig::STATUS_RETURNED;
        $stmt->bind_param('sdsi', $returnDate, $fineAmount, $status, $recordId);
        return $stmt->execute();
    }

    public function findOverdueBooks(): array
    {
        $sql = 'SELECT br.*, b.title, s.name FROM borrow_records br 
        JOIN books b ON br.book_id = b.book_id 
        JOIN students s ON br.student_id = s.student_id 
        WHERE br.due_date < ? AND br.status = ?';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $currentDate = date('Y-m-d');
        $status = LibraryConfig::STATUS_BORROWED;
        $stmt->bind_param('ss', $currentDate, $status);
        $stmt->execute();
        $result = $stmt->get_result();
        $overdueBooks = [];
        while ($row = $result->fetch_assoc()) {
                $overdueBooks[] = [
                    'record_id' => (int)$row['record_id'],
                    'student_name' => $row['name'],
                    'book_title' => $row['title'],
                    'due_date' => $row['due_date']
                ];
        }
        return $overdueBooks;
    }

}