<?php

require_once 'controller.php';

function afficherMenu()
{
    echo "\n** Menu Distributeur **\n";
    echo "1 - Créer Wallet\n";
    echo "2 - Faire Dépôt\n";
    echo "3 - Faire Retrait\n";
    echo "4 - Lister les Transactions\n";
    echo "0 - Quitter\n";
}

$continuer = true;

while ($continuer) {

    afficherMenu();
    $saisie = readline("Votre choix : ");

    // RG 0.2 : on rejette tout ce qui n'est pas un entier valide
    if (!is_numeric($saisie) || (int) $saisie != $saisie) {
        echo "Choix invalide, veuillez réessayer\n";
        continue;
    }

    $choix = (int) $saisie;

    if ($choix < 0 || $choix > 4) {
        echo "Choix invalide, veuillez réessayer\n";
        continue;
    }

    if ($choix === 0) {
        echo "Au revoir !\n";
        $continuer = false;
        continue;
    }

    traiterChoix($choix);
}
