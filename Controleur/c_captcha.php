<?php

function genererCaptcha(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $a = random_int(1, 9);
    $b = random_int(1, 9);
    $_SESSION['captcha_reponse'] = $a + $b;   // la réponse reste côté serveur
    return "$a + $b";
}

function verifierCaptcha($saisie): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $attendu = $_SESSION['captcha_reponse'] ?? null;
    unset($_SESSION['captcha_reponse']);       // usage unique, on ne peut pas le rejouer
    return $attendu !== null && is_numeric($saisie) && (int) $saisie === $attendu;
}