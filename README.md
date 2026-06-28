# E-Wallet — Système de Gestion de Portefeuille Électronique

Application console en PHP procédural simulant un distributeur de services financiers
(création de wallets, dépôts, retraits avec frais dynamiques, historique des transactions).

## Architecture
- `index.php` : point d'entrée, boucle de menu
- `controller.php` : routeur, gère les saisies utilisateur
- `services.php` : logique métier
- `repository.php` : accès aux données (tableaux en mémoire)
- `validator.php` : règles de validation

## Lancer le projet
```bash
php index.php
```
