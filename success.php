<?php
include 'database/config.php';

$raw = file_get_contents("php://input");
$input = json_decode($raw, true);

if (!is_array($input)) {
    echo json_encode([
        "error" => "Invalid JSON",
        "raw" => $raw
    ]);
    exit;
}

try {
    $query = "INSERT INTO tickets3
    (SrcDest, TrainNo, PayMode, Macid, userid, ip, tDate, img, pnr)
    VALUES
    (:SrcDest, :TrainNo, :PayMode, :Macid, :userid, :ip, :tDate, :img, :pnr)";

    $stmt = $conn->prepare($query);

    $stmt->execute([
        ':SrcDest' => $input['Src_Dest'],
        ':TrainNo' => $input['TrainNo'],
        ':PayMode' => $input['Gateway'],
        ':Macid'   => $input['Mac'],
        ':userid'  => $input['UserID'],
        ':ip'      => $_SERVER['REMOTE_ADDR'],
        ':tDate'   => date('Y-m-d'),
        ':img'     => $input['base64image'],
        ':pnr'     => $input['PNR_Time'],
    ]);

    echo json_encode(["status" => "success"]);

} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
