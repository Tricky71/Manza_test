<?php
/**
 * Интеграция amoCRM (API v4) с использованием долгосрочного токена.
 * Поиск дублей по телефону + создание сделки.
 */

// --- НАСТРОЙКИ ---
$subdomain = 'wy4p6'; // Только поддомен (например, 'test' из test.amocrm.ru)
$longLivedToken = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6ImQzZTI5NzkzMTc5NjBjYTVkODlhODI1NDlkNDc0YTk4YWMwYjQyMDMwOTg1Zjk0N2IwZGQ5YWI1MDBjN2Q2MGFhNDViYjI1MGRjMTNiOTQyIn0.eyJhdWQiOiJjZWI2ZjhiNS0xYTBiLTQ3NDItODQzMS0xNDEyMGNmMWYxMjEiLCJqdGkiOiJkM2UyOTc5MzE3OTYwY2E1ZDg5YTgyNTQ5ZDQ3NGE5OGFjMGI0MjAzMDk4NWY5NDdiMGRkOWFiNTAwYzdkNjBhYTQ1YmIyNTBkYzEzYjk0MiIsImlhdCI6MTc3MTI2NjU1MCwibmJmIjoxNzcxMjY2NTUwLCJleHAiOjE3NzQ5MTUyMDAsInN1YiI6IjEzNDY4MzA2IiwiZ3JhbnRfdHlwZSI6IiIsImFjY291bnRfaWQiOjMyODg1NTUwLCJiYXNlX2RvbWFpbiI6ImFtb2NybS5ydSIsInZlcnNpb24iOjIsInNjb3BlcyI6WyJjcm0iLCJmaWxlcyIsImZpbGVzX2RlbGV0ZSIsIm5vdGlmaWNhdGlvbnMiLCJwdXNoX25vdGlmaWNhdGlvbnMiXSwiaGFzaF91dWlkIjoiOGRmYjc0NmQtYTY1NS00Y2IzLWFiNzgtYmM2ODAwOTVhYjRhIiwiYXBpX2RvbWFpbiI6ImFwaS1iLmFtb2NybS5ydSJ9.m9rL4mnEQzEXSb276UYMzqtqwAqabibeEAbqt9hleVxIikMJHMEoiUpuwrh0rAEklEnG5CnwXcypwc_OWM9NFU6IgbWvugK5LoTh3qVwWvr6fmtVIOrJL7BbusHrqyEefize4PaSQz0Se3r5xHLYIhS79DXjxf527-Gkp7WpZv2k9nMbdSS7DpXMCGwdhHZwF2L8vTkyVtsuL5fz6_yQhMz1sIvMegLsxXAB4SK9k08uMdlaPHS8X0eAmwyvOCtkl1aN2khyMi2Ouz4u0MtmvDhloH1zfj1S2ZUzvnxCETR_Q1W_kDywCxaBu0HadyevTxPZY6V4lico9yrT8f1gXg'; // Весь длинный код токена

// Данные из формы (отправленные через JS FormData)
$name  = $_POST['name'] ?? 'Имя не указано';
$phone = $_POST['tel'] ?? '';

// --- ЛОГИКА ---

// 1. Поиск существующего контакта по номеру телефона
$cleanPhone = preg_replace('/[^0-9]/', '', $phone);
$contactId = null;

if (!empty($cleanPhone)) {
    $searchUrl = "https://{$subdomain}.amocrm.ru/api/v4/contacts?query={$cleanPhone}";
    
    $ch = curl_init($searchUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer {$longLivedToken}"
    ]);
    
    $searchResponse = json_decode(curl_exec($ch), true);
    curl_close($ch);

    // Если контакт найден — берем ID первого совпадения
    if (isset($searchResponse['_embedded']['contacts'][0]['id'])) {
        $contactId = (int)$searchResponse['_embedded']['contacts'][0]['id'];
    }
}

// 2. Формирование данных для создания сделки (метод Complex)
// Если contactId найден, привязываем сделку к нему, если нет — создаем новый контакт
$leadData = [[
    "name" => "Заявка с сайта: " . $name,
    "_embedded" => [
        "contacts" => [
            $contactId 
                ? ["id" => $contactId] // Привязка существующего
                : [ // Создание нового
                    "first_name" => $name,
                    "custom_fields_values" => [[
                        "field_code" => "PHONE",
                        "values" => [["value" => $phone, "enum_code" => "MOB"]]
                    ]]
                ]
        ]
    ]
]];

// 3. Отправка запроса на создание сделки
$apiUrl = "https://{$subdomain}.amocrm.ru/api/v4/leads/complex";

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($leadData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$longLivedToken}",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// --- ОТВЕТ ДЛЯ FRONTEND ---
header('Content-Type: application/json');
if ($httpCode >= 200 && $httpCode < 300) {
    echo json_encode(['status' => 'success', 'data' => json_decode($response, true)]);
} else {
    echo json_encode(['status' => 'error', 'code' => $httpCode, 'message' => $response]);
}