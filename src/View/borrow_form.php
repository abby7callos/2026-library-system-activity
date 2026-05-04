<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html>
<head><title>Borrow a Book</title></head>
<body>
    <h1>Borrow a Book</h1>
    <form method="POST" action="?act=borrow">
        <label>Student ID:
            <input type="number" name="student_id" required>
        </label>
        <br>
        <label>Book ID:
            <input type="number" name="book_id" required>
        </label>
        <br>
        <label>Borrow Days:
            <input type="number" name="days" 
            value="<?= htmlspecialchars((string) \App\Library\Config\LibraryConfig::DEFAULT_BORROW_DAYS) ?>" required>
        </label>
        <br>
        <button type="submit">Borrow</button>
    </form>
</body>
</html>