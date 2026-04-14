<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';
$filter = $_GET['filter'] ?? 'all';

if (empty($query)) {
    echo json_encode([]);
    exit;
}

$results = searchBooks($conn, $query, $filter);

echo json_encode($results);
?>