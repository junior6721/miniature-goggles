# Inventix — Plateforme de Gestion de Stock

Application web de gestion de stock developpee avec **Laravel 12** (PHP 8.2) et **MySQL**, concue pour les entreprises commerciales. Elle gere les produits, les clients, les fournisseurs, les commandes, les factures avec certification fiscale (e-MECeF/DGI), les inventaires physiques et les rapports analytiques.

---

## Fonctionnalites principales

- **Gestion des produits et categories** — CRUD complet avec suivi du stock, codes-barres, groupes fiscaux (Regime A/B/C/D)
- **Mouvements de stock** — Entrees et sorties automatiques avec mise a jour instantanee des quantites
- **Clients et Fournisseurs** — Gestion des tiers avec IFU (Identifiant Fiscal Unique)
- **Commandes** — Bons de commande fournisseur et bon de commande client avec workflow de statut
- **Factures** — Generation automatique depuis les commandes livrees, calcul HT/TVA/TTC, suivi des paiements, certification fiscale e-MECeF via l'API DGI
- **Inventaires physiques** — Comptage reel avec detection des ecarts
- **Rapports et PDF** — Rapports mensuels, etat du stock, bons de mouvement, commandes, factures (avec QR code et cachet DGI)
- **Tableau de bord** — Statistiques en temps reel, graphiques CA vs Achats, top produits, alertes de stock
- **Recherche globale** — Barre de recherche dans la topbar
- **Thème sombre / clair** — Basculement instantane, preferences sauvegardees

---

## Stack technique

| Composant | Technologie |
|---|---|
| Backend | Laravel 12 (PHP 8.2) |
| Base de donnees | MySQL |
| Authentification | Laravel Breeze (login natif + gestion de roles) |
| Frontend | Bootstrap 5 (CDN), Chart.js, Bootstrap Icons |
| PDF | DomPDF (`barryvdh/laravel-dompdf`) |
| QR Code | `endroid/qr-code`, `bacon/bacon-qr-code` |
| Certification fiscale | API e-MECeF (DGI Benin) |
| Build assets | Vite |

---

## Roles et permissions

| Fonctionnalite | Administrateur | Employe |
|---|:---:|:---:|
| Tableau de bord | Oui | Oui |
| Produits (consultation) | Oui | Oui |
| Produits (ajout/modif/suppr) | Oui | Non |
| Categories (ajout/modif/suppr) | Oui | Non |
| Clients (ajout/modif/suppr) | Oui | Non |
| Fournisseurs (ajout/modif/suppr) | Oui | Non |
| Mouvements (creation) | Oui | Oui |
| Mouvements (suppression) | Oui | Non |
| Commandes | Oui | Oui |
| Factures | Oui | Oui |
| Inventaires | Oui | Oui |
| Rapports | Oui | Oui |
| Utilisateurs | Oui | Non |
| Historique connexions | Oui | Non |
| Parametres entreprise | Oui | Non |

---

## Installation et lancement

```bash
# Cloner le depot
git clone <url-du-depot>
cd miniature-goggles

# Installer les dependances PHP
composer install

# Installer les dependances JS
npm install

# Copier et configurer le fichier d'environnement
cp .env.example .env
php artisan key:generate

# Configurer la base de donnees MySQL dans le fichier .env
# DB_DATABASE=inventix
# DB_USERNAME=root
# DB_PASSWORD=

# Lancer les migrations + donnees de test
php artisan migrate:fresh --seed

# Compiler les assets front-end
npm run build

# Demarrer le serveur
php artisan serve
```

L'application est accessible sur `http://127.0.0.1:8000`.

### Comptes de test (apres `migrate:fresh --seed`)

| Role | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@inventix.com | admin123 |
| Employe | employe@inventix.com | employe123 |

---

## Visite guidee — page par page

### 1. Connexion (Login)
Page d'entree. Chaque utilisateur s'authentifie avec son email et mot de passe. Le role determine les fonctionnalites accessibles.

