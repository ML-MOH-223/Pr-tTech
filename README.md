# PrêtTech

Application de gestion du prêt de matériel, avec Symfony 8.

## Prérequis
- PHP 8.4 minimum (extensions intl et pdo_mysql)
- Composer
- Symfony CLI
- MySQL
- Git

## Installation
```bash
git clone <url-du-depot> prettech
cd prettech
composer install
symfony serve
```

L'application est disponible sur http://127.0.0.1:8000

## Créer un compte responsable

L'accès à l'application est réservé aux utilisateurs disposant du rôle `ROLE_RESPONSABLE`.

1. Générer le hash du mot de passe :

```powershell
php bin/console security:hash-password
```

2. Insérer le compte en base de données sous PowerShell en remplaçant `<HASH_GENERE>` par le hash obtenu à l'étape 1 (et l'adresse e-mail d'exemple par celle de votre choix) :

```powershell
$hash = '<HASH_GENERE>'
php bin/console dbal:run-sql "INSERT INTO user (email, roles, password) VALUES ('responsable@ecole.fr', '[\"ROLE_RESPONSABLE\"]', '$hash')"
```

3. Se connecter sur `/login` avec cet e-mail et le mot de passe choisi.
