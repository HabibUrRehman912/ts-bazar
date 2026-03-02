<?php
// toggle_demo.php
session_start();
require 'config.php'; // $conn

// check auth & role
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['main_admin','super_master_admin'])) {
    http_response_code(403);
    exit('Forbidden');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allow = isset($_POST['allow_demo']) && $_POST['allow_demo'] == '1' ? 1 : 0;
    $stmt = $conn->prepare("UPDATE app_settings SET allow_demo = ? WHERE id = 1");
    $stmt->bind_param('i', $allow);
    $stmt->execute();
    header('Location: home.php?msg=Demo toggled');
    exit;
}

// show current value
$res = $conn->query("SELECT allow_demo FROM app_settings WHERE id = 1");
$row = $res->fetch_assoc();
$allow_demo = $row ? (int)$row['allow_demo'] : 0;
?>
<form method="post">
  <label>
    <input type="checkbox" name="allow_demo" value="1" <?php echo $allow_demo ? 'checked' : ''; ?>>
    Allow public demo key creation
  </label>
  <button type="submit">Save</button>
</form>
