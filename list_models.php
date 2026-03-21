<?php
$apiKey = "AIzaSyCpHTJnrGlrHIzIfr2SyzJnW69VoWk1RbY";
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=$apiKey";

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
curl_close($ch);

$data = json_decode($result, true);
if (isset($data['models'])) {
    echo "Available Models:\n";
    foreach(array_slice($data['models'], 0, 10) as $model) {
        if (str_contains(json_encode($model['supportedGenerationMethods']), "generateContent")) {
            echo "- " . $model['name'] . "\n";
        }
    }
} else {
    echo "Error: " . $result;
}
