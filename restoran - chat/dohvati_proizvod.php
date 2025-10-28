<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'spoj.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Neispravan ID"]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM proizvodi WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$proizvod = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($proizvod);
