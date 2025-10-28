<?php
require 'spoj.php'; // konekcija s bazom
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // uključujem detaljno prijavljivanje grešaka u MySQL-u

include 'header.php'; // header uključuje session_start()

// Provjera je li korisnik prijavljen
if (!isset($_SESSION['id'])) {
    header("Location: login.php"); // ako nije, preusmjeravam ga na login
    exit;
}

// Provjeravam je li forma za rezervaciju poslana
if (isset($_POST['rezervacija_submit'])) {
    $user_id = $_SESSION['id'];
    $ime = $_POST['ime'] ?? '';
    $prezime = $_POST['prezime'] ?? '';
    $e_mail = $_POST['e_mail'] ?? '';
    $broj_osoba = isset($_POST['broj_osoba']) ? (int)$_POST['broj_osoba'] : 0;
    $poruka = $_POST['poruka'] ?? '';

  try {
     // Pripremam SQL upit za unos rezervacije u tablicu
    $stmt = $conn->prepare("INSERT INTO rezervacije (user_id, ime, prezime, e_mail, broj_osoba, poruka) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssis", $user_id, $ime, $prezime, $e_mail, $broj_osoba, $poruka);
    $stmt->execute();
    $stmt->close();

    // Ako je sve prošlo dobro, prikazujem alert i vraćam korisnika na contact.php
    echo "<script>
        alert('Vaša rezervacija je uspješno poslana!');
        window.location.href = 'contact.php';
    </script>";
} catch (Exception $e) {
    // Ako se dogodi greška pri unosu
    echo "<p style='color:red;'>Došlo je do greške: " . $e->getMessage() . "</p>";
}

}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container my-5">
    <h3 class="text-center mb-4">Za rezervaciju popunite obrazac</h3>
    <form id="contactForm" method="post" action="contact.php">
        <div class="form-group">
            <input type="text" class="form-control" name="ime" placeholder="Vaše ime" required>
        </div>
        <div class="form-group">
            <input type="text" class="form-control" name="prezime" placeholder="Vaše prezime" required>
        </div>
        <div class="form-group">
            <input type="email" class="form-control" name="e_mail" placeholder="Vaš e-mail" required>
        </div>
        <div class="form-group">
            <select class="custom-select form-control" name="broj_osoba" required>
                <option disabled selected>Odaberite broj osoba*</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
        </div>
        <div class="form-group">
            <textarea class="form-control" name="poruka" placeholder="Vaša poruka" rows="4"></textarea>
        </div>
        <div class="text-center">
            <button class="btn btn-primary" type="submit" name="rezervacija_submit" style="background-color: #6B4C90; border-color: #6B4C90;">Pošalji poruku</button>
        </div>
    </form>
</div>

<!-- Modal za potvrdu -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rezervacija poslana</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Zatvori">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Vaša rezervacija je uspješno poslana. Hvala na povjerenju!
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Zatvori</button>
            </div>
        </div>
    </div>
</div>

<!-- Kontakt -->
<div class="contact-imfo-box">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <i class="fa fa-volume-control-phone"></i>
                <div class="overflow-hidden">
                    <h4>Telefon</h4>
                    <p class="lead">091 33 55 302</p>
                </div>
            </div>
            <div class="col-md-4">
                <i class="fa fa-envelope"></i>
                <div class="overflow-hidden">
                    <h4>Email</h4>
                    <p class="lead">restoran@gmail.com</p>
                </div>
            </div>
            <div class="col-md-4">
                <i class="fa fa-map-marker"></i>
                <div class="overflow-hidden">
                    <h4>Lokacija</h4>
                    <p class="lead">Vukovarska 5, Osijek</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer-area bg-f">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <h3>O nama</h3>
                <p>U elegantnom ambijentu restorana uživajte u izboru gotovih jela, jela po narudžbi te izboru specijaliteta sa roštilja na drveni ugljen. U sklopu restorana Lipa nalazi se dvorana u kojoj, osim klasičnih ručkova organiziramo i sve vrste svečanosti.</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3>Radno vrijeme</h3>
                <p><span class="text-color">Ponedjeljak-Petak:</span> 9:00 h - 22:00 h</p>
                <p><span class="text-color">Subota-Nedjelja:</span> 12:00 h - 21:00 h</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3>Kontakt informacije</h3>
                <p class="lead">Vukovarska 5, Osijek</p>
                <p class="lead"><a href="#">091 33 55 302</a></p>
                <p><a href="#"> restoranlipa@gmail.com</a></p>
            </div>
            <div class="col-lg-3 col-md-6">
                   <h3>Pretplatite se</h3>
    <div class="subscribe_form">
        <form id="subscribe-form">
            <input name="email" id="subs-email" class="form_input" placeholder="Email Adresa..." type="email" required>
            <button type="submit" class="submit">PRETPLATI SE</button>
        </form>
        <div id="subscribe-message" style="margin-top:10px;color:green;"></div>
    </div>
</div>
			</div>
		</div>
		
		<div class="copyright">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
						<p class="company-name">&copy; Anastasia Šmrčković</p>
					</div>
				</div>
			</div>
		</div>
		
	</footer>
	<!-- Kraj podnožja -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#subscribe-form').submit(function(e){
        e.preventDefault(); // sprječava reload stranice

        var email = $('#subs-email').val();

        $.ajax({
            url: 'pretplata.php',
            type: 'POST',
            data: {email: email},
            success: function(response){
                $('#subscribe-message').html(response); // prikaži poruku
                $('#subs-email').val(''); // očisti input nakon uspjeha
            },
            error: function(){
                $('#subscribe-message').html('Došlo je do greške. Pokušajte ponovno.');
            }
        });
    });
});
</script>
</body>
</html>

</body>
</html>
