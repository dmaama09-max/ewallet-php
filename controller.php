<?php

function traiterChoix($choix)
{
    if ($choix === 1) {
        echo "Fonctionnalité 'Créer Wallet' à venir...\n";
    } elseif ($choix === 2) {
        echo "Fonctionnalité 'Faire Dépôt' à venir...\n";
    } elseif ($choix === 3) {
        echo "Fonctionnalité 'Faire Retrait' à venir...\n";
    } elseif ($choix === 4) {
        echo "Fonctionnalité 'Lister les Transactions' à venir...\n";
    }
}
