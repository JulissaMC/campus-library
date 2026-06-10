<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';
migrate();

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$pdo = db();

try {
    if ($method === 'GET' && $path === '/books') {
        json_response($pdo->query('SELECT * FROM books ORDER BY id DESC')->fetchAll());
    }

    if ($method === 'POST' && $path === '/books') {
        $data = input_json();
        if (empty($data['title']) || empty($data['author']) || empty($data['category'])) json_response(['error' => 'title, author and category are required'], 422);
        $stmt = $pdo->prepare('INSERT INTO books(title, author, category) VALUES (?, ?, ?)');
        $stmt->execute([$data['title'], $data['author'], $data['category']]);
        json_response(['id' => $pdo->lastInsertId(), 'message' => 'Book created'], 201);
    }

    if ($method === 'GET' && $path === '/users') {
        json_response($pdo->query('SELECT * FROM users ORDER BY id DESC')->fetchAll());
    }

    if ($method === 'GET' && $path === '/loans') {
        $sql = 'SELECT l.id, b.title book, u.name user, l.loaned_at, l.returned_at FROM loans l JOIN books b ON b.id = l.book_id JOIN users u ON u.id = l.user_id ORDER BY l.id DESC';
        json_response($pdo->query($sql)->fetchAll());
    }

    if ($method === 'POST' && $path === '/loans') {
        $data = input_json();
        $bookId = (int)($data['book_id'] ?? 0);
        $userId = (int)($data['user_id'] ?? 0);
        $book = $pdo->prepare('SELECT * FROM books WHERE id = ? AND available = 1');
        $book->execute([$bookId]);
        if (!$book->fetch()) json_response(['error' => 'Book not available'], 422);
        $stmt = $pdo->prepare('INSERT INTO loans(book_id, user_id, loaned_at) VALUES (?, ?, ?)');
        $stmt->execute([$bookId, $userId, date('c')]);
        $pdo->prepare('UPDATE books SET available = 0 WHERE id = ?')->execute([$bookId]);
        json_response(['id' => $pdo->lastInsertId(), 'message' => 'Loan created'], 201);
    }

    json_response(['error' => 'Endpoint not found'], 404);
} catch (Throwable $exception) {
    json_response(['error' => $exception->getMessage()], 500);
}
