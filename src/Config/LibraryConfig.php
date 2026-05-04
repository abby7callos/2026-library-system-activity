<?php
declare(strict_types=1);

namespace App\Library\Config;

/**
 * Contains application-wide constants for the Library System.
 *
 * This class centralizes all magic numbers and repeated strings
 * to prevent typos and make global changes easier.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class LibraryConfig
{
    /** @var float The daily fine rate for overdue books in PHP */
    public const DAILY_FINE_RATE = 5.00;

    /** @var int The default number of borrow days */
    public const DEFAULT_BORROW_DAYS = 14;

    /** @var int The maximum number of books a student can borrow */
    public const MAX_BORROW_LIMIT = 3;

    /** @var string Status constant for borrowed books */
    public const STATUS_BORROWED = 'borrowed';

    /** @var string Status constant for returned books */
    public const STATUS_RETURNED = 'returned';
}