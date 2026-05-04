<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Config/DatabaseConfig.php';
require_once __DIR__ . '/../src/Config/LibraryConfig.php';
require_once __DIR__ . '/../src/Entity/Book.php';
require_once __DIR__ . '/../src/Entity/BorrowRecord.php';
require_once __DIR__ . '/../src/Entity/Student.php';
require_once __DIR__ . '/../src/Repository/BookRepository.php';
require_once __DIR__ . '/../src/Repository/BorrowRepository.php';
require_once __DIR__ . '/../src/Service/LibraryService.php';
require_once __DIR__ . '/../src/LibraryReport.php';
require_once __DIR__ . '/../src/Exception/DatabaseException.php';
require_once __DIR__ . '/../src/Exception/ValidationException.php';

use App\Library\Config\DatabaseConfig;
use App\Library\Config\LibraryConfig;
use App\Library\Entity\Book;
use App\Library\Repository\BookRepository;
use App\Library\Repository\BorrowRepository;
use App\Library\Service\LibraryService;
use App\Library\LibraryReport;
use App\Library\Exception\DatabaseException;

// Step 1 — Connect to database
try {
    $db = new DatabaseConfig('localhost', 'root', '', 'library_db');
    $db->connect();
} catch (DatabaseException $e) {
    die('Connection failed: ' . $e->getMessage());
}

// Step 2 — Boot up repositories and services
$bookRepository  = new BookRepository($db);
$borrowRepository = new BorrowRepository($db);
$libraryService  = new LibraryService($bookRepository, $borrowRepository);
$libraryReport   = new LibraryReport($db);

// Step 3 — Handle actions
$act = $_GET['act'] ?? 'list';

if ($act === 'list') {
    $books = $bookRepository->findAll();
    require_once __DIR__ . '/../src/View/book_list.php';

} elseif ($act === 'add') {
    $book = new Book(
        $_POST['title'],
        $_POST['author'],
        (int)$_POST['year'],
        $_POST['genre']
    );
    $bookRepository->addBook($book);
    header('Location: ?act=list');
    exit;

} elseif ($act === 'borrow') {
    $libraryService->borrowBook(
        (int)$_POST['student_id'],
        (int)$_POST['book_id'],
        (int)$_POST['days']
    );
    header('Location: ?act=list');
    exit;

} elseif ($act === 'return') {
    $fine = $libraryService->returnBook(
        (int)$_POST['record_id'],
        $_POST['due_date']
    );
    echo "Book returned! Fine: $" . $fine;

} elseif ($act === 'report') {
    $report = $libraryReport->generateReport();
    require_once __DIR__ . '/../src/View/report_view.php';

} elseif ($act === 'borrow_form') {
    require_once __DIR__ . '/../src/View/borrow_form.php';
}