<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $age = $_POST['age'];
    $poste = $_POST['poste'];
    $departement = $_POST['departement'];
    $email = $_POST['email'];

    $sql = "UPDATE employees SET nom='$nom', prenom='$prenom', age='$age',
            poste='$poste', departement='$departement', email='$email' WHERE id=$id";
    $conn->query($sql);
}

header("Location: index.php");
exit;
?>