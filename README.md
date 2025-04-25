## 🚀 Comment faire pour lancer l'application

1. Installer les dépendances avec `composer install`
```bash
composer install
```

2. Créer le fichier .env.example .env
```bash
cp .env.example .env
```

3. Générer la clé d'application
```bash
php artisan key:generate
```

4. Créer les tables
- La première fois :
```bash
php artisan migrate
```
- Sinon :
```bash
php artisan migrate:fresh
```

5. Ajouter des données de test
```bash
php artisan db:seed
```

6. Ajouter la librairie dompdf pour le traitement des fichiers
```bash
composer require dompdf/dompdf
```

7. Installer duster pour le linting
```bash
composer require tightenco/duster --dev
```  

Pour lancer le linting voici la commande : 
```bash
./vendor/bin/duster lint
```

8. Lancer mailpit
```bash
mailpit
```

9. Lancer le serveur
```bash
php artisan serve
```

## 🛠️ Autre méthode de lancement

### Vous pouvez lancer l'application avec docker en mode développement
```bash
docker build -t laravel-dev --target=dev .
docker run -p 8000:8000 -p 8025:8025 laravel-dev
```

### Vous pouvez également lancer l'application avec docker en mode production
```bash
docker build -t laravel-prod --target=prod .
docker run -p 8000:80 laravel-prod
```

## 🧾 Répartition des tâches

| Tâches                              | Responsable(s)                                                       |
|-------------------------------------|----------------------------------------------------------------------|
| Configuration des migrations        | Morel Mathias                                                        |
| Création des seeders                | Cornet Benjamin / Caillieret Simon                                   |
| Création des factories              | Morel Mathias                                                        |
| Création des ressources             | Morel Mathias                                                        |
| Gestion des relations entre modèles | Dalmasso Mathéo / Cornet Benjamin                                    |
| Développement des contrôleurs       | Dalmasso Mathéo / Cornet Benjamin / Morel Mathias / Caillieret Simon |
| Gestion des mails / pdf             | Cornet Benjamin                                                      |
| Création des requests               | Cornet Benjamin                                                      |
| Création des modèles                | Cornet Benjamin / Dalmasso Mathéo                                    |
| Mise en place des rôles             | Cornet Benjamin                                                      |
| Création des repository             | Cornet Benjamin / Morel Mathias                                      |
| Création des routes                 | Cornet Benjamin / Morel Mathias / Dalmasso Mathéo / Caillieret Simon |
| Création du readme                  | Morel Mathias / Dalmasso Mathéo                                      |
| Création de test API (insomnia)     | Morel Mathias / Cornet Benjamin / Dalmasso Mathéo                    |
| Création de l'énumeration           | Cornet Benjamin                                                      |

## 🧠 Auto-évaluation du groupe

Dans l’ensemble, nous sommes satisfaits du travail accompli sur ce projet d’API Laravel. La répartition des tâches a été équilibrée, chaque membre a participé activement à la construction de l’application. Nous avons respecté les conventions du framework Laravel, en utilisant des patterns reconnus comme le Repository, et en exploitant des outils comme DomPDF pour la génération de PDF ou Mailpit pour les tests d’envoi d’emails.

## ✅ Points positifs :
- Bonne communication au sein de l’équipe.
- Utilisation rigoureuse de Gitlab pour le versioning.
- Application fonctionnelle.
- Tests API réalisés avec Insomnia.

## ❌ Points à améliorer :
- Nous aurions pu mieux organiser nos fichiers, certaines méthodes auraient pu être placées dans des fichiers séparés.
- Des méthodes ont dû être modifiées ou ajoutées lors du développement du client Angular.
  Nous aurions pu anticiper ces besoins dès le développement de l’API.

## 📝 Bilan :
Ce projet nous a permis de renforcer nos compétences en Laravel et en gestion de projet. Nous avons mis en pratique nos connaissances acquises en cours lors des ressources Complément Web et Développement Web. Nous avons également appris à travailler en équipe et à gérer les conflits.

## 📊 Diagramme de classe
![Image du diagramme de classe](database.png)
