<?php
declare(strict_types=1);

namespace App\Library\Service;

use App\Library\Config\LibraryConfig;
use App\Library\Repository\BookRepository;
use App\Library\Repository\BorrowRepository;

/**
 * Contains business logic for the Library System.
 *
 * This service class handles fine calculations, due date computation,
 * and coordinates between repositories to process borrow transactions.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class LibraryService
{
    /** @var BookRepository The book repository instance */
    private BookRepository $bookRepository;

    /** @var BorrowRepository The borrow repository instance */
    private BorrowRepository $borrowRepository;

    /**
     * Initializes the LibraryService with required repositories.
     *
     * @param BookRepository $bookRepository The book repository instance
     * @param BorrowRepository $borrowRepository The borrow repository instance
     */
    public function __construct(
        BookRepository $bookRepository,
        BorrowRepository $borrowRepository
    ) {
        $this->bookRepository   = $bookRepository;
        $this->borrowRepository = $borrowRepository;
    }

    /**
     * Processes a book borrow request for a student.
     *
     * Calculates the due date based on the number of borrow days
     * and delegates the insert to the borrow repository.
     *
     * @param int $studentId The student identifier
     * @param int $bookId The book identifier
     * @param int $days The number of borrow days
     * @return bool True if the borrow was successful
     */
    public function borrowBook(int $studentId, int $bookId, int $days): bool
    {
        $borrowDate = date('Y-m-d');
        $dueDate    = date('Y-m-d', strtotime('+' . $days . ' days'));

        return $this->borrowRepository->borrowBook(
            $studentId,
            $bookId,
            $borrowDate,
            $dueDate
        );
    }

    /**
     * Processes a book return and calculates the fine if overdue.
     *
     * @param int $recordId The borrow record identifier
     * @param string $dueDate The original due date
     * @return float The calculated fine amount
     */
    public function returnBook(int $recordId, string $dueDate): float
    {
        $fine = $this->calculateFine($dueDate);

        $this->borrowRepository->returnBook(
            $recordId,
            date('Y-m-d'),
            $fine
        );

        return $fine;
    }

    /**
     * Calculates the overdue fine based on the due date.
     *
     * Returns 0.0 if the book is not overdue.
     *
     * @param string $dueDate The due date in Y-m-d format
     * @return float The calculated fine amount
     */
    public function calculateFine(string $dueDate): float
    {
        $due   = strtotime($dueDate);
        $today = strtotime(date('Y-m-d'));
        $diff  = ($today - $due) / (60 * 60 * 24);

        return $diff > 0 ? $diff * LibraryConfig::DAILY_FINE_RATE : 0.0;
    }

    /**
     * Returns all overdue borrow records.
     *
     * @return array An array of overdue borrow records
     */
    public function getOverdueBooks(): array
    {
        return $this->borrowRepository->findOverdueBooks();
    }
}