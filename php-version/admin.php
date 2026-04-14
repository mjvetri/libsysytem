<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'login':
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (authenticateAdmin($conn, $username, $password)) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                header('Location: index.php');
                exit;
            } else {
                $_SESSION['login_error'] = 'Invalid username or password';
                header('Location: index.php');
                exit;
            }
            break;

        case 'logout':
            session_destroy();
            header('Location: index.php');
            exit;
            break;

        case 'saveBook':
            if (!isset($_SESSION['admin_logged_in'])) {
                header('Location: index.php');
                exit;
            }

            $bookData = [
                'bookId' => $_POST['bookId'] ?? '',
                'title' => $_POST['title'] ?? '',
                'author' => $_POST['author'] ?? '',
                'genre' => $_POST['genre'] ?? '',
                'isbn' => $_POST['isbn'] ?? '',
                'total' => (int)($_POST['total'] ?? 0),
                'available' => (int)($_POST['available'] ?? 0),
                'description' => $_POST['description'] ?? '',
                'cover' => $_POST['cover'] ?? ''
            ];

            if (saveBook($conn, $bookData)) {
                header('Location: index.php');
                exit;
            } else {
                $_SESSION['error'] = 'Failed to save book';
                header('Location: index.php');
                exit;
            }
            break;

        case 'deleteBook':
            if (!isset($_SESSION['admin_logged_in'])) {
                header('Location: index.php');
                exit;
            }

            $bookId = (int)($_POST['bookId'] ?? 0);
            if ($bookId > 0 && deleteBook($conn, $bookId)) {
                header('Location: index.php');
                exit;
            } else {
                $_SESSION['error'] = 'Failed to delete book';
                header('Location: index.php');
                exit;
            }
            break;
    }
}

// If not a POST request or no valid action, redirect to index
header('Location: index.php');
exit;
?>