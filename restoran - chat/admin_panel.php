<?php
session_start(); // pokrećem sesiju da mogu koristiti podatke o adminu
require 'spoj.php';   // uključujem datoteku za spajanje na bazu

//Dozvoljeno samo adminu
if (!isset($_SESSION['uloga']) || $_SESSION['uloga'] !== 'admin') {
    // ako korisnik nije prijavljen ili nema ulogu "admin",
    // preusmjeravam ga na početnu stranicu
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Admin panel</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Admin panel</h2>

    <!-- REZERVACIJE -->
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            Rezervacije korisnika
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Ime</th>
			    <th>Prezime</th>
                            <th>Email</th>
                            <th>Datum</th>
                            <th>Broj osoba</th>
                            <th>Poruka</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $rez = $conn->query("SELECT * FROM rezervacije ORDER BY id DESC");
                        if ($rez && $rez->num_rows > 0) {
                            while ($r = $rez->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$r['id']}</td>
                                    <td>{$r['ime']}</td>
                                    <td>{$r['prezime']}</td>
                                    <td>{$r['e_mail']}</td>
                                    <td>{$r['datum_vrijeme']}</td>
                                    <td>{$r['broj_osoba']}</td>
                                    <td>{$r['poruka']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>Nema rezervacija.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- PRETPLATE -->
    <div class="card">
        <div class="card-header bg-success text-white">
            Pretplate korisnika
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Datum prijave</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $pret = $conn->query("SELECT * FROM pretplata ORDER BY id DESC");
                        if ($pret && $pret->num_rows > 0) {
                            while ($p = $pret->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$p['id']}</td>
                                    <td>{$p['email']}</td>
                                    <td>{$p['created_at']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>Nema pretplata.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
