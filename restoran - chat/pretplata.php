<?php
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "restorandb"; // baza

// Stvaram konekciju na bazu pomoću mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

// Provjeravam je li konekcija uspjela
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);  // ako nije, ispisujem poruku i prekidam
}

// Provjeravam je li poslano nešto iz forme (polje email)
if(isset($_POST['email'])) {

    // Sprema email i čisti ga od potencijalno opasnih znakova
    $email = $conn->real_escape_string($_POST['email']);

    // Provjeravam je li email u ispravnom formatu
    if(filter_var($email, FILTER_VALIDATE_EMAIL)) {

        // Ako je ispravan, spremam ga u tablicu pretplata
        $sql = "INSERT INTO pretplata (email) VALUES ('$email')";

        // Ako je unos uspješan, ispisujem poruku zahvale
        if($conn->query($sql) === TRUE){
            echo "Hvala na pretplati! Primat ćete pogodnosti i novosti.";
        } else {
            // Ako dođe do greške (npr. email je već u bazi), ispisujem poruku
            echo "Već ste pretplaćeni ili došlo je do greške.";
        }
    } else {
        // Ako email nije ispravan format
        echo "Unesite ispravan email.";
    }
}

$conn->close();
?>
