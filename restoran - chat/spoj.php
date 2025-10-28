<?php
// Ovdje sam definirala podatke za spajanje na bazu
$servername = "localhost"; // Server baze, u mom slučaju localhost jer radim lokalno
$username = "root";   // Korisničko ime za bazu, po defaultu kod XAMPP-a je root
$password = "";      // Lozinka, ostavila sam prazno jer root nema lozinku
$dbname = "restorandb";   // Ime baze koju koristim

// Ovdje stvaram konekciju na bazu pomoću mysqli objekta
$conn = new mysqli($servername, $username, $password, $dbname);

// Postavila sam kodiranje na UTF-8 da mi ispravno prikazuje hrvatska slova (č,ć,ž,š,đ)
$conn->set_charset("utf8");

// Provjeravam je li se spajanje uspješno izvršilo
if ($conn->connect_error) {
        // Ako nije, ispisujem poruku o grešci i prekidam daljnje izvođenje
    die("Povezivanje na bazu nije uspjelo: " . $conn->connect_error);
}
?>
