<?php

require_once 'repository.php';

function validerTelephone($telephone)
{
    if (trim($telephone) === '') {
        return ['valide' => false, 'message' => "Le numéro de téléphone est obligatoire"];
    }

    return ['valide' => true, 'message' => ''];
}

function validerNom($nom)
{
    if (trim($nom) === '') {
        return ['valide' => false, 'message' => "Le nom du client est obligatoire"];
    }

    return ['valide' => true, 'message' => ''];
}

function validerSoldeInitial($solde)
{
    if (!is_numeric($solde)) {
        return ['valide' => false, 'message' => "Le solde initial doit être un nombre"];
    }

    if ((float) $solde < 0) {
        return ['valide' => false, 'message' => "Le solde initial doit être positif ou nul"];
    }

    return ['valide' => true, 'message' => ''];
}

function validerCodeSecret($code)
{
    if (trim($code) === '') {
        return ['valide' => false, 'message' => "Le code secret est obligatoire"];
    }

    return ['valide' => true, 'message' => ''];
}

function validerCreationWallet($telephone, $nom, $solde, $code)
{
    $v = validerTelephone($telephone);
    if (!$v['valide']) return $v;

    $v = validerNom($nom);
    if (!$v['valide']) return $v;

    $v = validerSoldeInitial($solde);
    if (!$v['valide']) return $v;

    $v = validerCodeSecret($code);
    if (!$v['valide']) return $v;

    if (telephoneExiste($telephone)) {
        return ['valide' => false, 'message' => "Ce numéro de téléphone est déjà utilisé"];
    }

    if (codeSecretExiste($code)) {
        return ['valide' => false, 'message' => "Ce code secret est déjà utilisé"];
    }

    return ['valide' => true, 'message' => ''];
}

function validerMontantDepot($montant)
{
    if (!is_numeric($montant)) {
        return ['valide' => false, 'message' => "Le montant doit être un nombre"];
    }

    if ((float) $montant <= 0) {
        return ['valide' => false, 'message' => "Le montant à déposer doit être strictement positif"];
    }

    return ['valide' => true, 'message' => ''];
}

function validerDepot($telephone, $montant)
{
    if (!telephoneExiste($telephone)) {
        return ['valide' => false, 'message' => "Aucun wallet trouvé pour ce numéro de téléphone"];
    }

    return validerMontantDepot($montant);
}

function validerMontantRetrait($montant)
{
    if (!is_numeric($montant)) {
        return ['valide' => false, 'message' => "Le montant doit être un nombre"];
    }

    if ((float) $montant <= 0) {
        return ['valide' => false, 'message' => "Le montant à retirer doit être strictement positif"];
    }

    return ['valide' => true, 'message' => ''];
}

/**
 * $fraisCalcules est passé par services.php car le calcul des frais (RG 3.2)
 * relève de la logique métier, pas de la validation.
 */
function validerRetrait($telephone, $montant, $code, $fraisCalcules)
{
    if (!telephoneExiste($telephone)) {
        return ['valide' => false, 'message' => "Aucun wallet trouvé pour ce numéro de téléphone"];
    }

    $v = validerMontantRetrait($montant);
    if (!$v['valide']) return $v;

    if (getCodeWallet($telephone) !== $code) {
        return ['valide' => false, 'message' => "Code secret incorrect"];
    }

    $soldeActuel  = getSoldeWallet($telephone);
    $montantTotal = (float) $montant + $fraisCalcules;

    if ($montantTotal > $soldeActuel) {
        return ['valide' => false, 'message' => "Solde insuffisant pour couvrir le montant et les frais"];
    }

    return ['valide' => true, 'message' => ''];
}
