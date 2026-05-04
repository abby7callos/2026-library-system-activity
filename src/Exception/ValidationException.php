<?php
declare(strict_types=1);

namespace App\Library\Exception;

use InvalidArgumentException;

/**
 * Exception thrown when input validation fails.
 *
 * @author Abegail R. Callos
 * @since 2026-05-04
 */
class ValidationException extends InvalidArgumentException
{
}