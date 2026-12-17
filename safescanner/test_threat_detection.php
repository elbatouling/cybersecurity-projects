<?php

// Test du service de détection des menaces avancé
echo "=== Test du service de détection des menaces ===\n\n";

// Vérifier si nous sommes dans le bon contexte
if (!file_exists('artisan')) {
    echo "❌ Erreur: Ce script doit être exécuté depuis le répertoire racine de Laravel\n";
    exit(1);
}

try {
    // Charger l'autoloader
    require_once 'vendor/autoload.php';
    
    // Démarrer l'application Laravel
    $app = require_once 'bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    echo "✅ Application Laravel démarrée avec succès\n\n";
    
    // Créer une instance du service
    $threatService = new \App\Services\ThreatDetectionService();
    echo "✅ Service ThreatDetectionService créé avec succès\n\n";
    
    // Test 1: URLs malveillantes évidentes
    echo "1. Test des URLs malveillantes évidentes:\n";
    
    $maliciousUrls = [
        'https://malware.test',
        'http://phishing.test',
        'https://scam.test',
        'http://virus.test',
        'https://malware.test/admin',
        'http://phishing.test/login?redirect=evil.com'
    ];
    
    foreach ($maliciousUrls as $url) {
        echo "   - Test: {$url}\n";
        $threats = $threatService->detectThreats($url);
        $score = $threatService->calculateThreatScore($threats);
        
        echo "     Menaces détectées: " . count($threats) . "\n";
        echo "     Score de sécurité: {$score}/100\n";
        
        if (count($threats) > 0) {
            echo "     Types de menaces:\n";
            foreach ($threats as $threat) {
                echo "       • {$threat['type']} ({$threat['severity']}): {$threat['description']}\n";
            }
        }
        echo "\n";
    }
    
    // Test 2: URLs suspectes
    echo "2. Test des URLs suspectes:\n";
    
    $suspiciousUrls = [
        'https://newdomain.xyz',
        'http://suspicious.tk',
        'https://very-long-domain-name-with-many-dashes-and-suspicious-words.com',
        'http://paypa1.com', // Imitation de PayPal
        'https://g00gle.com', // Imitation de Google
        'http://faceb00k.com' // Imitation de Facebook
    ];
    
    foreach ($suspiciousUrls as $url) {
        echo "   - Test: {$url}\n";
        $threats = $threatService->detectThreats($url);
        $score = $threatService->calculateThreatScore($threats);
        
        echo "     Menaces détectées: " . count($threats) . "\n";
        echo "     Score de sécurité: {$score}/100\n";
        
        if (count($threats) > 0) {
            echo "     Types de menaces:\n";
            foreach ($threats as $threat) {
                echo "       • {$threat['type']} ({$threat['severity']}): {$threat['description']}\n";
            }
        }
        echo "\n";
    }
    
    // Test 3: URLs légitimes
    echo "3. Test des URLs légitimes:\n";
    
    $legitimateUrls = [
        'https://www.google.com',
        'https://www.github.com',
        'https://www.microsoft.com',
        'https://www.apple.com',
        'https://www.amazon.com'
    ];
    
    foreach ($legitimateUrls as $url) {
        echo "   - Test: {$url}\n";
        $threats = $threatService->detectThreats($url);
        $score = $threatService->calculateThreatScore($threats);
        
        echo "     Menaces détectées: " . count($threats) . "\n";
        echo "     Score de sécurité: {$score}/100\n";
        
        if (count($threats) > 0) {
            echo "     Types de menaces:\n";
            foreach ($threats as $threat) {
                echo "       • {$threat['type']} ({$threat['severity']}): {$threat['description']}\n";
            }
        }
        echo "\n";
    }
    
    // Test 4: Comparaison avec l'ancien système
    echo "4. Comparaison avec l'ancien système:\n";
    
    $testUrl = 'https://malware.test/admin';
    echo "   URL de test: {$testUrl}\n";
    
    // Ancien système (basique)
    $oldThreats = [];
    $urlLower = strtolower($testUrl);
    
    if (strpos($urlLower, 'phish') !== false) {
        $oldThreats[] = ['type' => 'phishing', 'description' => 'URL contains suspicious phishing indicators'];
    }
    if (strpos($urlLower, 'malware') !== false) {
        $oldThreats[] = ['type' => 'malware', 'description' => 'URL contains malware-related keywords'];
    }
    if (strpos($urlLower, 'suspicious') !== false) {
        $oldThreats[] = ['type' => 'suspicious_domain', 'description' => 'Domain appears suspicious'];
    }
    
    $oldScore = 100;
    foreach ($oldThreats as $threat) {
        if (in_array($threat['type'], ['malware', 'ransomware', 'data_theft'])) {
            $oldScore -= 25;
        } elseif ($threat['type'] === 'phishing') {
            $oldScore -= 20;
        } else {
            $oldScore -= 10;
        }
    }
    $oldScore = max(0, $oldScore);
    
    // Nouveau système (avancé)
    $newThreats = $threatService->detectThreats($testUrl);
    $newScore = $threatService->calculateThreatScore($newThreats);
    
    echo "   Ancien système:\n";
    echo "     - Menaces détectées: " . count($oldThreats) . "\n";
    echo "     - Score: {$oldScore}/100\n";
    
    echo "   Nouveau système:\n";
    echo "     - Menaces détectées: " . count($newThreats) . "\n";
    echo "     - Score: {$newScore}/100\n";
    
    if ($newScore < $oldScore) {
        echo "   ✅ Le nouveau système est plus strict (meilleur)\n";
    } elseif ($newScore > $oldScore) {
        echo "   ⚠️ Le nouveau système est moins strict\n";
    } else {
        echo "   ➖ Même niveau de détection\n";
    }
    
} catch (Exception $e) {
    echo "❌ Erreur: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== Fin du test ===\n"; 