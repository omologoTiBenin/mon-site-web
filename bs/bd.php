<?php
    $connexion = mysqli_connect("serveur", "utilisateur", "mot_de_passe", "nom_BDD");

    $result = mysqli_query($mysqli, "SELECT * From livre");

    Mysqli_close($connexion);