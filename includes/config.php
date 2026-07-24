<?php

$conn = mysqli_connect(
    "mysql",
    "root",
    "root",
    "shop"
);

if (!$conn) {
    die("Erreur connexion : " . mysqli_connect_error());
}

echo "Connexion MySQL réussie !";

?>