<?php

require_once 'services.php';

function traiterChoix($choix)
{
    if ($choix === 1) {
        controllerCreerWallet();
    } elseif ($choix === 2) {
        controllerFaireDepot();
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

function controllerFaireDepot()
{
    $telephone = readline("Numéro de téléphone : ");
    $montant   = readline("Montant à déposer : ");

    $resultat = faireDepot($telephone, $montant);

    if ($resultat['succes']) {
        echo "Dépôt effectué avec succès. Nouveau solde : " . $resultat['solde'] . " CFA\n";
    } else {
        echo "Erreur : " . $resultat['message'] . "\n";
    }
}
