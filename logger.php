<?php
$botToken = '7670116195:AAGozho6AbuQWZFxZ_FKH8XS5CqLnfLjJkg';
$chatId   = '28835857';

$data = json_decode(file_get_contents('php://input'), true);

$ip = $_SERVER['REMOTE_ADDR'];
$userAgent = $data['ua'] ?? 'unknown';
$time = $data['time'] ?? date("Y-m-d H:i:s");

$message = "📥 Logger Masuk!\n";
$message .= "🕒 Waktu: $time\n";
$message .= "🌐 IP: $ip\n";
$message .= "🖥️ User Agent: $userAgent";

file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?" . http_build_query([
    'chat_id' => $chatId,
    'text'    => $message
]));
  