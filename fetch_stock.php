<?php
header('Content-Type: application/json');

$apiKey = "JTR5Z2GES7CSDFZP";
$symbols = isset($_GET['symbols']) ? explode(',', $_GET['symbols']) : ['AAPL', 'GOOGL', 'MSFT', 'TSLA', 'AMZN'];

$stocks = [];

foreach ($symbols as $symbol) {
    $symbol = trim($symbol);
    $url = "https://www.alphavantage.co/query?function=GLOBAL_QUOTE&symbol=" . urlencode($symbol) . "&apikey=" . $apiKey;
    
    $context = stream_context_create(['http' => ['timeout' => 5]]);
    $response = @file_get_contents($url, false, $context);
    
    if ($response !== false) {
        $data = json_decode($response, true);
        if (!empty($data['Global Quote'])) {
            $quote = $data['Global Quote'];
            $stocks[] = [
                'symbol' => $symbol,
                'price' => $quote['05. price'] ?? 'N/A',
                'change' => $quote['09. change'] ?? 'N/A',
                'changePercent' => $quote['10. change percent'] ?? 'N/A',
                'timestamp' => date('Y-m-d H:i:s')
            ];
        }
    }
}

echo json_encode($stocks);
?>
