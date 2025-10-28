<?php
// Provjeravam je li sesija već pokrenuta, ako nije - pokrećem je
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'spoj.php';  // Uključujem datoteku za spajanje na bazu

// Samo admin može brisati
if (!isset($_SESSION['uloga']) || $_SESSION['uloga'] !== 'admin') {
    http_response_code(403);
    echo "Nemate pravo pristupa!";
    exit;
}

// Dohvati podatke iz JSON-a
$data = json_decode(file_get_contents("php://input"), true);

// Ako nema podataka ili fali ID
if (!$data || !isset($data['id'])) {
    http_response_code(400);
    echo "Neispravni podaci!";
    exit;
}

// Pretvaram id u broj da spriječim SQL injection
$id = intval($data['id']);

// Pripremam SQL upit za brisanje proizvoda prema ID-u
$stmt = $conn->prepare("DELETE FROM proizvodi WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Proizvod je uspješno obrisan!";
} else {
    echo "Greška kod brisanja proizvoda!";
}
?>
