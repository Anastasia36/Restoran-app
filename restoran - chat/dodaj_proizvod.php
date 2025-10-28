<?php
// Ako sesija još nije pokrenuta, pokrećem je
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'spoj.php'; // Uključujem spajanje na bazu

// Samo admin može dodavati
if (!isset($_SESSION['uloga']) || $_SESSION['uloga'] !== 'admin') {
    http_response_code(403);
    echo "Nemate pravo pristupa!";
    exit;
}

// Dohvaćam podatke koje je frontend poslao (JSON format iz fetch API-ja)
$data = json_decode(file_get_contents("php://input"), true);

// Provjeravam jesu li svi potrebni podaci poslani
if (
    !$data ||
    !isset(
        $data['naziv'],
        $data['opis'],
        $data['cijena'],
        $data['slika'],
        $data['kategorija']
    )
) {
    http_response_code(400);
    echo "Neispravni podaci!";
    exit;
}

// Sprema vrijednosti iz JSON-a u varijable
$naziv     = $data['naziv'];
$opis      = $data['opis'];
$cijena    = floatval($data['cijena']); // cijenu pretvaram u decimalni broj
$slika     = $data['slika'];
$kategorija = $data['kategorija'];

// Pripremam SQL upit za dodavanje proizvoda u bazu
$stmt = $conn->prepare(
    "INSERT INTO proizvodi (naziv, opis, cijena, slika, kategorija)
     VALUES (?, ?, ?, ?, ?)"
);
// Vezujem podatke uz upit
// "s" = string, "d" = decimal (float), pa je redoslijed: string, string, decimal, string, string
$stmt->bind_param("ssdss", $naziv, $opis, $cijena, $slika, $kategorija);

// Ako je dodavanje uspjelo
if ($stmt->execute()) {
    echo "Uspješno dodano!";
} else {
    echo "Greška kod dodavanja!";
}
