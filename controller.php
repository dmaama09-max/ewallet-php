<?php

require_once 'services.php';

function traiterChoix($choix)
{
    if ($choix === 1) {
        controllerCreerWallet();
    } elseif ($choix === 2) {
        controllerFaireDepot();
    } elseif ($choix === 3) {
        controllerFaireRetrait();
    } elseif ($choix === 4) {
        controllerListerTransactions();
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

function controllerFaireRetrait()
{
    $telephone = readline("Numéro de téléphone : ");
    $montant   = readline("Montant à retirer : ");
    $code      = readline("Code secret : ");

    $resultat = faireRetrait($telephone, $montant, $code);

    if ($resultat['succes']) {
        echo "Retrait effectué. Frais appliqués : " . $resultat['frais'] . " CFA. Nouveau solde : " . $resultat['solde'] . " CFA\n";
    } else {
        echo "Erreur : " . $resultat['message'] . "\n";
    }
}

function controllerListerTransactions()
{
    $reponse = readline("Voir les transactions d'un wallet précis ? (o/n) : ");

    if ($reponse === "o" || $reponse === "O") {
        $telephone = readline("Numéro de téléphone : ");
        listerTransactions($telephone);
    } else {
        listerTransactions(null);
    }
}
