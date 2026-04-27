<?php
require_once 'config/Database.php';
$database = new Database();
$db = $database->getConnection();

if(isset($_GET['id']) && isset($_GET['status'])) {
    $query = "UPDATE orders SET status = :status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $_GET['status']);
    $stmt->bindParam(':id', $_GET['id']);
    
    if($stmt->execute()) {
        header("Location: index.php");
    }
}
?>