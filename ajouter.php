<?php 
    include "config.php";

if (isset($_POST["btn_ajouter"])) {
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $age = $_POST["age"];
    $filiere = trim($_POST["filiere"]);
    $email = trim($_POST["email"]);
    $mot_de_passe = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    $req = $pdo->prepare(
        "INSERT INTO utilisateur
        (nom, prenom, age, filiere, email, mot_de_passe, role)
        VALUES
        (:nom, :prenom, :age, :filiere, :email, :mot_de_passe, :role)"
    );

    $req->bindParam(":nom", $nom);
    $req->bindParam(":prenom", $prenom);
    $req->bindParam(":age", $age);
    $req->bindParam(":filiere", $filiere);
    $req->bindParam(":email", $email);
    $req->bindParam(":mot_de_passe", $mot_de_passe);
    $req->bindParam(":role", $role);

    if ($req->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erreur lors de l'ajout.";
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un utlisateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Ajoute utilisateur</h1>

        <form action="" method="post" enctype="">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" required placeholder="Votre nom..">

            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" required placeholder="Votre prenom..">
            
            <label for="age">Âge</label>
            <input type="number" id="age" name="age" min="1" required placeholder="Votre age..">

            <label for="filiere">Filière</label>
            <input type="text" id="filiere" name="filiere" required placeholder="Votre filière..">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="Votre email..">

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe"name="mot_de_passe"required placeholder="Votre mot de passe">
            <label for="role">Rôle</label>
            
            <select id="role" name="role" required>
                <option value="secretaire">secretaire</option>
                <option value="lecteur">lecteur</option>
                <option value="administrateur">Administrateur</option>
            </select>


            <button style="background: orangered;" type="submit" name="btn_ajouter">Ajouter un utilisateur</button>
        </form>

        <a class="retour" href="index.php">Retour à la liste</a>
    </main>
</body>
</html>
