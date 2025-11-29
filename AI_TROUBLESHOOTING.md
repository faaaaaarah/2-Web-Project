# 🔧 Dépannage du Chatbot IA

## ✅ Le chatbot est maintenant configuré et fonctionne !

### Test réussi ✓
Le test montre que le service IA fonctionne avec le modèle `mistralai/mistral-7b-instruct:free`.

## 🐛 Si le chatbot ne répond toujours pas

### 1. Vérifier la configuration
- Ouvrez `test_ai.php` dans votre navigateur : `http://localhost:8000/test_ai.php`
- Cela vous montrera si l'API fonctionne

### 2. Vérifier les logs PHP
- Ouvrez les logs d'erreur PHP
- Cherchez les messages commençant par "AI API Error"

### 3. Problèmes courants

#### Problème : "Unable to get AI response"
**Solution** : 
- Le service utilise maintenant un système de fallback avec plusieurs modèles
- Des réponses par défaut intelligentes sont fournies même si l'IA ne répond pas

#### Problème : Modèle non disponible
**Solution** :
- Le système essaie automatiquement plusieurs modèles gratuits
- Éditez `config/ai.php` pour changer le modèle principal si nécessaire

#### Problème : Timeout
**Solution** :
- Les modèles gratuits peuvent être lents (5-15 secondes)
- Attendez la réponse, le chatbot affiche un indicateur de frappe

### 4. Modèles disponibles

Modèles gratuits testés et fonctionnels :
- ✅ `mistralai/mistral-7b-instruct:free` (recommandé)
- ⚠️ `qwen/qwen-2-7b-instruct:free` (peut avoir des balises)
- ⚠️ Autres modèles selon disponibilité OpenRouter

### 5. Fonctionnalités de secours

Même si l'IA ne répond pas, le chatbot fournit des réponses intelligentes basées sur les mots-clés :
- Questions sur "activités" → Guide vers la section activités
- Questions sur "inscription" → Instructions détaillées
- Questions sur "planning" → Guide vers mes inscriptions
- Salutations → Message d'accueil personnalisé

## 📝 Test manuel

1. **Ouvrir le chatbot** : Cliquez sur le bouton flottant en bas à droite
2. **Tester avec** : "Bonjour"
3. **Vérifier** : Vous devriez recevoir une réponse

## 🆘 Support

Si le problème persiste :
1. Exécutez `test_ai.php` et partagez les résultats
2. Vérifiez les logs PHP
3. Vérifiez votre connexion internet
4. Vérifiez que la clé API OpenRouter est valide

---

**Dernière mise à jour** : Le service IA est maintenant configuré avec des améliorations pour une meilleure fiabilité.


