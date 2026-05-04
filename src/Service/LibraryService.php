<?php
declare(strict_types=1);

namespace App\Library\Service;

use App\Library\Config\LibraryConfig;
use App\Library\Repository\BookRepository;
use App\Library\Repository\BorrowRepository;

class LibraryService
{
    private BookRepository $bookRepository;
    private BorrowRepository $borrowRepository;

    public function __construct(
        BookRepository $bookRepository,
        BorrowRepository $borrowRepository
    ) {
        $this->bookRepository   = $bookRepository;
        $this->borrowRepository = $borrowRepository;
    }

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

    public function calculateFine(string $dueDate): float
    {
        $due   = strtotime($dueDate);
        $today = strtotime(date('Y-m-d'));
        $diff  = ($today - $due) / (60 * 60 * 24);

        return $diff > 0 ? $diff * LibraryConfig::DAILY_FINE_RATE : 0.0;
    }

    public function getOverdueBooks(): array
    {
        return $this->borrowRepository->findOverdueBooks();
    }
}