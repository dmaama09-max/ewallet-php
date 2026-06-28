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
