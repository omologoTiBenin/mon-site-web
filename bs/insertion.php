<?php

    //Ouverture d'une connexion à la base de donnée projet 

    $objetPdo = new PDO("mysql:host=localhost; dbname=projet","root","");

    //préparation de la requête d'insertion (SQL)

    $pdoStatement = $objetPdo->prepare("INSERT INTO utilisateur VALUES(NULL, :email, :mdp)");

    //on lie chaque marqueur à une valeur
    $pdoStatement->bindValue(':email', $_POST['email'], PDO::PARAM_STR);
    $pdoStatement->bindValue(':mdp', $_POST['mdp'], PDO::PARAM_STR);

    //éxécution de la requête préparer
    $insertIsok = $pdoStatement->execute();

    if($insertIsok) {
        $message = "Le contact a été ajouter dans la bdd";
    } 
    else {
        $message = "Echec de l'insertion";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Insertion d'un utilisateur </h1>
    <p><?php echo $message  ?></p>
</body>
</html>
