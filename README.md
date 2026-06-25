# Mini-application de gestion des paiements INPP

Cette mini-application permet :
- aux stagiaires/entreprises de consulter leur solde et l'historique des transactions
- aux guichetiers/comptables d'enregistrer des versements et de rechercher des transactions
- à la direction de visualiser des rapports financiers

## Installation
1. Copier le dossier dans `c:\xampp\htdocs\inpp-app`
2. Vérifier que la base de données MySQL `inpp_finance` existe déjà dans XAMPP
3. Ouvrir `http://localhost/inpp-app/setup.php` pour générer automatiquement des comptes de démonstration si la table `utilisateurs` est vide
4. Ensuite, accédez à `http://localhost/inpp-app/login.php` pour vous connecter

## Configuration MySQL
- Hôte : `127.0.0.1`
- Base : `inpp_finance`
- Utilisateur : `root`
- Mot de passe : `` (vide par défaut XAMPP)

Si votre configuration MySQL est différente, modifiez `config.php`.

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
