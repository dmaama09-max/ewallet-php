<?php

// Stockage en mémoire (tableaux globaux)
$wallets = [];
$transactions = [];

/**
 * Recherche un wallet par téléphone et retourne son INDEX dans le tableau
 * (ou -1 si non trouvé).
 * Refactor Partie B : array_column() + array_search() au lieu d'une boucle manuelle.
 */
function trouverWalletParTelephone($telephone)
{
    global $wallets;

    $telephones = array_column($wallets, 'telephone');
    $index = array_search($telephone, $telephones, true);

    return $index === false ? -1 : $index;
}

function telephoneExiste($telephone)
{
    // Correction : un téléphone vide ne doit jamais être considéré comme "existant"
    if (trim($telephone) === '') {
        return false;
    }

    global $wallets;

    return in_array($telephone, array_column($wallets, 'telephone'), true);
}

function codeSecretExiste($code)
{
    global $wallets;

    return in_array($code, array_column($wallets, 'code'), true);
}

function ajouterWallet($telephone, $nom, $solde, $code)
{
    global $wallets;

    $wallets[] = [
        'telephone' => $telephone,
        'nom'       => $nom,
        'solde'     => (float) $solde,
        'code'      => $code,
    ];
}

function mettreAJourSolde($telephone, $nouveauSolde)
{
    global $wallets;

    $index = trouverWalletParTelephone($telephone);

    if ($index === -1) {
        return false;
    }

    $wallets[$index]['solde'] = $nouveauSolde;

    return true;
}

function getSoldeWallet($telephone)
{
    global $wallets;

    $index = trouverWalletParTelephone($telephone);

    return $index === -1 ? null : $wallets[$index]['solde'];
}

function getCodeWallet($telephone)
{
    global $wallets;

    $index = trouverWalletParTelephone($telephone);

    return $index === -1 ? null : $wallets[$index]['code'];
}

function ajouterTransaction($telephone, $type, $montant, $frais = 0)
{
    global $transactions;

    $transactions[] = [
        'telephone' => $telephone,
        'type'      => $type,
        'montant'   => $montant,
        'frais'     => $frais,
        'date'      => date('Y-m-d H:i:s'),
    ];
}

/**
 * Retourne les transactions. Si $telephone est null, retourne tout l'historique.
 * Refactor Partie B : array_filter() au lieu d'une boucle manuelle.
 */
function getTransactions($telephone = null)
{
    global $transactions;

    if ($telephone === null) {
        return $transactions;
    }

    return array_values(array_filter(
        $transactions,
        fn($t) => $t['telephone'] === $telephone
    ));
}