<!DOCTYPE html>
<html lang="hr">
<head>
	<link rel="icon" type="image/x-icon" href="/slike/logo.jpg">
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
<?php include 'header.php'; ?>
	<!-- Kraj zaglavlja -->

    <div class="container mt-5">
        <div class="text-center">
            <h1 class="mb-3">Galerija naših specijaliteta</h1>
            <p class="lead">Dobrodošli u svijet gastronomske čarolije! Uživajte u vizualnom prikazu naših delicija i pripremite se za jedinstveno kulinarsko iskustvo.</p>
        </div>
	
    	<!-- Početak Menu-a -->
	<div class="menu-box">
			<div class="row">
				<div class="col-lg-12">
				</div>
			</div>
			
				
			<div class="row special-list">
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo2.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo3.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo4.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo5.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo6.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo7.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo8.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
				
				<div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo9.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>

                <div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo10.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>

                <div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo11.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>

                <div class="col-lg-4 col-md-6">
					<div class="gallery-single fix">
						<img src="slike/jelo12.jpg"  style="width:100%">
						<div class="why-text">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Kraj Menu-a -->

	    <!-- Lightbox Element -->
		<div id="lightbox" onclick="closeLightbox()">
			<span id="prev" onclick="prevImage(event)">&#10094;</span>
			<img id="lightboxImage" src="" alt="Lightbox Image">
			<span id="next" onclick="nextImage(event)">&#10095;</span>
		  </div>


    
	
	<!-- Početak kontakta -->
		<div class="contact-imfo-box">
		<div class="container">
			<div class="row">
				<div class="col-md-4">
					<i class="fa fa-volume-control-phone"></i>
					<div class="overflow-hidden">
						<h4>Telefon</h4>
						<p class="lead">
							091 33 55 302
						</p>
					</div>
				</div>
				<div class="col-md-4">
					<i class="fa fa-envelope"></i>
					<div class="overflow-hidden">
						<h4>Email</h4>
						<p class="lead">
							restoran@gmail.com
						</p>
					</div>
				</div>
				<div class="col-md-4">
					<i class="fa fa-map-marker"></i>
					<div class="overflow-hidden">
						<h4>Lokacija</h4>
						<p class="lead">
							Vukovarska 5, Osijek
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Kraj kontakta -->

	<!-- Početak podnožja -->
	<footer class="footer-area bg-f">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<h3>O nama</h3>
					<p>U elegantnom ambijentu restorana uživajte u izboru gotovih jela, jela po narudžbi te izboru specijaliteta sa roštilja na drveni ugljen. U sklopu restorana Lipa nalazi se dvorana u kojoj, osim klasičnih ručkova organiziramo i sve vrste svečanosti.</p>
				</div>
				<div class="col-lg-3 col-md-6">
					<h3>Radno vrijeme</h3>
					<p><span class="text-color">Ponedjeljak-Petak: 9:00 h - 22:00 h</p>
					<p><span class="text-color">Subota-Nedjelja: 12:00 h - 21:00 h</p>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
	<script src="script.js"></script>

</body>
</html>