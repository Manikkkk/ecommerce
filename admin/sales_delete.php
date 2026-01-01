<?php
include 'includes/session.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];
    
    $conn = $pdo->open();
    
    try{
        // Delete order details first
        $stmt = $conn->prepare("DELETE FROM details WHERE sales_id=:id");
        $stmt->execute(['id'=>$id]);
        
        // Delete order
        $stmt = $conn->prepare("DELETE FROM sales WHERE id=:id");
        $stmt->execute(['id'=>$id]);
        echo 'success';
    }
    catch(PDOException $e){
        echo 'error: ' . $e->getMessage();
    }
    
    $pdo->close();
}
?>
