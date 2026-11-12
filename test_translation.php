<?php
// Test translation API
require_once "translation_service.php";

$testText = "Hello, this is a test article about technology and innovation.";

echo "<h2>Testing Translation API</h2>";
echo "<p><strong>Original Text:</strong> $testText</p>";

$translator = new TranslationService(
    "AIzaSyCdYAoXYwssVO5Kw-xrSRBuAwkklYT9lbE", 
    "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent"
);

echo "<p>Calling API...</p>";

$result = $translator->translate($testText, 'en', 'ne');

echo "<p><strong>Translated Text:</strong> $result</p>";

// Test the full API endpoint
echo "<hr><h3>Testing via translate.php endpoint</h3>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/newsportal/translate.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'text' => $testText,
    'source' => 'en',
    'target' => 'ne'
]));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<p><strong>HTTP Code:</strong> $httpCode</p>";
echo "<p><strong>Response:</strong> <pre>" . htmlspecialchars($response) . "</pre></p>";

$data = json_decode($response, true);
if ($data && isset($data['translated'])) {
    echo "<p><strong>Translated via endpoint:</strong> " . htmlspecialchars($data['translated']) . "</p>";
}
if ($data && isset($data['error'])) {
    echo "<p style='color:red;'><strong>Error:</strong> " . htmlspecialchars($data['error']) . "</p>";
}
