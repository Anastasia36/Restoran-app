<?php

// Ako sesija još nije pokrenuta, pokrećem je
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pokreće sesiju ili nastavlja postojeću
require 'spoj.php'; // Spajanje na bazu

// Provjera prijave
if (isset($_SESSION['id'])) {
    $username = $_SESSION['korisnicko_ime']; // spremam korisničko ime iz sesije
    $tip = $_SESSION['uloga']; // 'kupac' ili 'admin'
} else {
    $username = null; // ako nije prijavljen, postavljam na null
    $tip = null;
}

// Dohvaćam ime trenutne stranice (npr. index.php, login.php itd.)
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<!-- HTML zaglavlje -->
<div class="container text-center mt-4">
    <img src="slike/logo.jpg" alt="Logo" class="header-image">
    <h1 class="mt-2">RESTORAN</h1>
    <?php if($username): ?>
        <p>Dobrodošao, <?php echo $username; ?> |
      
        <a href="logout.php">Odjava</a></p>
    <?php else: ?>
        <a href="login.php">Prijava korisnika</a> |
        <a href="registracija.php">Registracija korisnika</a> |
        <a href="admin_login.php">Prijava administratora</a>
    <?php endif; ?>
</div>

<nav class="navbar navbar-expand-lg navbar-dark bg-custom">
    <div class="container">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item <?php if($current_page == 'index.php') echo 'active'; ?>">
                    <a class="nav-link" href="index.php">Početna</a>
                </li>
                <li class="nav-item <?php if($current_page == 'jelovnik.php') echo 'active'; ?>">
                    <a class="nav-link" href="jelovnik.php">Jelovnik</a>
                </li>
                <li class="nav-item <?php if($current_page == 'galerija.php') echo 'active'; ?>">
                    <a class="nav-link" href="galerija.php">Galerija</a>
                </li>
                <li class="nav-item <?php if($current_page == 'onama.php') echo 'active'; ?>">
                    <a class="nav-link" href="onama.php">O nama</a>
                </li>
                <li class="nav-item <?php if($current_page == 'contact.php') echo 'active'; ?>">
                    <a class="nav-link" href="contact.php">Rezervacija</a>
                </li>

 <?php if($tip === 'admin'): ?>
        <li class="nav-item <?php if($current_page == 'admin_panel.php') echo 'active'; ?>">
            <a class="nav-link" href="admin_panel.php">Admin panel</a>
        </li>
    <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
