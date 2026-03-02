<?php include("config.php") ?>

<html>
<body>
<?php
// Check if the p_id parameter exists in the URL
if(isset($_GET['p_id'])) {
    $p_id = (int)filter_var($_GET['p_id'], FILTER_SANITIZE_NUMBER_INT);
    $sessionUserId = (int)($_SESSION['user_id'] ?? 0);

    if ($p_id <= 0 || $sessionUserId <= 0) {
        echo "Invalid request";
        exit;
    }

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("SELECT sender_id, receiver_id, amount_paid, status FROM payment_history WHERE id = ? FOR UPDATE");
        $stmt->bind_param("i", $p_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("No payment details found for the provided ID");
        }

        $row = $result->fetch_assoc();
        $stmt->close();

        $sender_id = (int)$row['sender_id'];
        $receiver_id = (int)$row['receiver_id'];
        $amount_paid = (float)$row['amount_paid'];
        $status = strtolower((string)$row['status']);

        if ($receiver_id !== $sessionUserId) {
            throw new Exception("You are not authorized to approve this payment.");
        }

        if ($status !== 'pending') {
            throw new Exception("This payment is already processed.");
        }

        $stmt = $conn->prepare("UPDATE payment_history SET status = 'received', receive_date = NOW() WHERE id = ?");
        $stmt->bind_param("i", $p_id);
        if (!$stmt->execute()) {
            throw new Exception("Error updating status: " . $conn->error);
        }
        $stmt->close();

        $stmt = $conn->prepare("UPDATE users SET wallet_balance = wallet_balance - ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("di", $amount_paid, $sender_id);
        if (!$stmt->execute()) {
            throw new Exception("Error updating wallet balance: " . $conn->error);
        }
        $stmt->close();

        include("sister.php");
        $superquery = "SELECT wallet_balance FROM `users` WHERE id = " . $sessionUserId;
        $_SESSION['wallet_balance'] = getString($conn, $superquery, "wallet_balance");

        $conn->commit();
        echo "<script>alert('Status updated successfully and wallet balance updated');</script>";
        header("location: payment_history");

    } catch (Throwable $e) {
        $conn->rollback();
        echo htmlspecialchars($e->getMessage(), ENT_QUOTES);
    }

    $conn->close();
} else {
    echo "Invalid request";
}

if(isset($_GET['d_id'])) {
    // Sanitize and retrieve the d_id from the URL
    $d_id = filter_var($_GET['d_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on d_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "UPDATE details SET isPaid = not isPaid WHERE id = $d_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Paid updated successfully');</script>";
        header("location: all_key");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>

<?php
if(isset($_GET['u_id'])) {
    // Sanitize and retrieve the u_id from the URL
    $u_id = filter_var($_GET['u_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on u_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "UPDATE users SET status = not status WHERE id = $u_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Status updated successfully');</script>";
        header("location: all_user");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>


<?php
if(isset($_GET['r_id'])) {
    // Sanitize and retrieve the r_id from the URL
    $r_id = filter_var($_GET['r_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on r_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "UPDATE details SET mac = 'not_registered' WHERE id = $r_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Status updated successfully');</script>";
        header("location: all_key");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>

<?php
if(isset($_GET['r_id'])) {
    // Sanitize and retrieve the r_id from the URL
    $r_id = filter_var($_GET['r_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on r_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "UPDATE details SET mac = 'not_registered' WHERE id = $r_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Update successfully');</script>";
        header("location: all_key");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>

<?php
if(isset($_GET['ac_id'])) {
    // Sanitize and retrieve the ac_id from the URL
    $ac_id = filter_var($_GET['ac_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on ac_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "UPDATE details SET activated = not activated WHERE id = $ac_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Update successfully');</script>";
        header("location: all_key");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>

<?php
if(isset($_GET['f_id'])) {
    // Sanitize and retrieve the f_id from the URL
    $f_id = filter_var($_GET['f_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on f_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "Delete From price_list WHERE id = $f_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Delete successfully');</script>";
        header("location: set_price");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>

<?php
if(isset($_GET['n_id'])) {
    // Sanitize and retrieve the n_id from the URL
    $n_id = filter_var($_GET['n_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on n_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "Delete From news WHERE id = $n_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Delete successfully');</script>";
        header("location: news");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>

<?php
if(isset($_GET['dp_id'])) {
    // Sanitize and retrieve the f_id from the URL
    $f_id = filter_var($_GET['dp_id'], FILTER_SANITIZE_NUMBER_INT);

    // Update the status in the database based on f_id
    // $status = 'updated_status'; // Replace 'updated_status' with the new status value
    $sql = "Delete From detailsip WHERE detusr_id = $f_id"; // Replace 'your_table' with your actual table name

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Delete successfully');</script>";
        header("location: add_proxy");
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Handle cases where the p_id parameter is not present in the URL
    echo "Invalid request";
}
?>





<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Fetch data from the form
    // $user_name = strtolower($_POST['user_name']);
    $password = $_POST['password']; // Plain text password
    $id = $_POST['id'];
    // Hash the password
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // MySQLi connection assumed as $conn
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    
    // Bind parameters and execute the statement
    $stmt->bind_param("si", $hashed_password, $id); // Assuming 'id' is an integer
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Password updated successfully!";
        header("location: all_user");
    } else {
        echo "Error updating password: " . $conn->error;
    }

    // Close the statement
    $stmt->close();
}
?>
</body>

</html>