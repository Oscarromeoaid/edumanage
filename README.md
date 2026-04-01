# EduManage

Application Laravel de gestion scolaire pour portfolio: administration d'un etablissement prive avec suivi des eleves, enseignants, classes, inscriptions, matieres et paiements de scolarite.

## Modules inclus

- authentification Laravel Breeze
- dashboard administratif
- annees scolaires
- filieres
- classes
- enseignants
- eleves
- inscriptions
- matieres
- paiements de scolarite

## Stack

- PHP 8.3+
- Laravel 13
- Blade
- Tailwind CSS
- SQLite par defaut pour la demo

## Comptes seeded

Mot de passe commun: `password`

- `admin@edumanage.test`
- `secretariat@edumanage.test`
- `finance@edumanage.test`
- `teacher@edumanage.test`

## Installation

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

## Donnees de demonstration

Le seeding cree automatiquement:

- 2 annees scolaires
- 3 classes
- 3 filieres ou parcours
- 4 enseignants
- 6 eleves
- 6 inscriptions
- 5 matieres
- 4 paiements

## Tests

```bash
php artisan test
```

## Suite logique du projet

Les prochaines evolutions naturelles sont:

- notes par matiere
- calcul automatique des moyennes
- bulletins PDF
- gestion des presences
- espace enseignant restreint
- rapports financiers et exports Excel
