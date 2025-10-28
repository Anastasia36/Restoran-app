<?php
header('Content-Type: application/json');  // Kažem pregledniku da vraćam JSON podatke
require 'spoj.php';  // Uključujem spajanje na bazu

// Dohvaćam parametre iz URL-a (search i category)
// Ako nisu postavljeni, stavljam prazno ili 'all'
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : 'all';

// SQL upit
$sql = "SELECT * FROM proizvodi";
$where = [];  // ovdje ću spremiti uvjete

// Ako korisnik odabere kategoriju različitu od 'all', filtriram po kategoriji
if ($category !== 'all') {
    $where[] = "kategorija = '$category'";
}

// Ako korisnik upiše nešto u pretragu, tražim po nazivu i opisu
if ($search !== '') {
    $where[] = "(naziv LIKE '%$search%' OR opis LIKE '%$search%')";
}

// Ako postoje uvjeti, dodajem ih u SQL
if (count($where) > 0) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

// Izvršavam upit
$result = $conn->query($sql);

$proizvodi = []; // ovdje spremam sve proizvode
while ($p = $result->fetch_assoc()) {
        // Ako nema slike, koristim placeholder
    if (empty($p['slika'])) {
        $p['slika'] = 'slike/placeholder.png';
    } 
    // Ako slika nije URL (http) i ne počinje s "slike/", dodajem prefiks "slike/"
    elseif (!preg_match('/^https?:\/\//', $p['slika']) && strpos($p['slika'], 'slike/') !== 0) {
        $p['slika'] = 'slike/' . $p['slika'];
    }
    // Ako počinje s http → koristi direktno iz baze
    $proizvodi[] = $p; // dodajem proizvod u listu
}

// Vraćam rezultate kao JSON
echo json_encode($proizvodi, JSON_UNESCAPED_UNICODE);
