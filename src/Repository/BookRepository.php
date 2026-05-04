<?php
declare(strict_types=1);

namespace App\Library\Repository;

use App\Library\Config\DatabaseConfig;
use App\Library\Entity\Book;

/**
 * Manages database operations for Book entities.
 *
 * This repository class encapsulates all SQL queries related to books,
 * ensuring consistent data access and preventing SQL injection through
 * prepared statements.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class BookRepository
{
    /** @var DatabaseConfig The active database connection instance */
    private DatabaseConfig $connection;

    /**
     * Initializes the BookRepository with a database connection.
     *
     * @param DatabaseConfig $connection The database connection instance
     */
    public function __construct(DatabaseConfig $connection)
    {
        $this->connection = $connection;
    }

    /**
     * Inserts a new book into the database.
     *
     * @param Book $book The book entity to persist
     * @return int The auto-generated book ID
     * @throws RuntimeException If the database query fails
     */
    public function addBook(Book $book): int
    {
        $sql  = 'INSERT INTO books (title, author, year, genre) VALUES (?, ?, ?, ?)';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $stmt->bind_param(
            'ssis',
            $book->getTitle(),
            $book->getAuthor(),
            $book->getYear(),
            $book->getGenre()
        );
        $stmt->execute();
        return $this->connection->getConnection()->insert_id;
    }

    /**
     * Finds a book by its unique identifier.
     *
     * @param int $bookId The book ID to search for
     * @return ?Book The book entity or null if not found
     */
    public function findById(int $bookId): ?Book
    {
        $sql  = 'SELECT * FROM books WHERE book_id = ?';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $stmt->bind_param('i', $bookId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return null;
        }
        $row = $result->fetch_assoc();
        return new Book(
            $row['title'],
            $row['author'],
            (int)$row['year'],
            $row['genre'],
            (int)$row['book_id']
        );
    }

    /**
     * Returns all books from the database.
     *
     * @return array An array of Book entities
     */
    public function findAll(): array
    {
        $sql    = 'SELECT * FROM books';
        $result = $this->connection->getConnection()->query($sql);
        $books  = [];
        while ($row = $result->fetch_assoc()) {
            $books[] = new Book(
                $row['title'],
                $row['author'],
                (int)$row['year'],
                $row['genre'],
                (int)$row['book_id']
            );
        }
        return $books;
    }

    /**
     * Searches for books by title or author keyword.
     *
     * @param string $keyword The search keyword
     * @return array An array of matching Book entities
     */
    public function searchBooks(string $keyword): array
    {
        $sql         = 'SELECT * FROM books WHERE title LIKE ? OR author LIKE ?';
        $stmt        = $this->connection->getConnection()->prepare($sql);
        $likeKeyword = '%' . $keyword . '%';
        $stmt->bind_param('ss', $likeKeyword, $likeKeyword);
        $stmt->execute();
        $result = $stmt->get_result();
        $books  = [];
        while ($row = $result->fetch_assoc()) {
            $books[] = new Book(
                $row['title'],
                $row['author'],
                (int)$row['year'],
                $row['genre'],
                (int)$row['book_id']
            );
        }
        return $books;
    }
}