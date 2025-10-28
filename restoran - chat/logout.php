<?php
session_start();
session_unset(); // Briše sve varijable sesije
session_destroy(); // Uništava sesiju
header("Location: index.php"); // Preusmjerava na početnu
exit();
