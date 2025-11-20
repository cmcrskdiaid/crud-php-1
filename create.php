<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $poste = $_POST['poste'];
    $departement = $_POST['departement'];
    $email = $_POST['email'];

    $sql = "INSERT INTO employees (nom, prenom, age, poste, departement, email)
            VALUES ('$nom', '$prenom', '$age', '$poste', '$departement', '$email')";
    $conn->query($sql);
}

header("Location: index.php");
exit;
?>
