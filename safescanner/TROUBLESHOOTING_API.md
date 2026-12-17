# 🔧 Guide de dépannage des APIs - SafeScanner

## 🚨 Problèmes courants et solutions

### 1. **Erreur 404 - URL non trouvée dans VirusTotal**

**Symptômes :**
- Message d'erreur : "Failed to submit URL to VirusTotal"
- Code HTTP 404 dans les logs

**Causes possibles :**
- L'URL n'a jamais été analysée par VirusTotal
- Format d'URL incorrect
- Problème de nettoyage de l'URL

**Solutions :**
```bash
# Vérifiez les logs
tail -f storage/logs/laravel.log

# Testez manuellement l'API
curl -H "x-apikey: VOTRE_CLE" \
     "https://www.virustotal.com/api/v3/urls/https://www.google.com"
```

**Corrections implémentées :**
- ✅ Validation d'URL avant envoi
- ✅ Nettoyage automatique des URLs
- ✅ Gestion automatique des URLs non trouvées
- ✅ Soumission automatique pour nouvelle analyse

### 2. **Erreur 401 - Clé API invalide**

**Symptômes :**
- Message : "Clé API VirusTotal invalide ou expirée"
- Code HTTP 401

**Solutions :**
1. Vérifiez votre fichier `.env` :
   ```bash
   VIRUSTOTAL_API_KEY=votre_clé_api_ici
   ```

2. Régénérez votre clé API sur [VirusTotal](https://www.virustotal.com/)

3. Vérifiez les quotas de votre compte

### 3. **Erreur 429 - Limite de taux dépassée**

**Symptômes :**
- Message : "Limite de taux VirusTotal dépassée. Réessayez plus tard."
- Code HTTP 429

**Solutions :**
1. **Attendez** : Les limites se réinitialisent généralement toutes les heures
2. **Vérifiez votre plan** : Comptes gratuits = 4 requêtes/minute
3. **Optimisez** : Évitez de scanner la même URL plusieurs fois

**Limites par plan :**
- **Gratuit** : 4 requêtes/minute, 500/jour
- **Premium** : 10 requêtes/minute, 10,000/jour
- **Enterprise** : 100 requêtes/minute, illimité

### 4. **Problèmes de connectivité réseau**

**Symptômes :**
- Timeout des requêtes
- Erreurs de connexion
- Impossible d'atteindre les APIs

**Diagnostic :**
```bash
# Test de connectivité
ping www.virustotal.com
ping api.openai.com

# Test des ports
telnet www.virustotal.com 443
telnet api.openai.com 443

# Test avec cURL
curl -v https://www.virustotal.com/api/v3/urls
```

**Solutions :**
1. **Pare-feu** : Autorisez les connexions sortantes sur le port 443
2. **Proxy** : Configurez les variables d'environnement si nécessaire
3. **DNS** : Vérifiez la résolution des noms de domaine
4. **Antivirus** : Désactivez temporairement pour tester

### 5. **Problèmes de format d'URL**

**Symptômes :**
- Erreurs de validation
- URLs rejetées par l'API

**Format correct :**
```
✅ Bonnes URLs :
- https://www.example.com
- http://example.com
- example.com (sera automatiquement formatée)

❌ URLs incorrectes :
- ftp://example.com (protocole non supporté)
- example.com/path?param=value&other=123 (trop longue)
- http:// (URL incomplète)
```

**Corrections automatiques :**
- Suppression des protocoles non supportés
- Ajout automatique de `http://` si nécessaire
- Suppression des barres de fin
- Validation du format avant envoi

## 🛠️ Outils de diagnostic

### Script de test rapide
```bash
php test_url_intel.php
```

### Test d'intégration complet
```bash
php test_api_integration.php
```

### Vérification des logs
```bash
# Logs en temps réel
tail -f storage/logs/laravel.log

# Recherche d'erreurs spécifiques
grep "VirusTotal" storage/logs/laravel.log
grep "OpenAI" storage/logs/laravel.log
```

## 📊 Monitoring et alertes

### Vérifications automatiques
1. **Quotidiennes** : Vérification des quotas API
2. **Hebdomadaires** : Test de connectivité
3. **Mensuelles** : Validation des clés API

### Métriques à surveiller
- Taux de succès des scans
- Temps de réponse des APIs
- Nombre d'erreurs par type
- Utilisation des quotas

## 🔄 Processus de récupération

### 1. **Diagnostic automatique**
```bash
# Le système détecte automatiquement :
- Erreurs de connectivité
- Problèmes d'authentification
- Limites de taux
- Format d'URL incorrect
```

### 2. **Fallback intelligent**
- Si VirusTotal échoue → Analyse interne uniquement
- Si OpenAI échoue → Rapport basique généré
- Si tout échoue → Message d'erreur clair

### 3. **Retry automatique**
- Tentatives multiples pour les erreurs temporaires
- Délai progressif entre les tentatives
- Logs détaillés pour le débogage

## 📞 Support et ressources

### Documentation officielle
- [VirusTotal API v3](https://developers.virustotal.com/reference/overview)
- [OpenAI API](https://platform.openai.com/docs/api-reference)

### Communauté
- [Forum Laravel](https://laracasts.com/discuss)
- [Stack Overflow](https://stackoverflow.com/questions/tagged/laravel)

### Contact
- Créez une issue sur le repository
- Consultez les logs d'erreur
- Utilisez les scripts de diagnostic

## 🎯 Bonnes pratiques

### 1. **Gestion des clés API**
- Stockage sécurisé dans `.env`
- Rotation régulière des clés
- Monitoring des quotas

### 2. **Gestion des erreurs**
- Logs détaillés et structurés
- Messages d'erreur utilisateur-friendly
- Fallback automatique

### 3. **Performance**
- Cache des résultats
- Limitation du taux de requêtes
- Timeout approprié

### 4. **Sécurité**
- Validation des entrées
- Sanitisation des URLs
- Logs sans données sensibles

---

**💡 Conseil :** En cas de problème persistant, utilisez toujours les scripts de diagnostic avant de contacter le support ! 