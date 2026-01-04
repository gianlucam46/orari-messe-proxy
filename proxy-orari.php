<?php
header('Content-Type: application/json; charset=utf-8');

// URL della tua chiesa su OrariMesse.it
$url = "https://orarimesse.it/padova/chiesa/13480/chiesa-arcipretale-di-san-michele-arcangelo-santangelo-di-piove-di-sacco";

// ---- CURL CON USER AGENT (necessario per evitare blocchi) ----
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

// Simula un browser reale
curl_setopt($ch, CURLOPT_USERAGENT,
    "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 ".
    "(KHTML, like Gecko) Chrome/120.0 Safari/537.36"
);

$html = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

// Se cURL fallisce, restituisci errore
if (!$html || $error) {
    echo json_encode([
        "success" => false,
        "error" => $error ?: "Nessun contenuto ricevuto"
    ]);
    exit;
}

// Risposta JSON con l'HTML della pagina
echo json_encode([
    "success" => true,
    "html" => $html
], JSON_UNESCAPED_UNICODE);
