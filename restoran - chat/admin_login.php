<?php
session_start(); // pokrećem sesiju da mogu spremiti podatke o prijavi
require 'spoj.php'; // spajanje na bazu

$message = '';  // ovdje spremam poruke (greške ili obavijesti)

// Provjeravam je li forma poslana metodom POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login']; // dohvaćam unos iz forme (može biti email ili korisničko ime)
    $lozinka = $_POST['lozinka']; // dohvaćam lozinku iz forme

    // Pripremam SQL upit koji traži korisnika prema emailu ili korisničkom imenu
    $stmt = $conn->prepare("SELECT * FROM korisnici WHERE e_mail = ? OR k_ime = ?");
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $result = $stmt->get_result();

    // Ako korisnik postoji
    if ($row = $result->fetch_assoc()) {

        // Provjeravam je li lozinka ista kao u bazi (trenutno u običnom tekstu)
        if ($row['lozinka'] === $lozinka) {

            // Dodatno provjeravam je li uloga admin
            if ($row['uloga'] === 'admin') {

                // Ako je admin → spremam podatke u sesiju
                $_SESSION['id'] = $row['id'];
                $_SESSION['korisnicko_ime'] = $row['k_ime'];
                $_SESSION['uloga'] = $row['uloga'];

                // Preusmjeravam admina na početnu stranicu
                header("Location: index.php");
                exit;
            } else {

                // Ako korisnik nije admin
                $message = "Samo administrator se može prijaviti ovdje!";
            }
        } else {

            // Ako lozinka nije ispravna
            $message = "Neispravna lozinka!";
        }
    } else {

        // Ako ne postoji korisnik s tim podacima
        $message = "Korisničko ime ili email ne postoji!";
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava administratora</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Prijava administratora</h2>

    <?php if(!empty($message)) { echo '<div class="alert alert-danger text-center">'.$message.'</div>'; } ?>

    <form method="post" action="">
        <div class="mb-3">
            <label>Email ili korisničko ime</label>
            <input type="text" name="login" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Lozinka</label>
            <input type="password" name="lozinka" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary"  style="background-color: #6B4C90; border-color: #6B4C90;">Prijava</button>
    </form>
</div>
</body>
</html>
