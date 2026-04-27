<?php
require_once 'config/Database.php';
$database = new Database();
$db = $database->getConnection();

if($_POST) {
    $query = "INSERT INTO orders (customer_id, total, status) VALUES (:cust, :total, 'received')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':cust', $_POST['customer_id']);
    $stmt->bindParam(':total', $_POST['total']);
    
    if($stmt->execute()) {
        header("Location: index.php");
    }
}
?>