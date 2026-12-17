<?php

// Test du service UrlIntel via Artisan
echo "=== Test du service UrlIntel ===\n\n";

// Vérifier si nous sommes dans le bon contexte
if (!file_exists('artisan')) {
    echo "❌ Erreur: Ce script doit être exécuté depuis le répertoire racine de Laravel\n";
    exit(1);
}

// Vérifier la configuration
echo "1. Vérification de la configuration:\n";

// Lire le fichier .env s'il existe
$envFile = '.env';
if (file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    
    $virustotalKey = preg_match('/VIRUSTOTAL_API_KEY=(.+)/', $envContent, $matches) ? $matches[1] : null;
    $openaiKey = preg_match('/OPENAI_API_KEY=(.+)/', $envContent, $matches) ? $matches[1] : null;
    
    echo "   - VirusTotal API Key: " . ($virustotalKey ? 'Configurée (' . substr($virustotalKey, 0, 10) . '...)' : 'MANQUANTE') . "\n";
    echo "   - OpenAI API Key: " . ($openaiKey ? 'Configurée (' . substr($openaiKey, 0, 10) . '...)' : 'MANQUANTE') . "\n";
} else {
    echo "   ❌ Fichier .env non trouvé\n";
    echo "   Créez un fichier .env avec les clés API suivantes:\n";
    echo "   VIRUSTOTAL_API_KEY=votre_clé_virustotal\n";
    echo "   OPENAI_API_KEY=votre_clé_openai\n";
}

echo "\n2. Vérification des dépendances:\n";

// Vérifier si les packages sont installés
$composerLock = 'composer.lock';
if (file_exists($composerLock)) {
    $composerData = json_decode(file_get_contents($composerLock), true);
    
    $hasHttp = false;
    $hasLog = false;
    
    foreach ($composerData['packages'] ?? [] as $package) {
        if ($package['name'] === 'guzzlehttp/guzzle') $hasHttp = true;
        if ($package['name'] === 'monolog/monolog') $hasLog = true;
    }
    
    echo "   - Guzzle HTTP: " . ($hasHttp ? '✅ Installé' : '❌ Manquant') . "\n";
    echo "   - Monolog: " . ($hasLog ? '✅ Installé' : '❌ Manquant') . "\n";
} else {
    echo "   ❌ composer.lock non trouvé\n";
}

echo "\n3. Test de connectivité réseau:\n";

// Test de connectivité vers VirusTotal
$virustotalTest = @file_get_contents('https://www.virustotal.com/api/v3/urls/https://www.google.com', false, stream_context_create([
    'http' => [
        'timeout' => 10,
        'user_agent' => 'SafeScanner/1.0'
    ]
]));

if ($virustotalTest === false) {
    echo "   ❌ Impossible de se connecter à VirusTotal\n";
    echo "   Vérifiez votre connexion internet et les pare-feu\n";
} else {
    echo "   ✅ Connexion à VirusTotal réussie\n";
}

// Test de connectivité vers OpenAI
$openaiTest = @file_get_contents('https://api.openai.com/v1/models', false, stream_context_create([
    'http' => [
        'timeout' => 10,
        'user_agent' => 'SafeScanner/1.0'
    ]
]));

if ($openaiTest === false) {
    echo "   ❌ Impossible de se connecter à OpenAI\n";
    echo "   Vérifiez votre connexion internet et les pare-feu\n";
} else {
    echo "   ✅ Connexion à OpenAI réussie\n";
}

echo "\n4. Recommandations:\n";

if (!$virustotalKey || !$openaiKey) {
    echo "   🔑 Configurez vos clés API dans le fichier .env\n";
    echo "   📖 Consultez API_SETUP.md pour les instructions\n";
}

if (!$hasHttp || !$hasLog) {
    echo "   📦 Exécutez: composer install\n";
}

echo "\n5. Test via l'application web:\n";
echo "   🌐 Ouvrez http://127.0.0.1:8000/urls/create\n";
echo "   🔍 Entrez une URL et lancez l'analyse\n";
echo "   📊 Vérifiez les logs dans storage/logs/laravel.log\n";

echo "\n=== Fin du diagnostic ===\n"; 