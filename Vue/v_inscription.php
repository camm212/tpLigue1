<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU"
          crossorigin="anonymous">

    <style>
        .center {
            width: 50%;
            margin: auto;
        }


    </style>

</head>
<body>

<div class="center">
    <form class="form-group" action="/checkInscription" enctype="multipart/form-data" method="post">
        <label for="idNom">Nom </label>
        <input type="text" class="form-control" id="idNom" name="nom"/>

        <label for="idPrenom">Prénom </label>
        <input type="text" class="form-control" id="idPrenom" name="prenom"/>

        <label for="idEmail1">Email address</label>
        <input type="email" class="form-control" id="idEmail1" placeholder="Enter email" name="mail"/>

        <label for="idPass">Password</label>
        <input type="password" class="form-control" id="idPass" placeholder="Password" name="pass"/>

        <label>Sexe</label>
        <input class="form-check-input" value='H' type="radio" name="sexe" id="idSexe1" name="sexe"/>
        <label class="form-check-label" for="idSexe1"> Homme </label>

        <input class="form-check-input" value='F' type="radio" name="sexe" id="idSexe2" checked name="sexe"/>
        <label class="form-check-label" for="idSexe2"> Femme </label> <br>

        <label for="idNom">Votre Club favori </label>
        <select class="form-select" id="idClubFavori" aria-label="Choix du club favoris" name="favori">
            <option selected>Open this select menu</option>
            <?php
            //$listeDesClubs est fourni par le constroleur c_insription
            /** @var Club[] $listeDesClubs */
            foreach ($listeDesClubs as $value) {
                echo "<option value=" . $value->getId_club() . ">" . $value->getNom_club() . "</option>";
            }
            ?>
        </select>

        <label for="idPhotoProfil">Votre photo de profil </label>
        <input class="form-control" name="photo" type="file" placeholder="choisir une phote de profil"

        <label for="">Recevoir les News des clubs : </label>
        <input type="checkbox" value="?" id="idCheckAllSelect"/> <span> Sélectionner tout</span>
        <table class="center">
            <?php
            //$listeDesClubs est fourni par le constroleur c_insription
            /** @var Club[] $listeDesClubs */
            $i = 0;
            foreach ($listeDesClubs as $value) {
                if ($i == 0)
                    echo "<tr>";
                echo "<td> <input  name ='news[]' type='checkbox' value='" . $value->getId_club() . "'  id='id" . $i . "'/> " . $value->getNom_club() . " </td>";
                $i++;
                if ($i % 4 == 0)
                    echo "</tr><tr>";
            }
            ?>
        </table>
        <button type="submit" class="btn btn-primary" name="valider">S'inscrire</button>
    </form>
</div>

<script>
    var chkSelectAll = document.getElementById("idCheckAllSelect");
    chkSelectAll.onchange = function selectAll() {
        for (i = 0; i < 20; i++) {
            document.getElementById('id' + i).checked = chkSelectAll.checked;
        }
    };
</script>

</body>
</html>


