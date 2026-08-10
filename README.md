# Gestion des Auditoires - UKV

Application de gestion des auditoires pour l'Université Kasa-Vubu (UKV), destinée à l'apparitorat central pour la gestion des affectations de cours et des promotions.

## 📋 Fonctionnalités

- **Gestion des Auditoires** : Ajout, modification et suppression des salles de cours avec leurs capacités et équipements
- **Gestion des Cours** : Création et gestion des cours avec leurs enseignants et promotions associées
- **Gestion des Promotions** : Organisation des promotions par année, effectif et spécialité
- **Gestion des Enseignants** : Gestion du corps enseignant avec leurs départements
- **Affectation des Cours** : Planification des cours dans les auditoires avec détection automatique des conflits d'horaires
- **Tableau de bord** : Vue d'ensemble des statistiques de l'université

## 🛠️ Technologies

- **Backend** : Node.js, Express.js
- **Base de données** : MySQL
- **Frontend** : React 18, Vite
- **Styling** : TailwindCSS
- **Icons** : Lucide React
- **Routing** : React Router DOM
- **HTTP Client** : Axios

## 📦 Installation

### Prérequis

- Node.js (version 14 ou supérieure)
- npm ou yarn

### Étapes d'installation

1. **Cloner le projet**
   ```bash
   cd C:\Users\pauli\CascadeProjects\gestion-auditoires-ukv
   ```

2. **Installer les dépendances**
   ```bash
   npm install
   cd client
   npm install
   cd ..
   ```

3. **Lancer l'application**
   ```bash
   npm run dev
   ```

   Cette commande lancera simultanément :
   - Le serveur backend sur le port 5000
   - Le frontend React sur le port 3000

## 🗄️ Structure de la base de données

L'application utilise MySQL avec les tables suivantes :

### `auditoires`
- id, nom, capacite, batiment, etage, equipements, disponibilite

### `promotions`
- id, nom, annee, effectif, specialite

### `enseignants`
- id, nom, prenom, email, telephone, departement

### `cours`
- id, code, titre, volume_horaire, type_cours, enseignant_id, promotion_id

### `affectations`
- id, cours_id, auditoire_id, jour, heure_debut, heure_fin, semestre

## 🔧 Configuration MySQL (XAMPP)

Si vous utilisez XAMPP en local, utilisez ces paramètres de connexion dans un fichier `.env` à la racine du projet ou copiez `.env.example` :

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_USER=root
DB_PASSWORD=
DB_NAME=gestion_auditoires_ukv
PORT=5000
```

Notes XAMPP :
- Démarrez Apache et MySQL depuis le panneau de contrôle XAMPP.
- Si MySQL utilise un autre port, adaptez `DB_PORT`.
- Si vous avez défini un mot de passe pour l'utilisateur `root`, renseignez `DB_PASSWORD`.

Le serveur Express créera automatiquement la base de données et les tables MySQL au démarrage si elles n'existent pas.

## 🚀 Utilisation

1. **Accéder à l'application** : Ouvrez votre navigateur sur `http://localhost:3000`

2. **Navigation** : Utilisez le menu de navigation pour accéder aux différentes sections :
   - Tableau de bord
   - Auditoires
   - Cours
   - Promotions
   - Enseignants
   - Affectations

3. **Créer des données** : Commencez par créer les promotions et les enseignants, puis les auditoires et les cours, et enfin les affectations.

## 🔧 API Endpoints

### Auditoires
- `GET /api/auditoires` - Liste tous les auditoires
- `GET /api/auditoires/:id` - Récupère un auditoire
- `POST /api/auditoires` - Crée un auditoire
- `PUT /api/auditoires/:id` - Modifie un auditoire
- `DELETE /api/auditoires/:id` - Supprime un auditoire

### Cours
- `GET /api/cours` - Liste tous les cours
- `GET /api/cours/:id` - Récupère un cours
- `POST /api/cours` - Crée un cours
- `PUT /api/cours/:id` - Modifie un cours
- `DELETE /api/cours/:id` - Supprime un cours

### Promotions
- `GET /api/promotions` - Liste toutes les promotions
- `GET /api/promotions/:id` - Récupère une promotion
- `POST /api/promotions` - Crée une promotion
- `PUT /api/promotions/:id` - Modifie une promotion
- `DELETE /api/promotions/:id` - Supprime une promotion

### Enseignants
- `GET /api/enseignants` - Liste tous les enseignants
- `GET /api/enseignants/:id` - Récupère un enseignant
- `POST /api/enseignants` - Crée un enseignant
- `PUT /api/enseignants/:id` - Modifie un enseignant
- `DELETE /api/enseignants/:id` - Supprime un enseignant

### Affectations
- `GET /api/affectations` - Liste toutes les affectations
- `GET /api/affectations/:id` - Récupère une affectation
- `POST /api/affectations` - Crée une affectation
- `PUT /api/affectations/:id` - Modifie une affectation
- `DELETE /api/affectations/:id` - Supprime une affectation
- `GET /api/affectations/auditoire/:auditoireId` - Emploi du temps d'un auditoire
- `GET /api/affectations/promotion/:promotionId` - Emploi du temps d'une promotion

## ⚠️ Notes importantes

- Le système détecte automatiquement les conflits d'horaires lors de la création d'affectations
- La base de données MySQL est créée automatiquement au démarrage si elle n'existe pas
- Les données sont persistantes dans MySQL configuré via `.env`

## 📝 Développement

### Structure du projet

```
gestion-auditoires-ukv/
├── client/                 # Frontend React
│   ├── src/
│   │   ├── components/     # Composants réutilisables
│   │   ├── pages/         # Pages de l'application
│   │   ├── App.jsx        # Composant principal
│   │   └── main.jsx       # Point d'entrée
│   ├── index.html
│   ├── package.json
│   └── vite.config.js
├── server/                # Backend Express
│   ├── routes/           # Routes API
│   ├── database.js       # Configuration MySQL
│   ├── index.js          # Point d'entrée serveur
├── package.json
└── README.md
```

## 🤝 Contribution

Cette application a été développée pour l'apparitorat central de l'UKV pour faciliter la gestion des auditoires et des affectations de cours.

## 📄 Licence

Projet développé pour l'Université Kasa-Vubu.
