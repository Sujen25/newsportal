<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once "translation_service.php";

try {
    $rawInput = file_get_contents("php://input");
    error_log("Translation request: " . substr($rawInput, 0, 200));
    
    $input = json_decode($rawInput, true);
    
    if (!$input || !isset($input["text"]) || !isset($input["source"]) || !isset($input["target"])) {
        throw new Exception("Missing required parameters");
    }
    
    $text = trim($input["text"]);
    $source = $input["source"];
    $target = $input["target"];
    
    if (strlen($text) < 2 || $source === $target) {
        echo json_encode(["translated" => $text]);
        exit;
    }
    
    $translator = new TranslationService("AIzaSyCdYAoXYwssVO5Kw-xrSRBuAwkklYT9lbE", "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent");
    
    $result = $translator->translate($text, $source, $target);
    
    error_log("Translation result: " . substr($result, 0, 100));
    
    echo json_encode(["translated" => $result]);
    
} catch (Exception $e) {
    error_log("Translation exception: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage(), "translated" => $input["text"] ?? ""]);
}
