# UpcycleConnect - Base Mission 1

Squelette de départ pour la Mission 1 du projet annuel.

## Structure

```
upcycleconnect/
├── api/                 # API Go
│   ├── main.go
│   ├── auth.go
│   ├── middleware.go
│   ├── announcements.go
│   └── go.mod
├── database/
│   └── schema.sql       # Schéma MySQL
└── README.md
```

## Prérequis

- Go 1.22+
- MySQL 8 ou MariaDB
- (Optionnel) Docker

## Installation

### 1. Base de données

```bash
mysql -u root -p < database/schema.sql
```

### 2. API Go

```bash
cd api
go mod tidy
```

Crée un fichier `.env` dans le dossier `api/` :

```env
DB_DSN=root:ton_mot_de_passe@tcp(127.0.0.1:3306)/upcycleconnect?parseTime=true
JWT_SECRET=une_cle_secrete_longue_et_complexe
PORT=8080
```

Lance l'API :

```bash
go run .
```

L'API écoute sur `http://localhost:8080`

## Endpoints disponibles

| Méthode | Route                  | Auth | Description                  |
|---------|------------------------|------|------------------------------|
| POST    | /api/auth/register     | Non  | Création de compte           |
| POST    | /api/auth/login        | Non  | Connexion (retourne un JWT)  |
| GET     | /api/me                | Oui  | Infos de l'utilisateur       |
| GET     | /api/announcements     | Oui  | Liste des annonces validées  |
| POST    | /api/announcements     | Oui  | Créer une annonce            |
| GET     | /health                | Non  | Santé de l'API               |

## Exemple d'utilisation

### Créer un compte

```bash
curl -X POST http://localhost:8080/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123",
    "first_name": "Jean",
    "last_name": "Dupont",
    "role": "particulier"
  }'
```

### Se connecter

```bash
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

Copie le `token` reçu, puis utilise-le :

```bash
curl http://localhost:8080/api/announcements \
  -H "Authorization: Bearer TON_TOKEN_ICI"
```

## Prochaines étapes

1. Compléter le handler `/api/me`
2. Ajouter la gestion des conteneurs / dépôts
3. Ajouter la validation des annonces (admin)
4. Commencer le front PHP/JS
5. Ajouter les rôles plus finement dans les middlewares

## Notes

- Change bien le `JWT_SECRET` en production
- Les mots de passe sont hashés avec bcrypt
- Le schéma est volontairement simple pour démarrer. Tu pourras l'enrichir.
