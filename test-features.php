<?php
/**
 * Quick Feature Test Script
 * Run this to test basic functionality
 */

echo "🧪 MemoWindow Feature Test\n";
echo "========================\n\n";

// Test 1: Check if routes are accessible
echo "1. Testing Routes...\n";
$routes = [
    'http://127.0.0.1:8000/record' => 'Voice Recording',
    'http://127.0.0.1:8000/subscriptions' => 'Subscription Plans',
    'http://127.0.0.1:8000/memories' => 'My Memories',
];

foreach ($routes as $url => $name) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200) {
        echo "✅ $name: OK\n";
    } elseif ($httpCode == 302) {
        echo "🔄 $name: Redirect (likely to login) - OK\n";
    } else {
        echo "❌ $name: Error (HTTP $httpCode)\n";
    }
}

echo "\n2. Testing Database Connection...\n";
try {
    $pdo = new PDO(
        'mysql:host=' . env('DB_HOST', 'localhost') . ';dbname=' . env('DB_DATABASE', 'memowindow'),
        env('DB_USERNAME', 'root'),
        env('DB_PASSWORD', '')
    );
    echo "✅ Database: Connected\n";
} catch (Exception $e) {
    echo "❌ Database: Error - " . $e->getMessage() . "\n";
}

echo "\n3. Testing Models...\n";
try {
    require_once 'vendor/autoload.php';
    $app = require_once 'bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    // Test if models can be instantiated
    $memory = new \App\Models\Memory();
    $subscription = new \App\Models\Subscription();
    $user = new \App\Models\User();
    
    echo "✅ Models: All loaded successfully\n";
} catch (Exception $e) {
    echo "❌ Models: Error - " . $e->getMessage() . "\n";
}

echo "\n🎯 Ready to Test!\n";
echo "================\n";
echo "Open your browser and test these URLs:\n\n";
echo "🎤 Voice Recording: http://127.0.0.1:8000/record\n";
echo "💳 Subscriptions: http://127.0.0.1:8000/subscriptions\n";
echo "🎵 My Memories: http://127.0.0.1:8000/memories\n";
echo "📱 Dashboard: http://127.0.0.1:8000/dashboard\n\n";
echo "📖 Full testing guide: TESTING_GUIDE.md\n";
?>

