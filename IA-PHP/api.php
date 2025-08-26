<?php

$apiKey = '571fb80c-0de9-43d2-99b7-0d5baa43296b'; // cole aqui a sua chave da DeepAI

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['prompt'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'prompt é obrigatório']);
    exit;
}

$prompt = $input['prompt'];

$ch = curl_init('https://api.deepai.org/api/text2img');

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        'Api-Key: ' . $apiKey,
    ],
    CURLOPT_POSTFIELDS => [
        'text' => $prompt,
    ],
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    http_response_code($httpCode);
    echo json_encode(['erro' => 'Erro ao gerar imagem']);
    exit;
}

$result = json_decode($response, true);

header('Content-Type: application/json');
echo json_encode([
    'imagem_url' => $result['output_url'] ?? 'Erro ao gerar imagem'
]);
