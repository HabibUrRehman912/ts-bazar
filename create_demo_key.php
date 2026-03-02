<?php
session_start();
require 'config.php';

// Always respond JSON if request is AJAX / expects JSON
function wants_json() {
    return (
        (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
        || (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
    );
}

// 1. Check if demo creation is enabled
$settings = $conn->query("SELECT allow_demo FROM app_settings WHERE id = 1")->fetch_assoc();
if (!$settings || !$settings['allow_demo']) {
    if (wants_json()) {
        header('Content-Type: application/json');
        echo json_encode(["ok"=>false, "msg"=>"Demo creation currently disabled."]);
    } else {
        echo "Demo creation currently disabled.";
    }
    exit;
}

// 2. Rate limit
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$limit = 10;

$stmt = $conn->prepare("
    SELECT COUNT(*) AS cnt 
    FROM details 
    WHERE isDemo = 1 
      AND created_ip = ? 
      AND registration >= DATE_SUB(NOW(), INTERVAL 1 DAY)
");
$stmt->bind_param('s', $ip);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if ($res['cnt'] >= $limit) {
    if (wants_json()) {
        header('Content-Type: application/json');
        echo json_encode(["ok"=>false, "msg"=>"You have reached the demo creation limit. Try again later."]);
    } else {
        echo "You have reached the demo creation limit. Try again later.";
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $client_name = isset($_POST['client_name']) ? trim($_POST['client_name']) : 'demo_user';
    $client_name = substr(preg_replace('/\s+/', ' ', $client_name), 0, 50);

    function gen_demo_key($len = 8) {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $out = '';
        for ($i=0;$i<$len;$i++) $out .= $chars[random_int(0, strlen($chars)-1)];
        return $out;
    }

    $key = 'DEMO' . gen_demo_key(6);
    $expiry = date('Y-m-d H:i:s', strtotime('+2 days'));
    $reg_date = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("
        INSERT INTO details 
        (user_id, client_name, status, user_type, mac, mob, registration, payment, isPaid, payment_date, expiry_date, activated,
         seller_id, super_id, admin_id, master_admin_id, super_master_admin_id,
         isDemo, demo_created_by, created_ip)
        VALUES (?, ?, 0, 1, 'not_registered', 'not_registered', ?, 0, 1, '', ?, 0,
                0, 0, 0, 0, 0,
                1, 0, ?)
    ");

    $stmt->bind_param('sssss', $key, $key, $reg_date, $expiry, $ip);

    if ($stmt->execute()) {
        if (wants_json()) {
            header('Content-Type: application/json');
            echo json_encode([
                "ok"=>true,
                "key"=>$key,
                "expiry"=>$expiry
            ]);
        } else {
            echo "<div>Demo Key Created: <strong>" . htmlspecialchars($key, ENT_QUOTES) . "</strong></div>";
            echo "<div>Expires on: " . htmlspecialchars($expiry) . "</div>";
        }
        exit;
    } else {
        if (wants_json()) {
            header('Content-Type: application/json');
            echo json_encode(["ok"=>false, "msg"=>"Error creating demo key."]);
        } else {
            echo "Error creating demo key: " . $conn->error;
        }
        exit;
    }
}
?>
