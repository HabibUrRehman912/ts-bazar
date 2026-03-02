<?php
// cleanup_demo.php
echo "running";
require '/home/u203607521/public_html/config.php'; // include your DB connection file

$sql = "DELETE FROM details WHERE isDemo = 1 AND expiry_date < NOW()";
if ($conn->query($sql)) {
    echo "Old demo keys deleted successfully: " . $conn->affected_rows . " rows.\n";
} else {
    echo "Error deleting demo keys: " . $conn->error . "\n";
}
?>
