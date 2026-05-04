<?php 
declare(strict_types=1);

namespace App\Library\Entity;
use App\Library\Config\LibraryConfig;

class BorrowRecord
{
    private ?int $id;
    private int $studentId;
    private int $bookId;
    private string $borrowDate;
    private string $dueDate;
    private ?string $returnDate;
    private float $fineAmount;
    private string $status;

    public function __construct(
        int $studentId,
        int $bookId,
        string $borrowDate,
        string $dueDate,
        ?string $returnDate = null,
        float $fineAmount = 0.0,
        string $status = LibraryConfig::STATUS_BORROWED,
        ?int $id = null
    ) {
        $this->studentId  = $studentId;
        $this->bookId     = $bookId;
        $this->borrowDate = $borrowDate;
        $this->dueDate    = $dueDate;
        $this->returnDate = $returnDate;
        $this->fineAmount = $fineAmount;
        $this->status     = $status;
        $this->id         = $id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getStudentId(): int
    {
        return $this->studentId;
    }

    public function setStudentId(int $studentId): self
    {
        $this->studentId = $studentId;
        return $this;
    }

    public function getBookId(): int
    {
        return $this->bookId;
    }

    public function setBookId(int $bookId): self
    {
        $this->bookId = $bookId;
        return $this;
    }

    public function getBorrowDate(): string
    {
        return $this->borrowDate;
    }

    public function setBorrowDate(string $borrowDate): self
    {
        $this->borrowDate = $borrowDate;
        return $this;
    }

    public function getDueDate(): string
    {
        return $this->dueDate;
    }

    public function setDueDate(string $dueDate): self
    {
        $this->dueDate = $dueDate;
        return $this;
    }

    public function getReturnDate(): ?string
    {
        return $this->returnDate;
    }

    public function setReturnDate(?string $returnDate): self
    {
        $this->returnDate = $returnDate;
        return $this;
    }

    public function getFineAmount(): float
    {
        return $this->fineAmount;
    }

    public function setFineAmount(float $fineAmount): self
    {
        $this->fineAmount = $fineAmount;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }
}
