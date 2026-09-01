# Mini-application de gestion des paiements INPP

Cette mini-application permet :
- aux stagiaires/entreprises de consulter leur solde et l'historique des transactions
- aux guichetiers/comptables d'enregistrer des versements et de rechercher des transactions
- à la direction de visualiser des rapports financiers

## Installation locale (XAMPP)
1. Copier le dossier dans `c:\xampp\htdocs\inpp-app`
2. Vérifier que la base de données MySQL `inpp_finance` existe déjà dans XAMPP
3. Ouvrir `http://localhost/inpp-app/setup.php` pour générer automatiquement des comptes de démonstration si la table `utilisateurs` est vide
4. Ensuite, accédez à `http://localhost/inpp-app/login.php` pour vous connecter

## Configuration MySQL locale
- Hôte : `127.0.0.1`
- Base : `inpp_finance`
- Utilisateur : `root`
- Mot de passe : `` (vide par défaut XAMPP)

Si votre configuration MySQL est différente, modifiez `config.php` ou définissez les variables d'environnement.

## Déploiement proposé : Render + MySQL
Cette application PHP ne peut pas être hébergée directement sur Netlify car Netlify ne supporte pas un backend PHP classique en production. Le schéma recommandé est :
- frontend / domaine public : Netlify (si tu veux un site statique ou un domaine supplémentaire)
- backend PHP : Render
- base de données MySQL : Render Database ou un service MySQL cloud

### 1) Préparer la base MySQL sur Render
1. Créer une base de données MySQL sur Render
2. Importer le fichier `inpp_finance.sql`
3. Récupérer les variables suivantes :
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`

### 2) Déployer le backend PHP sur Render
1. Pousser ce projet dans GitHub
2. Créer un service Web sur Render avec le `Dockerfile` du projet
3. Définir les variables d'environnement suivantes :
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
   - `APP_ENV=production`
4. Le service exposera l’application sur un domaine Render

### 3) Utiliser Netlify
- Netlify n’est pas adapté pour servir directement cette app PHP
- Tu peux l’utiliser pour un site statique ou un landing page, mais le backend reste sur Render
- Le domaine public principal devra pointer vers le service Render pour l’application complète

## Comptes de démonstration
- Client : `cli001` / `clientpass`
- Comptable : `comptable1` / `comptablepass`
- Direction : `direction1` / `directionpass`

## Fichiers principaux
- `login.php` : page de connexion
- `dashboard.php` : tableau de bord commun
- `transactions.php` : consultation et filtrage des transactions
- `add_transaction.php` : ajout d'un nouveau versement
- `report.php` : rapports financiers pour la direction
- `receipt_pdf.php` : export PDF d'un reçu
- `assets/style.css` : styles légers et responsive

## Comptes de démonstration
- Client : `cli001` / `clientpass`
- Comptable : `comptable1` / `comptablepass`
- Direction : `direction1` / `directionpass`

## Fichiers principaux
- `login.php` : page de connexion
- `dashboard.php` : tableau de bord commun
- `transactions.php` : consultation et filtrage des transactions
- `add_transaction.php` : ajout d'un nouveau versement
- `report.php` : rapports financiers pour la direction
- `receipt_pdf.php` : export PDF d'un reçu
- `assets/style.css` : styles légers et responsive
