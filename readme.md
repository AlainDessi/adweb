# AdWeb — Composants PHP de Buscobon

AdWeb regroupe les composants PHP que le framework [Buscobon](https://github.com/AlainDessi/Buscobon) utilise pour traiter une requête, accéder aux données et construire les pages. Une application Buscobon définit ses propres routes, contrôleurs et vues. Elle charge les composants AdWeb via le paquet Composer `alaindessi/adweb`.

## Installer les dépendances

La branche `develop8-4` demande PHP `^8.3` (PHP 8.3 ou ultérieur dans la série 8.x), Composer et les extensions PHP `mbstring` et `json`.

**Pour travailler sur une application Buscobon** qui déclare déjà AdWeb dans son `composer.json`, lance la commande suivante à la racine de l’application. Si elle possède un `composer.lock`, Composer installe la révision d’AdWeb qui y est enregistrée.

```bash
composer install
```

**Pour modifier les composants eux-mêmes**, travaille dans un clone du dépôt AdWeb.

```bash
git clone --branch develop8-4 git@github.com:AlainDessi/adweb.git
cd adweb
composer install
```

## Exemple — Générer un slug

Depuis un script placé à la racine du projet, la façade `Slug` permet de transformer un titre en segment d’URL.

```php
<?php

require __DIR__ . '/vendor/autoload.php';

echo Slug::make('La semaine du mélomane');
// la-semaine-du-melomane
```

L’implémentation se trouve dans `Services/Slugifier.php`. Les variantes de séparateur, de casse et de translittération sont illustrées dans `tests/SlugifierTest.php`.

## Où trouver les composants

| Pour travailler sur… | Consulter |
| --- | --- |
| Les routes et leur résolution | `Routing/` |
| Les requêtes HTTP, les contrôleurs et les sessions | `Http/` |
| Les modèles, la construction de requêtes SQL et les migrations | `Database/` |
| Les formulaires, tableaux, menus et autres éléments HTML Bootstrap | `Html/` |
| Les raccourcis comme `Slug`, `Form` ou `Routes` | `Facades/` |
| Les fichiers, les dates et la génération de slugs | `Services/` |
| Les commandes de console du framework | `Console/` |

## Vérifier une modification

Depuis le dépôt AdWeb, après installation des dépendances de développement, lance l’analyse statique avec le script Composer du projet.

```bash
composer phpstan
```

Les tests PHPUnit se trouvent dans `tests/`. Si PHPUnit est installé dans ton environnement, lance `phpunit -c phpunit.xml` depuis la racine du dépôt.

## Licence

Distribué sous la [licence MIT](LICENSE).
