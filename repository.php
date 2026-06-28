<?php

// Stockage en mémoire (tableaux globaux)
$wallets = [];

/**
 * Recherche un wallet par téléphone et retourne son INDEX dans le tableau
 * (ou -1 si non trouvé). On manipule l'index manuellement, pas de array_search().
 */
function trouverWalletParTelephone($telephone)
{
    global $wallets;

    for ($i = 0; $i < count($wallets); $i++) {
        if ($wallets[$i]['telephone'] === $telephone) {
            return $i;
        }
    }

    return -1;
}

function telephoneExiste($telephone)
{
    // Correction : un téléphone vide ne doit jamais être considéré comme "existant"
    if (trim($telephone) === '') {
        return false;
    }

    return trouverWalletParTelephone($telephone) !== -1;
}

function codeSecretExiste($code)
{
    global $wallets;

    for ($i = 0; $i < count($wallets); $i++) {
        if ($wallets[$i]['code'] === $code) {
            return true;
        }
    }

    return false;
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

$transactions = [];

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

    if ($index === -1) {
        return null;
    }

    return $wallets[$index]['solde'];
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

function getCodeWallet($telephone)
{
    global $wallets;

    $index = trouverWalletParTelephone($telephone);

    if ($index === -1) {
        return null;
    }

    return $wallets[$index]['code'];
}

/**
 * Retourne les transactions. Si $telephone est null, retourne tout l'historique.
 */
function getTransactions($telephone = null)
{
    global $transactions;

    $resultat = [];

    for ($i = 0; $i < count($transactions); $i++) {
        if ($telephone === null || $transactions[$i]['telephone'] === $telephone) {
            $resultat[] = $transactions[$i];
        }
    }

    return $resultat;
}
