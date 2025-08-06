# Système de Gestion Hospitalière (Hospital Management System)

Ce projet est une implémentation en PHP d'un système de gestion hospitalière complet avec de nombreux modules pour gérer tous les aspects des opérations d'un hôpital.

## Modules

Le système comprend les modules suivants:

1. **Gestion des patients**: Enregistrement, historiques médicaux, dossiers patients
2. **Consultations**: Gestion des consultations médicales et rendez-vous
3. **LIMS (Système de gestion d'informations de laboratoire)**: Tests médicaux et résultats
4. **Assurance**: Gestion des assurances des patients
5. **Facturation**: Facturation des services médicaux
6. **File d'attente**: Système de gestion des files d'attente pour les services
7. **Hospitalisation**: Gestion des hospitalisations et des lits
8. **Pharmacie**: Gestion des médicaments et des prescriptions
9. **Certificats médicaux**: Génération de certificats médicaux
10. **Rapports et statistiques**: Rapports d'activité et statistiques
11. **Configuration du système**: Paramètres et configuration du système

## Structure du projet

```
hospital-management-system-php/
├── app/
│   ├── controllers/        # Contrôleurs pour chaque module
│   ├── models/            # Modèles de données
│   └── views/             # Vues (templates)
├── config/                # Fichiers de configuration
│   ├── database.php       # Configuration de la base de données
│   └── init.sql           # Script SQL d'initialisation
├── public/                # Fichiers publics
│   ├── index.php          # Point d'entrée principal
│   ├── frontend.php       # Interface utilisateur principale
│   └── assets/            # CSS, JS, images, etc.
└── storage/               # Fichiers de stockage (logs, uploads, etc.)
```

## Installation

1. Cloner le dépôt:
   ```
   git clone https://github.com/votre-nom/hospital-management-system-php.git
   ```

2. Créer la base de données PostgreSQL:
   ```
   createdb hospitaldb
   ```

3. Initialiser la base de données avec le script SQL:
   ```
   psql -d hospitaldb -f config/init.sql
   ```

4. Configurer le serveur web pour pointer vers le dossier `public/` comme racine

5. Ajuster les paramètres de connexion dans `config/database.php` si nécessaire

## Configuration requise

- PHP 8.0 ou supérieur
- PostgreSQL 12 ou supérieur
- Extensions PHP: pdo, pdo_pgsql, json, mbstring

## Développement

Ce projet a été développé avec une architecture MVC (Modèle-Vue-Contrôleur) pour faciliter la maintenance et les extensions.

Les principaux points d'entrée API sont:

- `/api/patients` - Gestion des patients
- `/api/consultations` - Gestion des consultations
- `/api/lims` - Système de laboratoire
- `/api/assurance` - Gestion des assurances
- `/api/facturation` - Facturation et paiements
- `/api/queue` - Gestion de la file d'attente

## Sécurité

Le système utilise:
- Authentification sécurisée (à mettre en place)
- Contrôle d'accès basé sur les rôles
- Protection contre les injections SQL
- Validation des données d'entrée

## Contributions

Les contributions à ce projet sont les bienvenues. Veuillez suivre ces étapes pour contribuer:

1. Forker le dépôt
2. Créer une branche pour votre fonctionnalité (`git checkout -b feature/ma-fonctionnalite`)
3. Commiter vos modifications (`git commit -m 'Ajouter ma fonctionnalité'`)
4. Pousser à la branche (`git push origin feature/ma-fonctionnalite`)
5. Ouvrir une Pull Request

## License

Ce projet est sous licence MIT. Voir le fichier LICENSE pour plus d'informations.