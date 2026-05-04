<?php
declare(strict_types=1);

namespace App\Library\Entity;

use App\Library\Config\LibraryConfig;

/**
 * Represents a borrow record entity in the Library System.
 *
 * This entity class holds all data related to a single borrow
 * transaction including fine amount and return status.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class BorrowRecord
{
    /** @var ?int The unique record identifier */
    private ?int $id;

    /** @var int The student identifier */
    private int $studentId;

    /** @var int The book identifier */
    private int $bookId;

    /** @var string The date the book was borrowed */
    private string $borrowDate;

    /** @var string The due date for returning the book */
    private string $dueDate;

    /** @var ?string The date the book was returned */
    private ?string $returnDate;

    /** @var float The fine amount for overdue return */
    private float $fineAmount;

    /** @var string The current status of the borrow record */
    private string $status;

    /**
     * Initializes a BorrowRecord entity with the given data.
     *
     * @param int $studentId The student identifier
     * @param int $bookId The book identifier
     * @param string $borrowDate The borrow date
     * @param string $dueDate The due date
     * @param ?string $returnDate The return date
     * @param float $fineAmount The fine amount
     * @param string $status The borrow status
     * @param ?int $id The unique record identifier
     */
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

    /**
     * Returns the record ID.
     *
     * @return ?int The record ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Sets the record ID.
     *
     * @param ?int $id The record ID
     * @return self
     */
    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Returns the student ID.
     *
     * @return int The student ID
     */
    public function getStudentId(): int
    {
        return $this->studentId;
    }

    /**
     * Sets the student ID.
     *
     * @param int $studentId The student ID
     * @return self
     */
    public function setStudentId(int $studentId): self
    {
        $this->studentId = $studentId;
        return $this;
    }

    /**
     * Returns the book ID.
     *
     * @return int The book ID
     */
    public function getBookId(): int
    {
        return $this->bookId;
    }

    /**
     * Sets the book ID.
     *
     * @param int $bookId The book ID
     * @return self
     */
    public function setBookId(int $bookId): self
    {
        $this->bookId = $bookId;
        return $this;
    }

    /**
     * Returns the borrow date.
     *
     * @return string The borrow date
     */
    public function getBorrowDate(): string
    {
        return $this->borrowDate;
    }

    /**
     * Sets the borrow date.
     *
     * @param string $borrowDate The borrow date
     * @return self
     */
    public function setBorrowDate(string $borrowDate): self
    {
        $this->borrowDate = $borrowDate;
        return $this;
    }

    /**
     * Returns the due date.
     *
     * @return string The due date
     */
    public function getDueDate(): string
    {
        return $this->dueDate;
    }

    /**
     * Sets the due date.
     *
     * @param string $dueDate The due date
     * @return self
     */
    public function setDueDate(string $dueDate): self
    {
        $this->dueDate = $dueDate;
        return $this;
    }

    /**
     * Returns the return date.
     *
     * @return ?string The return date
     */
    public function getReturnDate(): ?string
    {
        return $this->returnDate;
    }

    /**
     * Sets the return date.
     *
     * @param ?string $returnDate The return date
     * @return self
     */
    public function setReturnDate(?string $returnDate): self
    {
        $this->returnDate = $returnDate;
        return $this;
    }

    /**
     * Returns the fine amount.
     *
     * @return float The fine amount
     */
    public function getFineAmount(): float
    {
        return $this->fineAmount;
    }

    /**
     * Sets the fine amount.
     *
     * @param float $fineAmount The fine amount
     * @return self
     */
    public function setFineAmount(float $fineAmount): self
    {
        $this->fineAmount = $fineAmount;
        return $this;
    }

    /**
     * Returns the borrow status.
     *
     * @return string The borrow status
     */
    public function getStatus(): string
    {
        return $this->status;
    }

    /**
     * Sets the borrow status.
     *
     * @param string $status The borrow status
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }
}