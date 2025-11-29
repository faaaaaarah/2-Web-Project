# 🤖 Guide d'Intégration IA - Gestion Sportive

## ✅ Fonctionnalités IA Ajoutées

Votre projet dispose maintenant de **3 fonctionnalités IA puissantes** intégrées avec OpenRouter :

### 1. 💬 **Assistant Chatbot Virtuel**
Un chatbot intelligent disponible partout dans l'application qui répond aux questions des utilisateurs.

### 2. ✨ **Génération de Descriptions d'Activités**
Générez automatiquement des descriptions professionnelles et attractives pour vos activités sportives.

### 3. 🎯 **Recommandations Personnalisées**
Recevez des suggestions d'activités basées sur les préférences des adhérents.

## 📦 Fichiers Créés

### Configuration
- `config/ai.php` - Configuration OpenRouter avec votre clé API

### Services
- `app/services/AIService.php` - Service principal pour les appels API

### Contrôleurs
- `app/controllers/AIController.php` - Gestion des endpoints IA

### Vues
- `app/views/partials/ai_chatbot.php` - Widget chatbot flottant

### Documentation
- `AI_FEATURES.md` - Documentation complète des fonctionnalités

## 🚀 Comment Utiliser

### 1. Assistant Chatbot

Le chatbot apparaît automatiquement sur toutes les pages (bouton flottant en bas à droite).

**Pour les utilisateurs** :
1. Cliquez sur le bouton rond avec l'icône 💬
2. Posez votre question (ex: "Quelles activités sont disponibles ?")
3. Recevez une réponse instantanée
4. Continuez la conversation

**Exemples de questions** :
- "Quelles activités sportives avez-vous ?"
- "Quels sont les horaires des activités ?"
- "Comment m'inscrire à une activité ?"
- "Qui sont les entraîneurs ?"

### 2. Génération de Descriptions

**Pour les Entraîneurs/Admins** lors de la création d'activités :

1. Allez dans "Créer une activité"
2. Saisissez le **nom de l'activité** (ex: "Yoga Matin")
3. Cliquez sur **"Générer avec IA"** à côté du champ description
4. Attendez quelques secondes
5. La description est automatiquement remplie
6. Modifiez si nécessaire puis sauvegardez

### 3. Recommandations Personnalisées

**Pour les Adhérents** :

1. Dans le dashboard, cliquez sur **"Recommandations IA"**
2. Décrivez vos préférences (ex: "J'aime les sports d'endurance le matin")
3. Cliquez sur **"Obtenir des recommandations"**
4. Recevez des suggestions personnalisées avec explications

## 🔧 Configuration

La clé API est déjà configurée dans `config/ai.php` :
```php
const API_KEY = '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';
```

**Modèle utilisé** : `meta-llama/llama-3.2-3b-instruct:free` (gratuit)

Si vous voulez changer le modèle, éditez `config/ai.php`.

## 🎨 Où Trouver les Fonctionnalités

### Chatbot
- **Visible** : Sur toutes les pages (bouton flottant)
- **Accessible** : Tous les utilisateurs connectés

### Génération de Descriptions
- **Admin** : `/admin/activities/create`
- **Entraîneur** : `/coach/activities/create`
- **Bouton** : "Générer avec IA" dans le formulaire

### Recommandations
- **Localisation** : Dashboard Adhérent (`/member/dashboard`)
- **Carte** : "Recommandations IA"

## 💡 Avantages

1. **Gain de temps** : Plus besoin d'écrire manuellement les descriptions
2. **Meilleure expérience** : Assistance instantanée pour les utilisateurs
3. **Personnalisation** : Suggestions adaptées aux préférences
4. **Professionnalisme** : Descriptions de qualité générées automatiquement
5. **Disponibilité 24/7** : Le chatbot est toujours disponible

## ⚠️ Notes Importantes

- Le modèle utilisé est **gratuit** mais peut être plus lent que les modèles payants
- Les réponses peuvent prendre 5-10 secondes
- La qualité dépend du modèle gratuit utilisé
- Pour la production, envisagez un modèle payant plus performant

## 🔍 Tests

Pour tester les fonctionnalités :

1. **Chatbot** :
   - Connectez-vous
   - Cliquez sur le bouton chat
   - Posez : "Bonjour, pouvez-vous m'aider ?"

2. **Génération** :
   - Connectez-vous en tant qu'entraîneur ou admin
   - Créez une activité
   - Utilisez "Générer avec IA"

3. **Recommandations** :
   - Connectez-vous en tant qu'adhérent
   - Cliquez sur "Recommandations IA"
   - Testez avec différentes préférences

## 🎉 C'est Prêt !

Toutes les fonctionnalités IA sont maintenant intégrées et fonctionnelles. Profitez de votre système de gestion sportive intelligent ! 🚀


