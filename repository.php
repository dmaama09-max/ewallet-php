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
