# 🏥 Système de Gestion de Clinique Médicale

<p align="center">
  <strong>Une application web moderne et dynamique pour la gestion complète d'une clinique médicale</strong>
  <br />
  <a href="#fonctionnalités"><strong>Explore les fonctionnalités »</strong></a>
</p>

---

## 📋 Vue d'ensemble

Bienvenue dans **Gestion de Clinique Médicale**, une solution complète et intuitive conçue pour moderniser la gestion administrative et médicale des cliniques. Cette application web dynamique offre une interface professionnelle pour gérer les rendez-vous, les dossiers patients, le personnel médical et bien plus encore.

### ✨ Caractéristiques principales

- 👨‍⚕️ **Gestion des médecins et personnel**
- 👥 **Gestion des patients et dossiers médicaux**
- 📅 **Système de rendez-vous avancé**
- 💊 **Suivi des consultations et prescriptions**
- 📊 **Tableaux de bord et rapports**
- 🔐 **Authentification et contrôle d'accès sécurisé**
- 📱 **Interface responsive et conviviale**

---

## 🛠️ Stack Technologique

### Backend
- **Framework** : [Laravel 12](https://laravel.com) - Framework PHP moderne et puissant
- **Base de données** : Support flexible (SQLite, MySQL, PostgreSQL)
- **ORM** : Eloquent pour les opérations de base de données
- **Authentication** : [Laravel Sanctum](https://laravel.com/docs/sanctum)
- **Frontend Framework** : [Livewire 3](https://livewire.laravel.com) pour l'interactivité en temps réel

### Frontend
- **CSS Framework** : [Tailwind CSS 3.4](https://tailwindcss.com)
- **UI Plugins** : 
  - `@tailwindcss/forms` pour les formulaires stylisés
  - `@tailwindcss/typography` pour les contenus texte
- **Bundler** : [Vite 7](https://vitejs.dev) pour un build ultra-rapide
- **Admin Dashboard** : [AdminLTE 3](https://adminlte.io)

### Outils de développement
- **Testing** : PHPUnit & Pest
- **Code Quality** : Pint (Laravel Code Style Fixer)
- **Logging** : Pail (Laravel Log Viewer)
- **Container** : Laravel Sail (Docker)

---

## 📦 Installation

### Prérequis

- PHP 8.2 ou supérieur
- Composer
- Node.js et npm
- SQLite, MySQL ou PostgreSQL

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone https://github.com/ktapsoba14-byte/Gestion-de-Clinique-Medical.git
cd Gestion-de-Clinique-Medical
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Installer les dépendances Node.js**
```bash
npm install
```

5. **Configurer la base de données**

Éditez le fichier `.env` et configurez votre base de données :
```env
DB_CONNECTION=sqlite
# ou
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinique_medicale
DB_USERNAME=root
DB_PASSWORD=
```

6. **Exécuter les migrations**
```bash
php artisan migrate
```

7. **Compiler les assets frontend**
```bash
npm run build
```

8. **Démarrer l'application**
```bash
php artisan serve
```

L'application sera accessible à `http://localhost:8000`

### Installation rapide (une commande)

```bash
composer run setup
```

Cette commande exécute automatiquement :
- Installation des dépendances Composer
- Copie du fichier `.env`
- Génération de la clé d'application
- Migrations de la base de données
- Installation des dépendances npm
- Build des assets frontend

---

## 🚀 Utilisation

### Mode Développement

Pour développer avec rechargement automatique :

```bash
npm run dev
```

Cela démarre :
- Serveur Laravel (`php artisan serve`)
- Queue listener pour les jobs en arrière-plan
- Pail pour surveiller les logs
- Vite dev server pour le frontend

### Mode Production

```bash
npm run build
php artisan migrate --force
```

---

## 📁 Structure du Projet

```
Gestion-de-Clinique-Medical/
├── app/              # Code applicatif (Models, Controllers, Services)
├── bootstrap/        # Fichiers de démarrage
├── config/           # Fichiers de configuration
├── database/         # Migrations et seeders
├── public/           # Fichiers publics (CSS, JS, images)
│   └── admin/        # Theme AdminLTE
├── resources/        # Vues Blade, assets non compilés
├── routes/           # Définition des routes
├── storage/          # Fichiers générés et uploads
├── tests/            # Tests automatisés
├── composer.json     # Dépendances PHP
├── package.json      # Dépendances JavaScript
└── vite.config.js    # Configuration Vite
```

---

## 🧪 Tests

Exécuter la suite de tests :

```bash
composer test
```

Ou avec Pest directement :

```bash
php artisan test
```

---

## 🔐 Sécurité

- ✅ Authentification sécurisée avec Sanctum
- ✅ Protection CSRF sur tous les formulaires
- ✅ Validation des entrées utilisateur
- ✅ Chiffrement des données sensibles
- ✅ Gestion des permissions par rôles

### Signaler une vulnérabilité

Si vous découvrez une faille de sécurité, veuillez envoyer un email plutôt que d'utiliser l'issue tracker.

---

## 📚 Documentation

Pour plus de détails sur chaque fonctionnalité, consultez :

- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Livewire](https://livewire.laravel.com)
- [Documentation Tailwind CSS](https://tailwindcss.com/docs)
- [Documentation AdminLTE](https://adminlte.io)

Voir également le fichier `CLAUDE.md` pour les instructions spécifiques au projet.

---

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Fork le projet
2. Créez une branche pour votre fonctionnalité (`git checkout -b feature/AmazingFeature`)
3. Commitez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Poussez vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

Veuillez consulter [CONTRIBUTING.md](CONTRIBUTING.md) pour les directives détaillées.

---

## 📝 Licence

Ce projet est licencié sous la Licence MIT - voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

## 👨‍💻 Auteur

Créé par **ktapsoba14-byte**

- GitHub: [@ktapsoba14-byte](https://github.com/ktapsoba14-byte)
- Repository: [Gestion-de-Clinique-Medical](https://github.com/ktapsoba14-byte/Gestion-de-Clinique-Medical)

---

## 📞 Support

Avez-vous des questions ou besoin d'aide ? 

- 📧 Créez une [issue](https://github.com/ktapsoba14-byte/Gestion-de-Clinique-Medical/issues)
- 💬 Consultez les [discussions](https://github.com/ktapsoba14-byte/Gestion-de-Clinique-Medical/discussions)

---

## 🗺️ Feuille de route

- [ ] Module de facturation et paiements
- [ ] Système de notification par SMS/Email
- [ ] Export de rapports (PDF, Excel)
- [ ] Mobile App (React Native)
- [ ] Intégration avec les fournisseurs de pharmacie
- [ ] Historique patient avancé

---

<p align="center">
  <strong>Fait avec ❤️ pour la santé</strong>
  <br />
  <sub>© 2026 Gestion de Clinique Médicale. Tous droits réservés.</sub>
</p>
