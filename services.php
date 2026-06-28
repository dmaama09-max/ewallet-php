<?php

require_once 'repository.php';
require_once 'validator.php';

function creerWallet($telephone, $nom, $solde, $code)
{
    $validation = validerCreationWallet($telephone, $nom, $solde, $code);

    if (!$validation['valide']) {
        return ['succes' => false, 'message' => $validation['message']];
    }

    ajouterWallet($telephone, $nom, (float) $solde, $code);

    return ['succes' => true, 'message' => ''];
}

function faireDepot($telephone, $montant)
{
    $validation = validerDepot($telephone, $montant);

    if (!$validation['valide']) {
        return ['succes' => false, 'message' => $validation['message']];
    }

    $montant      = (float) $montant;
    $soldeActuel  = getSoldeWallet($telephone);
    $nouveauSolde = $soldeActuel + $montant;

    mettreAJourSolde($telephone, $nouveauSolde);
    ajouterTransaction($telephone, "DEPOT", $montant, 0);

    return ['succes' => true, 'message' => '', 'solde' => $nouveauSolde];
}
