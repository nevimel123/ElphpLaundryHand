<?php
// add_order.php
include 'config.php'; // 🔹 contains DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customer = $_POST['customer'];
    $weight   = $_POST['weight'];
    $soap     = $_POST['soap'];
    $fabcon   = $_POST['fabcon'];
    $status   = $_POST['status'];

    // Generate unique Order ID
    $order_id = "LH" . rand(1000, 9999);

    // Insert into database
    $sql = "INSERT INTO orders (order_id, customer, weight, soap, fabcon, status) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdsss", $order_id, $customer, $weight, $soap, $fabcon, $status);

    if ($stmt->execute()) {
        header("Location: admindashboard.php?success=1");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
