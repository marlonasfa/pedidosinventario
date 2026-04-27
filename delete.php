<?php
require_once 'config/Database.php';
$database = new Database();
$db = $database->getConnection();

if(isset($_GET['id'])) {
    $query = "DELETE FROM orders WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);
    
    if($stmt->execute()) {
        header("Location: index.php");
    }
}
?>