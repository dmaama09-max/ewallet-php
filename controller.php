<?php

require_once 'services.php';

function traiterChoix($choix)
{
    if ($choix === 1) {
        controllerCreerWallet();
    } elseif ($choix === 2) {
        echo "Fonctionnalité 'Faire Dépôt' à venir...\n";
    } elseif ($choix === 3) {
        echo "Fonctionnalité 'Faire Retrait' à venir...\n";
    } elseif ($choix === 4) {
        echo "Fonctionnalité 'Lister les Transactions' à venir...\n";
    }
}

function controllerCreerWallet()
{
    $telephone = readline("Numéro de téléphone : ");
    $nom       = readline("Nom du client : ");
    $solde     = readline("Solde initial : ");
    $code      = readline("Code secret : ");

    $resultat = creerWallet($telephone, $nom, $solde, $code);

    if ($resultat['succes']) {
        echo "Wallet créé avec succès !\n";
    } else {
        echo "Erreur : " . $resultat['message'] . "\n";
    }
}
