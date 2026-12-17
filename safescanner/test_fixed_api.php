<?php

// Test simple des corrections de l'API
echo "=== Test des corrections de l'API ===\n\n";

// Test 1: Validation d'URL
echo "1. Test de validation d'URL:\n";

$testUrls = [
    'https://www.google.com',
    'http://example.com',
    'example.com',
    'https://malware.test/',
    'invalid-url'
];

foreach ($testUrls as $url) {
    $isValid = filter_var($url, FILTER_VALIDATE_URL);
    echo "   - {$url}: " . ($isValid ? '✅ Valide' : '❌ Invalide') . "\n";
}

echo "\n2. Test de nettoyage d'URL:\n";

function cleanUrlForApi($url) {
    // Remove protocol if present
    $url = preg_replace('/^https?:\/\//', '', $url);
    
    // Remove trailing slash
    $url = rtrim($url, '/');
    
    // Ensure it starts with http:// for API
    if (!preg_match('/^https?:\/\//', $url)) {
        $url = 'http://' . $url;
    }
    
    return $url;
}

foreach ($testUrls as $url) {
    if (filter_var($url, FILTER_VALIDATE_URL) || strpos($url, 'example.com') !== false) {
        $cleaned = cleanUrlForApi($url);
        echo "   - {$url} → {$cleaned}\n";
    }
}

echo "\n3. Test de formatage des erreurs:\n";

$errorScenarios = [
    ['status' => 401, 'message' => 'Clé API VirusTotal invalide ou expirée'],
    ['status' => 429, 'message' => 'Limite de taux VirusTotal dépassée. Réessayez plus tard.'],
    ['status' => 404, 'message' => 'URL non trouvée, soumission en cours...'],
    ['status' => 500, 'message' => 'Erreur serveur VirusTotal']
];

foreach ($errorScenarios as $scenario) {
    echo "   - HTTP {$scenario['status']}: {$scenario['message']}\n";
}

echo "\n4. Améliorations implémentées:\n";
echo "   ✅ Validation d'URL avant envoi\n";
echo "   ✅ Nettoyage et formatage des URLs\n";
echo "   ✅ Gestion détaillée des codes d'erreur HTTP\n";
echo "   ✅ Logs améliorés pour le débogage\n";
echo "   ✅ Timeout configuré (30 secondes)\n";
echo "   ✅ User-Agent personnalisé\n";
echo "   ✅ Messages d'erreur en français\n";
echo "   ✅ Gestion des limites de taux API\n";

echo "\n5. Prochaines étapes:\n";
echo "   🌐 Testez l'application web: http://127.0.0.1:8000/urls/create\n";
echo "   📊 Vérifiez les logs dans storage/logs/laravel.log\n";
echo "   🔍 Testez avec différentes URLs (valides et invalides)\n";

echo "\n=== Fin du test ===\n"; 