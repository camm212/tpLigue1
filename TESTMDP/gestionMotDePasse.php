<!DOCTYPE html>
<html>
<head>
    <title>Formulaire Bootstrap</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>

<?php
$pass = isset($_POST["password"]) ? $_POST["password"] : '';
?>


<div class="container">
    <h2>Gestion Mot de passe en PHP</h2>
    <form action="/gestionMdp" method="post">
        <div class="form-group">
            <label for="hash_algorithm">Algorithme de hachage :</label>
            <select class="form-select" id="hash_algorithm" name="hash_algorithm">
                <option value="SHA1">SHA1</option>
                <option value="MD5">MD5</option>
                <option value="Hash">Hash</option>
                <option value="Crypt">Crypt</option>
                <option value="PasswordHash">Password Hash</option>
            </select>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe :</label>
            <input type="password" class="form-control" id="password" name="password" required value="<?php echo $pass; ?>">
        </div>

        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>



    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        /* utiliser la fonction de hashage correspondante */
    }
    ?>
</div>

</body>
</html>
