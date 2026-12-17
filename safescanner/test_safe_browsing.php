<?php

require_once 'vendor/autoload.php';

use App\Services\SafeBrowsingService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "🔒 Testing Google Safe Browsing Integration\n";
echo "==========================================\n\n";

// Set test configuration
Config::set('services.safebrowse.key', 'test-api-key');
Config::set('services.safebrowse.client_id', 'test-client-id');
Config::set('services.safebrowse.client_version', '1.0.0');

// Test 1: Mock successful safe response
echo "Test 1: Safe URL Response\n";
echo "-------------------------\n";

Http::fake([
    'safebrowsing.googleapis.com/*' => Http::response([], 200)
]);

$service1 = new SafeBrowsingService();
$result = $service1->checkUrls('https://example.com');

if ($result === null) {
    echo "✅ Safe URL test passed - no threats detected\n";
} else {
    echo "❌ Safe URL test failed - threats detected when none expected\n";
}

// Test 2: Mock malicious URL response
echo "\nTest 2: Malicious URL Response\n";
echo "-------------------------------\n";

Http::fake([
    'safebrowsing.googleapis.com/*' => Http::response([
        'matches' => [
            [
                'threatType' => 'MALWARE',
                'platformType' => 'ANY_PLATFORM',
                'threatEntryType' => 'URL',
                'threat' => [
                    'url' => 'https://malicious-site.com'
                ]
            ]
        ]
    ], 200)
]);

$service2 = new SafeBrowsingService();
$result = $service2->checkUrls('https://malicious-site.com');

if ($result !== null && isset($result[0]['threatType'])) {
    echo "✅ Malicious URL test passed - threats detected correctly\n";
    echo "   Threat Type: " . $result[0]['threatType'] . "\n";
} else {
    echo "❌ Malicious URL test failed - no threats detected when expected\n";
    echo "   Result: " . json_encode($result) . "\n";
}

// Test 3: Mock API error response
echo "\nTest 3: API Error Handling\n";
echo "----------------------------\n";

Http::fake([
    'safebrowsing.googleapis.com/*' => Http::response([
        'error' => [
            'code' => 400,
            'message' => 'Invalid API key'
        ]
    ], 400)
]);

$service3 = new SafeBrowsingService();
$result = $service3->checkUrls('https://example.com');

if ($result === null) {
    echo "✅ API error handling test passed - gracefully handled error\n";
} else {
    echo "❌ API error handling test failed - should return null on error\n";
}

// Test 4: Test isUrlSafe method
echo "\nTest 4: isUrlSafe Method\n";
echo "------------------------\n";

Http::fake([
    'safebrowsing.googleapis.com/*' => Http::response([], 200)
]);

$service4 = new SafeBrowsingService();
$isSafe = $service4->isUrlSafe('https://example.com');

if ($isSafe === true) {
    echo "✅ isUrlSafe method test passed - correctly identified safe URL\n";
} else {
    echo "❌ isUrlSafe method test failed - should return true for safe URL\n";
}

echo "\n🎉 All tests completed!\n";
echo "========================\n\n";

echo "Next steps:\n";
echo "1. Add your actual API key to .env file\n";
echo "2. Test with real URLs\n";
echo "3. Run the full test suite: php artisan test --filter=UrlScanTest\n";
echo "4. Visit /scan to see the demo interface\n";