### 2. Tableau de bord
Apres la connexion, la page d'accueil affiche :
- **Stats business** — CA du mois, CA du jour, achats du mois, marge brute
- **Stats secondaires** — Nombre de produits, clients, fournisseurs, ruptures, factures impayees, commandes en attente
- **Graphiques** — CA vs Achats (30 jours), valeur du stock (30 jours), entrees vs sorties (7 jours), top 5 produits mouvementes
- **Tableaux** — Top clients (CA), top fournisseurs (achats), factures impayees, alertes de stock

### 3. Produits
Gestion complete (CRUD) de tous les articles en stock. Chaque produit possede :
- Nom, reference, code-barres, description
- Prix d'achat et prix de vente
- Groupe fiscal (A = Exonere 0%, B = Taxable 18%, C = Taux reduit 9%, D = Autre 0%)
- Quantite en stock, stock minimum, unite
- Lien vers sa categorie
- Bouton **Exporter en PDF** (etat du stock complet)

### 4. Categories
Organisation des produits par famille (Electronique, Alimentaire, Papeterie, etc.). Gestion CRUD pour les administrateurs. Affiche le nombre de produits par categorie.

### 5. Clients
Gestion des clients de l'entreprise. Chaque client possede : societe, IFU (fiscal), contact, telephone, email, adresse. Utilise pour les commandes de vente et les factures.

### 6. Fournisseurs
Gestion des fournisseurs. Meme structure que les clients. Utilise pour les commandes d'achat et le rattachement des mouvements d'entree.

### 7. Mouvements de stock (Entrees / Sorties)
Le coeur de l'application. Chaque mouvement enregistre :
- **Type** : Entree (reception) ou Sortie (vente/livraison)
- **Produit** concerne et quantite
- **Stock avant / Stock apres** (calcule automatiquement)
- **Fournisseur ou Client** lie (optionnel)
- **Motif** et reference document

Chaque ligne dispose d'un bouton pour imprimer un **bon de mouvement** (PDF officiel avec zones de signature).

### 8. Commandes
Gestion des bons de commande avec workflow de statut :
1. **Creation** — Selection du type (fournisseur/client), du tiers, ajout des lignes de produits avec quantites et prix
2. **En attente** — Statut initial, editable
3. **Confirmee** — Validee, plus modifiable
4. **Recue / Livree** — Declenche automatiquement la creation des mouvements de stock (entree pour commande fournisseur, sortie pour commande client)
5. **Annulee** — Abandon

Une fois la commande livree, un bouton **Generer la facture** apparait.

### 9. Factures
Generees automatiquement depuis les commandes livrees. Chaque facture contient :
- **Details fiscaux** — Regime fiscal par ligne (A/B/C/D), calcul HT, TVA, TTC
- **Suivi des paiements** — Paiement partiel ou total, historique des versements (especes, virement, cheque, mobile money)
- **Certification fiscale** — Soumission a l'API e-MECeF (DGI) pour obtenir un NIM (Numero d'Identification Mandatory), un numero officiel, un QR code et une signature numerique
- **PDF complet** — Document officiel avec en-tete entreprise, tableau detaille, montant en lettres, QR code fiscal, zone cachet/DGI

### 10. Inventaires physiques
Permet de lancer un comptage physique du stock et de comparer avec les quantites enregistrees :
- creation d'un inventaire avec numero auto-genere
- Comptage produit par produit
- Detection automatique des ecarts (stock reel vs stock systeme)
- Consultation des resultats

### 11. Rapport mensuel
Synthese automatique pour le mois en cours :
- Total des entrees et sorties
- Nombre de mouvements
- Valeur actuelle du stock
- Solde du mois (entrees - sorties)
- **Export PDF** du rapport

### 12. Parametres entreprise
Configuration globale : nom de la societe, slogan, adresse, telephone, email, IFU, compte bancaire, site web, logo, cachet.

