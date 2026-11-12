<?php
class TranslationService
{
    private $apiKey;
    private $apiUrl;

    public function __construct($apiKey, $apiUrl)
    {
        $this->apiKey = $apiKey;
        $this->apiUrl = rtrim($apiUrl, '/');
    }

    public function translate($text, $sourceLang, $targetLang)
    {
        // Map language codes
        $langMap = [
            'en' => 'English',
            'ne' => 'Nepali',
            'np' => 'Nepali'
        ];
        
        $sourceLanguage = $langMap[$sourceLang] ?? 'English';
        $targetLanguage = $langMap[$targetLang] ?? 'Nepali';
        
        // Create prompt for Gemini
        $prompt = "Translate the following text from {$sourceLanguage} to {$targetLanguage}. Only provide the translation, no explanations:\n\n{$text}";
        
        $payload = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $prompt]
                    ]
                ]
            ]
        ];

        $url = $this->apiUrl . "?key=" . $this->apiKey;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            error_log("Translation cURL error: " . $error);
            curl_close($ch);
            return $text;
        }

        curl_close($ch);

        $data = json_decode($response, true);
        
        if ($httpCode !== 200) {
            error_log("Translation API HTTP $httpCode: " . substr($response, 0, 200));
        }
        
        if (isset($data['error'])) {
            error_log("Translation API error: " . json_encode($data['error']));
            return $text;
        }
        
        if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            return trim($data['candidates'][0]['content']['parts'][0]['text']);
        }
        
        error_log("Unexpected translation response: " . substr($response, 0, 200));
        return $text;
    }
}
