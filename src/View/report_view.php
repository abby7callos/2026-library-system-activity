<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html>
<head><title>Library Report</title></head>
<body>
    <h1>Library Report</h1>
    <ul>
        <li>Total Books: <?= htmlspecialchars((string) $report['total_books']) ?></li>
        <li>Total Borrowed: <?= htmlspecialchars((string) $report['total_borrowed']) ?></li>
        <li>Total Returned: <?= htmlspecialchars((string) $report['total_returned']) ?></li>
        <li>Total Fines Collected: $<?= htmlspecialchars((string) $report['total_fines']) ?></li>
    </ul>
</body>
</html>