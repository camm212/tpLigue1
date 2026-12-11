<?php
if (!isset($questionCaptcha)) {
    include_once './Controleur/c_captcha.php';
    $questionCaptcha = genererCaptcha();
}
?>
<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="h4 text-center mb-4">Connexion</h1>
                        <?php if (!empty($erreur)) { ?>
                            <div class="alert alert-danger" role="alert">
                                <?= htmlspecialchars($erreur) ?>
                            </div>
                        <?php } ?>

                        <form action="/connexion" method="post">
                            <div class="mb-3">
                                <label for="login" class="form-label">Adresse mail</label>
                                <input type="email" class="form-control" id="login" name="login"
                                       placeholder="exemple@mail.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password"
                                       placeholder="Votre mot de passe" required>
                            </div>
                            <div class="mb-4">
                                <label for="captcha" class="form-label">
                                    Vérification : combien font <strong><?= htmlspecialchars($questionCaptcha ?? '') ?></strong> ?
                                </label>
                                <input type="number" class="form-control" id="captcha" name="captcha" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100" name="verifier">Se connecter</button>
                        </form>

                        <p class="text-center text-muted mt-3 mb-0">
                            Pas encore de compte ? <a href="/inscription">S'inscrire</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </body>
</html>
