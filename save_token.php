
<?php
include("./config.php");
header("Content-Type: application/json; charset=utf-8");

// ---- DB CONFIG ----
$DB_HOST = $servername;   // localhost
$DB_NAME = $dbname;       // database name
$DB_USER = $username;     // db user
$DB_PASS = $password;     // db pass

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "DB connection failed"]);
    exit;
}

// ---- READ RAW JSON ----
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

// ---- VALIDATE REQUIRED FIELDS ----
$tokens    = $data["token"] ?? null;
$timestamp = $data["timestamp"] ?? null;
$username  = $data["username"] ?? null; // yahi aapka user_id hai

if (!$username || !is_string($username)) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "username (user_id) required"]);
    exit;
}

if (!$tokens || !is_array($tokens) || count($tokens) == 0) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "token array required"]);
    exit;
}

// ---- FIND USER BY user_id ----
// IMPORTANT: apne actual column/table names yahan set karo
$stmt = $pdo->prepare("
    SELECT id, activated, status, expiry_date 
    FROM details 
    WHERE user_id = :user_id 
    LIMIT 1
");
$stmt->execute([":user_id" => $username]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "User not found"]);
    exit;
}

// ---- CHECK ACTIVATED / STATUS / EXPIRY ----
if ((int)$user["activated"] !== 0) {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "User not activated"]);
    exit;
}

// agar aap status ka use karte ho (example: 1 = active)
// if (isset($user["status"]) && (int)$user["status"] !== 1) {
//     http_response_code(403);
//     echo json_encode(["success" => false, "message" => "User status not active"]);
//     exit;
// }

// expiry_date nullable hai. Agar set hai to check karo
if (!empty($user["expiry_date"])) {
    $expiry = strtotime($user["expiry_date"]);
    if ($expiry !== false && $expiry < time()) {
        http_response_code(403);
        echo json_encode(["success" => false, "message" => "User expired"]);
        exit;
    }
}

// ---- SAVE TOKENS ----
$clientId = (int)$user["id"];

$insert = $pdo->prepare("
    INSERT INTO user_tokens (client_id, token, token_hash, api_timestamp)
    VALUES (:client_id, :token, :token_hash, :api_ts)
");

// transaction for safety + speed
$pdo->beginTransaction();

$savedCount = 0;
$skippedCount = 0;

foreach ($tokens as $t) {
    if (!is_string($t) || trim($t) === "") {
        $skippedCount++;
        continue;
    }

    $token = trim($t);
    $tokenHash = hash("sha256", $token);

    try {
        $insert->execute([
            ":client_id"  => $clientId,
            ":token"      => $token,
            ":token_hash" => $tokenHash,
            ":api_ts"     => $timestamp
        ]);
        $savedCount++;
    } catch (PDOException $ex) {
        // Duplicate hash (uniq constraint) => skip
        if ($ex->getCode() == "23000") {
            $skippedCount++;
            continue;
        }
        // Other DB error => rollback
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "DB insert error"]);
        exit;
    }
}

$pdo->commit();

echo json_encode([
    "success" => true,
    "message" => "Token saved successfully",
    "saved"   => $savedCount,
    "skipped" => $skippedCount
]);
