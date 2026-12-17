<?php

// Test d'intégration des APIs via l'application Laravel
echo "=== Test d'intégration des APIs ===\n\n";

// Vérifier si nous sommes dans le bon contexte
if (!file_exists('artisan')) {
    echo "❌ Erreur: Ce script doit être exécuté depuis le répertoire racine de Laravel\n";
    exit(1);
}

// Test 1: Vérification de la configuration Laravel
echo "1. Test de la configuration Laravel:\n";

// Vérifier si l'application peut démarrer
try {
    // Charger l'autoloader
    require_once 'vendor/autoload.php';
    
    // Démarrer l'application Laravel
    $app = require_once 'bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    echo "   ✅ Application Laravel démarrée avec succès\n";
    
    // Vérifier la configuration des services
    $virustotalKey = config('services.virustotal.api_key');
    $openaiKey = config('services.openai.api_key');
    
    echo "   - VirusTotal API Key: " . ($virustotalKey ? '✅ Configurée' : '❌ Manquante') . "\n";
    echo "   - OpenAI API Key: " . ($openaiKey ? '✅ Configurée' : '❌ Manquante') . "\n";
    
} catch (Exception $e) {
    echo "   ❌ Erreur lors du démarrage de Laravel: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n2. Test du service UrlIntel:\n";

try {
    // Créer une instance du service
    $urlIntelService = new \App\Services\UrlIntelService();
    echo "   ✅ Service UrlIntel créé avec succès\n";
    
    // Test avec une URL simple
    $testUrl = "https://www.google.com";
    echo "   - Test URL: {$testUrl}\n";
    
    // Test de l'API VirusTotal
    echo "   - Test VirusTotal API...\n";
    $vtResult = $urlIntelService->scanWithVirusTotal($testUrl);
    
    if (isset($vtResult['error'])) {
        echo "     ❌ Erreur VirusTotal: " . $vtResult['error'] . "\n";
        
        // Analyser l'erreur
        if (strpos($vtResult['error'], 'Failed to get VirusTotal report') !== false) {
            echo "     💡 Problème: L'API VirusTotal ne répond pas\n";
            echo "     🔧 Solutions possibles:\n";
            echo "       1. Vérifiez votre connexion internet\n";
            echo "       2. Vérifiez les pare-feu/proxy\n";
            echo "       3. Vérifiez la validité de votre clé API\n";
            echo "       4. Vérifiez les limites de taux de l'API\n";
        }
    } else {
        echo "     ✅ VirusTotal API fonctionne\n";
        echo "     - Positifs: " . ($vtResult['data']['positives'] ?? 'N/A') . "\n";
        echo "     - Total scanners: " . ($vtResult['data']['total_scanners'] ?? 'N/A') . "\n";
    }
    
    // Test de l'API OpenAI
    echo "   - Test OpenAI API...\n";
    $internalScan = [
        'safety_score' => 75,
        'threats' => [
            ['type' => 'phishing', 'description' => 'Test threat']
        ]
    ];
    
    $report = $urlIntelService->generateAiReport($internalScan, $vtResult);
    
    if (strpos($report, 'Rapport de sécurité généré') !== false) {
        echo "     ✅ OpenAI API fonctionne\n";
        echo "     - Rapport généré: " . substr($report, 0, 50) . "...\n";
    } else {
        echo "     ❌ OpenAI API ne fonctionne pas\n";
        echo "     💡 Problème: L'API OpenAI ne répond pas\n";
        echo "     🔧 Solutions possibles:\n";
        echo "       1. Vérifiez votre connexion internet\n";
        echo "       2. Vérifiez les pare-feu/proxy\n";
        echo "       3. Vérifiez la validité de votre clé API\n";
        echo "       4. Vérifiez les limites de taux de l'API\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ Erreur lors du test du service: " . $e->getMessage() . "\n";
    echo "   Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n3. Test de connectivité réseau détaillé:\n";

// Test avec cURL pour plus de détails
if (function_exists('curl_init')) {
    echo "   - Test cURL vers VirusTotal...\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://www.virustotal.com/api/v3/urls/https://www.google.com');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'x-apikey: ' . $virustotalKey,
        'User-Agent: SafeScanner/1.0'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "     ❌ Erreur cURL: " . $error . "\n";
    } else {
        echo "     ✅ Réponse HTTP: " . $httpCode . "\n";
        if ($httpCode === 401) {
            echo "     💡 Problème: Clé API invalide ou expirée\n";
        } elseif ($httpCode === 429) {
            echo "     💡 Problème: Limite de taux dépassée\n";
        } elseif ($httpCode === 200) {
            echo "     ✅ API fonctionne correctement\n";
        } else {
            echo "     💡 Problème: Code HTTP inattendu\n";
        }
    }
} else {
    echo "   ❌ cURL n'est pas disponible\n";
}

echo "\n4. Recommandations:\n";

echo "   🔧 Actions immédiates:\n";
echo "   1. Vérifiez votre connexion internet\n";
echo "   2. Testez l'accès aux sites web normaux\n";
echo "   3. Vérifiez les paramètres de votre pare-feu\n";
echo "   4. Vérifiez si vous êtes derrière un proxy d'entreprise\n";
echo "\n   🔑 Vérification des clés API:\n";
echo "   1. Testez vos clés sur les sites officiels\n";
echo "   2. Vérifiez les quotas et limites\n";
echo "   3. Vérifiez la date d'expiration\n";
echo "\n   🌐 Test via l'interface web:\n";
echo "   1. Ouvrez http://127.0.0.1:8000/urls/create\n";
echo "   2. Entrez une URL et lancez l'analyse\n";
echo "   3. Vérifiez les logs dans storage/logs/laravel.log\n";

echo "\n=== Fin du diagnostic ===\n"; 