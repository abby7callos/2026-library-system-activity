<?php
declare(strict_types=1);

namespace App\Library\Entity;

/**
 * Represents a book entity in the Library System.
 *
 * This entity class holds all data related to a single book
 * and provides getters and setters for accessing its properties.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class Book
{
    /** @var ?int The unique book identifier */
    private ?int $id;

    /** @var string The book title */
    private string $title;

    /** @var string The book author */
    private string $author;

    /** @var int The publication year */
    private int $year;

    /** @var string The book genre */
    private string $genre;

    /**
     * Initializes a Book entity with the given data.
     *
     * @param string $title The book title
     * @param string $author The book author
     * @param int $year The publication year
     * @param string $genre The book genre
     * @param ?int $id The unique book identifier
     */
    public function __construct(
        string $title,
        string $author,
        int $year,
        string $genre,
        ?int $id = null
    ) {
        $this->title  = $title;
        $this->author = $author;
        $this->year   = $year;
        $this->genre  = $genre;
        $this->id     = $id;
    }

    /**
     * Returns the book ID.
     *
     * @return ?int The book ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Sets the book ID.
     *
     * @param ?int $id The book ID
     * @return self
     */
    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Returns the book title.
     *
     * @return string The book title
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Sets the book title.
     *
     * @param string $title The book title
     * @return self
     */
    public function setTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    /**
     * Returns the book author.
     *
     * @return string The book author
     */
    public function getAuthor(): string
    {
        return $this->author;
    }

    /**
     * Sets the book author.
     *
     * @param string $author The book author
     * @return self
     */
    public function setAuthor(string $author): self
    {
        $this->author = $author;
        return $this;
    }

    /**
     * Returns the publication year.
     *
     * @return int The publication year
     */
    public function getYear(): int
    {
        return $this->year;
    }

    /**
     * Sets the publication year.
     *
     * @param int $year The publication year
     * @return self
     */
    public function setYear(int $year): self
    {
        $this->year = $year;
        return $this;
    }

    /**
     * Returns the book genre.
     *
     * @return string The book genre
     */
    public function getGenre(): string
    {
        return $this->genre;
    }

    /**
     * Sets the book genre.
     *
     * @param string $genre The book genre
     * @return self
     */
    public function setGenre(string $genre): self
    {
        $this->genre = $genre;
        return $this;
    }
}