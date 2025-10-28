<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'spoj.php';

$category = $_GET['category'] ?? 'all';
$search   = $_GET['search'] ?? '';

$sql = "SELECT * FROM proizvodi WHERE 1";
$params = [];
$types  = '';

if ($category !== 'all') {
    $sql .= " AND kategorija = ?";
    $params[] = $category;
    $types   .= 's';
}
if (!empty($search)) {
    $sql .= " AND naziv LIKE ?";
    $params[] = "%$search%";
    $types   .= 's';
}

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    header('Content-Type: application/json');
    echo json_encode(["error" => "Greška u pripremi SQL upita: " . $conn->error]);
    exit;
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$proizvodi = [];
while ($row = $result->fetch_assoc()) {
    $proizvodi[] = $row;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($proizvodi, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
