<?php
declare(strict_types=1);

namespace App\Library\Repository;

use App\Library\Config\DatabaseConfig; 
use App\Library\Entity\Book;

class BookRepository
{
    private DatabaseConfig $connection;

    public function __construct(DatabaseConfig $connection)
    {
        $this->connection = $connection;
    }

    public function addBook (Book $book) : int 
    {
        $sql = 'INSERT INTO books (title, author, year, genre) VALUES (?, ?, ?, ?)';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $stmt->bind_param('ssis', $book->getTitle(), $book->getAuthor(), $book->getYear(), $book->getGenre());
        $stmt->execute();
        return $this->connection->getConnection()->insert_id;
    }

    public function findById(int $bookId) : ?Book 
    {
        $sql = 'SELECT * FROM books WHERE book_id = ?';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $stmt->bind_param('i', $bookId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 0) {
            return null;
        }
        $row = $result->fetch_assoc();
        new Book(
    $row['title'],
    $row['author'],
    (int)$row['year'],
    $row['genre'],
    (int)$row['book_id']
);

    }

    public function findAll() : array 
    {
        $sql = 'SELECT * FROM books';
        $result = $this->connection->getConnection()->query($sql);
        $books = [];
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

    public function searchBooks(string $keyword) : array 
    {
        $sql = 'SELECT * FROM books WHERE title LIKE ? OR author LIKE ?';
        $stmt = $this->connection->getConnection()->prepare($sql);
        $likeKeyword = '%' . $keyword . '%';
        $stmt->bind_param('ss', $likeKeyword, $likeKeyword);
        $stmt->execute();
        $result = $stmt->get_result();
        $books = [];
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