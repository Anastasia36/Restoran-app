<?php
require 'spoj.php';  // Uključila sam datoteku za spajanje na bazu
$poruka = '';       // Ovdje spremam poruku za korisnika (npr. greška ili uspjeh)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Dohvaćanje podataka iz forme
    $ime = $conn->real_escape_string(trim($_POST['ime']));
    $prezime = $conn->real_escape_string(trim($_POST['prezime']));
    $e_mail = $conn->real_escape_string(trim($_POST['e_mail']));
    $k_ime = $conn->real_escape_string(trim($_POST['k_ime']));
    $lozinka = $conn->real_escape_string(trim($_POST['lozinka'])); 

    // Provjeri prazna polja
    if (empty($ime) || empty($prezime) || empty($e_mail) || empty($k_ime) || empty($lozinka)) {
        $poruka = "Molimo popunite sva polja.";
    } else {
        // Provjeri da li email ili korisničko ime već postoje
        $stmt = $conn->prepare("SELECT id FROM korisnici WHERE e_mail = ? OR k_ime = ?");
        $stmt->bind_param("ss", $e_mail, $k_ime);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $poruka = "Korisničko ime ili email već postoji.";
        } else {
            // Spremi korisnika u bazu (plain text lozinka)
            $stmt = $conn->prepare("INSERT INTO korisnici (ime, prezime, e_mail, k_ime, lozinka, uloga) VALUES (?, ?, ?, ?, ?, 'kupac')");
            $stmt->bind_param("sssss", $ime, $prezime, $e_mail, $k_ime, $lozinka);

            if ($stmt->execute()) {
                // Preusmjeri na login nakon uspješne registracije
                header("Location: login.php?registracija=uspjesna");
                exit;
            } else {
                $poruka = "Greška: " . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija korisnika</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Registracija korisnika</h2>

    <?php if($poruka): ?>
        <div class="alert alert-info"><?php echo $poruka; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label>Ime</label>
            <input type="text" name="ime" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prezime</label>
            <input type="text" name="prezime" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="e_mail" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Korisničko ime</label>
            <input type="text" name="k_ime" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Lozinka</label>
            <input type="text" name="lozinka" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="background-color: #6B4C90; border-color: #6B4C90;">
    Registriraj se
</button>

    </form>
</div>
</body>
</html>
