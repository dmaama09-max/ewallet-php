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
