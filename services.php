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

/**
 * RG 3.2 : Calcul des frais par paliers
 *  - 0 à 10 000       : 200 CFA fixe
 *  - 10 001 à 100 000 : 500 CFA fixe
 *  - > 100 000        : 1% du montant, plafonné à 5000 CFA
 */
function calculerFrais($montant)
{
    if ($montant <= 10000) {
        return 200;
    }

    if ($montant <= 100000) {
        return 500;
    }

    $frais = $montant * 0.01;

    if ($frais > 5000) {
        $frais = 5000;
    }

    return $frais;
}

function faireRetrait($telephone, $montant, $code)
{
    if (!is_numeric($montant) || (float) $montant <= 0) {
        return ['succes' => false, 'message' => "Le montant à retirer doit être strictement positif"];
    }

    $montant = (float) $montant;
    $frais   = calculerFrais($montant);

    $validation = validerRetrait($telephone, $montant, $code, $frais);

    if (!$validation['valide']) {
        return ['succes' => false, 'message' => $validation['message']];
    }

    $soldeActuel  = getSoldeWallet($telephone);
    $nouveauSolde = $soldeActuel - $montant - $frais;

    mettreAJourSolde($telephone, $nouveauSolde);
    ajouterTransaction($telephone, "RETRAIT", $montant, $frais);

    return ['succes' => true, 'message' => '', 'solde' => $nouveauSolde, 'frais' => $frais];
}



/**
 * Formate une transaction en une ligne d'affichage.
 */
function formaterLigneTransaction(array $t): string
{
    $ligne = "[" . $t['date'] . "] " . $t['type'] . " - Tel: " . $t['telephone'] . " - Montant: " . $t['montant'] . " CFA";

    if ($t['frais'] > 0) {
        $ligne .= " - Frais: " . $t['frais'] . " CFA";
    }

    return $ligne;
}

function listerTransactions($telephone)
{
    $transactions = getTransactions($telephone);

    if (count($transactions) === 0) {
        echo "Aucune transaction trouvée.\n";
        return;
    }

    // Refactor Partie B : array_map() au lieu d'une boucle for manuelle
    $lignes = array_map('formaterLigneTransaction', $transactions);

    echo "\n--- Historique des transactions ---\n";
    echo implode("\n", $lignes) . "\n";
}
