<?php
include("./config.php");
include("./login_validate.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ./home");
    exit();
}

$rootId = (int)($_POST['root_id'] ?? 0);
if ($rootId <= 0) {
    header("Location: ./all_super_master_admins");
    exit();
}

// Permission (example): only main_admin can delete
if (($_SESSION['role'] ?? '') !== 'main_admin') {
    die("Unauthorized");
}

// Prevent deleting yourself (optional)
if ((int)($_SESSION['user_id'] ?? 0) === $rootId) {
    die("You cannot delete yourself.");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn->begin_transaction();

    // 1) Get all descendant user IDs (including root) with depth
    $sql = "
        WITH RECURSIVE tree AS (
            SELECT id, created_by, 0 AS depth
            FROM users
            WHERE id = ?

            UNION ALL

            SELECT u.id, u.created_by, t.depth + 1
            FROM users u
            JOIN tree t ON u.created_by = t.id
        )
        SELECT id, depth FROM tree
        ORDER BY depth DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $rootId);
    $stmt->execute();
    $res = $stmt->get_result();

    $ids = [];
    while ($r = $res->fetch_assoc()) {
        $ids[] = (int)$r['id'];
    }
    $stmt->close();

    if (empty($ids)) {
        $conn->rollback();
        header("Location: ./all_super_master_admins");
        exit();
    }

    // placeholders for IN (...)
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));

    // 2) Delete details/keys under any of these users
    // Adjust columns according to your details schema
    $sqlDelDetails = "
        DELETE FROM details
        WHERE seller_id IN ($placeholders)
           OR super_id IN ($placeholders)
           OR admin_id IN ($placeholders)
           OR master_admin_id IN ($placeholders)
           OR super_master_admin_id IN ($placeholders)
    ";
    $stmt = $conn->prepare($sqlDelDetails);
    // bind same ids 5 times (because placeholders repeated 5 times)
    $bindTypes = $types . $types . $types . $types . $types;
    $bindVals  = array_merge($ids, $ids, $ids, $ids, $ids);

    // PHP 7+ trick for bind_param with array
    $refs = [];
    $refs[] = $bindTypes;
    foreach ($bindVals as $k => $v) $refs[] = &$bindVals[$k];
    call_user_func_array([$stmt, 'bind_param'], $refs);

    $stmt->execute();
    $stmt->close();

    // 3) Delete users (children first to avoid FK issues)
    // If you have other tables linked to users (transactions, logs), delete them too here.
    $sqlDelUsers = "DELETE FROM users WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sqlDelUsers);

    $bindVals2 = $ids;
    $refs2 = [];
    $refs2[] = $types;
    foreach ($bindVals2 as $k => $v) $refs2[] = &$bindVals2[$k];
    call_user_func_array([$stmt, 'bind_param'], $refs2);

    $stmt->execute();
    $stmt->close();

    $conn->commit();

    header("Location: ./all_super_master_admins");
    exit();

} catch (Throwable $e) {
    if ($conn->errno) {
        // ignore
    }
    try { $conn->rollback(); } catch (Throwable $e2) {}
    error_log("Cascade delete failed: " . $e->getMessage());
    die("Delete failed. Check error log.");
}