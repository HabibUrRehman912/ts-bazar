
<?php
include("./config.php");
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Fetch data from the form
    // $user_name = strtolower($_POST['user_name']);
    $name = $_POST['name']; // Plain text password
    $id = $_POST['key_id'];
    // Hash the password
    // Hash the password

    // MySQLi connection assumed as $conn
    $stmt = $conn->prepare("UPDATE details SET user_id = ? WHERE id = ?");
    
    // Bind parameters and execute the statement
    $stmt->bind_param("si", $name, $id); // Assuming 'id' is an integer
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Name updated successfully!";
        header("location: all_key");
    } else {
        echo "Error updating password: " . $conn->error;
    }

    // Close the statement
    $stmt->close();
}
?>