### 13. Profil utilisateur
Chaque utilisateur peut consulter et modifier :
- **Mes infos** — Nom et email
- **Mot de passe** — Modification avec indicateur de force
- **Historique** — Ses 5 derniers mouvements de stock

### 14. Utilisateurs (Admin)
Gestion des comptes utilisateurs : creation, modification, suppression, attribution de role (admin/employe).

### 15. Historique connexions (Admin)
Journal des connexions de tous les utilisateurs avec adresse IP et date/heure.

---

## Exports PDF

L'application genere **6 types de documents PDF** via DomPDF :

| Document | Declencheur | Contenu |
|---|---|---|
| Etat du stock | Page Produits | Liste complete des produits avec quantites et valeurs |
| Bon de mouvement | Page Mouvements | Recu individuel pour une entree/sortie avec zones de signature |
| Bon de commande | Page Commandes | Document officiel avec en-tete, lignes, totaux, notes, signatures |
| Facture | Page Factures | Facture complete avec TVA, QR code fiscal, montant en lettres, cachet DGI |
| Rapport mensuel | Page Rapports | Synthese chiffree du mois en cours |

---

## Structure de la base de donnees

```
users                   Comptes utilisateurs (role: admin/employe)
categories              Families de produits
produits                Articles en stock (nom, reference, prix, stock, regime fiscal)
mouvements              Historique des entrees/sorties (lie a un produit, un utilisateur, un client/fournisseur)
clients                 Tiers clients (societe, IFU)
fournisseurs            Tiers fournisseurs (societe, contact)
commandes               Bons de commande (type: fournisseur/client, statut, date)
commande_lignes         Lignes de produits d'une commande
factures                Factures generees depuis les commandes (TVA, statut fiscal)
paiements               Enregistrements de paiements lies aux factures
fiscal_certifications   Resultats de certification e-MECeF (NIM, QR code, signature)
inventaires             Sessions d'inventaire physique
inventaire_lignes       Comptage reel par produit (stock systeme vs reel)
parametres              Configuration entreprise (singleton)
historique_connexions   Journal des connexions
cache                   Cache Laravel
jobs                    Files de travail Laravel
```

---

## Structure du projet

```
app/
├── Helpers/helpers.php              # Fonction montant_en_lettres()
├── Http/
│   ├── Controllers/                 # 15 controleurs (Auth, Dashboard, Produit, Categorie, etc.)
│   ├── Middleware/CheckRole.php     # Middleware de verification de role
│   └── Requests/                    # 9 Form Request (validation)
├── Jobs/CertifyFactureJob.php       # Job async pour certification fiscale
├── Models/                          # 14 modeles Eloquent
├── Services/
│   ├── EmecefService.php            # Integration API e-MECeF (DGI)
│   └── QRCodeService.php            # Generation de QR codes
├── View/                            # Vues supplementaires

resources/views/
├── layouts/app.blade.php            # Layout principal (sidebar + topbar)
├── dashboard/index.blade.php        # Tableau de bord
├── produits/                        # Vues produits (index, create, edit, show)
├── categories/                      # Vues categories
├── clients/                         # Vues clients
├── fournisseurs/                    # Vues fournisseurs
├── mouvements/                      # Vues mouvements
├── commandes/                       # Vues commandes
├── factures/                        # Vues factures
├── inventaires/                     # Vues inventaires
├── rapports/                        # Vues rapports
├── profil/                          # Vues profil
├── users/                           # Vues gestion utilisateurs
├── parametres/                      # Vues parametres
├── historique-connexions/           # Vues historique
├── pdf/                             # 6 templates PDF (DomPDF)
└── auth/                            # Page de connexion

routes/
├── web.php                          # Toutes les routes web
└── auth.php                         # Routes d'authentification Breeze

database/
├── migrations/                      # 22 migrations
└── seeders/DatabaseSeeder.php       # Donnees de test (admin, employe, categories, produits)
```

---

## Demarrage rapide

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Ouvrez `http://127.0.0.1:8000` et connectez-vous avec `admin@inventix.com` / `admin123`.
