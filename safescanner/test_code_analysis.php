<?php

/**
 * Script de test pour l'analyse de code avec OpenAI
 * Usage: php test_code_analysis.php
 */

require_once 'vendor/autoload.php';

// Charger l'environnement Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\CodeAnalysisService;

echo "🧪 Test de l'analyse de code avec OpenAI\n";
echo "========================================\n\n";

// Vérifier la configuration
echo "1. Vérification de la configuration...\n";
$openAiKey = config('services.openai.api_key');
echo "   OpenAI API Key: " . ($openAiKey ? "✅ Configurée" : "❌ Non configurée") . "\n\n";

if (!$openAiKey) {
    echo "⚠️  Veuillez configurer la clé API OpenAI dans le fichier .env\n";
    echo "   OPENAI_API_KEY=votre_clé_openai\n\n";
    exit(1);
}

// Créer le service
$codeAnalysisService = new CodeAnalysisService();

// Test avec du code PHP vulnérable
echo "2. Test avec du code PHP vulnérable...\n";
$phpCode = '<?php
$user_input = $_GET["id"];
$query = "SELECT * FROM users WHERE id = " . $user_input;
$result = mysql_query($query);

$user_data = $_POST["data"];
eval($user_data);

include($_GET["file"]);
?>';

echo "   Code PHP à analyser:\n";
echo "   " . str_replace("\n", "\n   ", $phpCode) . "\n\n";

try {
    $result = $codeAnalysisService->analyzeCodeWithAI($phpCode, 'PHP');
    
    if (isset($result['vulnerabilities']) && !empty($result['vulnerabilities'])) {
        echo "   ✅ Vulnérabilités détectées:\n";
        foreach ($result['vulnerabilities'] as $vuln) {
            echo "      - {$vuln}\n";
        }
        echo "\n";
    } else {
        echo "   ⚠️  Aucune vulnérabilité détectée\n\n";
    }
    
    echo "   Score de sécurité: {$result['score']}/100\n";
    echo "   Niveau de risque: {$result['risk_level']}\n";
    echo "   Analyse IA: " . ($result['ai_analysis'] ? "✅ Oui" : "❌ Non") . "\n\n";
    
    if (!empty($result['recommendations'])) {
        echo "   Recommandations:\n";
        foreach ($result['recommendations'] as $rec) {
            echo "      - {$rec}\n";
        }
        echo "\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n\n";
}

// Test avec du code Python vulnérable
echo "3. Test avec du code Python vulnérable...\n";
$pythonCode = 'import subprocess
import os

user_input = input("Enter command: ")
subprocess.call(user_input, shell=True)

code_string = input("Enter code: ")
exec(code_string)

file_path = input("Enter file path: ")
with open(file_path, "r") as f:
    print(f.read())';

echo "   Code Python à analyser:\n";
echo "   " . str_replace("\n", "\n   ", $pythonCode) . "\n\n";

try {
    $result = $codeAnalysisService->analyzeCodeWithAI($pythonCode, 'Python');
    
    if (isset($result['vulnerabilities']) && !empty($result['vulnerabilities'])) {
        echo "   ✅ Vulnérabilités détectées:\n";
        foreach ($result['vulnerabilities'] as $vuln) {
            echo "      - {$vuln}\n";
        }
        echo "\n";
    } else {
        echo "   ⚠️  Aucune vulnérabilité détectée\n\n";
    }
    
    echo "   Score de sécurité: {$result['score']}/100\n";
    echo "   Niveau de risque: {$result['risk_level']}\n";
    echo "   Analyse IA: " . ($result['ai_analysis'] ? "✅ Oui" : "❌ Non") . "\n\n";
    
} catch (Exception $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n\n";
}

// Test avec du code sécurisé
echo "4. Test avec du code sécurisé...\n";
$secureCode = '<?php
// Code sécurisé
$user_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($user_id === false || $user_id === null) {
    http_response_code(400);
    exit("Invalid ID");
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$user_data = filter_input(INPUT_POST, "data", FILTER_SANITIZE_STRING);
if ($user_data === false || $user_data === null) {
    http_response_code(400);
    exit("Invalid data");
}

echo htmlspecialchars($user_data);
?>';

echo "   Code sécurisé à analyser:\n";
echo "   " . str_replace("\n", "\n   ", $secureCode) . "\n\n";

try {
    $result = $codeAnalysisService->analyzeCodeWithAI($secureCode, 'PHP');
    
    if (isset($result['vulnerabilities']) && !empty($result['vulnerabilities'])) {
        echo "   ⚠️  Vulnérabilités détectées:\n";
        foreach ($result['vulnerabilities'] as $vuln) {
            echo "      - {$vuln}\n";
        }
        echo "\n";
    } else {
        echo "   ✅ Aucune vulnérabilité détectée - Code sécurisé !\n\n";
    }
    
    echo "   Score de sécurité: {$result['score']}/100\n";
    echo "   Niveau de risque: {$result['risk_level']}\n";
    echo "   Analyse IA: " . ($result['ai_analysis'] ? "✅ Oui" : "❌ Non") . "\n\n";
    
} catch (Exception $e) {
    echo "   ❌ Erreur: " . $e->getMessage() . "\n\n";
}

echo "🎯 Test terminé !\n";

