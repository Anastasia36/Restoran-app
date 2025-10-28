<?php
// Provjeravam je li zahtjev poslan metodom POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require 'spoj.php'; // uključujem spajanje na bazu

    // Dohvaćam podatke koje je frontend poslao (JSON format)
    $data = json_decode(file_get_contents("php://input"), true);

    // Ako nema podataka, ispisujem grešku
    if (!$data) {
        echo "Greška: Nema podataka.";
        exit;
    }

    // Sprema podatke iz JSON-a u varijable
    $id        = $data['id'];
    $naziv     = $data['naziv'];
    $opis      = $data['opis'];
    $cijena    = $data['cijena'];
    $slika     = $data['slika'];
    $kategorija= $data['kategorija'];

    // SQL upit za ažuriranje proizvoda
    $sql = "UPDATE proizvodi 
            SET naziv=?, opis=?, cijena=?, slika=?, kategorija=? 
            WHERE id=?";

    // Pripremam statement
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        echo "Greška u pripremi: " . $conn->error;
        exit;
    }

    // Vežem parametre:
    // s = string, d = double (decimalni broj), i = integer
    $stmt->bind_param("ssdssi", $naziv, $opis, $cijena, $slika, $kategorija, $id);

    // Izvršavam upit i provjeravam uspjeh
    if ($stmt->execute()) {
        echo "Proizvod uspješno ažuriran!";
    } else {
        echo "Greška kod ažuriranja: " . $stmt->error;
    }

    // Zatvaram statement i konekciju
    $stmt->close();
    $conn->close();
}
?>
