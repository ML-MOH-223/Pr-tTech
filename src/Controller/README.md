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
```

Créer un fichier `.env.local` (adapter le mot de passe, le port et la version) :
```
DATABASE_URL="mysql://root:MOT_DE_PASSE@127.0.0.1:3306/prettech?serverVersion=8.4.0&charset=utf8mb4"
```

Créer la base :
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Charger les données de démonstration (dans cmd ou bash, pas PowerShell) :
```bash
mysql -h 127.0.0.1 -P 3306 -u root -p --default-character-set=utf8mb4 prettech < demo.sql
```

Lancer le serveur :
```bash
symfony serve
```
```

L'application est disponible sur http://127.0.0.1:8000